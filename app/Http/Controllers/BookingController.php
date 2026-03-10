<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\RentalType;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Transaction;
use App\Services\ActivityLogger;
use App\Services\BookingPricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
        private readonly BookingPricingService $pricingService
    ) {
    }

    public function index()
    {
        $bookings = Booking::with(['room'])
            ->latest('created_at')
            ->paginate(20);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $query = Room::with(['roomType.prices'])->active();

        $search = $request->input('q');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_kamar', 'like', '%'.$search.'%')
                    ->orWhereHas('roomType', function ($q2) use ($search) {
                        $q2->where('nama_tipe', 'like', '%'.$search.'%');
                    });
            });
        }

        $rooms = $query->orderBy('nomor_kamar')->paginate(12)->withQueryString();

        return view('bookings.create', [
            'rooms' => $rooms,
            'search' => $search,
        ]);
    }

    /**
     * Display booking form for selected room with pricing info and payment.
     */
    public function createForRoom(Room $room)
    {
        $room->load('roomType.prices', 'bookings');

        // Get active bookings to block dates in date picker
        $bookedRanges = $room->bookings()
            ->whereIn('status', [BookingStatus::DIBOOKING, BookingStatus::CHECK_IN])
            ->orderBy('tanggal_mulai')
            ->get();

        $rentalTypes = RentalType::cases();

        return view('bookings.create_for_room', compact('room', 'bookedRanges', 'rentalTypes'));
    }

    /**
     * Store new booking with payment atomically.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_rooms' => ['required', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'durasi' => ['required', 'integer', 'min:1'],
            'tipe_sewa' => ['required', 'string', Rule::in(array_column(RentalType::cases(), 'value'))],
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'jumlah_penghuni' => ['required', 'integer', 'min:1'],
            'jumlah_bayar' => ['required', 'numeric', 'min:0'],
        ]);

        $checkIn = Carbon::parse($data['check_in']);
        $durasi = (int) $data['durasi'];
        $tipeSewa = RentalType::from($data['tipe_sewa']);

        $tanggalMulai = $checkIn->copy();

        $tanggalSelesai = match ($tipeSewa) {
            RentalType::HARIAN => $checkIn->copy()->addDays($durasi - 1),
            RentalType::MINGGUAN => $checkIn->copy()->addWeeks($durasi)->subDay(),
            RentalType::BULANAN => $checkIn->copy()->addMonths($durasi)->subDay(),
            RentalType::TAHUNAN => $checkIn->copy()->addYears($durasi)->subDay(),
        };

        // Check for overlapping bookings
        $overlapExists = Booking::where('id_rooms', $data['id_rooms'])
            ->whereIn('status', [BookingStatus::DIBOOKING, BookingStatus::CHECK_IN])
            ->where(function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $start = $tanggalMulai->toDateString();
                $end = $tanggalSelesai->toDateString();

                $q->whereBetween('tanggal_mulai', [$start, $end])
                    ->orWhereBetween('tanggal_selesai', [$start, $end])
                    ->orWhere(function ($q2) use ($start, $end) {
                        $q2->where('tanggal_mulai', '<=', $start)
                            ->where('tanggal_selesai', '>=', $end);
                    });
            })
            ->exists();

        if ($overlapExists) {
            return back()
                ->withInput()
                ->withErrors(['check_in' => 'Periode sewa bertabrakan dengan booking lain untuk kamar yang sama.']);
        }

        // Load room with pricing to calculate total
        $room = Room::with('roomType.prices')->findOrFail($data['id_rooms']);

        // Create temporary booking object for price calculation
        $tempBooking = new Booking([
            'id_rooms' => $data['id_rooms'],
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'tipe_sewa' => $tipeSewa,
        ]);
        $tempBooking->setRelation('room', $room);

        $totalHarga = $this->pricingService->calculateTotal($tempBooking, (int) $data['jumlah_penghuni']);

        // Validate payment amount
        $jumlahBayar = (float) $data['jumlah_bayar'];
        if ($jumlahBayar < $totalHarga) {
            return back()
                ->withInput()
                ->withErrors(['jumlah_bayar' => 'Pembayaran harus lunas (tidak boleh kurang dari total harga Rp ' . number_format($totalHarga, 0, ',', '.') . ')']);
        }

        $kembalian = $jumlahBayar - $totalHarga;

        $transaction = null;

        // Create booking + transaction + payment atomically
        DB::transaction(function () use (&$transaction, $data, $request, $tanggalMulai, $tanggalSelesai, $tipeSewa, $totalHarga, $jumlahBayar, $kembalian, $room) {
            // Create booking with status DIBOOKING
            $booking = Booking::create([
                'id_rooms' => $data['id_rooms'],
                'nama_pelanggan' => $data['nama_pelanggan'],
                'no_hp' => $data['no_hp'],
                'jumlah_penghuni' => $data['jumlah_penghuni'],
                'tanggal_mulai' => $tanggalMulai->toDateString(),
                'tanggal_selesai' => $tanggalSelesai->toDateString(),
                'tipe_sewa' => $tipeSewa,
                'status' => BookingStatus::DIBOOKING,
                'created_at' => now(),
            ]);

            // Create transaction
            $transaction = Transaction::create([
                'id_bookings' => $booking->id,
                'id_users' => $request->user()->id,
                'total_harga' => $totalHarga,
                'jumlah_bayar' => $jumlahBayar,
                'jumlah_kembalian' => $kembalian,
                'created_at' => now(),
            ]);

            // Create payment
            Payment::create([
                'id_transactions' => $transaction->id,
                'tanggal_pembayaran' => now(),
                'jumlah_dibayar' => $jumlahBayar,
                'status_pembayaran' => PaymentStatus::LUNAS,
            ]);

            // Update room status only if check-in is today
            if ($tanggalMulai->isToday()) {
                $room->update([
                    'status' => \App\Enums\RoomStatus::TERISI,
                ]);
            }

            $this->activityLogger->log(
                $request->user(),
                "Membuat booking kamar {$room->nomor_kamar} periode {$tanggalMulai->format('d/m/Y')} - {$tanggalSelesai->format('d/m/Y')} untuk {$data['nama_pelanggan']}"
            );
        });

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Booking dan pembayaran berhasil disimpan. Pembayaran lunas.');
    }
}


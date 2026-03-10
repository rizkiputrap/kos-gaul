<?php

namespace App\Http\Controllers;

use App\Enums\RoomStatus;
use App\Http\Requests\StoreRoomRequest;
use App\Enums\BookingStatus;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }

    public function index()
    {
        $rooms = Room::with('roomType')->orderBy('nomor_kamar')->paginate(20);

        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        $roomTypes = RoomType::active()->orderBy('nama_tipe')->get();

        return view('rooms.create', compact('roomTypes'));
    }

    public function store(StoreRoomRequest $request)
    {
        $room = Room::create([
            'nomor_kamar' => $request->nomor_kamar,
            'id_room_types' => $request->id_room_types,
            'maksimal_penghuni' => $request->maksimal_penghuni,
            'status' => RoomStatus::TERSEDIA,
            'aktif' => true,
            'created_at' => now(),
        ]);

        $this->activityLogger->log($request->user(), "Menambah kamar: {$room->nomor_kamar}");

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        $room->load(['roomType.prices', 'bookings']);

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::active()->orderBy('nama_tipe')->get();

        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(StoreRoomRequest $request, Room $room)
    {
        $room->update([
            'nomor_kamar' => $request->nomor_kamar,
            'id_room_types' => $request->id_room_types,
            'maksimal_penghuni' => $request->maksimal_penghuni,
        ]);

        $this->activityLogger->log($request->user(), "Memperbarui kamar: {$room->nomor_kamar}");

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    /**
     * Aktifkan / nonaktifkan kamar. Tidak dapat dinonaktifkan jika ada booking aktif atau kamar terisi.
     */
    public function toggleStatus(Request $request, Room $room)
    {
        if ($room->aktif) {
            $hasActiveBooking = $room->bookings()
                ->whereIn('status', [BookingStatus::DIBOOKING, BookingStatus::CHECK_IN])
                ->exists();

            if ($hasActiveBooking || $room->status === RoomStatus::TERISI) {
                return back()->with('error', 'Kamar tidak dapat dinonaktifkan karena sedang terisi atau memiliki booking aktif.');
            }
            $room->update(['aktif' => false]);
            $message = 'Kamar berhasil dinonaktifkan.';
        } else {
            $room->update(['aktif' => true]);
            $message = 'Kamar berhasil diaktifkan.';
        }

        return back()->with('success', $message);
    }
}


<?php

namespace App\Http\Controllers;

use App\Enums\RentalType;
use App\Http\Requests\StoreRoomTypeRequest;
use App\Models\RoomType;
use App\Models\RoomTypePrice;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function __construct(private readonly ActivityLogger $activityLogger)
    {
    }

    public function index()
    {
        $roomTypes = RoomType::query()->latest('created_at')->paginate(15);

        return view('room_types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room_types.create');
    }

    public function store(StoreRoomTypeRequest $request)
    {
        $roomType = RoomType::create([
            'nama_tipe' => $request->nama_tipe,
            'deskripsi' => $request->deskripsi,
            'aktif' => true,
            'created_at' => now(),
        ]);

        $this->activityLogger->log($request->user(), "Menambah jenis kamar: {$roomType->nama_tipe}");

        return redirect()->route('room-types.index')->with('success', 'Jenis kamar berhasil ditambahkan.');
    }

    public function edit(RoomType $roomType)
    {
        $roomType->load('prices');

        return view('room_types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $request->validate([
            'nama_tipe' => ['required', 'string', 'max:255', \Illuminate\Validation\Rule::unique('room_types', 'nama_tipe')->ignore($roomType->id)],
            'deskripsi' => ['nullable', 'string'],
            'prices' => ['nullable', 'array'],
            'prices.*.harga_dasar' => ['nullable', 'numeric', 'min:0'],
            'prices.*.harga_tambahan_penghuni' => ['nullable', 'numeric', 'min:0'],
        ]);

        $roomType->update([
            'nama_tipe' => $request->nama_tipe,
            'deskripsi' => $request->deskripsi ?? '',
        ]);

        foreach (RentalType::cases() as $tipe) {
            $key = $tipe->value;
            $hargaDasar = $request->input("prices.{$key}.harga_dasar");
            $hargaTambahan = $request->input("prices.{$key}.harga_tambahan_penghuni");

            if ($hargaDasar !== null && $hargaDasar !== '') {
                RoomTypePrice::updateOrCreate(
                    ['id_room_types' => $roomType->id, 'tipe_sewa' => $key],
                    [
                        'harga_dasar' => (float) $hargaDasar,
                        'harga_tambahan_penghuni' => (float) ($hargaTambahan ?? 0),
                    ]
                );
            }
        }

        $this->activityLogger->log($request->user(), "Memperbarui jenis kamar: {$roomType->nama_tipe}");

        return redirect()->route('room-types.index')->with('success', 'Jenis kamar berhasil diperbarui.');
    }

    /**
     * Toggle room type active status (activate/deactivate).
     */
    public function toggleStatus(Request $request, RoomType $roomType)
    {
        if ($roomType->aktif) {
            // Check if any rooms use this type
            if ($roomType->rooms()->exists()) {
                $roomCount = $roomType->rooms()->count();
                return back()->with('error', "Tidak dapat menonaktifkan tipe kamar yang masih digunakan oleh {$roomCount} kamar.");
            }
            $roomType->update(['aktif' => false]);
            $message = 'Tipe kamar berhasil dinonaktifkan.';
            $this->activityLogger->log($request->user(), "Menonaktifkan jenis kamar: {$roomType->nama_tipe}");
        } else {
            $roomType->update(['aktif' => true]);
            $message = 'Tipe kamar berhasil diaktifkan.';
            $this->activityLogger->log($request->user(), "Mengaktifkan jenis kamar: {$roomType->nama_tipe}");
        }

        return back()->with('success', $message);
    }
}


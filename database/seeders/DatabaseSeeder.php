<?php

namespace Database\Seeders;

use App\Enums\RentalType;
use App\Enums\RoomStatus;
use App\Enums\UserRole;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\RoomTypePrice;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('password'),
                'nama' => 'Administrator',
                'role' => UserRole::ADMIN,
                'aktif' => true,
            ],
        );

        User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'password' => Hash::make('password'),
                'nama' => 'Kasir Utama',
                'role' => UserRole::KASIR,
                'aktif' => true,
            ],
        );

        User::updateOrCreate(
            ['username' => 'owner'],
            [
                'password' => Hash::make('password'),
                'nama' => 'Pemilik Kos',
                'role' => UserRole::OWNER,
                'aktif' => true,
            ],
        );

        // Room types and prices
        $standard = RoomType::firstOrCreate(
            ['nama_tipe' => 'Standar'],
            ['deskripsi' => 'Kamar standar untuk 1-2 penghuni', 'created_at' => now()],
        );

        $premium = RoomType::firstOrCreate(
            ['nama_tipe' => 'Premium'],
            ['deskripsi' => 'Kamar lebih luas dengan fasilitas tambahan', 'created_at' => now()],
        );

        foreach ([$standard, $premium] as $type) {
            foreach (RentalType::cases() as $rentalType) {
                RoomTypePrice::firstOrCreate(
                    [
                        'id_room_types' => $type->id,
                        'tipe_sewa' => $rentalType,
                    ],
                    [
                        'harga_dasar' => $rentalType === RentalType::HARIAN ? 150000 : ($rentalType === RentalType::MINGGUAN ? 800000 : ($rentalType === RentalType::BULANAN ? 2500000 : 25000000)),
                        'harga_tambahan_penghuni' => $rentalType === RentalType::HARIAN ? 50000 : ($rentalType === RentalType::MINGGUAN ? 200000 : ($rentalType === RentalType::BULANAN ? 500000 : 5000000)),
                    ],
                );
            }
        }

        // Rooms
        foreach (range(1, 10) as $i) {
            Room::firstOrCreate(
                ['nomor_kamar' => 'A' . str_pad((string) $i, 2, '0', STR_PAD_LEFT)],
                [
                    'id_room_types' => $standard->id,
                    'maksimal_penghuni' => 2,
                    'status' => RoomStatus::TERSEDIA,
                    'created_at' => now(),
                ],
            );
        }

        foreach (range(1, 5) as $i) {
            Room::firstOrCreate(
                ['nomor_kamar' => 'B' . str_pad((string) $i, 2, '0', STR_PAD_LEFT)],
                [
                    'id_room_types' => $premium->id,
                    'maksimal_penghuni' => 3,
                    'status' => RoomStatus::TERSEDIA,
                    'created_at' => now(),
                ],
            );
        }
    }
}

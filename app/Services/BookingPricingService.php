<?php

namespace App\Services;

use App\Enums\RentalType;
use App\Models\Booking;
use App\Models\RoomTypePrice;
use Illuminate\Support\Carbon;

class BookingPricingService
{
    /**
     * Calculate total price for a booking based on room type price, duration, and occupants.
     *
     * total_price = (base_price × duration) + ((occupants - 1) × additional_occupant_price × duration)
     *
     * Duration units: days (HARIAN), weeks (MINGGUAN), months (BULANAN), years (TAHUNAN)
     */
    public function calculateTotal(Booking $booking, int $jumlahPenghuni): float
    {
        $roomType = $booking->room->roomType;

        /** @var RoomTypePrice|null $price */
        $price = $roomType->prices()
            ->where('tipe_sewa', $booking->tipe_sewa->value)
            ->first();

        if (! $price) {
            return 0.0;
        }

        $start = Carbon::parse($booking->tanggal_mulai);
        $end = Carbon::parse($booking->tanggal_selesai);
        $duration = $this->getDuration($start, $end, $booking->tipe_sewa);

        if ($duration < 1) {
            return 0.0;
        }

        $hargaDasar = (float) $price->harga_dasar;
        $tambahanPerPenghuni = (float) $price->harga_tambahan_penghuni;

        $baseCost = $hargaDasar * $duration;
        $extraCost = 0.0;

        if ($jumlahPenghuni > 1) {
            $extraCost = ($jumlahPenghuni - 1) * $tambahanPerPenghuni * $duration;
        }

        return $baseCost + $extraCost;
    }

    /**
     * Calculate total price for a room with given parameters (before booking creation).
     */
    public function calculateTotalForRoom(
        Room $room,
        Carbon $startDate,
        Carbon $endDate,
        RentalType $rentalType,
        int $jumlahPenghuni
    ): float {
        $roomType = $room->roomType;

        /** @var RoomTypePrice|null $price */
        $price = $roomType->prices()
            ->where('tipe_sewa', $rentalType->value)
            ->first();

        if (! $price) {
            return 0.0;
        }

        $duration = $this->getDuration($startDate, $endDate, $rentalType);

        if ($duration < 1) {
            return 0.0;
        }

        $hargaDasar = (float) $price->harga_dasar;
        $tambahanPerPenghuni = (float) $price->harga_tambahan_penghuni;

        $baseCost = $hargaDasar * $duration;
        $extraCost = 0.0;

        if ($jumlahPenghuni > 1) {
            $extraCost = ($jumlahPenghuni - 1) * $tambahanPerPenghuni * $duration;
        }

        return $baseCost + $extraCost;
    }

    /**
     * Get detailed price breakdown for display.
     */
    public function getPriceBreakdown(Booking $booking, int $jumlahPenghuni): array
    {
        $roomType = $booking->room->roomType;
        $price = $roomType->prices()
            ->where('tipe_sewa', $booking->tipe_sewa->value)
            ->first();

        if (! $price) {
            return [
                'harga_per_unit' => 0,
                'durasi' => 0,
                'base_cost' => 0,
                'tambahan_per_penghuni' => 0,
                'extra_cost' => 0,
                'total' => 0,
                'durasi_label' => '-',
            ];
        }

        $start = Carbon::parse($booking->tanggal_mulai);
        $end = Carbon::parse($booking->tanggal_selesai);
        $duration = $this->getDuration($start, $end, $booking->tipe_sewa);

        $hargaDasar = (float) $price->harga_dasar;
        $tambahanPerPenghuni = (float) $price->harga_tambahan_penghuni;
        $baseCost = $hargaDasar * $duration;
        $extraCost = $jumlahPenghuni > 1 ? ($jumlahPenghuni - 1) * $tambahanPerPenghuni * $duration : 0;

        $durasiLabel = match ($booking->tipe_sewa) {
            RentalType::HARIAN => $duration.' Hari',
            RentalType::MINGGUAN => $duration.' Minggu',
            RentalType::BULANAN => $duration.' Bulan',
            RentalType::TAHUNAN => $duration.' Tahun',
        };

        return [
            'harga_per_unit' => $hargaDasar,
            'durasi' => $duration,
            'base_cost' => $baseCost,
            'tambahan_per_penghuni' => $tambahanPerPenghuni,
            'extra_cost' => $extraCost,
            'jumlah_penghuni' => $jumlahPenghuni,
            'total' => $baseCost + $extraCost,
            'durasi_label' => $durasiLabel,
        ];
    }

    /**
     * Get duration in the appropriate unit for the rental type.
     */
    private function getDuration(Carbon $start, Carbon $end, RentalType $tipeSewa): int
    {
        $days = $start->diffInDays($end) + 1;

        return match ($tipeSewa) {
            RentalType::HARIAN => $days,
            RentalType::MINGGUAN => (int) ceil($days / 7),
            RentalType::BULANAN => max(1, (int) round($days / 30)),
            RentalType::TAHUNAN => max(1, (int) round($days / 365)),
        };
    }
}


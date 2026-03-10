<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\RentalType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'bookings';

    protected $fillable = [
        'id_rooms',
        'nama_pelanggan',
        'no_hp',
        'jumlah_penghuni',
        'tanggal_mulai',
        'tanggal_selesai',
        'tipe_sewa',
        'status',
        'created_at',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'created_at' => 'datetime',
        'tipe_sewa' => RentalType::class,
        'status' => BookingStatus::class,
        'jumlah_penghuni' => 'integer',
    ];

    /**
     * Get computed status based on current date and booking dates.
     * This is the correct status according to business rules.
     */
    public function getComputedStatusAttribute(): BookingStatus
    {
        // DIBATALKAN is a terminal state, never changes
        if ($this->status === BookingStatus::DIBATALKAN) {
            return BookingStatus::DIBATALKAN;
        }

        $today = now()->startOfDay();
        $start = $this->tanggal_mulai->startOfDay();
        $end = $this->tanggal_selesai->endOfDay();

        if ($today->lt($start)) {
            return BookingStatus::DIBOOKING;
        } elseif ($today->gte($start) && $today->lte($end)) {
            return BookingStatus::CHECK_IN;
        } else {
            return BookingStatus::SELESAI;
        }
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'id_rooms');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'id_bookings');
    }
}


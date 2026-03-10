<?php

namespace App\Models;

use App\Enums\RoomStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'rooms';

    protected $fillable = [
        'nomor_kamar',
        'id_room_types',
        'maksimal_penghuni',
        'status',
        'aktif',
        'created_at',
    ];

    protected $casts = [
        'maksimal_penghuni' => 'integer',
        'status' => RoomStatus::class,
        'aktif' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'id_room_types');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_rooms');
    }
}


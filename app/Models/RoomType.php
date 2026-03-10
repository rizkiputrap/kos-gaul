<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'room_types';

    protected $fillable = [
        'nama_tipe',
        'deskripsi',
        'aktif',
        'created_at',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Scope to get only active room types.
     */
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Check if this room type can be deactivated.
     */
    public function canBeDeactivated(): bool
    {
        return $this->rooms()->count() === 0;
    }

    /**
     * Get count of rooms using this type.
     */
    public function getRoomCountAttribute(): int
    {
        return $this->rooms()->count();
    }

    public function prices()
    {
        return $this->hasMany(RoomTypePrice::class, 'id_room_types');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class, 'id_room_types');
    }
}


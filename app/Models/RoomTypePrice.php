<?php

namespace App\Models;

use App\Enums\RentalType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomTypePrice extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'room_type_prices';

    protected $fillable = [
        'id_room_types',
        'tipe_sewa',
        'harga_dasar',
        'harga_tambahan_penghuni',
    ];

    protected $casts = [
        'tipe_sewa' => RentalType::class,
        'harga_dasar' => 'decimal:2',
        'harga_tambahan_penghuni' => 'decimal:2',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'id_room_types');
    }
}


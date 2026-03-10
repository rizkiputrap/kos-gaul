<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'transactions';

    protected $fillable = [
        'id_bookings',
        'id_users',
        'total_harga',
        'jumlah_bayar',
        'jumlah_kembalian',
        'created_at',
    ];

    protected $casts = [
        'total_harga' => 'decimal:2',
        'jumlah_bayar' => 'decimal:2',
        'jumlah_kembalian' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'id_bookings');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_users');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'id_transactions');
    }
}


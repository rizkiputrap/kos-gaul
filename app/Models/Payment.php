<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'payments';

    protected $fillable = [
        'id_transactions',
        'tanggal_pembayaran',
        'jumlah_dibayar',
        'status_pembayaran',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'datetime',
        'jumlah_dibayar' => 'decimal:2',
        'status_pembayaran' => PaymentStatus::class,
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'id_transactions');
    }
}


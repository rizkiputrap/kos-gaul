<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Requests\StoreTransactionRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Transaction;
use App\Services\ActivityLogger;
use App\Services\BookingPricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function __construct(
        private readonly BookingPricingService $pricingService,
        private readonly ActivityLogger $activityLogger,
    ) {
    }

    public function index()
    {
        $transactions = Transaction::with(['booking.room', 'user'])
            ->latest('created_at')
            ->paginate(20);

        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['booking.room.roomType', 'user', 'payment']);

        $breakdown = $this->pricingService->getPriceBreakdown(
            $transaction->booking,
            $transaction->booking->jumlah_penghuni
        );

        return view('transactions.show', compact('transaction', 'breakdown'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['booking.room', 'user', 'payment']);

        return view('transactions.receipt', compact('transaction'));
    }

    public function receiptPdf(Transaction $transaction)
    {
        $transaction->load(['booking.room', 'user', 'payment']);

        $pdf = Pdf::loadView('transactions.receipt_pdf', compact('transaction'));

        return $pdf->download('bukti-transaksi-'.$transaction->id.'.pdf');
    }
}


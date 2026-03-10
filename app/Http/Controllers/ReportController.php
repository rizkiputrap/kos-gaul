<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function transactions(Request $request)
    {
        $query = Transaction::with(['booking.room', 'user']);

        $from = $request->input('tanggal_mulai');
        $to = $request->input('tanggal_selesai');

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $transactions = $query->latest('created_at')->paginate(30);

        return view('reports.transactions', compact('transactions', 'from', 'to'));
    }

    public function transactionsPdf(Request $request)
    {
        $query = Transaction::with(['booking.room', 'user']);

        $from = $request->input('tanggal_mulai');
        $to = $request->input('tanggal_selesai');

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $transactions = $query->latest('created_at')->get();

        $pdf = Pdf::loadView('reports.transactions_pdf', [
            'transactions' => $transactions,
            'from' => $from,
            'to' => $to,
        ]);

        return $pdf->download('laporan-transaksi.pdf');
    }
}


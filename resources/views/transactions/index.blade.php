@extends('layouts.app')

@section('title', 'Transaksi - Kos Gaul')
@section('page-title', 'Transaksi')
@section('page-subtitle', 'Riwayat transaksi pembayaran sewa')

@section('content')
    <div class="bg-white border border-slate-200">
        <table class="min-w-full text-base">
            <thead class="bg-emerald-50 text-emerald-900">
            <tr>
                <th class="px-3 py-2 text-left font-medium">Tanggal</th>
                <th class="px-3 py-2 text-left font-medium">Kamar</th>
                <th class="px-3 py-2 text-left font-medium">Total</th>
                <th class="px-3 py-2 text-left font-medium">Kasir</th>
                <th class="px-3 py-2 text-left font-medium w-28">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($transactions as $trx)
                <tr class="border-t border-slate-100">
                    <td class="px-3 py-2 align-top">{{ $trx->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-3 py-2 align-top">
                        {{ $trx->booking->room?->nomor_kamar }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ $trx->user?->nama }}
                    </td>
                    <td class="px-3 py-2 align-top flex flex-row">
                        <a href="{{ route('transactions.show', $trx) }}" class="text-emerald-700 hover:underline">
                            Detail
                        </a>
                        <span class="text-slate-300">&emsp;|&emsp;</span>
                        <a href="{{ route('transactions.receipt', $trx) }}" class="text-emerald-700 hover:underline">
                            Struk
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-4 text-center text-slate-500">
                        Belum ada transaksi.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
@endsection


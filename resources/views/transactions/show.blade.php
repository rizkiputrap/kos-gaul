@extends('layouts.app')

@section('title', 'Detail Transaksi - Kos Gaul')
@section('page-title', 'Detail Transaksi')
@section('page-subtitle', 'Ringkasan pembayaran dan informasi booking')

@section('content')
    <div class="max-w-3xl text-base space-y-4">
        <div class="bg-white border border-slate-200 px-4 py-3">
            <h2 class="text-base font-semibold text-slate-700 mb-2">Informasi Transaksi</h2>
            <div class="grid grid-cols-2 gap-x-6 gap-y-1 text-base">
                <div>
                    <div class="text-slate-500">Tanggal</div>
                    <div class="text-slate-800">{{ $transaction->created_at?->format('d/m/Y H:i') }}</div>
                </div>
                <div>
                    <div class="text-slate-500">Kasir</div>
                    <div class="text-slate-800">{{ $transaction->user?->nama }}</div>
                </div>
                <div>
                    <div class="text-slate-500">Nomor Kamar</div>
                    <div class="text-slate-800">{{ $transaction->booking->room?->nomor_kamar }}</div>
                </div>
                <div>
                    <div class="text-slate-500">Tipe Sewa</div>
                    <div class="text-slate-800">{{ $transaction->booking->tipe_sewa->value ?? $transaction->booking->tipe_sewa }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 px-4 py-3 rounded-lg">
            <h2 class="text-base font-semibold text-slate-700 mb-3">Rincian Harga</h2>
            <div class="space-y-3 text-base">
                <div>
                    <div class="text-slate-600 font-medium mb-1">Harga per tipe sewa</div>
                    <div class="text-slate-800">Rp {{ number_format($breakdown['harga_per_unit'] ?? 0, 0, ',', '.') }} / {{ $transaction->booking->tipe_sewa->value ?? $transaction->booking->tipe_sewa }}</div>
                </div>
                <div>
                    <div class="text-slate-600 font-medium mb-1">Durasi</div>
                    <div class="text-slate-800">{{ $breakdown['durasi_label'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-slate-600 font-medium mb-1">Perhitungan</div>
                    <div class="text-slate-800">{{ number_format($breakdown['harga_per_unit'] ?? 0, 0, ',', '.') }} × {{ $breakdown['durasi'] ?? 0 }} = Rp {{ number_format($breakdown['base_cost'] ?? 0, 0, ',', '.') }}</div>
                </div>
                @if(($breakdown['extra_cost'] ?? 0) > 0)
                <div>
                    <div class="text-slate-600 font-medium mb-1">Tambahan penghuni</div>
                    <div class="text-slate-800">{{ number_format($breakdown['tambahan_per_penghuni'] ?? 0, 0, ',', '.') }} × {{ ($breakdown['jumlah_penghuni'] ?? 1) - 1 }} × {{ $breakdown['durasi'] ?? 0 }} = Rp {{ number_format($breakdown['extra_cost'] ?? 0, 0, ',', '.') }}</div>
                </div>
                @endif
                <div class="pt-2 border-t border-slate-200">
                    <div class="text-slate-600 font-semibold mb-1">Total Harga</div>
                    <div class="text-lg font-semibold text-slate-900">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 px-4 py-3 rounded-lg">
            <h2 class="text-base font-semibold text-slate-700 mb-2">Rincian Pembayaran</h2>
            <div class="grid grid-cols-2 gap-x-6 gap-y-1 text-base">
                <div>
                    <div class="text-slate-600">Jumlah Bayar</div>
                    <div class="text-slate-800">Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-slate-500">Kembalian</div>
                    <div class="text-slate-800">Rp {{ number_format($transaction->jumlah_kembalian, 0, ',', '.') }}</div>
                </div>
                <div>
                    <div class="text-slate-500">Status Pembayaran</div>
                    <div class="text-slate-800">
                        {{ $transaction->payment?->status_pembayaran->value ?? $transaction->payment?->status_pembayaran ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 px-4 py-3">
            <h2 class="text-base font-semibold text-slate-700 mb-2">Pelanggan</h2>
            <div class="text-base">
                <div class="font-medium text-slate-900">{{ $transaction->booking->nama_pelanggan }}</div>
                <div class="text-slate-600">{{ $transaction->booking->no_hp }}</div>
                <div class="text-sm text-slate-500 mt-1">Jumlah penghuni: {{ $transaction->booking->jumlah_penghuni }} orang</div>
            </div>
        </div>

        <div>
            <a href="{{ route('transactions.receipt', $transaction) }}" class="text-base text-emerald-700 hover:underline">
                Cetak Bukti Transaksi
            </a>
            <span class="text-slate-300 mx-1">|</span>
            <a href="{{ route('transactions.receipt-pdf', $transaction) }}" class="text-base text-emerald-700 hover:underline">
                Unduh PDF
            </a>
        </div>
    </div>
@endsection


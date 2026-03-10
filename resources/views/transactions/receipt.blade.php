<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Transaksi - Kos Gaul</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body {
                background: #ffffff;
            }
            button#print-btn {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-white text-slate-900">
<div class="max-w-md mx-auto my-4 border border-slate-300 px-4 py-3 text-base">
    <div class="text-center mb-2">
        <div class="text-base font-semibold">Kos Gaul</div>
        <div class="text-[11px] text-slate-600">Bukti Transaksi Pembayaran</div>
    </div>
    <div class="border-t border-slate-200 pt-2 mt-2 space-y-1">
        <div class="flex justify-between">
            <span>Tanggal</span>
            <span>{{ $transaction->created_at?->format('d/m/Y H:i') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Nama Kasir</span>
            <span>{{ $transaction->user?->nama }}</span>
        </div>
    </div>

    <div class="border-t border-slate-200 pt-2 mt-2 space-y-1">
        <div class="flex justify-between">
            <span>Nama Pelanggan</span>
            <span>{{ $transaction->booking->nama_pelanggan }}</span>
        </div>
        <div class="flex justify-between">
            <span>Nomor HP</span>
            <span>{{ $transaction->booking->no_hp }}</span>
        </div>
        <div class="flex justify-between">
            <span>Nomor Kamar</span>
            <span>{{ $transaction->booking->room?->nomor_kamar }}</span>
        </div>
        <div class="flex justify-between">
            <span>Tipe Sewa</span>
            <span>{{ $transaction->booking->tipe_sewa->value ?? $transaction->booking->tipe_sewa }}</span>
        </div>
        <div class="flex justify-between">
            <span>Tanggal Mulai</span>
            <span>{{ $transaction->booking->tanggal_mulai->format('d/m/Y') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Tanggal Selesai</span>
            <span>{{ $transaction->booking->tanggal_selesai->format('d/m/Y') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Jumlah Penghuni</span>
            <span>{{ $transaction->booking->jumlah_penghuni }} orang</span>
        </div>
    </div>

    <div class="border-t border-slate-200 pt-2 mt-2 space-y-1">
        <div class="flex justify-between">
            <span>Total Harga</span>
            <span>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Jumlah Bayar</span>
            <span>Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Kembalian</span>
            <span>Rp {{ number_format($transaction->jumlah_kembalian, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="mt-3 text-center text-[11px] text-slate-500">
        Terima kasih. Bukti ini harap disimpan oleh penyewa.
    </div>
</div>

<div class="text-center mt-2">
    <button id="print-btn"
            onclick="window.print()"
            class="inline-flex items-center rounded bg-emerald-700 px-4 py-1.5 text-base font-medium text-white">
        Cetak
    </button>
</div>
</body>
</html>


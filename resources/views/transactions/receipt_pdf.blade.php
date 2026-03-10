<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Transaksi - Kos Gaul</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #020617;
        }
        .container {
            max-width: 480px;
            margin: 0 auto;
            padding: 12px 16px;
            border: 1px solid #cbd5f5;
        }
        .title {
            text-align: center;
            margin-bottom: 6px;
        }
        .title-main {
            font-size: 14px;
            font-weight: 700;
        }
        .title-sub {
            font-size: 11px;
            color: #6b7280;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        .section {
            border-top: 1px solid #e5e7eb;
            margin-top: 6px;
            padding-top: 6px;
        }
        .label {
            color: #6b7280;
        }
        .value {
            color: #0f172a;
        }
        .footer {
            margin-top: 10px;
            text-align: center;
            font-size: 11px;
            color: #6b7280;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="title">
        <div class="title-main">Kos Gaul</div>
        <div class="title-sub">Bukti Transaksi Pembayaran</div>
    </div>

    <div class="section">
        <div class="row">
            <span class="label">Tanggal</span>
            <span class="value">{{ $transaction->created_at?->format('d/m/Y H:i') }}</span>
        </div>
        <div class="row">
            <span class="label">Nama Kasir</span>
            <span class="value">{{ $transaction->user?->nama }}</span>
        </div>
    </div>

    <div class="section">
        <div class="row">
            <span class="label">Nama Pelanggan</span>
            <span class="value">{{ $transaction->booking->nama_pelanggan }}</span>
        </div>
        <div class="row">
            <span class="label">Nomor HP</span>
            <span class="value">{{ $transaction->booking->no_hp }}</span>
        </div>
        <div class="row">
            <span class="label">Nomor Kamar</span>
            <span class="value">{{ $transaction->booking->room?->nomor_kamar }}</span>
        </div>
        <div class="row">
            <span class="label">Tipe Sewa</span>
            <span class="value">{{ $transaction->booking->tipe_sewa->value ?? $transaction->booking->tipe_sewa }}</span>
        </div>
        <div class="row">
            <span class="label">Tanggal Mulai</span>
            <span class="value">{{ $transaction->booking->tanggal_mulai->format('d/m/Y') }}</span>
        </div>
        <div class="row">
            <span class="label">Tanggal Selesai</span>
            <span class="value">{{ $transaction->booking->tanggal_selesai->format('d/m/Y') }}</span>
        </div>
        <div class="row">
            <span class="label">Jumlah Penghuni</span>
            <span class="value">{{ $transaction->booking->jumlah_penghuni }} orang</span>
        </div>
    </div>

    <div class="section">
        <div class="row">
            <span class="label">Total Harga</span>
            <span class="value">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span class="label">Jumlah Bayar</span>
            <span class="value">Rp {{ number_format($transaction->jumlah_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="row">
            <span class="label">Kembalian</span>
            <span class="value">Rp {{ number_format($transaction->jumlah_kembalian, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="footer">
        Terima kasih. Bukti ini harap disimpan oleh penyewa.
    </div>
</div>
</body>
</html>


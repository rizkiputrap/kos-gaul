<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - Kos Gaul</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #020617;
        }
        h1 {
            font-size: 16px;
            text-align: center;
            margin-bottom: 4px;
        }
        .subtitle {
            font-size: 11px;
            text-align: center;
            color: #6b7280;
            margin-bottom: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }
        th, td {
            border: 1px solid #e5e7eb;
            padding: 4px 6px;
        }
        th {
            background-color: #f1f5f9;
            font-weight: 600;
            text-align: left;
        }
        tfoot td {
            font-weight: 600;
            background-color: #f9fafb;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
<h1>Laporan Transaksi Kos Gaul</h1>
<div class="subtitle">
    Periode:
    @if($from)
        {{ \Illuminate\Support\Carbon::parse($from)->format('d/m/Y') }}
    @else
        -
    @endif
    s/d
    @if($to)
        {{ \Illuminate\Support\Carbon::parse($to)->format('d/m/Y') }}
    @else
        -
    @endif
</div>

@php $totalSemua = 0; @endphp
<table>
    <thead>
    <tr>
        <th>Tanggal</th>
        <th>Nomor Kamar</th>
        <th>Kasir</th>
        <th class="text-right">Total</th>
    </tr>
    </thead>
    <tbody>
    @forelse($transactions as $trx)
        @php $totalSemua += (float) $trx->total_harga; @endphp
        <tr>
            <td>{{ $trx->created_at?->format('d/m/Y H:i') }}</td>
            <td>{{ $trx->booking->room?->nomor_kamar }}</td>
            <td>{{ $trx->user?->nama }}</td>
            <td class="text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4">Tidak ada transaksi pada periode ini.</td>
        </tr>
    @endforelse
    </tbody>
    <tfoot>
    <tr>
        <td colspan="3" class="text-right">Total</td>
        <td class="text-right">Rp {{ number_format($totalSemua, 0, ',', '.') }}</td>
    </tr>
    </tfoot>
</table>
</body>
</html>


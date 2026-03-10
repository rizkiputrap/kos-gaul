@extends('layouts.app')

@section('title', 'Laporan Transaksi - Kos Gaul')
@section('page-title', 'Laporan Transaksi')
@section('page-subtitle', 'Rekap transaksi berdasarkan periode tanggal')

@section('content')
    <form method="GET" class="mb-4 text-base flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-base font-medium text-slate-800 mb-1">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ $from }}"
                   class="block w-44 rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div>
            <label class="block text-base font-medium text-slate-800 mb-1">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" value="{{ $to }}"
                   class="block w-44 rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="pt-5">
            <button type="submit"
                    class="rounded-md bg-emerald-600 px-4 py-2 text-base font-semibold text-white hover:bg-emerald-700">
                Tampilkan
            </button>
            <a href="{{ route('reports.transactions.pdf', ['tanggal_mulai' => $from, 'tanggal_selesai' => $to]) }}"
               class="ml-2 rounded-md border border-slate-300 px-4 py-2 text-base font-medium text-slate-700 hover:bg-slate-50">
                Unduh PDF
            </a>
        </div>
    </form>

    <div class="bg-white border border-slate-200 rounded-lg">
        <table class="min-w-full text-base">
            <thead class="bg-emerald-50 text-emerald-900">
            <tr>
                <th class="px-3 py-2 text-left font-medium">Tanggal</th>
                <th class="px-3 py-2 text-left font-medium">Kamar</th>
                <th class="px-3 py-2 text-left font-medium">Total</th>
                <th class="px-3 py-2 text-left font-medium">Kasir</th>
            </tr>
            </thead>
            <tbody>
            @php $totalSemua = 0; @endphp
            @forelse($transactions as $trx)
                @php $totalSemua += (float) $trx->total_harga; @endphp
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
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-3 py-4 text-center text-slate-500">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
            </tbody>
            <tfoot class="bg-emerald-50">
            <tr>
                <td colspan="2" class="px-3 py-2 text-right font-semibold">Total</td>
                <td class="px-3 py-2 font-semibold">
                    Rp {{ number_format($totalSemua, 0, ',', '.') }}
                </td>
                <td></td>
            </tr>
            </tfoot>
        </table>
    </div>

    <div class="mt-3">
        {{ $transactions->appends(request()->query())->links() }}
    </div>
@endsection


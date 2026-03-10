@extends('layouts.app')

@section('title', 'Booking - Kos Gaul')
@section('page-title', 'Booking')
@section('page-subtitle', 'Daftar booking kamar dan statusnya')

@section('content')
    <div class="mb-3 flex items-center justify-between text-base">
        <a href="{{ route('bookings.create') }}"
           class="inline-flex items-center rounded bg-emerald-600 px-3 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
            Booking Baru
        </a>
    </div>

    <div class="bg-white border border-slate-200">
        <table class="min-w-full text-base">
            <thead class="bg-emerald-50 text-emerald-900">
            <tr>
                <th class="px-3 py-2 text-left font-medium">Kamar</th>
                <th class="px-3 py-2 text-left font-medium">Periode</th>
                <th class="px-3 py-2 text-left font-medium">Tipe Sewa</th>
                <th class="px-3 py-2 text-left font-medium">Pelanggan</th>
                <th class="px-3 py-2 text-left font-medium">Status</th>
                <th class="px-3 py-2 text-left font-medium w-28">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($bookings as $booking)
                <tr class="border-t border-slate-100">
                    <td class="px-3 py-2 align-top">
                        {{ $booking->room?->nomor_kamar }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ $booking->tanggal_mulai->format('d/m/Y') }} - {{ $booking->tanggal_selesai->format('d/m/Y') }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ $booking->tipe_sewa->value ?? $booking->tipe_sewa }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        <div class="font-medium">{{ $booking->nama_pelanggan }}</div>
                        <div class="text-sm text-slate-500">{{ $booking->no_hp }}</div>
                        <div class="text-xs text-slate-500">{{ $booking->jumlah_penghuni }} penghuni</div>
                    </td>
                    <td class="px-3 py-2 align-top">
                        {{ $booking->status->value ?? $booking->status }}
                    </td>
                    <td class="px-3 py-2 align-top">
                        @if($booking->transaction)
                            <a href="{{ route('transactions.show', $booking->transaction) }}" class="text-emerald-700 hover:underline">
                                Lihat Transaksi
                            </a>
                        @else
                            <span class="text-slate-500 text-sm">Belum ada transaksi</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-4 text-center text-slate-500">
                        Belum ada booking.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $bookings->links() }}
    </div>
@endsection


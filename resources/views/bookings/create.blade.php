@extends('layouts.app')

@section('title', 'Booking Baru - Kos Gaul')
@section('page-title', 'Pilih Kamar untuk Booking')
@section('page-subtitle', 'Cari kamar dan pilih kamar yang akan dibooking')

@section('content')
    <form method="GET" action="{{ route('bookings.create') }}" class="mb-5 flex flex-wrap items-center gap-3 text-base">
        <div class="flex-1 min-w-[220px]">
            <label class="block text-base font-medium text-slate-800 mb-1">Cari Kamar</label>
            <input type="text" name="q" value="{{ $search }}"
                   placeholder="Cari nomor kamar atau tipe kamar..."
                   class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        <div class="pt-6">
            <button type="submit"
                    class="rounded-md bg-emerald-600 px-4 py-2 text-base font-semibold text-white hover:bg-emerald-700">
                Cari
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($rooms as $room)
            @php
                $statusValue = $room->status->value ?? $room->status;
                $statusColor = match($statusValue) {
                    'TERSEDIA' => 'bg-emerald-100 text-emerald-800',
                    'TERISI' => 'bg-amber-100 text-amber-800',
                    default => 'bg-slate-100 text-slate-700',
                };
                $prices = $room->roomType?->prices->keyBy(fn($p) => is_object($p->tipe_sewa) ? $p->tipe_sewa->value : $p->tipe_sewa);
            @endphp
            <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <div class="text-lg font-semibold text-slate-900">
                            Kamar {{ $room->nomor_kamar }}
                        </div>
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-base font-medium {{ $statusColor }}">
                            {{ $statusValue }}
                        </span>
                    </div>
                    <div class="text-base text-slate-700">
                        <div class="font-medium">{{ $room->roomType?->nama_tipe }}</div>
                        <div class="mt-1 text-slate-500">
                            Maksimal {{ $room->maksimal_penghuni }} penghuni
                        </div>
                    </div>
                    
                    <!-- Pricing Information -->
                    <div class="mt-3 pt-3 border-t border-slate-200">
                        <div class="text-sm font-medium text-slate-700 mb-2">Harga Sewa:</div>
                        <div class="space-y-1 text-sm">
                            @if($prices && $prices->get('HARIAN'))
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Harian:</span>
                                    <span class="font-medium">Rp {{ number_format($prices->get('HARIAN')->harga_dasar, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($prices && $prices->get('MINGGUAN'))
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Mingguan:</span>
                                    <span class="font-medium">Rp {{ number_format($prices->get('MINGGUAN')->harga_dasar, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($prices && $prices->get('BULANAN'))
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Bulanan:</span>
                                    <span class="font-medium">Rp {{ number_format($prices->get('BULANAN')->harga_dasar, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($prices && $prices->get('TAHUNAN'))
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Tahunan:</span>
                                    <span class="font-medium">Rp {{ number_format($prices->get('TAHUNAN')->harga_dasar, 0, ',', '.') }}</span>
                                </div>
                            @endif
                            @if($prices && $prices->first())
                                <div class="flex justify-between text-xs text-slate-500 pt-1">
                                    <span>Tambahan/penghuni:</span>
                                    <span>Rp {{ number_format($prices->first()->harga_tambahan_penghuni, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    @if(($room->status->value ?? $room->status) === 'TERSEDIA')
                        <a href="{{ route('bookings.create-for-room', $room) }}"
                           class="inline-flex items-center rounded-md bg-emerald-600 px-3 py-1.5 text-base font-semibold text-white hover:bg-emerald-700">
                            Pilih Kamar
                        </a>
                    @else
                        <span class="inline-flex items-center rounded-md bg-slate-100 px-3 py-1.5 text-base text-slate-500">
                            Tidak dapat dipilih
                        </span>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full text-base text-slate-600">
                Tidak ada kamar yang ditemukan.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $rooms->links() }}
    </div>
@endsection


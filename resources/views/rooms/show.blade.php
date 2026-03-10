@extends('layouts.app')

@section('title', 'Detail Kamar - Kos Gaul')
@section('page-title', 'Detail Kamar')
@section('page-subtitle', 'Informasi lengkap kamar dan harga')

@section('content')
    @php
        $pricesByType = $room->roomType?->prices->keyBy(fn ($p) => $p->tipe_sewa->value ?? $p->tipe_sewa);
    @endphp
    <div class="max-w-3xl text-base space-y-6">
        <div class="bg-white border border-slate-200 rounded-lg px-4 py-4">
            <h2 class="text-lg font-semibold text-slate-900 mb-3">Informasi Kamar</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-base">
                <div>
                    <div class="text-slate-600 mb-1">Nomor Kamar</div>
                    <div class="font-medium text-slate-900">{{ $room->nomor_kamar }}</div>
                </div>
                <div>
                    <div class="text-slate-600 mb-1">Tipe Kamar</div>
                    <div class="font-medium text-slate-900">{{ $room->roomType?->nama_tipe }}</div>
                </div>
                <div>
                    <div class="text-slate-600 mb-1">Maksimal Penghuni</div>
                    <div class="font-medium text-slate-900">{{ $room->maksimal_penghuni }} orang</div>
                </div>
                <div>
                    <div class="text-slate-600 mb-1">Status</div>
                    <div class="font-medium text-slate-900">{{ $room->status->value ?? $room->status }}</div>
                </div>
                <div class="md:col-span-2">
                    <div class="text-slate-600 mb-1">Deskripsi Tipe Kamar</div>
                    <div class="text-slate-800">{{ $room->roomType?->deskripsi ?: '-' }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg px-4 py-4">
            <h2 class="text-lg font-semibold text-slate-900 mb-3">Harga Sewa per Tipe</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-base">
                    <thead class="bg-emerald-50 text-emerald-900">
                    <tr>
                        <th class="px-3 py-2 text-left font-medium">Tipe Sewa</th>
                        <th class="px-3 py-2 text-left font-medium">Harga Dasar</th>
                        <th class="px-3 py-2 text-left font-medium">Tambahan per Penghuni</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $types = ['HARIAN' => 'Harian', 'MINGGUAN' => 'Mingguan', 'BULANAN' => 'Bulanan', 'TAHUNAN' => 'Tahunan'];
                    @endphp
                    @foreach($types as $key => $label)
                        @php $price = $pricesByType[$key] ?? null; @endphp
                        <tr class="border-t border-slate-100">
                            <td class="px-3 py-2 align-top">{{ $label }}</td>
                            <td class="px-3 py-2 align-top">
                                @if($price)
                                    Rp {{ number_format($price->harga_dasar, 0, ',', '.') }}
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 align-top">
                                @if($price)
                                    Rp {{ number_format($price->harga_tambahan_penghuni, 0, ',', '.') }}
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <a href="{{ route('rooms.index') }}" class="text-base text-emerald-700 hover:underline">
                Kembali ke daftar kamar
            </a>
            @if(auth()->user()?->role->value === 'ADMIN')
                <span class="text-slate-300 mx-1">|</span>
                <a href="{{ route('rooms.edit', $room) }}" class="text-base text-emerald-700 hover:underline">
                    Ubah
                </a>
            @endif
        </div>
    </div>
@endsection

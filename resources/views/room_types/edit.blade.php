@extends('layouts.app')

@section('title', 'Ubah Jenis Kamar - Kos Gaul')
@section('page-title', 'Ubah Jenis Kamar')
@section('page-subtitle', 'Perbarui tipe kamar dan lihat harga sewa')

@section('content')
    <form action="{{ route('room-types.update', $roomType) }}" method="POST" class="max-w-2xl text-base space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-base font-medium text-slate-700 mb-1">Nama Tipe</label>
            <input type="text" name="nama_tipe" value="{{ old('nama_tipe', $roomType->nama_tipe) }}"
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
            @error('nama_tipe')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="block text-base font-medium text-slate-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">{{ old('deskripsi', $roomType->deskripsi) }}</textarea>
        </div>

        <div>
            <h2 class="text-base font-semibold text-slate-700 mb-2">Harga Sewa per Tipe</h2>
            <p class="text-base text-slate-600 mb-3">Atur harga dasar dan tambahan per penghuni untuk Harian, Mingguan, Bulanan, Tahunan.</p>
            <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
                <table class="min-w-full text-base">
                    <thead class="bg-emerald-50 text-emerald-900">
                    <tr>
                        <th class="px-3 py-2 text-left font-medium">Tipe Sewa</th>
                        <th class="px-3 py-2 text-left font-medium">Harga Dasar (Rp)</th>
                        <th class="px-3 py-2 text-left font-medium">Tambahan per Penghuni (Rp)</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php
                        $pricesByType = $roomType->prices->keyBy(fn ($p) => is_object($p->tipe_sewa) ? $p->tipe_sewa->value : $p->tipe_sewa);
                        $labels = ['HARIAN' => 'Harian', 'MINGGUAN' => 'Mingguan', 'BULANAN' => 'Bulanan', 'TAHUNAN' => 'Tahunan'];
                    @endphp
                    @foreach($labels as $key => $label)
                        @php $price = $pricesByType[$key] ?? null; @endphp
                        <tr class="border-t border-slate-100">
                            <td class="px-3 py-2 align-middle font-medium">{{ $label }}</td>
                            <td class="px-3 py-2 align-top">
                                <input type="number" name="prices[{{ $key }}][harga_dasar]"
                                       value="{{ old("prices.{$key}.harga_dasar", $price?->harga_dasar ?? '') }}"
                                       min="0" step="1" placeholder="0"
                                       class="block w-full rounded border border-slate-300 px-2 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            </td>
                            <td class="px-3 py-2 align-top">
                                <input type="number" name="prices[{{ $key }}][harga_tambahan_penghuni]"
                                       value="{{ old("prices.{$key}.harga_tambahan_penghuni", $price?->harga_tambahan_penghuni ?? 0) }}"
                                       min="0" step="1" placeholder="0"
                                       class="block w-full rounded border border-slate-300 px-2 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-2 text-xs text-slate-500">Kosongkan harga dasar jika tipe sewa tidak tersedia.</p>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="rounded bg-emerald-600 px-4 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('room-types.index') }}" class="ml-2 text-base text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection


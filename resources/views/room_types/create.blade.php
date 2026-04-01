@extends('layouts.app')

@section('title', 'Tambah Jenis Kamar - Kos Gaul')
@section('page-title', 'Tambah Jenis Kamar')
@section('page-subtitle', 'Master data tipe kamar dan harga sewa')

@section('content')
    <form action="{{ route('room-types.store') }}" method="POST" class="max-w-2xl text-base space-y-4">
        @csrf

        <div>
            <label class="block text-base font-medium text-slate-700 mb-1">Nama Tipe</label>
            <input type="text" name="nama_tipe" value="{{ old('nama_tipe') }}"
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
            @error('nama_tipe')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="block text-base font-medium text-slate-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">{{ old('deskripsi') }}</textarea>
        </div>

        <div>
            <h2 class="text-base font-semibold text-slate-700 mb-2">Harga Sewa</h2>
            <p class="text-sm text-slate-600 mb-3">Atur harga dasar untuk setiap tipe sewa dan harga tambahan per penghuni.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Harian (Rp)</label>
                    <input type="number" name="harga_harian" value="{{ old('harga_harian') }}"
                           min="0" step="1" placeholder="0"
                           class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('harga_harian')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Mingguan (Rp)</label>
                    <input type="number" name="harga_mingguan" value="{{ old('harga_mingguan') }}"
                           min="0" step="1" placeholder="0"
                           class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('harga_mingguan')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Bulanan (Rp)</label>
                    <input type="number" name="harga_bulanan" value="{{ old('harga_bulanan') }}"
                           min="0" step="1" placeholder="0"
                           class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('harga_bulanan')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Tahunan (Rp)</label>
                    <input type="number" name="harga_tahunan" value="{{ old('harga_tahunan') }}"
                           min="0" step="1" placeholder="0"
                           class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                    @error('harga_tahunan')
                    <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga Tambahan per Penghuni (Rp)</label>
                <input type="number" name="harga_tambahan_penghuni" value="{{ old('harga_tambahan_penghuni', 0) }}"
                       min="0" step="1" placeholder="0"
                       class="block w-full md:w-1/2 rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                @error('harga_tambahan_penghuni')
                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                @enderror
                <p class="mt-1 text-xs text-slate-500">Biaya tambahan untuk setiap penghuni selain penghuni pertama.</p>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="rounded bg-emerald-600 px-4 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
                Simpan
            </button>
            <a href="{{ route('room-types.index') }}" class="ml-2 text-base text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection


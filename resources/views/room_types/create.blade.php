@extends('layouts.app')

@section('title', 'Tambah Jenis Kamar - Kos Gaul')
@section('page-title', 'Tambah Jenis Kamar')
@section('page-subtitle', 'Master data tipe kamar')

@section('content')
    <form action="{{ route('room-types.store') }}" method="POST" class="max-w-xl text-base space-y-4">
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

        <div class="pt-2">
            <button type="submit"
                    class="rounded bg-emerald-600 px-4 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
                Simpan
            </button>
            <a href="{{ route('room-types.index') }}" class="ml-2 text-base text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection


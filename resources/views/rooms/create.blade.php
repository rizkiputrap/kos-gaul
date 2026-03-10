@extends('layouts.app')

@section('title', 'Tambah Kamar - Kos Gaul')
@section('page-title', 'Tambah Kamar')
@section('page-subtitle', 'Input data kamar baru')

@section('content')
    <form action="{{ route('rooms.store') }}" method="POST" class="max-w-xl text-base space-y-5">
        @csrf

        <div>
            <label class="block text-base font-medium text-slate-800 mb-1">Nomor Kamar</label>
            <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}"
                   class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            @error('nomor_kamar')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="block text-base font-medium text-slate-800 mb-1">Jenis Kamar</label>
            <select name="id_room_types"
                    class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Pilih jenis kamar</option>
                @foreach($roomTypes as $type)
                    <option value="{{ $type->id }}" @selected(old('id_room_types') == $type->id)>{{ $type->nama_tipe }}</option>
                @endforeach
            </select>
            @error('id_room_types')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-base font-medium text-slate-800 mb-1">Maksimal Penghuni</label>
                <input type="number" min="1" name="maksimal_penghuni" value="{{ old('maksimal_penghuni', 1) }}"
                       class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @error('maksimal_penghuni')
                <div class="mt-1 text-base text-red-600">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="rounded-md bg-emerald-600 px-4 py-2 text-base font-semibold text-white hover:bg-emerald-700">
                Simpan
            </button>
            <a href="{{ route('rooms.index') }}" class="ml-3 text-base text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection


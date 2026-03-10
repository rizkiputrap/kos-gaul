@extends('layouts.app')

@section('title', 'Ubah Kamar - Kos Gaul')
@section('page-title', 'Ubah Kamar')
@section('page-subtitle', 'Perbarui informasi kamar')

@section('content')
    <form action="{{ route('rooms.update', $room) }}" method="POST" class="max-w-xl text-base space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-base font-medium text-slate-800 mb-1">Nomor Kamar</label>
            <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $room->nomor_kamar) }}"
                   class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            @error('nomor_kamar')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="block text-base font-medium text-slate-800 mb-1">Jenis Kamar</label>
            <select name="id_room_types"
                    class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @foreach($roomTypes as $type)
                    <option value="{{ $type->id }}" @selected(old('id_room_types', $room->id_room_types) == $type->id)>{{ $type->nama_tipe }}</option>
                @endforeach
            </select>
            @error('id_room_types')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-base font-medium text-slate-800 mb-1">Maksimal Penghuni</label>
                <input type="number" min="1" name="maksimal_penghuni" value="{{ old('maksimal_penghuni', $room->maksimal_penghuni) }}"
                       class="block w-full rounded-md border border-slate-300 px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                @error('maksimal_penghuni')
                <div class="mt-1 text-base text-red-600">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="rounded-md bg-emerald-600 px-4 py-2 text-base font-semibold text-white hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('rooms.index') }}" class="ml-3 text-base text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection


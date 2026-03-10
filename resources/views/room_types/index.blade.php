@extends('layouts.app')

@section('title', 'Jenis Kamar - Kos Gaul')
@section('page-title', 'Jenis Kamar')
@section('page-subtitle', 'Master data tipe kamar dan harga')

@section('content')
    <div class="mb-3 flex items-center justify-between text-base">
        <a href="{{ route('room-types.create') }}"
           class="inline-flex items-center rounded bg-emerald-600 px-3 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
            Tambah Jenis Kamar
        </a>
    </div>

    <div class="bg-white border border-slate-200">
        <table class="min-w-full text-base">
            <thead class="bg-emerald-50 text-emerald-900">
            <tr>
                <th class="px-3 py-2 text-left font-medium">Nama Tipe</th>
                <th class="px-3 py-2 text-left font-medium">Deskripsi</th>
                <th class="px-3 py-2 text-left font-medium">Status</th>
                <th class="px-3 py-2 text-left font-medium w-32">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($roomTypes as $type)
                <tr class="border-t border-slate-100">
                    <td class="px-3 py-2 align-top">{{ $type->nama_tipe }}</td>
                    <td class="px-3 py-2 align-top text-slate-700">{{ $type->deskripsi }}</td>
                    <td class="px-3 py-2 align-top">
                        @if($type->aktif)
                            <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-xs font-medium">
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-600 px-2.5 py-0.5 text-xs font-medium">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-3 py-2 align-top">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('room-types.edit', $type) }}" class="text-emerald-700 hover:underline">Ubah</a>
                            <span class="text-slate-300">|</span>
                            <form action="{{ route('room-types.toggle-status', $type) }}" method="POST" class="inline">
                                @csrf
                                @if($type->aktif)
                                    <button type="submit" class="text-amber-700 hover:underline"
                                            onclick="return confirm('Yakin ingin menonaktifkan tipe kamar ini?')">
                                        Nonaktifkan
                                    </button>
                                @else
                                    <button type="submit" class="text-emerald-700 hover:underline">
                                        Aktifkan
                                    </button>
                                @endif
                            </form>
                        </div>
                        @if($type->aktif && $type->room_count > 0)
                            <div class="text-xs text-slate-500 mt-1">
                                Digunakan oleh {{ $type->room_count }} kamar
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-3 py-4 text-center text-slate-500">
                        Belum ada jenis kamar.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $roomTypes->links() }}
    </div>
@endsection


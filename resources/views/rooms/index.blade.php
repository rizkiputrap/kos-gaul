@extends('layouts.app')

@section('title', 'Data Kamar - Kos Gaul')
@section('page-title', 'Data Kamar')
@section('page-subtitle', 'Master data kamar kos')

@section('content')
    <div class="mb-3 flex items-center justify-between text-base">
        <a href="{{ route('rooms.create') }}"
           class="inline-flex items-center rounded bg-emerald-600 px-3 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
            Tambah Kamar
        </a>
    </div>

    <div class="bg-white border border-slate-200">
        <table class="min-w-full text-base">
            <thead class="bg-emerald-50 text-emerald-900">
            <tr>
                <th class="px-3 py-2 text-left font-medium">Nomor Kamar</th>
                <th class="px-3 py-2 text-left font-medium">Jenis</th>
                <th class="px-3 py-2 text-left font-medium">Maks. Penghuni</th>
                <th class="px-3 py-2 text-left font-medium">Status</th>
                <th class="px-3 py-2 text-left font-medium">Aktif</th>
                <th class="px-3 py-2 text-left font-medium w-40">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($rooms as $room)
                <tr class="border-t border-slate-100">
                    <td class="px-3 py-2 align-top">{{ $room->nomor_kamar }}</td>
                    <td class="px-3 py-2 align-top">{{ $room->roomType?->nama_tipe }}</td>
                    <td class="px-3 py-2 align-top">{{ $room->maksimal_penghuni }}</td>
                    <td class="px-3 py-2 align-top">
                        <span class="inline-flex rounded border border-slate-200 px-2 py-0.5 text-[11px]">
                            {{ $room->status->value ?? $room->status }}
                        </span>
                    </td>
                    <td class="px-3 py-2 align-top">
                        @if($room->aktif)
                            <span class="text-emerald-600">Ya</span>
                        @else
                            <span class="text-red-600">Tidak</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 align-top flex flex-row">
                        <a href="{{ route('rooms.show', $room) }}" class="text-emerald-700 hover:underline">Lihat</a>
                        <span class="text-slate-300">&emsp;|&emsp;</span>
                        <a href="{{ route('rooms.edit', $room) }}" class="text-emerald-700 hover:underline">Ubah</a>
                        @if(auth()->user()?->role->value === 'ADMIN')
                            <span class="text-slate-300">&emsp;|&emsp;</span>
                            <form action="{{ route('rooms.toggle-status', $room) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-emerald-700 hover:underline">
                                    {{ $room->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-4 text-center text-slate-500">
                        Belum ada data kamar.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $rooms->links() }}
    </div>
@endsection


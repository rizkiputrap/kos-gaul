@extends('layouts.app')

@section('title', 'Pengguna - Kos Gaul')
@section('page-title', 'Daftar Pengguna')
@section('page-subtitle', 'Kelola pengguna sistem')

@section('content')
    <div class="flex justify-end mb-4">
        <a href="{{ route('users.create') }}"
           class="rounded-md bg-emerald-600 px-4 py-2 text-base font-medium text-white hover:bg-emerald-700">
            Tambah Pengguna
        </a>
    </div>
    <div class="bg-white border border-slate-200 rounded-lg overflow-hidden">
        <table class="min-w-full text-base">
            <thead class="bg-emerald-50 text-emerald-900">
            <tr>
                <th class="px-3 py-2 text-left font-medium">Username</th>
                <th class="px-3 py-2 text-left font-medium">Nama</th>
                <th class="px-3 py-2 text-left font-medium">Peran</th>
                <th class="px-3 py-2 text-left font-medium">Status</th>
                <th class="px-3 py-2 text-left font-medium">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                <tr class="border-t border-slate-100 hover:bg-slate-50">
                    <td class="px-3 py-2 align-top">{{ $user->username }}</td>
                    <td class="px-3 py-2 align-top">{{ $user->nama }}</td>
                    <td class="px-3 py-2 align-top">{{ $user->role->value ?? $user->role }}</td>
                    <td class="px-3 py-2 align-top">
                        @if($user->aktif)
                            <span class="text-emerald-600">Aktif</span>
                        @else
                            <span class="text-red-600">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 align-top">
                        <a href="{{ route('users.edit', $user) }}" class="text-emerald-700 hover:underline">Ubah</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-4 text-center text-slate-500">Belum ada pengguna.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Ubah Pengguna - Kos Gaul')
@section('page-title', 'Ubah Pengguna')
@section('page-subtitle', 'Perbarui data pengguna')

@section('content')
    <form action="{{ route('users.update', $user) }}" method="POST" class="max-w-xl text-base space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="username" class="block text-base font-medium text-slate-700 mb-1">Username</label>
            <input type="text" id="username" value="{{ $user->username }}" disabled
                   class="block w-full rounded border border-slate-200 bg-slate-100 px-3 py-1.5 text-base text-slate-600">
            <p class="mt-1 text-xs text-slate-500">Username tidak dapat diubah.</p>
        </div>

        <div>
            <label for="password" class="block text-base font-medium text-slate-700 mb-1">Kata Sandi Baru (kosongkan jika tidak diubah)</label>
            <input type="password" id="password" name="password"
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
            @error('password')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-base font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="nama" class="block text-base font-medium text-slate-700 mb-1">Nama</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
            @error('nama')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="role" class="block text-base font-medium text-slate-700 mb-1">Peran</label>
            <select id="role" name="role" required
                    class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                @foreach($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', $user->role->value ?? $user->role) === $role->value)>{{ $role->value }}</option>
                @endforeach
            </select>
            @error('role')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label class="flex items-center gap-2">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" value="1" {{ old('aktif', $user->aktif) ? 'checked' : '' }}
                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span class="text-base font-medium text-slate-700">Aktif</span>
            </label>
            <p class="mt-1 text-xs text-slate-500">Nonaktifkan pengguna untuk mencegah login tanpa menghapus data.</p>
            @error('aktif')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="rounded bg-emerald-600 px-4 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('users.index') }}" class="ml-2 text-base text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

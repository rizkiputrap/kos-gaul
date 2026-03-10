@extends('layouts.app')

@section('title', 'Tambah Pengguna - Kos Gaul')
@section('page-title', 'Tambah Pengguna')
@section('page-subtitle', 'Buat pengguna baru')

@section('content')
    <form action="{{ route('users.store') }}" method="POST" class="max-w-xl text-base space-y-4">
        @csrf

        <div>
            <label for="username" class="block text-base font-medium text-slate-700 mb-1">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
            @error('username')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-base font-medium text-slate-700 mb-1">Kata Sandi</label>
            <input type="password" id="password" name="password" required
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
            @error('password')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-base font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required
                   class="block w-full rounded border border-slate-300 px-3 py-1.5 text-base focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
        </div>

        <div>
            <label for="nama" class="block text-base font-medium text-slate-700 mb-1">Nama</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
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
                    <option value="{{ $role->value }}" @selected(old('role') === $role->value)>{{ $role->value }}</option>
                @endforeach
            </select>
            @error('role')
            <div class="mt-1 text-base text-red-600">{{ $message }}</div>
            @enderror
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="rounded bg-emerald-600 px-4 py-1.5 text-base font-medium text-white hover:bg-emerald-700">
                Simpan
            </button>
            <a href="{{ route('users.index') }}" class="ml-2 text-base text-slate-600 hover:underline">Batal</a>
        </div>
    </form>
@endsection

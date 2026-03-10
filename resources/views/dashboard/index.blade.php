@extends('layouts.app')

@section('title', 'Dashboard - Kos Gaul')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan singkat aktivitas sistem')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-base">
        <div class="bg-white border border-slate-200 px-4 py-3">
            <div class="text-base text-slate-500 mb-1">Pengguna Aktif</div>
            <div class="text-xl font-semibold">{{ $user->nama }}</div>
            <div class="text-base text-slate-500 mt-1">Peran: {{ $user->role->value ?? $user->role }}</div>
        </div>
        <div class="bg-white border border-slate-200 px-4 py-3">
            <div class="text-base text-slate-500 mb-1">Catatan</div>
            <p class="text-base text-slate-600">
                Gunakan menu di samping untuk mengelola pelanggan, booking kamar, dan transaksi pembayaran.
            </p>
        </div>
        <div class="bg-white border border-slate-200 px-4 py-3">
            <div class="text-base text-slate-500 mb-1">Informasi</div>
            <p class="text-base text-slate-600">
                Sistem ini hanya menerima pembayaran tunai penuh. Tidak ada uang muka (DP).
            </p>
        </div>
    </div>
@endsection


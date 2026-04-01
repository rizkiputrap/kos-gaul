<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Kos Gaul')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 text-base">
<div class="flex min-h-screen">
    @php
        $user = auth()->user();
        $role = $user?->role->value ?? $user?->role;
    @endphp
    <aside class="w-64 bg-emerald-900 text-white py-6">
        <div class="mb-2 border-b-2 px-5 pb-5 border-emerald-500">
            <div class="text-xl font-semibold text-white">Kos Gaul</div>
            <div class="text-base text-emerald-100 mt-1">Sistem Manajemen Kos</div>
        </div>
        <nav class="space-y-1 text-base px-5">
            <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                Dashboard
            </a>

            @if($role === 'KASIR')
                <div class="mt-2 text-base font-semibold text-emerald-200 uppercase tracking-wide">Operasional Kasir</div>
                <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Booking
                </a>
                <a href="{{ route('transactions.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Transaksi
                </a>
            @elseif($role === 'ADMIN')
                <div class="mt-2 text-base font-semibold text-emerald-200 uppercase tracking-wide">Master Data</div>
                <a href="{{ route('room-types.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Jenis Kamar
                </a>
                <a href="{{ route('rooms.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Data Kamar
                </a>
                <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Pengguna
                </a>
            @elseif($role === 'OWNER')
                <div class="mt-2 text-base font-semibold text-emerald-200 uppercase tracking-wide">Monitoring</div>
                <a href="{{ route('rooms.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Data Kamar
                </a>
                <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Booking
                </a>
                <a href="{{ route('transactions.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Transaksi
                </a>
                <a href="{{ route('reports.transactions') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Laporan Transaksi
                </a>
                <a href="{{ route('activity-logs.index') }}" class="block px-3 py-2 rounded-md hover:bg-emerald-800">
                    Log Aktivitas
                </a>
            @endif
        </nav>
    </aside>

    <div class="flex-1 flex flex-col">
        <header class="h-25 bg-white border-b border-slate-200 px-6 flex items-center justify-between shadow-sm">
            <div>
                <h1 class="text-lg font-semibold text-slate-900">@yield('page-title', 'Dashboard')</h1>
                <p class="text-base text-slate-500">@yield('page-subtitle')</p>
            </div>
            <div class="flex items-center gap-4 text-base">
                @auth
                    <div class="text-right">
                        <div class="font-medium text-slate-900">{{ auth()->user()->nama }}</div>
                        <div class="text-slate-500 text-base">{{ auth()->user()->role->value ?? auth()->user()->role }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-md border border-slate-300 px-4 py-2 text-base font-medium bg-white hover:bg-emerald-50 hover:border-emerald-200"
                        >
                            Keluar
                        </button>
                    </form>
                @endauth
            </div>
        </header>

        <main class="flex-1 px-6 py-6">
            @if (session('success'))
                <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-base text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-base text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>


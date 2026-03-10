<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - Kos Gaul</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-base text-slate-900">
<div class="w-full max-w-md bg-white border border-slate-200 px-8 py-7 shadow-md rounded-lg">
    <h1 class="text-2xl font-semibold text-slate-900 mb-2">Kos Gaul</h1>
    <p class="text-base text-slate-600 mb-6">Silakan masuk untuk mengakses sistem manajemen kos.</p>

    @if ($errors->any())
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-base text-red-700">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
        @csrf
        <div>
            <label for="username" class="block text-base font-medium text-slate-800">Username</label>
            <input
                id="username"
                name="username"
                type="text"
                value="{{ old('username') }}"
                required
                class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-base text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
            >
        </div>
        <div>
            <label for="password" class="block text-base font-medium text-slate-800">Kata Sandi</label>
            <div class="relative">
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 pr-10 text-base text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
                <button type="button" id="toggle-password" class="absolute right-2 top-[calc(0.25rem+1rem)] text-slate-500 hover:text-slate-700 focus:outline-none" aria-label="Tampilkan atau sembunyikan kata sandi" tabindex="-1">
                    <svg id="eye-icon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="eye-slash-icon" class="h-5 w-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.826M9.363 5.637A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.024 10.024 0 01-1.844 2.858M12 9a2 2 0 00-2 2c0 .592.238 1.128.623 1.516"/>
                    </svg>
                </button>
            </div>
        </div>
        <button
            type="submit"
            class="w-full rounded-md bg-emerald-600 px-4 py-2.5 text-base font-semibold text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500"
        >
            Masuk
        </button>
    </form>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        const eyeSlashIcon = document.getElementById('eye-slash-icon');
        toggleBtn.addEventListener('click', function() {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.classList.toggle('hidden', isPassword);
            eyeSlashIcon.classList.toggle('hidden', !isPassword);
        });
    });
</script>
</body>
</html>


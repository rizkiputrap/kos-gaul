@extends('layouts.app')

@section('title', 'Log Aktivitas - Kos Gaul')
@section('page-title', 'Log Aktivitas')
@section('page-subtitle', 'Catatan aktivitas pengguna sistem')

@section('content')
    <div class="bg-white border border-slate-200">
        <table class="min-w-full text-base">
            <thead class="bg-emerald-50 text-emerald-900">
            <tr>
                <th class="px-3 py-2 text-left font-medium">Waktu</th>
                <th class="px-3 py-2 text-left font-medium">Pengguna</th>
                <th class="px-3 py-2 text-left font-medium">Aktivitas</th>
            </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                <tr class="border-t border-slate-100">
                    <td class="px-3 py-2 align-top">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="px-3 py-2 align-top">
                        {{ $log->user?->nama }}
                        <span class="text-slate-400 text-[11px]">
                            ({{ $log->user?->role->value ?? $log->user?->role }})
                        </span>
                    </td>
                    <td class="px-3 py-2 align-top">{{ $log->activity }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-3 py-4 text-center text-slate-500">
                        Belum ada log aktivitas.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $logs->links() }}
    </div>
@endsection


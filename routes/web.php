<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.attempt');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dashboard per role (digunakan redirect setelah login)
    Route::get('/dashboard/kasir', [DashboardController::class, 'index'])
        ->middleware('role:KASIR,ADMIN')
        ->name('kasir.dashboard');

    Route::get('/dashboard/admin', [DashboardController::class, 'index'])
        ->middleware('role:ADMIN')
        ->name('admin.dashboard');

    Route::get('/dashboard/owner', [DashboardController::class, 'index'])
        ->middleware('role:OWNER')
        ->name('owner.dashboard');

    // Master data: jenis kamar & kamar
    Route::resource('room-types', RoomTypeController::class)
        ->only(['index', 'create', 'store', 'edit', 'update'])
        ->middleware('role:ADMIN');

    Route::post('room-types/{roomType}/toggle-status', [RoomTypeController::class, 'toggleStatus'])
        ->middleware('role:ADMIN')
        ->name('room-types.toggle-status');

    Route::resource('rooms', RoomController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
        ->middleware('role:ADMIN,OWNER');

    Route::post('rooms/{room}/toggle-status', [RoomController::class, 'toggleStatus'])
        ->middleware('role:ADMIN')
        ->name('rooms.toggle-status');

    // Booking dan transaksi (operasional - KASIR,OWNER; Admin tidak punya akses create/store)
    Route::resource('bookings', BookingController::class)
        ->only(['index', 'create', 'store'])
        ->middleware('role:KASIR,OWNER');

    Route::get('bookings/room/{room}', [BookingController::class, 'createForRoom'])
        ->middleware('role:KASIR,OWNER')
        ->name('bookings.create-for-room');

    Route::resource('transactions', TransactionController::class)
        ->only(['index', 'show'])
        ->middleware('role:KASIR,OWNER');

    Route::get('transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])
        ->middleware('role:KASIR,ADMIN,OWNER')
        ->name('transactions.receipt');

    Route::get('transactions/{transaction}/receipt-pdf', [TransactionController::class, 'receiptPdf'])
        ->middleware('role:KASIR,ADMIN,OWNER')
        ->name('transactions.receipt-pdf');

    // Laporan transaksi (Owner only - Admin tidak punya akses)
    Route::get('reports/transactions', [ReportController::class, 'transactions'])
        ->middleware('role:OWNER')
        ->name('reports.transactions');

    Route::get('reports/transactions/pdf', [ReportController::class, 'transactionsPdf'])
        ->middleware('role:OWNER')
        ->name('reports.transactions.pdf');

    // Log aktivitas (Owner only)
    Route::get('activity-logs', [ActivityLogController::class, 'index'])
        ->middleware('role:OWNER')
        ->name('activity-logs.index');

    // Pengguna (Admin only)
    Route::resource('users', \App\Http\Controllers\UserController::class)
        ->only(['index', 'create', 'store', 'edit', 'update'])
        ->middleware('role:ADMIN');
});

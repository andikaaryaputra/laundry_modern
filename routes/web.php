<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --------------------
// Auth
// --------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --------------------
// Role: Admin
// --------------------
Route::middleware(['role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Resource routes (CRUD)
        Route::resource('user', UserController::class);
        Route::resource('outlet', OutletController::class);
        Route::resource('paket', PaketController::class);
        Route::resource('member', MemberController::class);
        Route::resource('transaksi', TransaksiController::class);
        Route::get('/transaksi/{transaksi}/receipt', [TransaksiController::class, 'receipt'])->name('transaksi.receipt');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
        
        // Log Aktivitas
        Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs');
        Route::get('/logs/export', [ActivityLogController::class, 'export'])->name('logs.export');
    });

// --------------------
// Role: Kasir
// --------------------
Route::middleware(['role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        // Dashboard
        Route::get('/', function () {
            return view('kasir.dashboard');
        })->name('dashboard');

        // Resource routes (CRUD)
        Route::resource('member', MemberController::class);
        Route::resource('transaksi', TransaksiController::class);
        Route::get('/transaksi/{transaksi}/receipt', [TransaksiController::class, 'receipt'])->name('transaksi.receipt');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    });

// --------------------
// Role: Owner
// --------------------
Route::middleware(['role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        // Dashboard
        Route::get('/', function () {
            return view('owner.dashboard');
        })->name('dashboard');

        // Transaksi
        Route::resource('transaksi', TransaksiController::class);
        Route::get('/transaksi/{transaksi}/receipt', [TransaksiController::class, 'receipt'])->name('transaksi.receipt');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    });

// --------------------
// Global routes (for backward compatibility)
// --------------------
Route::resource('member', MemberController::class);
Route::resource('outlet', OutletController::class);
Route::resource('paket', PaketController::class);
Route::resource('user', UserController::class);
Route::resource('transaksi', TransaksiController::class);

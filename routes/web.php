<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Controllers\Admin\AparatDesaController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\AsetController;
use App\Http\Controllers\Admin\LahanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\UserController;

// Redirect root to login
Route::get('/', fn() => redirect()->route('login'));

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// Admin Routes (protected by auth + admin middleware)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Penduduk
    Route::prefix('penduduk')->name('admin.penduduk.')->group(function () {
        Route::get('/', [PendudukController::class, 'index'])->name('index');
        Route::get('/create', [PendudukController::class, 'create'])->name('create');
        Route::post('/', [PendudukController::class, 'store'])->name('store');
        Route::get('/export/pdf', [PendudukController::class, 'exportPdf'])->name('export.pdf');
        Route::post('/import', [PendudukController::class, 'import'])->name('import');
        Route::get('/{id}', [PendudukController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PendudukController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PendudukController::class, 'update'])->name('update');
        Route::delete('/{id}', [PendudukController::class, 'destroy'])->name('destroy');
    });

    // Aparat Desa
    Route::resource('aparat', AparatDesaController::class)->names('admin.aparat');

    // Keuangan
    Route::resource('keuangan', KeuanganController::class)->names('admin.keuangan');
    Route::get('/keuangan-laporan/bulanan', [KeuanganController::class, 'laporanBulanan'])->name('admin.keuangan.laporan.bulanan');

    // Aset
    Route::resource('aset', AsetController::class)->names('admin.aset');

    // Lahan
    Route::resource('lahan', LahanController::class)->names('admin.lahan');

    // Laporan
    Route::prefix('laporan')->name('admin.laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::post('/generate', [LaporanController::class, 'generate'])->name('generate');
        Route::get('/download/{id}', [LaporanController::class, 'download'])->name('download');
    });

    // Pengaduan
    Route::resource('pengaduan', PengaduanController::class)->names('admin.pengaduan');
    Route::post('/pengaduan/{id}/tanggapan', [PengaduanController::class, 'tanggapan'])->name('admin.pengaduan.tanggapan');

    // Pengaturan
    Route::prefix('pengaturan')->name('admin.pengaturan.')->group(function () {
        Route::get('/profile', [PengaturanController::class, 'profile'])->name('profile');
        Route::put('/profile', [PengaturanController::class, 'updateProfile'])->name('profile.update');
        Route::get('/website', [PengaturanController::class, 'website'])->name('website');
        Route::put('/website', [PengaturanController::class, 'updateWebsite'])->name('website.update');
    });

    // User Management
    Route::resource('users', UserController::class)->names('admin.users');
    Route::put('/users/{id}/status', [UserController::class, 'updateStatus'])->name('admin.users.status');
});

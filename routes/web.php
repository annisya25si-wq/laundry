<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;

// Halaman Utama (Guest)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Route Autentikasi (Hanya untuk tamu yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Route Khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::patch('/pesanan/{id}/berat', [AdminPesananController::class, 'updateBerat'])->name('pesanan.updateBerat');
    Route::delete('/pesanan/{id}', [AdminPesananController::class, 'destroy'])->name('pesanan.destroy');

    Route::get('/layanan', [AdminLayananController::class, 'index'])->name('layanan.index');
    Route::post('/layanan', [AdminLayananController::class, 'store'])->name('layanan.store');
    Route::put('/layanan/{id}', [AdminLayananController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{id}', [AdminLayananController::class, 'destroy'])->name('layanan.destroy');

    Route::get('/voucher', [AdminVoucherController::class, 'index'])->name('voucher.index');
    Route::post('/voucher', [AdminVoucherController::class, 'store'])->name('voucher.store');
    Route::put('/voucher/{id}', [AdminVoucherController::class, 'update'])->name('voucher.update');
    Route::delete('/voucher/{id}', [AdminVoucherController::class, 'destroy'])->name('voucher.destroy');

    Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::patch('/pembayaran/{id}/status', [AdminPembayaranController::class, 'updateStatus'])->name('pembayaran.updateStatus');

    Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('pelanggan.index');
    Route::put('/pelanggan/{id}', [AdminPelangganController::class, 'update'])->name('pelanggan.update');
    Route::patch('/pelanggan/{id}/status', [AdminPelangganController::class, 'toggleStatus'])->name('pelanggan.toggleStatus');
    Route::delete('/pelanggan/{id}', [AdminPelangganController::class, 'destroy'])->name('pelanggan.destroy');

    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');

    Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');

    Route::put('/profil', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
});

// Route Khusus Pelanggan
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pesanan/create', [PelangganDashboardController::class, 'createPesanan'])->name('pesanan.create');
    Route::post('/pesanan', [PelangganDashboardController::class, 'storePesanan'])->name('pesanan.store');
    Route::get('/status-laundry', [PelangganDashboardController::class, 'statusLaundry'])->name('status');
    Route::get('/pembayaran', [PelangganDashboardController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran/{id}', [PelangganDashboardController::class, 'prosesPembayaran'])->name('pembayaran.proses');
    Route::get('/voucher', [PelangganDashboardController::class, 'voucher'])->name('voucher');
    Route::post('/voucher/klaim', [PelangganDashboardController::class, 'klaimVoucher'])->name('voucher.klaim');
    Route::get('/riwayat', [PelangganDashboardController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil', [PelangganDashboardController::class, 'profil'])->name('profil');
    Route::put('/profil', [PelangganDashboardController::class, 'updateProfil'])->name('profil.update');
    Route::put('/profil/password', [PelangganDashboardController::class, 'updatePassword'])->name('profil.password');
});
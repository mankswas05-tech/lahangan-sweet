
<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CampingController;
use App\Http\Controllers\Admin\KontenBerandaController;
use App\Http\Controllers\Admin\OverviewController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;
use App\Http\Controllers\CekPesananController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\ReservasiPembayaranController;
use Illuminate\Support\Facades\Route;

// ==============================
// HALAMAN BERANDA
// ==============================

Route::get('/', [KontenBerandaController::class, 'show'])->name('home');

// ROUTE LIHAT WEBSITE
Route::get('/homepage/lihat-website', [KontenBerandaController::class, 'show'])
    ->name('homepage.lihat-website');

Route::get('/reservasi', [ReservasiController::class, 'create'])
    ->name('camping.plan');
Route::post('/reservasi', [ReservasiController::class, 'store'])
    ->name('camping.store');
Route::get('/reservasi/{reservasi}/berhasil', [ReservasiController::class, 'success'])
    ->name('camping.success');
Route::get('/reservasi/{reservasi}/tiket', [ReservasiController::class, 'ticket'])
    ->name('camping.ticket');
Route::get('/reservasi/{reservasi}/bukti-transfer', [ReservasiPembayaranController::class, 'create'])
    ->name('reservasi.payment.create');
Route::post('/reservasi/{reservasi}/bukti-transfer', [ReservasiPembayaranController::class, 'store'])
    ->name('reservasi.payment.store');

Route::get('/cek-pesanan', [CekPesananController::class, 'check'])
    ->name('orders.check');
Route::post('/cek-pesanan', [CekPesananController::class, 'search'])
    ->name('orders.search');

// ==============================
// ROUTE ADMIN
// ==============================

Route::prefix('admin')->name('admin.')->group(function () {

    // Login admin
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Halaman khusus admin
    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [OverviewController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/reservasi', [OverviewController::class, 'reservasi'])
            ->name('reservasi.index');
        Route::get('/reservasi/{reservasi}/bukti', [AdminReservasiController::class, 'proof'])
            ->name('reservasi.proof');
        Route::post('/reservasi/{reservasi}/batalkan', [AdminReservasiController::class, 'cancel'])
            ->name('reservasi.cancel');
        Route::get('/camping', [CampingController::class, 'index'])
            ->name('camping.index');
        Route::get('/camping/create', [CampingController::class, 'create'])
            ->name('camping.create');
        Route::post('/camping', [CampingController::class, 'store'])
            ->name('camping.store');
        Route::get('/camping/{camping}/edit', [CampingController::class, 'edit'])
            ->name('camping.edit');
        Route::put('/camping/{camping}', [CampingController::class, 'update'])
            ->name('camping.update');
        Route::delete('/camping/{camping}', [CampingController::class, 'destroy'])
            ->name('camping.destroy');
        Route::get('/pengunjung', [OverviewController::class, 'pengunjung'])
            ->name('pengunjung.index');
        Route::get('/laporan', [OverviewController::class, 'laporan'])
            ->name('laporan.index');
        Route::get('/laporan/pdf', [OverviewController::class, 'downloadLaporan'])
            ->name('laporan.pdf');

        Route::get('/beranda', [KontenBerandaController::class, 'adminPreview'])
            ->name('beranda.preview');
        Route::put('/beranda/konten/{content}', [KontenBerandaController::class, 'update'])
            ->name('beranda.update');

        Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])
            ->name('pembayaran.index');
        Route::post('/pembayaran/{pembayaran}/verifikasi', [AdminPembayaranController::class, 'update'])
            ->name('pembayaran.update');

        // Logout admin
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});

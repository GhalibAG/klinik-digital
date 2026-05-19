<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dokter\DokterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Pasien\PasienController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/jadwal-dokter', [PageController::class, 'jadwal'])->name('jadwal');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- ROUTE KHUSUS PASIEN ---
Route::middleware(['auth', 'role:pasien'])->group(function () {
    Route::get('/pasien/dashboard', [PasienController::class, 'index'])->name('pasien.dashboard');
    Route::post('/pasien/antrean', [PasienController::class, 'ambilAntrean'])->name('pasien.antrean.store');
    Route::get('/pasien/antrean/{id}/pdf', [PasienController::class, 'cetakStruk'])->name('pasien.antrean.pdf');
});

// --- ROUTE KHUSUS DOKTER ---
Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/dashboard', function () {
        return 'Ini halaman Dashboard Dokter'; // Ini sementara, nanti kita buatkan tampilannya
    });
});

// --- ROUTE KHUSUS ADMIN ---
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return 'Ini halaman Dashboard Admin'; // Ini sementara juga

    });
});

// --- ROUTE KHUSUS DOKTER ---
Route::middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dokter/dashboard', [\App\Http\Controllers\Dokter\DokterController::class, 'index'])->name('dokter.dashboard');
    Route::post('/dokter/antrean/{id}/panggil', [\App\Http\Controllers\Dokter\DokterController::class, 'panggil'])->name('dokter.antrean.panggil');
    Route::post('/dokter/antrean/{id}/selesai', [\App\Http\Controllers\Dokter\DokterController::class, 'selesai'])->name('dokter.antrean.selesai');

    // Jadwal Praktik Dokter
    Route::get('/dokter/jadwal', [\App\Http\Controllers\Dokter\JadwalController::class, 'index'])->name('dokter.jadwal.index');
    Route::post('/dokter/jadwal', [\App\Http\Controllers\Dokter\JadwalController::class, 'store'])->name('dokter.jadwal.store');
    Route::delete('/dokter/jadwal/{id}', [\App\Http\Controllers\Dokter\JadwalController::class, 'destroy'])->name('dokter.jadwal.destroy');

    // Riwayat Medis
    Route::put('/dokter/riwayat-medis/{id}', [\App\Http\Controllers\Dokter\DokterController::class, 'updateRiwayat'])->name('dokter.riwayat.update');
});

// --- ROUTE KHUSUS ADMIN ---
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Kelola Dokter
    Route::get('/admin/dokter', [\App\Http\Controllers\Admin\DokterController::class, 'index'])->name('admin.dokter.index');
    Route::post('/admin/dokter', [\App\Http\Controllers\Admin\DokterController::class, 'store'])->name('admin.dokter.store');
    Route::put('/admin/dokter/{id}', [\App\Http\Controllers\Admin\DokterController::class, 'update'])->name('admin.dokter.update');
    Route::delete('/admin/dokter/{id}', [\App\Http\Controllers\Admin\DokterController::class, 'destroy'])->name('admin.dokter.destroy');
    
    // Jadwal Praktik Admin
    Route::get('/admin/jadwal', [\App\Http\Controllers\Admin\JadwalController::class, 'index'])->name('admin.jadwal.index');
    Route::post('/admin/jadwal', [\App\Http\Controllers\Admin\JadwalController::class, 'store'])->name('admin.jadwal.store');
    Route::delete('/admin/jadwal/{id}', [\App\Http\Controllers\Admin\JadwalController::class, 'destroy'])->name('admin.jadwal.destroy');

    // Data Antrean
    Route::get('/admin/antrean', [\App\Http\Controllers\Admin\AntreanController::class, 'index'])->name('admin.antrean.index');
    Route::get('/admin/antrean/cetak', [\App\Http\Controllers\Admin\AntreanController::class, 'cetakLaporan'])->name('admin.antrean.cetak');
    Route::put('/admin/antrean/{id}/status', [\App\Http\Controllers\Admin\AntreanController::class, 'updateStatus'])->name('admin.antrean.status');
    Route::delete('/admin/antrean/{id}', [\App\Http\Controllers\Admin\AntreanController::class, 'destroy'])->name('admin.antrean.destroy');

    // Riwayat Medis
    Route::get('/admin/riwayat-medis', [\App\Http\Controllers\Admin\RiwayatMedisController::class, 'index'])->name('admin.riwayat.index');
    Route::delete('/admin/riwayat-medis/{id}', [\App\Http\Controllers\Admin\RiwayatMedisController::class, 'destroy'])->name('admin.riwayat.destroy');
});

// Route bersama untuk cetak PDF Riwayat Medis (Diamankan di Controller)
Route::middleware(['auth'])->group(function () {
    Route::get('/riwayat-medis/{id}/pdf', [\App\Http\Controllers\RiwayatMedisController::class, 'cetakPdf'])->name('riwayat.pdf');
});

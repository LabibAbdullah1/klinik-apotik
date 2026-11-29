<?php

use App\Http\Controllers\AntreanDisplayController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\JadwalPraktikController;
use App\Http\Controllers\LaporanAnalitikController;
use App\Http\Controllers\ObatBatchController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\PoliPemeriksaanController;
use App\Http\Controllers\ResepApotekController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return LoginController::redirectForUser(auth()->user());
    }

    return redirect()->route('login');
});

// Public TV Queue Display
Route::get('/antrean/display', [AntreanDisplayController::class, 'index'])->name('antrean.display');
Route::get('/antrean/display/api', [AntreanDisplayController::class, 'pollApi'])->name('antrean.display.api');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:login')->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return LoginController::redirectForUser(auth()->user());
    })->name('dashboard');

    // Admin Master Data & Configuration
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Kelola Akun Pengguna
        Route::resource('user', UserController::class)->except(['show', 'destroy']);
        Route::post('user/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('user.toggle-status');

        Route::resource('poli', PoliController::class)->except(['show', 'destroy']);
        Route::resource('dokter', DokterController::class)->except(['show', 'destroy']);
        Route::resource('jadwal', JadwalPraktikController::class)->except(['show', 'destroy']);
    });

    // Loket & Registration Module (Accessible by Admin and Loket)
    Route::middleware('role:admin,loket')->group(function () {
        Route::get('/loket/dashboard', [DashboardController::class, 'loket'])->name('loket.dashboard');
        Route::resource('pasien', PasienController::class)->except(['destroy']);

        Route::get('/pendaftaran/search-pasien-api', [PendaftaranController::class, 'searchPasienApi'])->name('pendaftaran.search-pasien-api');
        Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('/pendaftaran/create', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('/pendaftaran/{pendaftaran}/tiket', [PendaftaranController::class, 'tiket'])->name('pendaftaran.tiket');
        Route::post('/pendaftaran/{pendaftaran}/batal', [PendaftaranController::class, 'batal'])->name('pendaftaran.batal');
        Route::post('/pendaftaran/{pendaftaran}/panggil', [PendaftaranController::class, 'panggil'])->name('pendaftaran.panggil');
        Route::post('/pendaftaran/{pendaftaran}/selesai', [PendaftaranController::class, 'selesai'])->name('pendaftaran.selesai');
    });

    // Poli & Dokter Module
    Route::middleware('role:admin,dokter')->group(function () {
        Route::get('/dokter/dashboard', [DashboardController::class, 'dokter'])->name('dokter.dashboard');

        // Antrean & Pemeriksaan Pasien (RME)
        Route::get('/poli/antrean', [PoliPemeriksaanController::class, 'antrean'])->name('poli.antrean');
        Route::post('/poli/antrean/{pendaftaran}/mulai', [PoliPemeriksaanController::class, 'mulaiPeriksa'])->name('poli.mulai');
        Route::get('/poli/periksa/{pendaftaran}', [PoliPemeriksaanController::class, 'periksa'])->name('poli.periksa');
        Route::post('/poli/periksa', [PoliPemeriksaanController::class, 'store'])->name('poli.store');

        // Ringkasan Rekam Medis (Append-Only) & Addendum
        Route::get('/rekam-medis/{rekamMedis}', [PoliPemeriksaanController::class, 'show'])->name('rekam-medis.show');
        Route::post('/rekam-medis/{rekamMedis}/addendum', [PoliPemeriksaanController::class, 'storeAddendum'])->name('rekam-medis.addendum');

        // Peresepan Obat oleh Dokter
        Route::get('/rekam-medis/{rekamMedis}/resep', [ResepApotekController::class, 'createResep'])->name('rekam-medis.resep.create');
        Route::post('/rekam-medis/resep', [ResepApotekController::class, 'storeResep'])->name('rekam-medis.resep.store');

        // API ICD-10 Cascasding & Search
        Route::get('/api/icd/hierarchy', [PoliPemeriksaanController::class, 'apiIcdHierarchy'])->name('api.icd.hierarchy');
        Route::get('/api/icd/search', [PoliPemeriksaanController::class, 'apiIcdSearch'])->name('api.icd.search');
    });

    // Apotek & Farmasi Module
    Route::middleware('role:admin,apoteker')->prefix('apotek')->name('apotek.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'apoteker'])->name('dashboard');

        // Master Obat
        Route::resource('obat', ObatController::class)->except(['show', 'destroy']);

        // Manajemen Batch Multi-ED
        Route::get('/batch', [ObatBatchController::class, 'index'])->name('batch.index');
        Route::get('/batch/create', [ObatBatchController::class, 'create'])->name('batch.create');
        Route::post('/batch', [ObatBatchController::class, 'store'])->name('batch.store');

        // Antrean Resep, Telaah & Dispensasi FEFO
        Route::get('/resep', [ResepApotekController::class, 'antrean'])->name('resep.index');
        Route::get('/resep/{resep}/telaah', [ResepApotekController::class, 'telaah'])->name('resep.telaah');
        Route::post('/resep/{resep}/dispensasi', [ResepApotekController::class, 'dispensasi'])->name('resep.dispensasi');
        Route::get('/resep/{resep}/etiket', [ResepApotekController::class, 'etiket'])->name('resep.etiket');
    });

    // Manajemen & Laporan Eksekutif Module
    Route::middleware('role:admin,manajemen')->prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/dashboard', [LaporanAnalitikController::class, 'index'])->name('dashboard');
        Route::get('/diagnosa-icd', [LaporanAnalitikController::class, 'diagnosaIcd'])->name('diagnosa-icd');
        Route::get('/kunjungan-poli', [LaporanAnalitikController::class, 'kunjunganPoli'])->name('kunjungan-poli');
        Route::get('/dokter-ranking', [LaporanAnalitikController::class, 'dokterRanking'])->name('dokter-ranking');
        Route::get('/obat-expiring-risk', [LaporanAnalitikController::class, 'obatExpiringRisk'])->name('obat-expiring-risk');
        Route::get('/export/{type}', [LaporanAnalitikController::class, 'export'])->name('export');
    });
});

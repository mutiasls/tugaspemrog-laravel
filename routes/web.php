<?php

// Daftar rute utama aplikasi web
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EvaluasiAkademikController;
use App\Http\Controllers\LaporanElektronikController;
use App\Http\Controllers\InventarisLabAuditController;
use App\Http\Controllers\AuditKeamananController;

Route::get('/', function () {
    return view('beranda');
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::prefix('evaluasi-kuliah')->group(function () {
    Route::get('/', [EvaluasiAkademikController::class, 'index']);
    Route::get('/cek/{nim}', [EvaluasiAkademikController::class, 'prosesEvaluasi']);
});

Route::prefix('laporan-elektronik')->group(function () {
    Route::get('/', [LaporanElektronikController::class, 'index']);
    Route::get('/pdf', [LaporanElektronikController::class, 'exportPdf']);
    Route::get('/excel', [LaporanElektronikController::class, 'exportExcel']);
});

Route::prefix('inventaris-lab')->group(function () {
    Route::get('/', [InventarisLabAuditController::class, 'index']);
    Route::post('/catatan', [InventarisLabAuditController::class, 'simpanCatatan']);
});

Route::prefix('audit-keamanan')->group(function () {
    Route::get('/', [AuditKeamananController::class, 'index']);
    Route::post('/diskusi', [AuditKeamananController::class, 'simpanDiskusi']);
});

// Akhir daftar rute

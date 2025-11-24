<?php

use App\Http\Controllers\CatatanPresensiController;
use App\Http\Controllers\PesertaMagangController;
use Illuminate\Support\Facades\Route;

// Rute Presensi Masuk & Pulang (POST)
// URL: POST /api/presensi
Route::post('/presensi', [CatatanPresensiController::class, 'store']);

// Rute Riwayat Presensi (GET)
// URL: GET /api/presensi/riwayat?mac=...
Route::get('/presensi/riwayat', [CatatanPresensiController::class, 'getRiwayat']);

// Rute Uji Coba (Test)
// URL: GET /api/test
Route::get('/test', function () {
    return response()->json(['status' => 'API loaded']);
});
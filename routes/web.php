<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatatanPresensiController; 
use App\Http\Controllers\PesertaMagangController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () { 
    return redirect()->route('login'); 
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // 1. Mengarahkan /dashboard ke CatatanPresensiController@index
    // Ini menggantikan closure Route::get('/dashboard', function () { ... })
    Route::get('/dashboard', [CatatanPresensiController::class, 'index'])->name('dashboard');

    // 2. Rute Admin mengubah status presensi (untuk tombol SIMPAN)
    Route::post('/presensi/update-status', [CatatanPresensiController::class, 'updateStatus'])->name('presensi.updateStatus');
    
    // 3. Rute Resource untuk manajemen data master peserta magang (CRUD)
    Route::resource('peserta', PesertaMagangController::class);


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

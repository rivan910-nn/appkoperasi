
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('anggota.index');
})->middleware('auth');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Route yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Data Anggota
    Route::resource('anggota', AnggotaController::class)
        ->parameters(['anggota' => 'anggota']);

    // Route alternatif sesuai router tambahan
    Route::resource('anggotas', AnggotaController::class);

    // Data Simpanan
    Route::resource('simpanan', SimpananController::class);

    // Route alternatif sesuai router tambahan
    Route::resource('simpanans', SimpananController::class);

    // Data Pinjaman
    Route::resource('pinjaman', PinjamanController::class);

    // Data Angsuran
    Route::resource('angsuran', AngsuranController::class);

    // Manajemen User khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});

// Authentication routes
require __DIR__ . '/auth.php';

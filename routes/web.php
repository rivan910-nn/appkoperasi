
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
use App\Http\Controllers\LaporanController;


// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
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


    // Manajemen User khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});

Route::middleware(['auth'])->group(function () {

    // CRUD Pinjaman
    Route::resource('pinjaman', PinjamanController::class);

    // Persetujuan pinjaman
    Route::post('/pinjaman/{pinjaman}/approve',
        [PinjamanController::class, 'approve'])
        ->name('pinjaman.approve');

    // Penolakan pinjaman
    Route::post('/pinjaman/{pinjaman}/reject',
        [PinjamanController::class, 'reject'])
        ->name('pinjaman.reject');

    // Pencairan pinjaman
    Route::post('/pinjaman/{pinjaman}/disburse',
        [PinjamanController::class, 'disburse'])
        ->name('pinjaman.disburse');

    Route::post('/pinjaman/{pinjaman}/cancel',
        [PinjamanController::class, 'cancel'])
        ->name('pinjaman.cancel');
});

// Routes Angsuran
Route::middleware(['auth'])->group(function () {

    Route::get('/angsuran', [AngsuranController::class, 'index'])
        ->name('angsuran.index');

    Route::get('/angsuran/{angsuran}', [AngsuranController::class, 'show'])
        ->name('angsuran.show');

    Route::post('/angsuran/{angsuran}/bayar', [AngsuranController::class, 'pay'])
        ->name('angsuran.pay');
        
    // Laporan pinjaman.
    Route::get('/laporan/pinjaman', [
        LaporanController::class,
        'index'
    ])->name('laporan.pinjaman');

    // Cetak laporan pinjaman PDF.
    Route::get('/laporan/pinjaman/pdf', [
        LaporanController::class,
        'cetakLaporan'
    ])->name('laporan.pinjaman.pdf');

    // Cetak kartu angsuran.
    Route::get('/laporan/kartu-angsuran/{pinjaman}', [
        LaporanController::class,
        'kartuAngsuran'
    ])->name('laporan.kartu');

    // Cetak kwitansi pembayaran.
    Route::get('/laporan/kwitansi/{pembayaran}', [
        LaporanController::class,
        'kwitansi'
    ])->name('laporan.kwitansi');
});

Route::middleware(['auth'])->group(function () {

    // Admin dan Pengurus.
    Route::middleware(['role:admin,pengurus'])->group(function () {

        Route::resource('anggota', AnggotaController::class);
        Route::resource('simpanan', SimpananController::class);
        Route::resource('pinjaman', PinjamanController::class);
        Route::resource('angsuran', AngsuranController::class);

        // Laporan.
        Route::prefix('laporan')
            ->name('laporan.')
            ->controller(LaporanController::class)
            ->group(function () {
                Route::get('/pinjaman', 'pinjaman')->name('pinjaman');
                Route::get('/simpanan', 'simpanan')->name('simpanan');
                Route::get('/angsuran', 'angsuran')->name('angsuran');

                Route::get('/pinjaman/pdf', 'pinjamanPdf')->name('pinjaman.pdf');
                Route::get('/simpanan/pdf', 'simpananPdf')->name('simpanan.pdf');
                Route::get('/angsuran/pdf', 'angsuranPdf')->name('angsuran.pdf');

                Route::get('/pinjaman/excel', 'pinjamanExcel')->name('pinjaman.excel');
                Route::get('/simpanan/excel', 'simpananExcel')->name('simpanan.excel');
                Route::get('/angsuran/excel', 'angsuranExcel')->name('angsuran.excel');
            });
    });

    // Admin saja.
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
    });
});
// Authentication routes
require __DIR__ . '/auth.php';

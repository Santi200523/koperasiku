<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;

Route::get('/', function () {
    return redirect()->route('anggota.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('anggota.index');
    })->name('dashboard');

    Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota'])->middleware('role:admin,pengurus');
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
    Route::post('/simpanan/{simpanan}/verify', [SimpananController::class, 'verify'])->name('simpanan.verify')->middleware('role:admin,pengurus');
    Route::post('/simpanan/{simpanan}/reject', [SimpananController::class, 'reject'])->name('simpanan.reject')->middleware('role:admin,pengurus');
    Route::post('/simpanan/{simpanan}/cancel', [SimpananController::class, 'cancel'])->name('simpanan.cancel')->middleware('role:admin,pengurus');
    Route::resource('simpanan', SimpananController::class)->middleware('role:admin,pengurus');
    Route::post('/pinjaman/{pinjaman}/setujui', [PinjamanController::class, 'setujui'])->name('pinjaman.setujui')->middleware('role:admin,pengurus');
    Route::post('/pinjaman/{pinjaman}/tolak', [PinjamanController::class, 'tolak'])->name('pinjaman.tolak')->middleware('role:admin,pengurus');
    Route::resource('pinjaman', PinjamanController::class)->middleware('role:admin,pengurus');
    Route::post('/pembayaran/{pembayaran}/terima', [AngsuranController::class, 'terima'])->name('angsuran.terima')->middleware('role:admin,pengurus');
    Route::post('/pembayaran/{pembayaran}/tolak', [AngsuranController::class, 'tolak'])->name('angsuran.tolak')->middleware('role:admin,pengurus');    Route::resource('angsuran', AngsuranController::class)->middleware('role:admin,pengurus');
});

Route::get('/profile', function () { return redirect()->route('anggota.index'); })->middleware('auth')->name('profile.edit');

require __DIR__.'/auth.php';

/* KOPERASIKU_MODUL_ROUTES */
\Illuminate\Support\Facades\Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalAnggota' => \App\Models\Anggota::count(),
        'totalSimpanan' => \App\Models\Simpanan::count(),
        'totalPengguna' => \App\Models\User::count(),
    ]);
})->name('dashboard');

\Illuminate\Support\Facades\Route::resource('anggota', \App\Http\Controllers\AnggotaController::class)
    ->except(['show']);

\Illuminate\Support\Facades\Route::resource('simpanan', \App\Http\Controllers\SimpananController::class)
    ->except(['show']);


Route::middleware('auth')->group(function () {
    Route::get('/pembayaran/{pembayaran}/kwitansi',
        [\App\Http\Controllers\AngsuranController::class, 'kwitansi']
    )->name('angsuran.kwitansi');

    Route::get('/pinjaman/{pinjaman}/kartu-angsuran',
        [\App\Http\Controllers\AngsuranController::class, 'kartu']
    )->name('pinjaman.kartu');
});
Route::middleware('auth')->group(function () {
    Route::get('/laporan/pinjaman/pdf', [\App\Http\Controllers\LaporanPinjamanController::class, 'pdf'])
        ->name('laporan.pinjaman.pdf');

    Route::get('/laporan/pinjaman', [\App\Http\Controllers\LaporanPinjamanController::class, 'index'])
        ->name('laporan.pinjaman');
});

Route::middleware('auth')->group(function () {
    Route::get('/laporan/simpanan', [\App\Http\Controllers\LaporanSimpananController::class, 'index'])
        ->name('laporan.simpanan');

    Route::get('/laporan/simpanan/pdf', [\App\Http\Controllers\LaporanSimpananController::class, 'pdf'])
        ->name('laporan.simpanan.pdf');
});

Route::middleware(['auth', 'role:admin,pengurus'])->group(function () {
    Route::get('/laporan/angsuran', [\App\Http\Controllers\LaporanAngsuranController::class, 'index'])
        ->name('laporan.angsuran');

    Route::get('/laporan/angsuran/pdf', [\App\Http\Controllers\LaporanAngsuranController::class, 'pdf'])
        ->name('laporan.angsuran.pdf');
});

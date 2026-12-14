<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'owner' => redirect()->route('laporan.index'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('checkRole:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

        Route::get('/user', [AdminController::class, 'userIndex'])->name('user.index');
        Route::get('/user/create', [AdminController::class, 'create'])->name('user.create');
        Route::post('/user', [AdminController::class, 'store'])->name('user.store');
        Route::get('/user/{user}/edit', [AdminController::class, 'edit'])->name('user.edit');
        Route::put('/user/{user}', [AdminController::class, 'update'])->name('user.update');
        Route::patch('/user/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('user.toggle');
        Route::delete('/user/{user}', [AdminController::class, 'destroy'])->name('user.destroy');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        Route::get('/monitoring', [AdminController::class, 'monitoringLog'])->name('admin.monitoring');
        Route::delete('/monitoring/{log}', [AdminController::class, 'destroyLog'])->name('log.delete');
        Route::delete('/monitoring', [AdminController::class, 'destroyAllLog'])->name('log.deleteAll');
    });

    Route::middleware('checkRole:petugas')->prefix('petugas')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'index'])->name('petugas.dashboard');
        Route::get('/masuk', [PetugasController::class, 'masuk'])->name('petugas.masuk');
        Route::post('/masuk', [PetugasController::class, 'storeMasuk'])->name('petugas.storeMasuk');
        Route::get('/cetak-karcis/{transaksi}', [PetugasController::class, 'cetakKarcis'])->name('petugas.cetakKarcis');
        Route::get('/keluar', [PetugasController::class, 'keluar'])->name('petugas.keluar');
        Route::post('/keluar/{transaksi}', [PetugasController::class, 'storeKeluar'])->name('petugas.storeKeluar');
        Route::get('/cetak-struk/{transaksi}', [PetugasController::class, 'cetakStruk'])->name('petugas.cetakStruk');
    });

    Route::middleware('checkRole:owner,admin')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
    });
});

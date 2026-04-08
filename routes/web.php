<?php

use Illuminate\Support\Facades\Route;
use \Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\TarifController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\CekRole;
use App\Http\Middleware\PreventBackHistory;



Route::middleware([PreventBackHistory::class])->group(function () {
    
    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', function () {
            $user = Auth::user();
            if ($user->role == 'admin') return view('admin.dashboard');
            elseif ($user->role == 'petugas') return view('petugas.dashboard');
            else return view('owner.dashboard');
        })->name('dashboard');

        Route::middleware(['cekrole:admin'])->prefix('admin')->group(function () {
            Route::resource('area', AreaController::class);
            Route::resource('tarif', TarifController::class);
            Route::resource('user', UserController::class);
            Route::get('/admin/kendaraan', [AdminController::class, 'dataKendaraan'])->name('admin.kendaraan.index');
            Route::get('/admin/kendaraan/create', [AdminController::class, 'createKendaraan'])->name('admin.kendaraan.create');
            Route::post('/admin/kendaraan', [AdminController::class, 'storeKendaraan'])->name('admin.kendaraan.store');
            Route::get('/admin/kendaraan/{id}/edit', [AdminController::class, 'editKendaraan'])->name('admin.kendaraan.edit');
            Route::put('/admin/kendaraan/{id}', [AdminController::class, 'updateKendaraan'])->name('admin.kendaraan.update');
            Route::delete('/admin/kendaraan/{id}', [AdminController::class, 'destroyKendaraan'])->name('admin.kendaraan.destroy');
            Route::get('/admin/log-aktivitas', [AdminController::class, 'logAktivitas'])->name('admin.log.index');
        });
    });

    Route::middleware(['cekrole:petugas'])->prefix('petugas')->group(function () {
        Route::get('/transaksi' , [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/masuk', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::get('/transaksi/cek-kendaraan', [TransaksiController::class, 'cekKendaraan'])->name('transaksi.cek');
        Route::post('/transaksi/masuk', [TransaksiController::class, 'store'])->name('transaksi.store');

        Route::post('/transaksi/{id}/keluar', [TransaksiController::class, 'keluar'])->name('transaksi.keluar');
        Route::get('/transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');
    });

    Route::middleware(['cekrole:owner'])->prefix('owner')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });

});
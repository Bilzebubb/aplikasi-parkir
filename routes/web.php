<?php

use Illuminate\Support\Facades\Route;
use \Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AreaController;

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
    });
});
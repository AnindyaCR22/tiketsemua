<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('tiket.index');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // semua user login boleh melihat daftar
    Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');

    // hanya admin boleh kelola data
    Route::middleware('admin')->group(function () {
        Route::resource('tiket', TiketController::class)->except(['index', 'show']);
    });
});
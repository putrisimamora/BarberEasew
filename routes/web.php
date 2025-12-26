<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\LayananController;

Route::get('/', [LoginController::class,'index'])->name('backend.login');
Route::post('/login', [LoginController::class,'loginProses'])->name('backend.loginProses');
Route::get('/logout', [LoginController::class,'logout'])->name('backend.logout');

Route::middleware('auth')->group(function(){
    Route::get('/beranda', [BerandaController::class,'index'])->name('backend.beranda');

    Route::prefix('user')->name('backend.user.')->group(function () {
        Route::resource('booking', BookingController::class)->names('booking');
        Route::resource('pembayaran', PembayaranController::class)->names('pembayaran');
    });

    Route::resource('pelanggan', PelangganController::class)->names('backend.pelanggan');
    Route::resource('layanan', LayananController::class)->names('backend.layanan');
}); 

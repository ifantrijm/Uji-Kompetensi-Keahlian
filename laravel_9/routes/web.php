<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\TransaksiController;

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::post('/login', PetugasController::class . '@login')->name('login');
Route::get('/logout', PetugasController::class . '@logout')->name('logout');

Route::resource('barang', BarangController::class, ['except' =>['destroy']]);
Route::get('barang/{barang}/destroy', BarangController::class . '@destroy')->name('barang.destroy');
Route::post('barang/cari', BarangController::class. '@cari')->name('barang.cari');

Route::resource('transaksi', TransaksiController::class, ['except' =>['destroy']]);
Route::get('transaksi/{transaksi}/destroy', transaksiController::class . '@destroy')->name('transaksi.destroy');
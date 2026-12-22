<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\barangController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\marginController;
use App\Http\Controllers\vendorController;
use App\Http\Controllers\satuanController;
use App\Http\Controllers\pengadaanController;
use App\Http\Controllers\penerimaanController;
use App\Http\Controllers\penjualanController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk menampilkan halaman daftar barang
Route::get('/barang', [barangController::class, 'index']);
Route::get('/barang/create', [barangController::class, 'create']);
Route::post('/barang', [barangController::class, 'store']);


Route::resource('pengadaan', pengadaanController::class);
Route::post('/pengadaan/{id}/batal', [pengadaanController::class, 'batal'])->name('pengadaan.batal');


Route::get('/', [dashboardController::class, 'index'])->name('dashboard');
Route::get('/user', [UserController::class, 'index']);

Route::resource('/role', RoleController::class);

Route::resource('satuan', satuanController::class);

Route::resource('vendor', vendorController::class);

Route::resource('margin', marginController::class);

Route::resource('barang', barangController::class);

Route::resource('satuan', satuanController::class);
Route::resource('penjualan', penjualanController::class);

Route::get('/penerimaan', [penerimaanController::class, 'index'])->name('penerimaan.index');
Route::get('/penerimaan/riwayat', [penerimaanController::class, 'riwayat'])->name('penerimaan.riwayat');
Route::get('/penerimaan/{id}', [penerimaanController::class, 'show'])->name('penerimaan.show');
Route::get('/penerimaan/{id}/terima', [penerimaanController::class, 'create'])->name('penerimaan.create');
Route::post('/penerimaan/{id}/terima', [penerimaanController::class, 'store'])->name('penerimaan.store');

Route::resource('user', userController::class);

use App\Http\Controllers\dashboardcontroller;

Route::get('/', [dashboardcontroller::class, 'index'])->name('dashboard');
Route::get('/dashboard', [dashboardcontroller::class, 'index']);

Route::patch('/pengadaan/{id}/batal', [pengadaanController::class, 'batal'])->name('pengadaan.batal');
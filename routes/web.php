<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\DetailServisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::resource('pelanggan', PelangganController::class);

Route::resource('kendaraan', KendaraanController::class);

Route::resource('mekanik', MekanikController::class);

Route::resource('sparepart', SparepartController::class);

Route::resource('servis', ServisController::class);

Route::resource('detail-servis', DetailServisController::class);
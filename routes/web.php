<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Models\DetailServis;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Pelanggan;
use App\Models\Servis;
use App\Models\Sparepart;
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

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'string'],
        'password' => ['required'],
    ]);

    $user = DB::table('users')
        ->where('email', $credentials['email'])
        ->where('password', $credentials['password'])
        ->first();

    if ($user) {
        Auth::loginUsingId($user->id, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    return back()
        ->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])
        ->onlyInput('email');
})->middleware('guest')->name('login.store');

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'stats' => [
                'pelanggan' => Pelanggan::count(),
                'kendaraan' => Kendaraan::count(),
                'mekanik' => Mekanik::count(),
                'sparepart' => Sparepart::count(),
                'servis' => Servis::count(),
                'detailServis' => DetailServis::count(),
            ],
            'recentPelanggan' => Pelanggan::latest()->limit(5)->get(),
            'recentKendaraan' => Kendaraan::with('pelanggan')->latest()->limit(5)->get(),
            'recentMekanik' => Mekanik::latest()->limit(5)->get(),
            'recentSparepart' => Sparepart::latest()->limit(5)->get(),
            'recentServis' => Servis::with(['kendaraan', 'mekanik'])->latest()->limit(5)->get(),
            'recentDetailServis' => DetailServis::with(['servis', 'sparepart'])->latest()->limit(5)->get(),
        ]);
    })->name('dashboard');

    Route::resource('pelanggan', PelangganController::class);
    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('mekanik', MekanikController::class);
    Route::resource('sparepart', SparepartController::class);
    Route::resource('servis', ServisController::class);
    Route::resource('detail-servis', DetailServisController::class);
});
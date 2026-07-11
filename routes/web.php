<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Sparepart;
use App\Models\Servis;
use App\Models\Jasa;

use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\MekanikController;
use App\Http\Controllers\DetailServisController;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\JasaController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (Request $request) {

        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        if ($user && Hash::check($request->password, $user->password)) {

            Auth::loginUsingId(
                $user->id,
                $request->boolean('remember')
            );

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors([
                'username' => 'Username atau Password salah.',
            ])
            ->onlyInput('username');

    })->name('login.store');


    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', function (Request $request) {

        $request->validate([
            'name' => 'required|max:100',
            'username' => 'required|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        DB::table('users')->insert([

            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),

            'created_at' => now(),
            'updated_at' => now(),

        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan Login.');

    })->name('register.store');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/');

})->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        return view('dashboard', [

            'stats' => [

                'pelanggan' => Pelanggan::count(),
                'kendaraan' => Kendaraan::count(),
                'mekanik' => Mekanik::count(),
                'sparepart' => Sparepart::count(),
                'jasa' => Jasa::count(),
                'servis' => Servis::count(),

            ],

            'recentPelanggan' =>
                Pelanggan::latest()->take(5)->get(),

            'recentKendaraan' =>
                Kendaraan::with('pelanggan')
                    ->latest()
                    ->take(5)
                    ->get(),

            'recentMekanik' =>
                Mekanik::latest()
                    ->take(5)
                    ->get(),

            'recentSparepart' =>
                Sparepart::latest()
                    ->take(5)
                    ->get(),

            'recentJasa' =>
                Jasa::latest()
                    ->take(5)
                    ->get(),

            'recentServis' =>
                Servis::latest()
                    ->take(5)
                    ->get(),

        ]);

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | MASTER DATA
    |--------------------------------------------------------------------------
    */

    Route::resource('pelanggan', PelangganController::class);

    Route::resource('kendaraan', KendaraanController::class);

    Route::resource('mekanik', MekanikController::class);

    Route::resource('sparepart', SparepartController::class);

    Route::post('detail-servis', [DetailServisController::class, 'store'])->name('detail-servis.store');
    Route::put('detail-servis/{detailServis}', [DetailServisController::class, 'update'])->name('detail-servis.update');
    Route::delete('detail-servis/{detailServis}', [DetailServisController::class, 'destroy'])->name('detail-servis.destroy');

    Route::resource('jasa', JasaController::class);


    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI SERVIS
    |--------------------------------------------------------------------------
    */

    Route::resource('servis', ServisController::class);

});
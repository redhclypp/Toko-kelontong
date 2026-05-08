<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PurchaseController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/quick-add/{id}', [PurchaseController::class, 'quickAdd'])->name('quick.add');

// login form
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// login process
Route::post('/login', function () {

    $credentials = request()->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $user = \App\Models\User::where('username', $credentials['username'])
        ->orWhere('email', $credentials['username'])
        ->first();

    if ($user && \Hash::check($credentials['password'], $user->password)) {
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'username' => 'The provided credentials do not match our records.',
    ])->withInput();
})->name('login.post');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// register
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// register process FIXED (pakai username)
Route::post('/register', function () {

    $validated = request()->validate([
        'username' => 'required|string|max:255|unique:users,username',
        'password' => 'required|string|min:8|confirmed',
    ]);

    \App\Models\User::create([
        'username' => $validated['username'],
        'email' => $validated['username'].'@example.com',
        'password' => \Hash::make($validated['password']),
    ]);

    return redirect()->route('login')->with('success', 'Registration successful! Please login.');
})->name('register.post');


// dashboard
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::get('/transaksi', function () {
        return view('dashboard.transaksi');
    })->name('transaksi');
});

use App\Http\Controllers\StockController;

Route::middleware(['auth'])->group(function () {
    Route::resource('stocks', StockController::class);
});

use App\Http\Controllers\PembelianController;

Route::get('/transaksi-pembelian', [PembelianController::class, 'index'])->name('transaksi.pembelian');
Route::post('/transaksi-pembelian/store', [PembelianController::class, 'store'])->name('transaksi.pembelian.store');

Route::get('/api/stocks', [StockController::class, 'apiStocks']);

// update stock 
Route::post('/update-stok-pembelian', [StockController::class, 'updateFromPurchase']);

// Laporan Keuangan
Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->name('laporan.keuangan');

// Penjualan
Route::get('/transaksi-penjualan', [PenjualanController::class, 'index'])->name('transaksi.penjualan');
Route::post('/transaksi-penjualan/store', [PenjualanController::class, 'store'])->name('transaksi.penjualan.store');
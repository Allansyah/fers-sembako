<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use Symfony\Component\Routing\Loader\Configurator\Routes;

// Route::get('/', function () {
//     return view('auth.login');
// });
// Route::get('/', function () {
//     return view('auth.login');
// })->middleware('guest');

Route::get('/', function () {
    return view('auth.login', [
        'title' => 'Login'
    ]);
})->middleware('guest');



// conoth bawah pakek tanpa middleware
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/login', [LoginController::class, 'handleLogin'])->name('login')->middleware('guest');

// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');


    // kategori halaman 
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');


    // PRODUK halaman
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');

    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
});




Route::get(
    '/faris',
    function () {
        return view('auth.register');
    }
);

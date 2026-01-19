<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('auth.login');
// });
Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');


// conoth bawah pakek tanpa middleware
// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::post('/login', [LoginController::class, 'handleLogin'])->name('login')->middleware('guest');

// Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

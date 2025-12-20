<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PinjamanController;
use App\Http\Middleware\JwtMiddleware;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware([JwtMiddleware::class])->group(function () { 
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [PinjamanController::class, 'dashboard'])->name('dashboard');
    Route::post('/pinjamans', [PinjamanController::class, 'store'])->name('pinjamans.store');
    Route::put('/pinjamans/{id}', [PinjamanController::class, 'update'])->name('pinjamans.update');
    Route::delete('/pinjamans/{id}', [PinjamanController::class, 'destroy'])->name('pinjamans.destroy');
});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index'])->name('getLogin');
Route::post('/login', [LoginController::class, 'login'])->name('login');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('layout.dashboard');
    })->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('payments', PaymentController::class);
    Route::get('logout', [LoginController::class, 'logout'])->name('logout');
});
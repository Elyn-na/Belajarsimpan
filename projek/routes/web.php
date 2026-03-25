<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});

// Register
Route::get('/register', [AuthController::class, 'register']); // menampilkan form
Route::post('/register', [AuthController::class, 'registerproses']); // memproses form

// Login
Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginproses']);

// Dashboard (hanya user login)
Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');

// Logout pakai POST
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

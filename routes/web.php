<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/', function () {
    return view('welcome');
});

// ----- LOGIN -----
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// ----- REGISTER -----
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// ----- LOGOUT -----
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ----- DASHBOARD -----
// ====== Customer =====
Route::get('/customer/dashboard', function () {
    return view('customer.dashboard');
})->name('customer.dashboard');
// ====== Admin =====
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');
// ====== Super Admin =====
Route::get('/super-admin/dashboard', function () {
    return view('super_admin.dashboard');
})->name('super_admin.dashboard');

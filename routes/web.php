<?php

use App\Http\Controllers\Admin\CinemaController;
use App\Http\Controllers\Admin\MovieController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\HallController;
use App\Http\Controllers\Admin\SeatController;

use App\Http\Controllers\Admin\ShowtimeController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware('guest')->group(function () {
    // ----- LOGIN -----
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // ----- REGISTER -----
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// ----- LOGOUT -----
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/////////////////////////////////////////////////
// ----- DASHBOARD -----
// ====== Customer =====
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/dashboard', function () {
        return view('customer.dashboard');
    })->name('customer.dashboard');
});

// ====== Admin =====
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// ====== Super Admin =====
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/super-admin/dashboard', function () {
        return view('super_admin.dashboard');
    })->name('super_admin.dashboard');
});

// ====== Movie, Cinema, Hall & Seat Management (Admin + Super Admin) ======
Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {

    // Movie Management
    Route::resource('/admin/movies', MovieController::class)->except(['show']);

    // Cinema Management
    Route::resource('/admin/cinemas', CinemaController::class)->except(['show']);

    // Hall Management
    Route::resource('/admin/halls', HallController::class)->except(['show']);

    // Seat Management
    Route::resource('/admin/seats', SeatController::class)->except(['show']);

    // Showtime Management
    Route::resource('/admin/showtimes', ShowtimeController::class)->except(['show']);
});

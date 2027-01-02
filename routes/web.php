<?php

use App\Http\Controllers\Admin\CinemaController;
use App\Http\Controllers\Admin\MovieController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\HallController;
use App\Http\Controllers\Admin\SeatController;

use App\Http\Controllers\Admin\ShowtimeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Customer\ShowtimeController as CustomerShowtimeController;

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

    // Customer Showtime Browsing
    Route::get('/showtimes', [CustomerShowtimeController::class, 'index'])
        ->name('customer.showtimes.index');

    // Customer Seat Selection
    Route::get('/showtimes/{showtime}/seats', [BookingController::class, 'selectSeats'])
        ->name('bookings.seats');

    // Create Temporary Booking
    Route::post('/showtimes/{showtime}/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    // Demo Payment Page
    Route::get('/bookings/{booking}/payment', [BookingController::class, 'showPayment'])
        ->name('bookings.payment');

    Route::post('/bookings/{booking}/expire', [BookingController::class, 'expire'])
        ->name('bookings.expire');

    // Successful Demo Payment
    Route::post('/bookings/{booking}/pay', [BookingController::class, 'pay'])
        ->name('bookings.pay');

    // Failed Demo Payment
    Route::post('/bookings/{booking}/fail', [BookingController::class, 'fail'])
        ->name('bookings.fail');

    // Digital Ticket
    Route::get('/bookings/{booking}/ticket', [BookingController::class, 'showTicket'])
        ->name('bookings.ticket');

    // QR Scan Simulation - Successful Scan
    Route::post('/bookings/{booking}/ticket/scan-success', [BookingController::class, 'scanSuccess'])
        ->name('bookings.ticket.scan-success');

    // QR Scan Simulation - Failed Scan
    Route::post('/bookings/{booking}/ticket/scan-fail', [BookingController::class, 'scanFail'])
        ->name('bookings.ticket.scan-fail');

    // My Tickets
    Route::get('/my-tickets', [BookingController::class, 'myTickets'])
        ->name('bookings.my-tickets');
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

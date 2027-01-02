<?php

use App\Http\Controllers\Admin\CinemaController;
use App\Http\Controllers\Admin\MovieController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\HallController;
use App\Http\Controllers\Admin\SeatController;

use App\Http\Controllers\Admin\ShowtimeController as AdminShowtimeController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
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
    Route::get('/showtimes/{showtime}/seats', [CustomerBookingController::class, 'selectSeats'])
        ->name('bookings.seats');

    // Create Temporary Booking
    Route::post('/showtimes/{showtime}/bookings', [CustomerBookingController::class, 'store'])
        ->name('bookings.store');

    // Demo Payment Page
    Route::get('/bookings/{booking}/payment', [CustomerBookingController::class, 'showPayment'])
        ->name('bookings.payment');

    Route::post('/bookings/{booking}/expire', [CustomerBookingController::class, 'expire'])
        ->name('bookings.expire');

    // Successful Demo Payment
    Route::post('/bookings/{booking}/pay', [CustomerBookingController::class, 'pay'])
        ->name('bookings.pay');

    // Failed Demo Payment
    Route::post('/bookings/{booking}/fail', [CustomerBookingController::class, 'fail'])
        ->name('bookings.fail');

    // Digital Ticket
    Route::get('/bookings/{booking}/ticket', [CustomerBookingController::class, 'showTicket'])
        ->name('bookings.ticket');

    // QR Scan Simulation - Successful Scan
    Route::post('/bookings/{booking}/ticket/scan-success', [CustomerBookingController::class, 'scanSuccess'])
        ->name('bookings.ticket.scan-success');

    // QR Scan Simulation - Failed Scan
    Route::post('/bookings/{booking}/ticket/scan-fail', [CustomerBookingController::class, 'scanFail'])
        ->name('bookings.ticket.scan-fail');

    // My Tickets
    Route::get('/my-tickets', [CustomerBookingController::class, 'myTickets'])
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
    Route::resource('/admin/showtimes', AdminShowtimeController::class)->except(['show']);

    // Admin Booking Management
    Route::get('/admin/bookings', [AdminBookingController::class, 'index'])
        ->name('admin.bookings.index');

    // Booking Details
    Route::get('/admin/bookings/{booking}', [AdminBookingController::class, 'show'])
        ->name('admin.bookings.show');

    // Cancel Booking
    Route::post('/admin/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])
        ->name('admin.bookings.cancel');
});

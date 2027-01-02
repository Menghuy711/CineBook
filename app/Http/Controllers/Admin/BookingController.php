<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display all bookings for Admin and Super Admin.
     */
    public function index(): View
    {
        $bookings = Booking::with([
            'user',
            'showtime.movie',
            'showtime.hall.cinema',
            'bookingSeats.seat',
        ])
            ->latest()
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Display the details of a specific booking.
     */
    public function show(Booking $booking): View
    {
        $booking->load([
            'user',
            'showtime.movie',
            'showtime.hall.cinema',
            'bookingSeats.seat',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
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

    /**
     * Cancel a booking.
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        return DB::transaction(function () use ($booking) {

            // Lock the booking to prevent simultaneous cancellation.
            $booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only pending and confirmed bookings can be cancelled.
            if (! in_array($booking->booking_status, ['pending', 'confirmed'], true)) {
                return back()->with('error', 'This booking cannot be cancelled.');
            }

            // Prevent cancellation after ticket collection.
            if ($booking->collected_at !== null) {
                return back()->with('error', 'Collected tickets cannot be cancelled.');
            }

            // Change only the booking status.
            // Keep payment history and booking seats unchanged.
            $booking->update([
                'booking_status' => 'cancelled',
            ]);

            return redirect()
                ->route('admin.bookings.show', $booking)
                ->with('success', 'Booking cancelled successfully.');
        });
    }
}

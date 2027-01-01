<?php

namespace App\Http\Controllers;

use App\Models\BookingSeat;
use App\Models\Showtime;
use Carbon\Carbon;
use Illuminate\View\View;

use App\Models\Booking;
use App\Models\Seat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function selectSeats(Showtime $showtime): View
    {
        // Check that the showtime is scheduled and has not started.
        $showtimeDateTime = Carbon::parse(
            $showtime->show_date->format('Y-m-d') . ' ' . $showtime->start_time
        );

        abort_unless(
            $showtime->status === 'scheduled' && $showtimeDateTime->isFuture(),
            404
        );

        // Load movie, cinema, and hall information.
        $showtime->load(['movie', 'hall.cinema']);

        // Find seats reserved by confirmed or unexpired pending bookings.
        $bookedSeatIds = BookingSeat::whereHas('booking', function ($query) use ($showtime) {
            $query->where('showtime_id', $showtime->id)
                ->where(function ($statusQuery) {
                    $statusQuery->where('booking_status', 'confirmed')
                        ->orWhere(function ($pendingQuery) {
                            $pendingQuery->where('booking_status', 'pending')
                                ->whereNotNull('expires_at')
                                ->where('expires_at', '>', now());
                        });
                });
        })->pluck('seat_id');

        // Get all seats in this show's hall.
        $seats = $showtime->hall
            ->seats()
            ->with('seatType')
            ->orderBy('seat_row')
            ->orderBy('seat_number')
            ->get();

        // Check if this showtime falls on a weekend (Saturday/Sunday).
        $isWeekend = $showtime->show_date->isWeekend();

        return view('customer.bookings.seats', compact(
            'showtime',
            'seats',
            'bookedSeatIds',
            'isWeekend'
        ));
    }

    public function store(Request $request, Showtime $showtime): RedirectResponse
    {
        // Validate the selected seat IDs.
        $validated = $request->validate([
            'selected_seats' => ['required', 'array', 'min:1'],
            'selected_seats.*' => ['required', 'integer', 'distinct', 'exists:seats,id'],
        ]);

        // Check that the showtime is scheduled and has not started.
        $showtimeDateTime = Carbon::parse(
            $showtime->show_date->format('Y-m-d') . ' ' . $showtime->start_time
        );

        abort_unless(
            $showtime->status === 'scheduled' && $showtimeDateTime->isFuture(),
            404
        );

        // Start a database transaction.
        $booking = DB::transaction(function () use ($validated, $showtime) {

            // Lock the showtime row and re-check that it is still scheduled and in the future.
            $lockedShowtime = Showtime::whereKey($showtime->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedShowtimeDateTime = Carbon::parse(
                $lockedShowtime->show_date->format('Y-m-d') . ' ' . $lockedShowtime->start_time
            );

            abort_unless(
                $lockedShowtime->status === 'scheduled' && $lockedShowtimeDateTime->isFuture(),
                404
            );

            // Lock the selected seats to prevent simultaneous reservations.
            $seats = Seat::whereIn('id', $validated['selected_seats'])
                ->orderBy('id')
                ->lockForUpdate()
                ->with('seatType')
                ->get();

            // Make sure every selected seat belongs to this show's hall.
            if (
                $seats->count() !== count($validated['selected_seats']) ||
                $seats->contains(fn($seat) => (int) $seat->hall_id !== (int) $lockedShowtime->hall_id)
            ) {
                throw ValidationException::withMessages([
                    'selected_seats' => 'One or more selected seats do not belong to this showtime.',
                ]);
            }

            // Check that all selected seats are active.
            if ($seats->contains(fn($seat) => $seat->status !== 'active')) {
                throw ValidationException::withMessages([
                    'selected_seats' => 'One or more selected seats are inactive.',
                ]);
            }

            // Check whether any selected seat is already reserved.
            $alreadyReserved = BookingSeat::whereIn(
                'seat_id',
                $seats->pluck('id')
            )
                ->whereHas('booking', function ($query) use ($lockedShowtime) {
                    $query->where('showtime_id', $lockedShowtime->id)
                        ->where(function ($statusQuery) {
                            $statusQuery->where('booking_status', 'confirmed')
                                ->orWhere(function ($pendingQuery) {
                                    $pendingQuery->where('booking_status', 'pending')
                                        ->whereNotNull('expires_at')
                                        ->where('expires_at', '>', now());
                                });
                        });
                })
                ->exists();

            if ($alreadyReserved) {
                throw ValidationException::withMessages([
                    'selected_seats' => 'One or more selected seats are no longer available. Please select different seats.',
                ]);
            }

            // Calculate the weekend surcharge.
            // Saturday = 6, Sunday = 0.
            $isWeekend = $lockedShowtime->show_date->isWeekend();

            $totalAmount = 0;

            // Calculate each seat price on the server.
            $bookingSeatData = $seats->map(function ($seat) use ($isWeekend, &$totalAmount) {

                $ticketPrice = (float) $seat->seatType->base_price;

                if ($isWeekend) {
                    $ticketPrice += 1.00;
                }

                $totalAmount += $ticketPrice;

                return [
                    'seat_id' => $seat->id,
                    'ticket_price' => $ticketPrice,
                ];
            });

            // Create a temporary booking that expires after 10 minutes.
            $booking = Booking::create([
                'booking_reference' => 'CB-' . strtoupper(Str::random(10)),
                'user_id' => Auth::id(),
                'showtime_id' => $lockedShowtime->id,
                'total_amount' => $totalAmount,
                'booking_status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => 'demo',
                'expires_at' => now()->addMinutes(10),
            ]);

            // Save the selected seats and their prices.
            $booking->bookingSeats()->createMany($bookingSeatData->all());

            return $booking;
        });

        return redirect()
            ->route('bookings.seats', $showtime)
            ->with('success', 'Your seats have been temporarily reserved for 10 minutes.');
    }
}

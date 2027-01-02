<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Seat;
use App\Models\Showtime;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

use DefectiveCode\QrCode\Laravel\Facades\QrCode;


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
            ->route('bookings.payment', $booking)
            ->with('success', 'Your seats have been temporarily reserved for 10 minutes.');
    }

    public function showPayment(Booking $booking): View|RedirectResponse
    {
        // Make sure the logged-in customer owns this booking.
        abort_unless(
            (int) $booking->user_id === (int) Auth::id(),
            403
        );

        $lockedBooking = DB::transaction(function () use ($booking) {
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-check ownership on the locked row.
            abort_unless(
                (int) $lockedBooking->user_id === (int) Auth::id(),
                403
            );

            // Already expired bookings redirect back to seat selection.
            if ($lockedBooking->booking_status === 'expired') {
                return $lockedBooking;
            }

            // Only allow bookings that are still waiting for payment.
            abort_unless(
                $lockedBooking->booking_status === 'pending' &&
                    $lockedBooking->payment_status === 'pending',
                404
            );

            // Mark pending bookings with missing or past expiration as expired.
            if (! $lockedBooking->expires_at || ! $lockedBooking->expires_at->isFuture()) {
                $lockedBooking->update([
                    'booking_status' => 'expired',
                ]);
            }

            return $lockedBooking;
        });

        if ($lockedBooking->booking_status === 'expired') {
            return redirect()->route('bookings.seats', $lockedBooking->showtime_id);
        }

        // Load the information needed by the payment page.
        $lockedBooking->load([
            'showtime.movie',
            'showtime.hall.cinema',
            'bookingSeats.seat.seatType',
        ]);

        return view('customer.bookings.payment', [
            'booking' => $lockedBooking,
        ]);
    }


    public function expire(Booking $booking): JsonResponse
    {
        // Make sure the logged-in customer owns this booking.
        abort_unless(
            (int) $booking->user_id === (int) Auth::id(),
            403
        );

        // Check and update the booking safely inside a transaction.
        return DB::transaction(function () use ($booking) {

            // Lock the booking row to prevent simultaneous updates.
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-check ownership using the latest database values.
            abort_unless(
                (int) $lockedBooking->user_id === (int) Auth::id(),
                403
            );

            // Only expire pending bookings.
            if ($lockedBooking->booking_status !== 'pending') {
                return response()->json([
                    'status' => $lockedBooking->booking_status,
                    'message' => 'This booking cannot be expired.',
                ], 409);
            }

            // Check whether the 10-minute reservation has actually expired.
            if (
                ! $lockedBooking->expires_at ||
                $lockedBooking->expires_at->isFuture()
            ) {
                return response()->json([
                    'status' => 'pending',
                    'message' => 'Your reservation has not expired yet.',
                ], 409);
            }

            // Mark the booking as expired.
            $lockedBooking->update([
                'booking_status' => 'expired',
            ]);

            return response()->json([
                'status' => 'expired',
                'message' => 'Your reservation has expired.',
            ]);
        });
    }


    public function pay(Booking $booking): RedirectResponse
    {
        // Make sure the logged-in customer owns this booking.
        abort_unless(
            (int) $booking->user_id === (int) Auth::id(),
            403
        );

        // Safely process the demo payment inside a transaction.
        $result = DB::transaction(function () use ($booking) {

            // Lock the booking row to prevent simultaneous updates.
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-check ownership using the latest database values.
            abort_unless(
                (int) $lockedBooking->user_id === (int) Auth::id(),
                403
            );

            // Only allow bookings that are waiting for payment.
            abort_unless(
                $lockedBooking->booking_status === 'pending' &&
                    $lockedBooking->payment_status === 'pending',
                404
            );

            // Check whether the reservation has expired.
            if (
                ! $lockedBooking->expires_at ||
                ! $lockedBooking->expires_at->isFuture()
            ) {
                $lockedBooking->update([
                    'booking_status' => 'expired',
                ]);

                return 'expired';
            }

            // Confirm the booking and generate a unique QR token.
            $lockedBooking->update([
                'booking_status' => 'confirmed',
                'payment_status' => 'paid',
                'qr_token' => (string) Str::uuid(),
            ]);

            return 'paid';
        });

        // Return expired bookings to seat selection.
        if ($result === 'expired') {
            return redirect()
                ->route('bookings.seats', $booking->showtime_id)
                ->with('error', 'Your reservation has expired. Please select your seats again.');
        }

        // Redirect the customer to their digital ticket.
        return redirect()
            ->route('bookings.ticket', $booking)
            ->with('success', 'Demo payment successful! Your booking is confirmed.');
    }

    public function fail(Booking $booking): RedirectResponse
    {
        // Make sure the logged-in customer owns this booking.
        abort_unless(
            (int) $booking->user_id === (int) Auth::id(),
            403
        );

        // Safely process the failed demo payment inside a transaction.
        $result = DB::transaction(function () use ($booking) {

            // Lock the booking row to prevent simultaneous updates.
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-check ownership using the latest database values.
            abort_unless(
                (int) $lockedBooking->user_id === (int) Auth::id(),
                403
            );

            // Only allow bookings that are waiting for payment.
            abort_unless(
                $lockedBooking->booking_status === 'pending' &&
                    $lockedBooking->payment_status === 'pending',
                404
            );

            // Check whether the reservation has expired.
            if (
                ! $lockedBooking->expires_at ||
                ! $lockedBooking->expires_at->isFuture()
            ) {
                $lockedBooking->update([
                    'booking_status' => 'expired',
                ]);

                return 'expired';
            }

            // Cancel the booking after failed demo payment.
            $lockedBooking->update([
                'booking_status' => 'cancelled',
                'payment_status' => 'failed',
            ]);

            return 'failed';
        });

        // Return expired bookings to seat selection.
        if ($result === 'expired') {
            return redirect()
                ->route('bookings.seats', $booking->showtime_id)
                ->with('error', 'Your reservation has expired. Please select your seats again.');
        }

        // Return the customer to seat selection after failed payment.
        return redirect()
            ->route('bookings.seats', $booking->showtime_id)
            ->with('error', 'Demo payment failed. Your reservation has been cancelled. Please try booking again.');
    }

    public function myTickets(): View
    {
        // Base query: only the logged-in customer's confirmed, paid bookings with a QR token.
        $baseQuery = Booking::where('user_id', Auth::id())
            ->where('booking_status', 'confirmed')
            ->where('payment_status', 'paid')
            ->whereNotNull('qr_token')
            ->with([
                'showtime.movie',
                'showtime.hall.cinema',
                'bookingSeats.seat',
            ]);

        // Upcoming tickets have not been collected yet (collected_at IS NULL).
        $upcomingTickets = (clone $baseQuery)
            ->whereNull('collected_at')
            ->latest()
            ->get();

        // History tickets have already been collected (collected_at IS NOT NULL).
        $historyTickets = (clone $baseQuery)
            ->whereNotNull('collected_at')
            ->orderByDesc('collected_at')
            ->latest('id')
            ->get();

        return view('customer.bookings.index', compact('upcomingTickets', 'historyTickets'));
    }

    public function showTicket(Booking $booking): View
    {
        // Make sure the logged-in customer owns this booking.
        abort_unless(
            (int) $booking->user_id === (int) Auth::id(),
            403
        );

        // Only confirmed and paid bookings with a QR token can display a ticket.
        abort_unless(
            $booking->booking_status === 'confirmed' &&
                $booking->payment_status === 'paid' &&
                ! empty($booking->qr_token),
            404
        );

        // Load all information needed for the digital ticket.
        $booking->load([
            'showtime.movie',
            'showtime.hall.cinema',
            'bookingSeats.seat.seatType',
        ]);

        // Generate the QR code using the booking's unique token.
        $qrCode = QrCode::size(250)
            ->margin(4)
            ->generate($booking->qr_token);

        return view('customer.bookings.ticket', compact('booking', 'qrCode'));
    }


    public function scanSuccess(Booking $booking): RedirectResponse
    {
        // Make sure the logged-in customer owns this booking.
        abort_unless(
            (int) $booking->user_id === (int) Auth::id(),
            403
        );

        // Safely process the ticket collection inside a transaction.
        $alreadyCollected = DB::transaction(function () use ($booking) {

            // Lock the booking row to prevent simultaneous collection.
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-check ownership using the latest database values.
            abort_unless(
                (int) $lockedBooking->user_id === (int) Auth::id(),
                403
            );

            // Only confirmed and paid bookings with a QR token are valid.
            abort_unless(
                $lockedBooking->booking_status === 'confirmed' &&
                    $lockedBooking->payment_status === 'paid' &&
                    ! empty($lockedBooking->qr_token),
                404
            );

            // Prevent collecting the same ticket more than once.
            if ($lockedBooking->collected_at !== null) {
                return true;
            }

            // Atomically mark the ticket as collected only if it is still valid and uncollected.
            $updated = Booking::whereKey($lockedBooking->id)
                ->where('user_id', Auth::id())
                ->where('booking_status', 'confirmed')
                ->where('payment_status', 'paid')
                ->whereNotNull('qr_token')
                ->whereNull('collected_at')
                ->update([
                    'collected_at' => now(),
                ]);

            return $updated === 0;
        });

        // Display an error if the ticket was already collected.
        if ($alreadyCollected) {
            return redirect()
                ->route('bookings.ticket', $booking)
                ->with('error', 'This ticket has already been collected.');
        }

        // Redirect back and trigger the centered success dialog.
        return redirect()
            ->route('bookings.ticket', $booking)
            ->with('scan_dialog', 'success');
    }


    public function scanFail(Booking $booking): RedirectResponse
    {
        // Make sure the logged-in customer owns this booking.
        abort_unless(
            (int) $booking->user_id === (int) Auth::id(),
            403
        );

        // Check the ticket safely inside a transaction.
        $alreadyCollected = DB::transaction(function () use ($booking) {

            // Lock the booking row while checking its status.
            $lockedBooking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Re-check ownership using the latest database values.
            abort_unless(
                (int) $lockedBooking->user_id === (int) Auth::id(),
                403
            );

            // Only confirmed and paid bookings with a QR token are valid.
            abort_unless(
                $lockedBooking->booking_status === 'confirmed' &&
                    $lockedBooking->payment_status === 'paid' &&
                    ! empty($lockedBooking->qr_token),
                404
            );

            // Check whether the ticket has already been collected.
            return $lockedBooking->collected_at !== null;
        });

        if ($alreadyCollected) {
            return redirect()
                ->route('bookings.ticket', $booking)
                ->with('error', 'This ticket has already been collected.');
        }

        // Simulate a failed scan without changing collected_at, and show the centered error dialog.
        return redirect()
            ->route('bookings.ticket', $booking)
            ->with('scan_dialog', 'failed');
    }
}

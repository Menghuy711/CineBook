<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Showtime;
use Illuminate\View\View;
use App\Models\Movie;
use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\CarbonImmutable;

class ShowtimeController extends Controller
{
    // ====== Display all showtimes =====

    public function index(): View
    {
        $showtimes = Showtime::with([
            'movie',
            'hall.cinema',
        ])
            ->withExists('bookings')
            ->orderBy('show_date')
            ->orderBy('start_time')
            ->get();

        return view('admin.showtimes.index', compact('showtimes'));
    }

    // ===== Show the form for creating a new showtime =====

    public function create(): View
    {
        $movies = Movie::orderBy('title')->get();

        $halls = Hall::with('cinema')
            ->orderBy('name')
            ->get();

        return view('admin.showtimes.create', compact('movies', 'halls'));
    }


    // ===== Store a newly created showtime =====
    public function store(Request $request): RedirectResponse
    {
        // Step 1: Validate the submitted information.
        $validated = $request->validate([
            'movie_id' => ['required', 'exists:movies,id'],
            'hall_id' => ['required', 'exists:halls,id'],
            'show_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
        ]);

        // Step 2: Start a database transaction.
        DB::transaction(function () use ($validated) {

            // Lock the hall row to prevent simultaneous scheduling conflicts.
            Hall::whereKey($validated['hall_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Get the selected movie.
            $movie = Movie::findOrFail($validated['movie_id']);

            // Calculate the new movie's occupied time, including cleaning.
            $newStart = CarbonImmutable::parse(
                $validated['show_date'] . ' ' . $validated['start_time']
            );

            $newEndWithCleaning = $newStart->addMinutes(
                (int) $movie->duration + 15
            );

            // Step 3: Get existing scheduled showtimes in the same hall and date.
            $scheduleDate = CarbonImmutable::parse($validated['show_date']);

            $existingShowtimes = Showtime::where('hall_id', $validated['hall_id'])
                ->whereDate('show_date', '>=', $scheduleDate->subDay()->toDateString())
                ->whereDate('show_date', '<=', $scheduleDate->addDay()->toDateString())
                ->where('status', 'scheduled')
                ->with('movie')
                ->get();

            // Step 4: Check for scheduling conflicts.
            foreach ($existingShowtimes as $existing) {

                $existingStart = CarbonImmutable::parse(
                    $existing->show_date->format('Y-m-d') . ' ' . $existing->start_time
                );

                $existingEndWithCleaning = $existingStart->addMinutes(
                    (int) $existing->movie->duration + 15
                );

                // Check whether the two occupied time periods overlap.
                if (
                    $newStart->lt($existingEndWithCleaning) &&
                    $existingStart->lt($newEndWithCleaning)
                ) {
                    throw ValidationException::withMessages([
                        'start_time' => 'This hall already has a conflicting showtime. Please choose another time with at least 15 minutes of cleaning time.',
                    ]);
                }
            }

            // Step 5: Save the new showtime.
            Showtime::create([
                'movie_id' => $validated['movie_id'],
                'hall_id' => $validated['hall_id'],
                'show_date' => $validated['show_date'],
                'start_time' => $validated['start_time'],
                'status' => 'scheduled',
            ]);
        });

        return redirect()
            ->route('showtimes.index')
            ->with('success', 'Showtime created successfully!');
    }

    // ===== Show the form for editing a showtime =====

    public function edit(Showtime $showtime): View
    {
        // Load booking existence flag for informational warning in the edit view.
        $showtime->loadExists('bookings');

        // Get all movies for the movie dropdown.
        $movies = Movie::orderBy('title')->get();

        // Get all halls with their cinema information.
        $halls = Hall::with('cinema')
            ->orderBy('name')
            ->get();

        // Display the edit page.
        return view('admin.showtimes.edit', compact(
            'showtime',
            'movies',
            'halls'
        ));
    }


    // ===== Update an existing showtime =====
    public function update(Request $request, Showtime $showtime): RedirectResponse
    {
        // Step 1: Validate the submitted information.
        $validated = $request->validate([
            'movie_id' => ['required', 'exists:movies,id'],
            'hall_id' => ['required', 'exists:halls,id'],
            'show_date' => ['required', 'date_format:Y-m-d'],
            'start_time' => ['required', 'date_format:H:i'],
        ]);

        // Step 2: Start a database transaction.
        DB::transaction(function () use ($validated, $showtime) {

            // Lock the showtime row first.
            $lockedShowtime = Showtime::whereKey($showtime->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Get both the original hall ID and the new hall ID.
            $hallIds = collect([
                $lockedShowtime->hall_id,
                $validated['hall_id'],
            ])
                ->unique()
                ->sort()
                ->values();

            // Lock both halls in ascending ID order.
            Hall::whereIn('id', $hallIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            // Step 3: Protect existing booking history.
            if ($lockedShowtime->bookings()->exists()) {
                throw ValidationException::withMessages([
                    'movie_id' => 'This showtime already has bookings. Its movie, hall, date, and start time cannot be changed.',
                ]);
            }

            // Get the selected movie.
            $movie = Movie::findOrFail($validated['movie_id']);

            // Calculate the new showtime's occupied period.
            $newStart = CarbonImmutable::parse(
                $validated['show_date'] . ' ' . $validated['start_time']
            );

            $newEndWithCleaning = $newStart->addMinutes(
                (int) $movie->duration + 15
            );


            // Step 4: Find other scheduled showtimes around the selected date.
            $scheduleDate = CarbonImmutable::parse($validated['show_date']);

            $existingShowtimes = Showtime::with('movie')
                ->where('hall_id', $validated['hall_id'])
                ->whereDate('show_date', '>=', $scheduleDate->subDay()->toDateString())
                ->whereDate('show_date', '<=', $scheduleDate->addDay()->toDateString())
                ->where('status', 'scheduled')
                ->where('id', '!=', $showtime->id)
                ->get();

            // Step 5: Check for scheduling conflicts.
            foreach ($existingShowtimes as $existing) {

                $existingStart = CarbonImmutable::parse(
                    $existing->show_date->format('Y-m-d') . ' ' . $existing->start_time
                );

                $existingEndWithCleaning = $existingStart->addMinutes(
                    (int) $existing->movie->duration + 15
                );

                if (
                    $newStart->lt($existingEndWithCleaning) &&
                    $existingStart->lt($newEndWithCleaning)
                ) {
                    throw ValidationException::withMessages([
                        'start_time' => 'This hall already has a conflicting showtime. Please choose another time with at least 15 minutes of cleaning time.',
                    ]);
                }
            }

            // Step 6: Update the showtime.
            $lockedShowtime->update([
                'movie_id' => $validated['movie_id'],
                'hall_id' => $validated['hall_id'],
                'show_date' => $validated['show_date'],
                'start_time' => $validated['start_time'],
            ]);
        });

        return redirect()
            ->route('showtimes.index')
            ->with('success', 'Showtime updated successfully!');
    }

    // ===== Delete or cancel a showtime =====
    public function destroy(Showtime $showtime): RedirectResponse
    {
        $result = DB::transaction(function () use ($showtime) {

            // Lock the showtime row before checking booking history.
            $lockedShowtime = Showtime::whereKey($showtime->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Check whether this showtime has booking history.
            if ($lockedShowtime->bookings()->exists()) {

                // Do not re-cancel an already cancelled showtime.
                if ($lockedShowtime->status === 'cancelled') {
                    return 'already_cancelled';
                }

                // Preserve booking history by cancelling the showtime.
                $lockedShowtime->update([
                    'status' => 'cancelled',
                ]);

                return 'cancelled';
            }

            // No bookings exist, so permanent deletion is safe.
            $lockedShowtime->delete();

            return 'deleted';
        });

        if ($result === 'already_cancelled') {
            return redirect()
                ->route('showtimes.index')
                ->with('error', 'This showtime is already cancelled.');
        }

        if ($result === 'cancelled') {
            return redirect()
                ->route('showtimes.index')
                ->with('success', 'Showtime cancelled successfully! Booking history has been preserved.');
        }

        return redirect()
            ->route('showtimes.index')
            ->with('success', 'Showtime deleted successfully!');
    }
}

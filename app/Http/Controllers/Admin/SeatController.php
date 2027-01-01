<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Seat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SeatController extends Controller
{
    // ----- DISPLAY SEATS BY HALL (MAP + LIST) -----
    public function index(Request $request): View
    {
        $halls = Hall::with(['cinema', 'seatType'])
            ->withCount([
                'seats',
                'seats as active_seats_count' => fn($query) => $query->where('status', 'active'),
                'seats as inactive_seats_count' => fn($query) => $query->where('status', 'inactive'),
            ])
            ->orderBy('cinema_id')
            ->orderBy('name')
            ->get();

        // Select the requested hall, or default to the first hall that already has seats.
        $requestedHallId = $request->integer('hall_id');
        $selectedHall = $halls->firstWhere('id', $requestedHallId)
            ?? $halls->firstWhere('seats_count', '>', 0)
            ?? $halls->first();

        $seats = collect();
        $seatRows = collect();

        if ($selectedHall) {
            $seats = Seat::withExists('bookingSeats')
                ->where('hall_id', $selectedHall->id)
                ->orderBy('seat_row')
                ->orderBy('seat_number')
                ->get();

            $seatRows = $seats->groupBy('seat_row');
        }

        $totalSeats = $halls->sum('seats_count');
        $activeSeats = $halls->sum('active_seats_count');
        $inactiveSeats = $halls->sum('inactive_seats_count');

        $activeView = $request->query('view') === 'list' ? 'list' : 'map';
        $requestedFilter = $request->query('status_filter');
        $activeStatusFilter = in_array($requestedFilter, ['active', 'inactive'], true)
            ? $requestedFilter
            : 'all';

        return view('admin.seats.index', compact(
            'halls',
            'selectedHall',
            'seats',
            'seatRows',
            'totalSeats',
            'activeSeats',
            'inactiveSeats',
            'activeView',
            'activeStatusFilter',
        ));
    }

    // ----- SHOW SEAT GENERATION FORM -----
    public function create(Request $request): View
    {
        // Only show halls that do not have seats yet.
        $halls = Hall::with(['cinema', 'seatType'])
            ->whereDoesntHave('seats')
            ->orderBy('cinema_id')
            ->orderBy('name')
            ->get();

        $selectedHallId = $request->integer('hall_id') ?: null;

        return view('admin.seats.create', compact('halls', 'selectedHallId'));
    }


    // ----- GENERATE SEATS -----
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hall_id' => ['required', 'exists:halls,id'],
            'rows' => ['required', 'integer', 'min:1', 'max:26'],
            'seats_per_row' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $hallId = $validated['hall_id'];

        DB::transaction(function () use ($hallId, $validated) {

            // Lock the selected hall while generating seats.
            $hall = Hall::whereKey($hallId)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent generating seats more than once.
            if ($hall->seats()->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'hall_id' => 'This hall already has seats. Seat generation is not allowed again.',
                ]);
            }

            $seats = [];

            for ($row = 0; $row < $validated['rows']; $row++) {
                $rowLetter = chr(65 + $row);

                for ($number = 1; $number <= $validated['seats_per_row']; $number++) {
                    $seats[] = [
                        'hall_id' => $hall->id,
                        'seat_type_id' => $hall->seat_type_id,
                        'seat_row' => $rowLetter,
                        'seat_number' => $number,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            Seat::insert($seats);
        });

        return redirect()
            ->route('seats.index', ['hall_id' => $hallId])
            ->with('success', 'Seats generated successfully!');
    }


    // ----- SHOW EDIT SEAT FORM -----
    public function edit(Seat $seat): View
    {
        $seat->load([
            'hall.cinema',
            'hall.seatType',
        ]);

        return view('admin.seats.edit', compact('seat'));
    }


    // ----- UPDATE SEAT STATUS -----
    public function update(Request $request, Seat $seat): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,inactive'],
        ]);

        DB::transaction(function () use ($seat, $validated) {

            // Lock the seat while checking and updating its status.
            $lockedSeat = Seat::whereKey($seat->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only check upcoming bookings when deactivating a seat.
            if ($validated['status'] === 'inactive') {

                $hasUpcomingBookings = $lockedSeat->bookingSeats()
                    ->whereHas('booking', function ($bookingQuery) {
                        $bookingQuery
                            ->where(function ($statusQuery) {
                                $statusQuery
                                    ->where('booking_status', 'confirmed')
                                    ->orWhere(function ($pendingQuery) {
                                        $pendingQuery
                                            ->where('booking_status', 'pending')
                                            ->whereNotNull('expires_at')
                                            ->where('expires_at', '>', now());
                                    });
                            })
                            ->whereHas('showtime', function ($showtimeQuery) {
                                $showtimeQuery
                                    ->where('status', 'scheduled')
                                    ->where(function ($dateQuery) {
                                        $dateQuery
                                            ->whereDate('show_date', '>', today())
                                            ->orWhere(function ($todayQuery) {
                                                $todayQuery
                                                    ->whereDate('show_date', today())
                                                    ->whereTime('start_time', '>', now()->format('H:i:s'));
                                            });
                                    });
                            });
                    })
                    ->exists();

                if ($hasUpcomingBookings) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'status' => 'This seat cannot be deactivated because it has upcoming bookings. Please resolve those bookings first.',
                    ]);
                }
            }

            // Update the seat status.
            $lockedSeat->update([
                'status' => $validated['status'],
            ]);
        });

        return redirect()
            ->route('seats.index', $this->indexRedirectParams($request, $seat->hall_id))
            ->with('success', 'Seat status updated successfully!');
    }


    // ----- DELETE SEAT -----
    public function destroy(Request $request, Seat $seat): RedirectResponse
    {
        $hallId = $seat->hall_id;

        // Protect seats that have booking history.
        if ($seat->bookingSeats()->exists()) {
            return redirect()
                ->route('seats.index', $this->indexRedirectParams($request, $hallId))
                ->with('error', 'This seat cannot be deleted because it has booking history.');
        }

        $seat->delete();

        return redirect()
            ->route('seats.index', $this->indexRedirectParams($request, $hallId))
            ->with('success', 'Seat deleted successfully!');
    }


    // ----- BUILD SAFE INDEX REDIRECT PARAMETERS -----
    private function indexRedirectParams(Request $request, int $hallId): array
    {
        $params = ['hall_id' => $hallId];

        if ($request->input('view') === 'list') {
            $params['view'] = 'list';

            $statusFilter = $request->input('status_filter');
            if (in_array($statusFilter, ['active', 'inactive'], true)) {
                $params['status_filter'] = $statusFilter;
            }
        }

        return $params;
    }
}

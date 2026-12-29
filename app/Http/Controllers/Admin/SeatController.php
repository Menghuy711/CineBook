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
                'seats as active_seats_count' => fn ($query) => $query->where('status', 'active'),
                'seats as inactive_seats_count' => fn ($query) => $query->where('status', 'inactive'),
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

        return view('admin.seats.index', compact(
            'halls',
            'selectedHall',
            'seats',
            'seatRows',
            'totalSeats',
            'activeSeats',
            'inactiveSeats',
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
            'seats_per_row' => ['required', 'integer', 'min:1'],
        ]);

        $hall = Hall::findOrFail($validated['hall_id']);

        // Prevent generating seats more than once.
        if ($hall->seats()->exists()) {
            return redirect()
                ->route('seats.create')
                ->withErrors([
                    'hall_id' => 'This hall already has seats. Seat generation is not allowed again.',
                ])
                ->withInput();
        }

        DB::transaction(function () use ($hall, $validated) {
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
            ->route('seats.index', ['hall_id' => $hall->id])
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

        // Only the status can be changed.
        $seat->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('seats.index', ['hall_id' => $seat->hall_id])
            ->with('success', 'Seat status updated successfully!');
    }

    // ----- DELETE SEAT -----
    public function destroy(Seat $seat): RedirectResponse
    {
        $hallId = $seat->hall_id;

        // Protect seats that have booking history.
        if ($seat->bookingSeats()->exists()) {
            return redirect()
                ->route('seats.index', ['hall_id' => $hallId])
                ->with('error', 'This seat cannot be deleted because it has booking history.');
        }

        $seat->delete();

        return redirect()
            ->route('seats.index', ['hall_id' => $hallId])
            ->with('success', 'Seat deleted successfully!');
    }
}

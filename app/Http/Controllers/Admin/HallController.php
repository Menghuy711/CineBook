<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Cinema;
use App\Models\SeatType;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class HallController extends Controller
{
    // ----- Display All Halls -----
    public function index(): View
    {
        $halls = Hall::with(['cinema', 'seatType'])
            ->latest()
            ->get();

        return view('admin.halls.index', compact('halls'));
    }

    // ----- Create Hall -----
    public function create(): View
    {
        $cinemas = Cinema::orderBy('name')->get();
        $seatTypes = SeatType::orderBy('base_price')->get();

        return view('admin.halls.create', compact(
            'cinemas',
            'seatTypes'
        ));
    }

    // ----- Store New Hall -----
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cinema_id' => ['required', 'exists:cinemas,id'],
            'seat_type_id' => ['required', 'exists:seat_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'screening_format' => [
                'required',
                'in:2D,3D,4DX,ScreenX,IMAX',
            ],
        ]);

        Hall::create($validated);

        return redirect()
            ->route('halls.index')
            ->with('success', 'Hall created successfully!');
    }

    // ----- Edit Existing Hall -----
    public function edit(Hall $hall): View
    {
        $cinemas = Cinema::orderBy('name')->get();
        $seatTypes = SeatType::orderBy('base_price')->get();

        return view('admin.halls.edit', compact(
            'hall',
            'cinemas',
            'seatTypes'
        ));
    }


    // ----- Update Hall -----
    public function update(Request $request, Hall $hall): RedirectResponse
    {
        $validated = $request->validate([
            'cinema_id' => ['required', 'exists:cinemas,id'],
            'seat_type_id' => ['required', 'exists:seat_types,id'],
            'name' => ['required', 'string', 'max:255'],
            'screening_format' => [
                'required',
                'in:2D,3D,4DX,ScreenX,IMAX',
            ],
        ]);

        $seatTypeChangeBlocked = DB::transaction(function () use ($hall, $validated) {

            // Lock the hall while checking and updating it.
            $lockedHall = Hall::whereKey($hall->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent changing seat type if seats already exist.
            if (
                $lockedHall->seats()->exists() &&
                (int) $validated['seat_type_id'] !== (int) $lockedHall->seat_type_id
            ) {
                return true;
            }

            // Update hall information.
            $lockedHall->update($validated);

            return false;
        });

        if ($seatTypeChangeBlocked) {
            return redirect()
                ->route('halls.edit', $hall)
                ->withErrors([
                    'seat_type_id' => 'You cannot change the seat type because this hall already has seats.',
                ]);
        }

        return redirect()
            ->route('halls.index')
            ->with('success', 'Hall updated successfully!');
    }


    // ----- Delete Hall -----
    public function destroy(Hall $hall): RedirectResponse
    {
        // Prevent deletion if the hall has existing seats.
        if ($hall->seats()->exists()) {
            return redirect()
                ->route('halls.index')
                ->with('error', 'This hall cannot be deleted because it has existing seats.');
        }

        // Prevent deletion if the hall has existing showtimes.
        if ($hall->showtimes()->exists()) {
            return redirect()
                ->route('halls.index')
                ->with('error', 'This hall cannot be deleted because it has existing showtimes.');
        }

        $hall->delete();

        return redirect()
            ->route('halls.index')
            ->with('success', 'Hall deleted successfully!');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Seat;
use App\Models\SeatType;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeatController extends Controller
{
    // ----- DISPLAY ALL SEATS -----
    public function index(): View
    {
        $seats = Seat::with(['hall', 'seatType'])
            ->latest()
            ->get();

        $halls = Hall::all();

        $seatTypes = SeatType::all();

        return view('admin.seats.index', compact(
            'seats',
            'halls',
            'seatTypes'
        ));
    }
    // ----- SHOW SEAT GENERATION FORM -----
public function create(): View
{
    $halls = Hall::all();

    $seatTypes = SeatType::all();

    return view('admin.seats.create', compact(
        'halls',
        'seatTypes'
    ));
}
}
<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Showtime;
use Illuminate\View\View;

class ShowtimeController extends Controller
{
    public function index(): View
    {
        // Get scheduled showtimes that have not started yet.
        $showtimes = Showtime::with([
            'movie',
            'hall.cinema',
        ])
            ->where('status', 'scheduled')
            ->whereDate('show_date', '>=', today())
            ->orderBy('show_date')
            ->orderBy('start_time')
            ->get()
            ->filter(function ($showtime) {
                $showtimeDateTime = \Carbon\Carbon::parse(
                    $showtime->show_date->format('Y-m-d') . ' ' . $showtime->start_time
                );

                return $showtimeDateTime->isFuture();
            });

        return view('customer.showtimes.index', compact('showtimes'));
    }
}

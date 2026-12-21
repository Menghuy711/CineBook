<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['movie_id', 'hall_id', 'show_date', 'start_time', 'status'])]
class Showtime extends Model
{
    protected function casts(): array
    {
        return [
            'show_date' => 'date',
        ];
    }

    // ---- MOVIE ----
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    // ---- HALL ----
    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class);
    }

    // ---- BOOKINGS ----
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}

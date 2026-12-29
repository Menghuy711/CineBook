<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['cinema_id', 'seat_type_id', 'name', 'screening_format'])]
class Hall extends Model
{
    // ----- CINEMA --------
    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    // ----- SEAT TYPE -----
    public function seatType(): BelongsTo
    {
        return $this->belongsTo(SeatType::class);
    }

    // ----- SEATS --------
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    // ----- SHOWTIMES -----
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}

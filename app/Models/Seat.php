<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'hall_id',
    'seat_type_id',
    'seat_row',
    'seat_number',
    'status',
])]
class Seat extends Model
{
    // ----- SEAT TYPE -----
    public function seatType(): BelongsTo
    {
        return $this->belongsTo(SeatType::class);
    }
    // ----- HALL -----
    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class);
    }

    // ----- BOOKING SEATS -----
    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }
}

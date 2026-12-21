<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['booking_id', 'seat_id', 'ticket_price'])]
class BookingSeat extends Model
{
    protected function casts(): array
    {
        return [
            'ticket_price' => 'decimal:2',
        ];
    }

    // ----- BOOKING -----
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // ----- SEAT -----
    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}

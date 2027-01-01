<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable([
    'booking_reference',
    'user_id',
    'showtime_id',
    'total_amount',
    'booking_status',
    'payment_status',
    'payment_method',
    'expires_at',
    'qr_token',
    'collected_at',
])]

class Booking extends Model
{
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'collected_at' => 'datetime',
        ];
    }

    // ----- USER -----
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ----- SHOWTIME -----
    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    // ----- BOOKING SEATS -----
    public function bookingSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }
}

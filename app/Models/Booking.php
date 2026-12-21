<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['booking_reference', 'user_id', 'showtime_id', 'total_amount', 'booking_status', 'payment_status', 'payment_method'])]
class Booking extends Model
{
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }
}

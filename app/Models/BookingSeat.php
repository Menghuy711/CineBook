<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['booking_id', 'seat_id', 'ticket_price'])]
class BookingSeat extends Model
{
    protected function casts(): array
    {
        return [
            'ticket_price' => 'decimal:2',
        ];
    }
}

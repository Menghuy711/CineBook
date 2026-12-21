<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['hall_id', 'seat_type_id', 'seat_row', 'seat_number'])]
class Seat extends Model
{
    // ----- SEAT TYPE -----
    public function seatType(): BelongsTo
    {
        return $this->belongsTo(SeatType::class);
    }
}

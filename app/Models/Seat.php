<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['hall_id', 'seat_type_id', 'seat_row', 'seat_number'])]
class Seat extends Model
{
    //
}

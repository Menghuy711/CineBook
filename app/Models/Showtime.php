<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['movie_id', 'hall_id', 'show_date', 'start_time', 'status'])]
class Showtime extends Model
{
    protected function casts(): array
    {
        return [
            'show_date' => 'date',
        ];
    }
}

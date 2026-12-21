<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'genre', 'duration', 'release_date', 'poster'])]
class Movie extends Model
{
    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description', 'genre', 'duration', 'release_date', 'poster'])]
class Movie extends Model
{
    protected function casts(): array
    {
        return [
            'release_date' => 'date',
        ];
    }

    // ----- SHOWTIMES -----
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['cinema_id', 'name', 'screening_format'])]
class Hall extends Model
{
    // ----- CINEMA --------
    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    // ----- SEATS --------
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    // ----- SHOWTIMES -----
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }
}

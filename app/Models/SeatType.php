<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'base_price'])]
class SeatType extends Model
{
    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
        ];
    }

    // ----- SEATS -----
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    // ----- HALLS -----
    public function halls(): HasMany
    {
        return $this->hasMany(Hall::class);
    }
}

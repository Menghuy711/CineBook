<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'address',
    'city',
    'phone',
    'opening_time',
    'closing_time',
    'google_map_link',
])]
class Cinema extends Model
{
    // One cinema has many halls
    public function halls(): HasMany
    {

        return $this->hasMany(Hall::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'base_price'])]
class SeatType extends Model
{
    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
        ];
    }
}

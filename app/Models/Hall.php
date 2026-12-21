<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['cinema_id', 'name', 'screening_format'])]
class Hall extends Model
{
    //
}

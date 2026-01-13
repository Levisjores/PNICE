<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Citizen extends Model
{
    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'date_of_birth',
        'place_of_birth',
        'gender',
        'national_id',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hopital extends Model
{
    protected $fillable = [
        'id',
        'hospital_name',
        'region',
        'departement',
        'arrondissement',
        'responsable_name',
        'date_of_birth',
        'place_of_birth',
        'gender',
        'national_id',
    ];
}

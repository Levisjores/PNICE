<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arrondissement extends Model
{
    protected $fillable = [
        'id',
        'nom_arrondissement',
        'departement_id',
        'region_id'
    ];
}

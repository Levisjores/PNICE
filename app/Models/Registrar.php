<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registrar extends Model
{
    protected $fillable = [
        'id',
        'name',
        'office_location',
        'user_id',
        'civil_status_office_id',
    ];
}

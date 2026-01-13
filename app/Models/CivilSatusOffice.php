<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CivilSatusOffice extends Model
{
    protected $table = 'civil_status_offices';

    protected $fillable = [
        'id',
        'office_name',
        'office_location',
        'contact_number',
        'code',
        // Add other relevant fields here
    ];
}

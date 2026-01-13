<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeathCertificate extends Model
{
    protected $fillable = [
        'id',
        'certificate_number',
        'citizen_id',
        'date_of_death',
        'place_of_death',
        'cause_of_death',
        'qr_code',
        'registrar_id',
    ];
}

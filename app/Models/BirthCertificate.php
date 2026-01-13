<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthCertificate extends Model
{
    protected $fillable = [
        'id',
        'certificate_number',
        'citizen_id',
        'father_id',
        'mother_id',
        'date_of_birth',
        'place_of_birth',
        'qr_code',
        'registrar_id'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MariageCertificate extends Model
{
    protected $fillable = [
        'id',
        'certificate_number',
        'husband_id',
        'wife_id',
        'date_of_marriage',
        'place_of_marriage',
        'qr_code',
        'registrar_id',
    ];
}

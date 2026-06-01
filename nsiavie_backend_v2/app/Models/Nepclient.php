<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nepclient extends Model
{
    protected $table = 'nep_clients';
    protected $fillable = [
        'MSISDN', 'GENDER', 'BIRTHDATE', 'TITLE', 'FIRST_NAME','LAST_NAME',
    ];
}

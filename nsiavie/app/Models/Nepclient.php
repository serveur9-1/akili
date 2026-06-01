<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nepclient extends Model
{
    use HasFactory;

    protected $table = 'nep_clients';
    protected $fillable = [
        'MSISDN', 'GENDER', 'BIRTH_DATE', 'TITLE', 'FIRST_NAME','LAST_NAME', 
    ];
}

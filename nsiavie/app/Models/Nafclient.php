<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nafclient extends Model
{
    use HasFactory;

    protected $table = 'naf_clients';
    protected $fillable = [
        'MSISDN', 'GENDER', 'BIRTHDATE', 'TITLE', 'FIRST_NAME','LAST_NAME', 
    ];
}

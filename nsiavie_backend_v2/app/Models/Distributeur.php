<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributeur extends Model
{
    protected $table = 'merchant';
    protected $fillable = [
        'noms_prenoms', 'phoneNo', 'commission', 'id_equipe', 'type_merchant', 'status'
    ];
}

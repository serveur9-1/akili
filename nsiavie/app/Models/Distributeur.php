<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distributeur extends Model
{
    use HasFactory;

    protected $table = 'merchant';
    protected $fillable = [
        'noms_prenoms', 'phoneNo', 'commission', 'id_equipe', 'type_merchant', 'status'
    ];
}

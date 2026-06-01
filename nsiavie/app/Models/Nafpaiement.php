<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nafpaiement extends Model
{
    use HasFactory;

    protected $table = 'naf_paiements';
    protected $fillable = [
        'ID_SOUSCRIPTION', 'MONTANT_PAIEMENT', 'DATE_PAIEMENT', 'REFERENCE_PAIEMENT', 'ETAT_PAIEMENT', 
    ];
}

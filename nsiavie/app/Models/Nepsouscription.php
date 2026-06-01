<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nepsouscription extends Model
{
    use HasFactory;

    protected $table = 'nep_souscriptions';
    protected $fillable = [
        'ID_CLIENT',
        'ID_BENEFICIAIRE', 
        'MONTANT_SOUSCRIPTION', 
        'DATE_SOUSCRIPTION', 
        'ETAT_SOUSCRIPTION', 
        'REFERENCE_SOUSCRIPTION', 
        'PROCHAIN_PAIEMENT', 
        'NUMERO_POLICE', 
    ];
}

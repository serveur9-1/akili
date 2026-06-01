<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Neppaiement extends Model
{
    protected $table = 'nep_paiements';
    protected $fillable = [
        'ID_SOUSCRIPTION', 'MONTANT_PAIEMENT', 'DATE_PAIEMENT', 'REFERENCE_PAIEMENT', 'ETAT_PAIEMENT', 
    ];
}

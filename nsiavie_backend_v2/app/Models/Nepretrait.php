<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DateTime;
use Carbon\Carbon;

class Nepretrait extends Model
{
    protected $table = 'nep_retraits';
    protected $fillable = [
        'ID_SOUSCRIPTION', 'MONTANT_RETRAIT', 'DATE_RETRAIT', 'REFERENCE_RETRAIT',
    ];
    public $timestamps = false;

    public function generateReference( $produit, $action, $msisdn)
    {
        $now = Carbon::now();
        $reference = "MQASH_".$msisdn."_".$produit."_".$action."_".$now->year."".$now->month."".$now->day."".$now->hour."".$now->minute."".$now->second;
        return $reference;
    }
}

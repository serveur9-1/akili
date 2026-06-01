<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantsTransactions extends Model
{
    use HasFactory;

    protected $table = 'merchant_transactions';
    protected $fillable = [
        'id_client', 'id_merchant', 'reference_transaction', 'etat_transaction', 'montant_transaction', 'date_transaction'
    ];
}

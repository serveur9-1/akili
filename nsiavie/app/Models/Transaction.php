<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'factures';
    protected $fillable = [
        'REFERENCE', 'AMOUNT', 'MSISDN', 'BILLMAP_TRANSACTION_ID', 'EWP_TRANSACTION_ID', 'RESPONSE_CODE', 'RESPONSE_MESSAGE', 
    ];
}

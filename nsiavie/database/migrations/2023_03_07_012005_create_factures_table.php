<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->increments('ID_FACTURE');
            $table->string('REFERENCE', 50);
            $table->string('AMOUNT', 50);
            $table->string('MSISDN', 50);
            $table->string('BILLMAP_TRANSACTION_ID', 50);
            $table->string('EWP_TRANSACTION_ID', 50);
            $table->string('RESPONSE_CODE', 50);
            $table->string('RESPONSE_MESSAGE');
            $table->string('Date_transaction', 15);
            $table->string('prime', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factures');
    }
};

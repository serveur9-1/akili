<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFacturesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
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
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('factures');
    }
}

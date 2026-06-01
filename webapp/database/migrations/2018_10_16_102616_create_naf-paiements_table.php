<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNafPaiementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('naf_paiements', function (Blueprint $table) {
            $table->increments('ID_PAIEMENT');
            $table->integer('ID_SOUSCRIPTION', 11);
            $table->bigInteger('MONTANT_PAIEMENT', 20);
            $table->date('DATE_PAIEMENT');
            $table->string('REFERENCE_PAIEMENT', 50);
            $table->string('ETAT_PAIEMENT', 50);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('naf_paiements');
    }
}

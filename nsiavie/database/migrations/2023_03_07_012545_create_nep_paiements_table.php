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
        Schema::create('nep_paiements', function (Blueprint $table) {
            $table->increments('ID_PAIEMENT');
            $table->integer('ID_SOUSCRIPTION')->length(11);
            $table->bigInteger('MONTANT_PAIEMENT')->length(20);
            $table->date('DATE_PAIEMENT');
            $table->string('REFERENCE_PAIEMENT', 50);
            $table->string('ETAT_PAIEMENT', 50);
            $table->string('prime', 50);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nep_paiements');
    }
};

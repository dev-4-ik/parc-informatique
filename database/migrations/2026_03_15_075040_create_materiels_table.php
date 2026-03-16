<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->string('numero_serie')->unique();
            $table->enum('type', ['ordinateur', 'ecran', 'imprimante']);
            $table->string('marque');
            $table->date('date_achat');
            $table->string('lieu_achat')->nullable();
            $table->decimal('prix_achat', 10, 2)->nullable();
            $table->boolean('contrat_maintenance')->default(false);
            $table->integer('duree_maintenance')->nullable()->comment('en mois');
            $table->string('lieu_affectation');
            $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materiels');
    }
};

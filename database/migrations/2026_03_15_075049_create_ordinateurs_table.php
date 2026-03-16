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
        Schema::create('ordinateurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('materiel_id')->constrained()->onDelete('cascade');
            $table->string('ram')->nullable();          // ex: 8GB, 16GB
            $table->string('processeur')->nullable();   // ex: Intel Core i5
            $table->string('cadence')->nullable();      // ex: 2.4 GHz
            $table->string('disque_dur')->nullable();   // ex: 256GB SSD
            $table->string('carte_reseau')->nullable();
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordinateurs');
    }
};

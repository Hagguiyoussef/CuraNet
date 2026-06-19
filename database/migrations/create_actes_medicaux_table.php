<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('actes_medicaux', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('libelle');
            $table->string('categorie')->nullable(); // consultation, acte technique, etc.
            $table->decimal('tarif_total', 8, 3)->default(0);     // in DT
            $table->decimal('tarif_cnam', 8, 3)->default(0);      // CNAM share
            $table->decimal('tarif_patient', 8, 3)->default(0);   // patient share
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actes_medicaux');
    }
};
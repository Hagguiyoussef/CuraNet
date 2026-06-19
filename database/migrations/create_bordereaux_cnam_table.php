<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bordereaux_cnam', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->date('periode_debut');
            $table->date('periode_fin');
            $table->integer('nb_actes')->default(0);
            $table->decimal('montant_total', 10, 3)->default(0);
            $table->decimal('montant_cnam', 10, 3)->default(0);
            $table->decimal('montant_patient', 10, 3)->default(0);
            $table->enum('statut', ['brouillon', 'soumis', 'accepté', 'rejeté'])->default('brouillon');
            $table->date('date_soumission')->nullable();
            $table->string('reference_cnam')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bordereaux_cnam');
    }
};
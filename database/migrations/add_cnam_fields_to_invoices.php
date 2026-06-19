<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->boolean('is_tiers_payant')->default(false)->after('status');
            $table->string('code_acte', 10)->nullable()->after('is_tiers_payant');
            $table->decimal('montant_cnam', 8, 3)->default(0)->after('code_acte');
            $table->decimal('montant_patient', 8, 3)->default(0)->after('montant_cnam');
            $table->decimal('timbre_fiscal', 8, 3)->default(1.000)->after('montant_patient');
            $table->decimal('retenue_source', 8, 3)->default(0)->after('timbre_fiscal');
            $table->boolean('cnam_declared')->default(false)->after('retenue_source');
            $table->date('cnam_declared_at')->nullable()->after('cnam_declared');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'is_tiers_payant', 'code_acte', 'montant_cnam',
                'montant_patient', 'timbre_fiscal', 'retenue_source',
                'cnam_declared', 'cnam_declared_at'
            ]);
        });
    }
};
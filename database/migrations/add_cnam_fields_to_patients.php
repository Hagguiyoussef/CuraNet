<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('cnam_number', 13)->nullable()->after('blood_type');
            $table->enum('cnam_regime', ['CNSS', 'CNRPS', 'privé', 'autre'])->default('CNSS')->after('cnam_number');
            $table->boolean('is_cnam')->default(false)->after('cnam_regime');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['cnam_number', 'cnam_regime', 'is_cnam']);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('code_conventionnel', 20)->nullable()->after('bio');
            $table->string('specialite_cnam', 10)->nullable()->after('code_conventionnel');
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['code_conventionnel', 'specialite_cnam']);
        });
    }
};
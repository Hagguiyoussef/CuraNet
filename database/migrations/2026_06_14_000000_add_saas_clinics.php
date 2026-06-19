<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $tenantTables = [
        'users',
        'patients',
        'doctors',
        'appointments',
        'medical_records',
        'medicines',
        'prescriptions',
        'invoices',
        'bordereaux_cnam',
        'actes_medicaux',
    ];

    public function up(): void
    {
        Schema::create('clinics', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('plan')->default('trial');
            $table->timestamp('trial_ends_at')->nullable();
            $table->string('billing_status')->default('trialing');
            $table->timestamps();
        });

        $defaultClinicId = DB::table('clinics')->insertGetId([
            'name' => 'CuraNet Clinic',
            'slug' => 'curanet-clinic',
            'plan' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'billing_status' => 'trialing',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach ($this->tenantTables as $tableName) {
            if (!Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'clinic_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('clinic_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            });

            DB::table($tableName)->whereNull('clinic_id')->update(['clinic_id' => $defaultClinicId]);
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tenantTables) as $tableName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'clinic_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('clinic_id');
            });
        }

        Schema::dropIfExists('clinics');
    }
};

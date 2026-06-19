<?php

use App\Models\Clinic;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up(): void
    {
        $clinic = Clinic::query()
            ->where('slug', 'clinique-hannibal')
            ->orWhere('name', 'like', '%Hannibal%')
            ->orWhere('brand_name', 'like', '%Hannibal%')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->users()->with('roles')->get()->each(function ($user) {
            $roles = $user->roles->pluck('name')->all();

            if (in_array('admin', $roles, true)) {
                $user->forceFill(['name' => 'Admin Hannibal'])->save();
                return;
            }

            if (in_array('receptionist', $roles, true)) {
                $user->forceFill(['name' => 'Receptionist Hannibal'])->save();
                return;
            }

            if (in_array('pharmacist', $roles, true)) {
                $user->forceFill(['name' => 'Pharmacist Hannibal'])->save();
                return;
            }

            if (in_array('doctor', $roles, true) && str_starts_with($user->name, 'Dr.')) {
                return;
            }
        });
    }

    public function down(): void
    {
        $clinic = Clinic::query()
            ->where('slug', 'clinique-hannibal')
            ->orWhere('name', 'like', '%Hannibal%')
            ->orWhere('brand_name', 'like', '%Hannibal%')
            ->first();

        if (!$clinic) {
            return;
        }

        $clinic->users()->with('roles')->get()->each(function ($user) {
            $roles = $user->roles->pluck('name')->all();

            if (in_array('admin', $roles, true)) {
                $user->forceFill(['name' => 'Admin CuraNet'])->save();
                return;
            }

            if (in_array('receptionist', $roles, true)) {
                $user->forceFill(['name' => 'Receptionist'])->save();
                return;
            }

            if (in_array('pharmacist', $roles, true)) {
                $user->forceFill(['name' => 'Pharmacist'])->save();
                return;
            }
        });
    }
};

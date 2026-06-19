<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

return new class extends Migration {
    public function up(): void
    {
        $role = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        $user = User::firstOrCreate(
            ['email' => 'owner@curanet.com'],
            [
                'name' => 'CuraNet Owner',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        if (!$user->hasRole($role)) {
            $user->assignRole($role);
        }
    }

    public function down(): void
    {
        $user = User::where('email', 'owner@curanet.com')->first();

        if ($user) {
            $user->removeRole('super_admin');
        }
    }
};

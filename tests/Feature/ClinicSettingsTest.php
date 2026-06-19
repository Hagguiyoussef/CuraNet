<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ClinicSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_clinic_settings(): void
    {
        $user = User::factory()->create();
        Role::firstOrCreate(['name' => 'admin']);
        $user->assignRole('admin');

        $response = $this->actingAs($user)->patch('/admin/clinic', [
            'name' => 'North Clinic',
            'billing_email' => 'billing@north.test',
            'phone' => '+216 70000000',
            'address' => 'Tunis',
            'plan' => 'pro',
        ]);

        $response->assertRedirect(route('admin.clinic.edit'));
        $this->assertDatabaseHas('clinics', [
            'id' => $user->clinic_id,
            'name' => 'North Clinic',
            'slug' => 'north-clinic',
            'billing_email' => 'billing@north.test',
            'plan' => 'pro',
        ]);
    }

    public function test_patient_creation_respects_plan_limit(): void
    {
        $user = User::factory()->create();
        $user->clinic->update(['plan' => 'trial']);

        for ($i = 1; $i <= 50; $i++) {
            Patient::create([
                'clinic_id' => $user->clinic_id,
                'full_name' => "Patient {$i}",
                'birth_date' => '1990-01-01',
                'gender' => 'male',
            ]);
        }

        $response = $this->actingAs($user)->post('/patients', [
            'full_name' => 'Limit Patient',
            'birth_date' => '1990-01-01',
            'gender' => 'female',
        ]);

        $response->assertSessionHasErrors('plan');
        $this->assertDatabaseMissing('patients', ['full_name' => 'Limit Patient']);
    }
}

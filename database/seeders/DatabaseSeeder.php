<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Roles
        $roles = ['admin', 'doctor', 'receptionist', 'pharmacist'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $clinic = Clinic::firstOrCreate(
            ['slug' => 'hannibal-clinic'],
            [
                'name' => 'Hannibal',
                'brand_name' => 'Hannibal',
                'mail_domain' => 'hannibal.curanet.com',
                'plan' => 'trial',
                'trial_ends_at' => now()->addDays(14),
                'billing_status' => 'trialing',
            ]
        );

        // Admin user
        $admin = User::create([
            'clinic_id' => $clinic->id,
            'name' => 'Admin Hannibal',
            'email' => $clinic->emailFor('admin'),
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        // Specialties
        $specs = ['Cardiology', 'Neurology', 'Pediatrics', 'General Medicine', 'Orthopedics'];
        foreach ($specs as $s) {
            Specialty::create(['name' => $s]);
        }

        // Doctors
        $doctorData = [
            ['name' => 'Dr. Sarah Ben Ali',    'email' => $clinic->emailFor('sarah'),    'specialty' => 1],
            ['name' => 'Dr. Karim Mansour',    'email' => $clinic->emailFor('karim'),    'specialty' => 2],
            ['name' => 'Dr. Leila Trabelsi',   'email' => $clinic->emailFor('leila'),   'specialty' => 3],
            ['name' => 'Dr. Ahmed Chedly',     'email' => $clinic->emailFor('ahmed'),     'specialty' => 4],
        ];
        foreach ($doctorData as $d) {
            $user = User::create([
                'clinic_id' => $clinic->id,
                'name' => $d['name'],
                'email' => $d['email'],
                'password' => Hash::make('password'),
            ]);
            $user->assignRole('doctor');
            Doctor::create([
                'clinic_id' => $clinic->id,
                'user_id' => $user->id,
                'specialty_id' => $d['specialty'],
                'full_name' => $d['name'],
                'phone' => '+216 2' . rand(1000000, 9999999),
            ]);
        }

        // Receptionist
        $rec = User::create([
            'clinic_id' => $clinic->id,
            'name' => 'Receptionist Hannibal',
            'email' => $clinic->emailFor('reception'),
            'password' => Hash::make('password'),
        ]);
        $rec->assignRole('receptionist');

        // Pharmacist
        $ph = User::create([
            'clinic_id' => $clinic->id,
            'name' => 'Pharmacist Hannibal',
            'email' => $clinic->emailFor('pharmacy'),
            'password' => Hash::make('password'),
        ]);
        $ph->assignRole('pharmacist');

        // Patients
        $patients = [
            ['full_name' => 'Mohamed Amine',  'birth_date' => '1990-05-12', 'gender' => 'male',   'blood_type' => 'A+'],
            ['full_name' => 'Fatma Zahra',     'birth_date' => '1985-08-23', 'gender' => 'female', 'blood_type' => 'B+'],
            ['full_name' => 'Youssef Hamdi',   'birth_date' => '2000-01-15', 'gender' => 'male',   'blood_type' => 'O+'],
            ['full_name' => 'Mariem Belhaj',   'birth_date' => '1978-11-30', 'gender' => 'female', 'blood_type' => 'AB+'],
        ];
        foreach ($patients as $p) {
            $p['clinic_id'] = $clinic->id;
            Patient::create($p);
        }

        // Medicines
        $medicines = [
            ['name' => 'Paracetamol',   'category' => 'Analgesic',        'quantity' => 200, 'min_stock' => 20, 'price' => 1.50],
            ['name' => 'Amoxicillin',   'category' => 'Antibiotic',       'quantity' => 80,  'min_stock' => 15, 'price' => 4.20],
            ['name' => 'Ibuprofen',     'category' => 'Anti-inflammatory','quantity' => 5,   'min_stock' => 10, 'price' => 2.30],
            ['name' => 'Omeprazole',    'category' => 'Antacid',          'quantity' => 60,  'min_stock' => 10, 'price' => 3.80],
            ['name' => 'Metformin',     'category' => 'Antidiabetic',     'quantity' => 0,   'min_stock' => 20, 'price' => 2.10],
        ];
        foreach ($medicines as $m) {
            $m['clinic_id'] = $clinic->id;
            Medicine::create($m);
        }
    }
}

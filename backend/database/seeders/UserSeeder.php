<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $institution = Institution::first();

        // Create Super Admin
        $superAdmin = User::create([
            'institution_id' => $institution->id,
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'name' => 'Super Admin',
            'email' => 'admin@hospitalpilot.com',
            'phone' => '+234-800-000-0001',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $superAdmin->assignRole('Super Admin');

        // Create Doctor
        $doctor = User::create([
            'institution_id' => $institution->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'name' => 'Dr. John Doe',
            'email' => 'doctor@hospitalpilot.com',
            'phone' => '+234-800-000-0002',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $doctor->assignRole('Doctor');

        // Create Nurse
        $nurse = User::create([
            'institution_id' => $institution->id,
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'name' => 'Jane Smith',
            'email' => 'nurse@hospitalpilot.com',
            'phone' => '+234-800-000-0003',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $nurse->assignRole('Nurse');

        // Create Pharmacist
        $pharmacist = User::create([
            'institution_id' => $institution->id,
            'first_name' => 'Mike',
            'last_name' => 'Johnson',
            'name' => 'Mike Johnson',
            'email' => 'pharmacist@hospitalpilot.com',
            'phone' => '+234-800-000-0004',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $pharmacist->assignRole('Pharmacist');

        // Create Receptionist
        $receptionist = User::create([
            'institution_id' => $institution->id,
            'first_name' => 'Sarah',
            'last_name' => 'Williams',
            'name' => 'Sarah Williams',
            'email' => 'receptionist@hospitalpilot.com',
            'phone' => '+234-800-000-0005',
            'password' => Hash::make('password'),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $receptionist->assignRole('Receptionist');
    }
}


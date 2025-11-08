<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Institution::create([
            'name' => 'Demo Hospital',
            'code' => 'DEMO001',
            'type' => 'hospital',
            'email' => 'info@demohospital.com',
            'phone' => '+234-800-000-0000',
            'address' => '123 Healthcare Avenue',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'country' => 'Nigeria',
            'settings' => [
                'currency' => 'NGN',
                'timezone' => 'Africa/Lagos',
                'date_format' => 'Y-m-d',
                'time_format' => 'H:i:s',
            ],
            'is_active' => true,
        ]);
    }
}


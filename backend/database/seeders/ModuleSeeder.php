<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            [
                'name' => 'Patient Module',
                'slug' => 'patient',
                'icon' => 'mdi-account-multiple',
                'color' => '#2196F3',
                'description' => 'Patient registration, demographics, and medical records management',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Appointment Module',
                'slug' => 'appointment',
                'icon' => 'mdi-calendar-clock',
                'color' => '#4CAF50',
                'description' => 'Appointment booking, scheduling, and queue management',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Nursing Module',
                'slug' => 'nursing',
                'icon' => 'mdi-hospital-box',
                'color' => '#FF9800',
                'description' => 'Vitals recording, triage, and nursing care',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Doctor Module',
                'slug' => 'doctor',
                'icon' => 'mdi-doctor',
                'color' => '#9C27B0',
                'description' => 'Consultations, diagnoses, prescriptions, and orders',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Pharmacy Module',
                'slug' => 'pharmacy',
                'icon' => 'mdi-pill',
                'color' => '#00BCD4',
                'description' => 'Prescription management, dispensing, and inventory',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratory Module',
                'slug' => 'laboratory',
                'icon' => 'mdi-flask',
                'color' => '#E91E63',
                'description' => 'Test requests, specimen tracking, and results',
                'order' => 6,
                'is_active' => true,
            ],
            [
                'name' => 'Radiology Module',
                'slug' => 'radiology',
                'icon' => 'mdi-radioactive',
                'color' => '#673AB7',
                'description' => 'Imaging requests, scan management, and results',
                'order' => 7,
                'is_active' => true,
            ],
            [
                'name' => 'Billing Module',
                'slug' => 'billing',
                'icon' => 'mdi-cash-register',
                'color' => '#3F51B5',
                'description' => 'Invoicing, payments, and billing records',
                'order' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Claims Module',
                'slug' => 'claims',
                'icon' => 'mdi-file-document-multiple',
                'color' => '#009688',
                'description' => 'HMO and insurance claims processing',
                'order' => 9,
                'is_active' => true,
            ],
            [
                'name' => 'HR Module',
                'slug' => 'hr',
                'icon' => 'mdi-account-tie',
                'color' => '#795548',
                'description' => 'Staff management, departments, and roles',
                'order' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Template Module',
                'slug' => 'template',
                'icon' => 'mdi-file-document-edit',
                'color' => '#607D8B',
                'description' => 'Report templates and document templates',
                'order' => 11,
                'is_active' => true,
            ],
            [
                'name' => 'Accounting Module',
                'slug' => 'accounting',
                'icon' => 'mdi-calculator',
                'color' => '#FF5722',
                'description' => 'Financial reports and revenue tracking',
                'order' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Inventory Module',
                'slug' => 'inventory',
                'icon' => 'mdi-package-variant',
                'color' => '#8BC34A',
                'description' => 'Stock management, supplies, and procurement',
                'order' => 13,
                'is_active' => true,
            ],
            [
                'name' => 'Admin Module',
                'slug' => 'admin',
                'icon' => 'mdi-cog',
                'color' => '#9E9E9E',
                'description' => 'System settings, master data, and configurations',
                'order' => 14,
                'is_active' => true,
            ],
            [
                'name' => 'Dashboard Module',
                'slug' => 'dashboard',
                'icon' => 'mdi-view-dashboard',
                'color' => '#F44336',
                'description' => 'Analytics, reports, and KPIs',
                'order' => 0,
                'is_active' => true,
            ],
        ];

        foreach ($modules as $module) {
            Module::create($module);
        }
    }
}


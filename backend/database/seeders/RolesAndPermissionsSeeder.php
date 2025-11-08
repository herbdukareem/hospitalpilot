<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for each module
        $modules = ['patient', 'appointment', 'nursing', 'doctor', 'pharmacy', 'laboratory', 'radiology', 'billing', 'claims', 'hr', 'template', 'accounting', 'inventory', 'admin', 'dashboard'];
        $actions = ['view', 'create', 'edit', 'delete'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::create([
                    'name' => "{$module}.{$action}",
                    'guard_name' => 'web',
                ]);
            }

            // Add module-specific permissions
            if ($module === 'pharmacy') {
                Permission::create(['name' => 'pharmacy.dispense', 'guard_name' => 'web']);
            }

            if ($module === 'laboratory') {
                Permission::create(['name' => 'laboratory.verify', 'guard_name' => 'web']);
                Permission::create(['name' => 'laboratory.approve', 'guard_name' => 'web']);
            }

            if ($module === 'billing') {
                Permission::create(['name' => 'billing.void', 'guard_name' => 'web']);
                Permission::create(['name' => 'billing.refund', 'guard_name' => 'web']);
            }

            if ($module === 'claims') {
                Permission::create(['name' => 'claims.approve', 'guard_name' => 'web']);
                Permission::create(['name' => 'claims.submit', 'guard_name' => 'web']);
            }
        }

        // Create roles
        $superAdmin = Role::create(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = Role::create(['name' => 'Admin', 'guard_name' => 'web']);
        $doctor = Role::create(['name' => 'Doctor', 'guard_name' => 'web']);
        $nurse = Role::create(['name' => 'Nurse', 'guard_name' => 'web']);
        $pharmacist = Role::create(['name' => 'Pharmacist', 'guard_name' => 'web']);
        $labTechnician = Role::create(['name' => 'Lab Technician', 'guard_name' => 'web']);
        $receptionist = Role::create(['name' => 'Receptionist', 'guard_name' => 'web']);
        $cashier = Role::create(['name' => 'Cashier', 'guard_name' => 'web']);

        // Assign all permissions to Super Admin
        $superAdmin->givePermissionTo(Permission::all());

        // Assign modules to Super Admin
        $superAdmin->modules()->attach(Module::all());

        // Assign permissions to Admin
        $admin->givePermissionTo(Permission::all());
        $admin->modules()->attach(Module::whereIn('slug', ['dashboard', 'patient', 'appointment', 'billing', 'hr', 'admin'])->get());

        // Assign permissions to Doctor
        $doctor->givePermissionTo([
            'dashboard.view',
            'patient.view',
            'patient.edit',
            'appointment.view',
            'appointment.create',
            'doctor.view',
            'doctor.create',
            'doctor.edit',
            'pharmacy.view',
            'pharmacy.create',
            'laboratory.view',
            'laboratory.create',
            'radiology.view',
            'radiology.create',
        ]);
        $doctor->modules()->attach(Module::whereIn('slug', ['dashboard', 'patient', 'appointment', 'doctor'])->get());

        // Assign permissions to Nurse
        $nurse->givePermissionTo([
            'dashboard.view',
            'patient.view',
            'patient.create',
            'patient.edit',
            'appointment.view',
            'appointment.create',
            'nursing.view',
            'nursing.create',
            'nursing.edit',
        ]);
        $nurse->modules()->attach(Module::whereIn('slug', ['dashboard', 'patient', 'appointment', 'nursing'])->get());

        // Assign permissions to Pharmacist
        $pharmacist->givePermissionTo([
            'dashboard.view',
            'patient.view',
            'pharmacy.view',
            'pharmacy.create',
            'pharmacy.edit',
            'pharmacy.dispense',
            'inventory.view',
            'inventory.create',
            'inventory.edit',
        ]);
        $pharmacist->modules()->attach(Module::whereIn('slug', ['dashboard', 'pharmacy', 'inventory'])->get());

        // Assign permissions to Lab Technician
        $labTechnician->givePermissionTo([
            'dashboard.view',
            'patient.view',
            'laboratory.view',
            'laboratory.create',
            'laboratory.edit',
            'laboratory.verify',
        ]);
        $labTechnician->modules()->attach(Module::whereIn('slug', ['dashboard', 'laboratory'])->get());

        // Assign permissions to Receptionist
        $receptionist->givePermissionTo([
            'dashboard.view',
            'patient.view',
            'patient.create',
            'patient.edit',
            'appointment.view',
            'appointment.create',
            'appointment.edit',
        ]);
        $receptionist->modules()->attach(Module::whereIn('slug', ['dashboard', 'patient', 'appointment'])->get());

        // Assign permissions to Cashier
        $cashier->givePermissionTo([
            'dashboard.view',
            'patient.view',
            'billing.view',
            'billing.create',
            'billing.edit',
        ]);
        $cashier->modules()->attach(Module::whereIn('slug', ['dashboard', 'billing'])->get());
    }
}


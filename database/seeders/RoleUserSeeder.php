<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleUserSeeder extends Seeder
{
    /**
     * Creates the initial roles, permissions, and demo users.
     * Safe to run repeatedly; it does not create duplicates.
     */
    public function run(): void
    {
        // Default roles
        $adminRole = Role::findOrCreate('admin', 'web');
        $staffRole = Role::findOrCreate('staff', 'web');
        $doctorRole = Role::findOrCreate('doctor', 'web');

        // Permissions use the module.action convention.
        $permissions = [
            // Doctor
            'doctor.view', 'doctor.create', 'doctor.update', 'doctor.delete',
            // Staff
            'staff.view', 'staff.create', 'staff.update', 'staff.delete',
            // Patient
            'patient.view', 'patient.create', 'patient.update', 'patient.delete',
            // Appointment
            'appointment.view', 'appointment.create', 'appointment.confirm', 'appointment.cancel',
            // Roles and permissions
            'role.view', 'role.create', 'role.update', 'role.delete', 'role.assign',
            // Reports
            'report.view', 'report.export',
        ];

        foreach ($permissions as $name) {
            Permission::findOrCreate($name, 'web');
        }

        // Map roles to permissions. Admin receives every permission.
        $adminRole->syncPermissions(Permission::all());

        // Staff receives operational permissions except role management.
        $staffRole->syncPermissions(
            Permission::whereNotIn('name', [
                'role.create', 'role.update', 'role.delete', 'role.assign',
            ])->pluck('name')
        );

        // Doctors receive permissions for patient and appointment workflows.
        $doctorRole->syncPermissions([
            'patient.view', 'patient.update',
            'appointment.view', 'appointment.confirm',
            'report.view',
        ]);

        // Demo users for initial sign-in.
        $users = [
            ['name' => 'Tasnim Ahmed', 'email' => 'admin@paramita.com', 'password' => 'admin123', 'role' => $adminRole],
            ['name' => 'Rahim Uddin', 'email' => 'staff@paramita.com', 'password' => 'staff123', 'role' => $staffRole],
            ['name' => 'Dr. Ayesha Rahman', 'email' => 'doctor@paramita.com', 'password' => 'doctor123', 'role' => $doctorRole],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => $data['password'],
                    'is_active' => true,
                ]
            );

            if (! $user->hasRole($data['role']->name)) {
                $user->assignRole($data['role']);
            }
        }
    }
}

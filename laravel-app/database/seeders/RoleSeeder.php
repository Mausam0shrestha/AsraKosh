<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'staff', 'donor', 'sponsor'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@asrakosh.test'],
            [
                'name' => 'AsraKosh Admin',
                'password' => Hash::make('Admin@12345'),
                'date_of_birth' => '1990-01-01',
                'address' => 'Kathmandu',
            ]
        );
        $admin->assignRole('admin');
                $staff = User::firstOrCreate(
            ['email' => 'staff@asrakosh.test'],
            [
                'name' => 'AsraKosh Staff',
                'password' => Hash::make('Staff@12345'),
                'date_of_birth' => '1995-01-01',
                'address' => 'Kathmandu',
            ]
        );
        $staff->assignRole('staff');

        $sponsor = User::firstOrCreate(
            ['email' => 'sponsor@asrakosh.test'],
            [
                'name' => 'AsraKosh Sponsor',
                'password' => Hash::make('Sponsor@12345'),
                'date_of_birth' => '1992-01-01',
                'address' => 'Lalitpur',
            ]
        );
        $sponsor->assignRole('sponsor');

    }
}

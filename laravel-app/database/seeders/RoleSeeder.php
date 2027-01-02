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
    }
}
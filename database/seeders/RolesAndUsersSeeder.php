<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $roles = [
            'Super Admin',
            'Admin',
            'Faculty',
            'Student',
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Create users
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@bagocitycollege.edu.ph',
                'password' => 'password',
                'role' => 'Super Admin',
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@bagocitycollege.edu.ph',
                'password' => 'password',
                'role' => 'Admin',
            ],
            [
                'name' => 'Faculty User',
                'email' => 'faculty@bagocitycollege.edu.ph',
                'password' => 'password',
                'role' => 'Faculty',
            ],
            [
                'name' => 'Student User',
                'email' => 'student@bagocitycollege.edu.ph',
                'password' => 'password',
                'role' => 'Student',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make($userData['password']),
                ]
            );

            $user->assignRole($userData['role']);
        }
    }
}

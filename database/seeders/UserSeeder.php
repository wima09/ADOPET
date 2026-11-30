<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin ADOPET',
                'email' => 'admin@adopet.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Shelter ADOPET',
                'email' => 'shelter@adopet.test',
                'role' => 'shelter',
            ],
            [
                'name' => 'Adopter ADOPET',
                'email' => 'adopter@adopet.test',
                'role' => 'adopter',
            ],
            [
                'name' => 'Doctor ADOPET',
                'email' => 'doctor@adopet.test',
                'role' => 'doctor',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('Adopet123!'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}
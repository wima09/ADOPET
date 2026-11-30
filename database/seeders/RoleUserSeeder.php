<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Shelter;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator ADOPET',
                'email' => 'admin@adopet.test',
                'password' => 'AdminAdopet123',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Shelter',
                'email' => 'shelter@adopet.test',
                'password' => 'ShelterAdopet123',
                'role' => 'shelter',
            ],
            [
                'name' => 'Dokter Hewan',
                'email' => 'doctor@adopet.test',
                'password' => 'DoctorAdopet123',
                'role' => 'doctor',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }

        $shelterUser = User::where('email', 'shelter@adopet.test')
            ->first();

        if ($shelterUser) {
            Shelter::updateOrCreate(
                ['user_id' => $shelterUser->id],
                [
                    'name' => 'ADOPET Shelter',
                    'address' => 'Surabaya, Jawa Timur',
                    'phone' => '081200000000',
                    'description' => 'Shelter resmi ADOPET.',
                ]
            );
        }
    }
}

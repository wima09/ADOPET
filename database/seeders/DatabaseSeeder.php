<?php

namespace Database\Seeders;

use App\Models\Shelter;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AdopetSeeder::class,
        ]);

        // Hubungkan akun shelter dengan profil shelter yang memiliki hewan
        $shelterUser = User::where('email', 'shelter@adopet.test')->first();

        if ($shelterUser) {
            Shelter::where('name', 'Adopet Shelter')
                ->update(['user_id' => $shelterUser->id]);
        }
    }
}
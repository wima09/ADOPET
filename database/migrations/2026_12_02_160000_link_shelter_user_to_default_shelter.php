<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $shelterUserId = DB::table('users')
            ->where('email', 'shelter@adopet.test')
            ->value('id');

        // Akun shelter belum ada, biarkan seeder yang mengurusnya
        if (!$shelterUserId) {
            return;
        }

        // Akun shelter sudah punya profil, tidak perlu diubah
        $alreadyLinked = DB::table('shelters')
            ->where('user_id', $shelterUserId)
            ->exists();

        if ($alreadyLinked) {
            return;
        }

        // Hubungkan akun shelter ke shelter yang memiliki hewan
        DB::table('shelters')
            ->where('name', 'Adopet Shelter')
            ->whereNull('user_id')
            ->update(['user_id' => $shelterUserId]);
    }

    public function down(): void
    {
        // Tidak ada yang perlu dibatalkan
    }
};
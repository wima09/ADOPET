
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->dropForeign(['pet_id']);
            $table->unsignedBigInteger('pet_id')->nullable()->change();

            $table->string('pet_type')->nullable();
            $table->string('pet_name')->nullable();
            
            $table->foreign('pet_id')
                ->references('id')
                ->on('pets')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('consultation_requests', function (Blueprint $table) {
            $table->dropForeign(['pet_id']);
            $table->unsignedBigInteger('pet_id')->nullable(false)->change();

            $table->dropColumn(['pet_type', 'pet_name']);

            $table->foreign('pet_id')
                ->references('id')
                ->on('pets')
                ->restrictOnDelete();
        });
    }
};

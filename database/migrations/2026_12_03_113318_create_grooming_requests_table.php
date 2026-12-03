
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grooming_requests', function (Blueprint $table) {
            $table->id();

            // Adopter yang melakukan booking
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Shelter yang menangani Grooming
            $table->foreignId('shelter_id')
                ->constrained('shelters')
                ->restrictOnDelete();

            // Hewan yang akan di-Grooming
            $table->foreignId('pet_id')
                ->constrained('pets')
                ->restrictOnDelete();

            $table->string('service_name');
            $table->text('description')->nullable();

            // Harga ditentukan oleh shelter
            $table->unsignedBigInteger('amount')->nullable();

            $table->date('booking_date');
            $table->time('booking_time');

            $table->enum('status', [
                'pending',
                'priced',
                'approved',
                'rejected',
                'completed',
                'cancelled',
            ])->default('pending');

            $table->text('shelter_notes')->nullable();

            $table->timestamps();

            $table->index(['shelter_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grooming_requests');
    }
};

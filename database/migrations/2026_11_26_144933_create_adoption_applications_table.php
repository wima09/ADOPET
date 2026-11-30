
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pet_id')
                ->constrained('pets')
                ->restrictOnDelete();

            $table->foreignId('adopter_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('shelter_id')
                ->constrained('shelters')
                ->restrictOnDelete();

            $table->string('full_name', 150);
            $table->string('phone', 30);
            $table->string('address', 255);
            $table->string('occupation', 100);

            $table->text('reason');
            $table->text('housing_condition');
            $table->text('experience');
            $table->text('commitment');

            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'cancelled',
            ])->default('pending');

            $table->text('review_notes')->nullable();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index(['adopter_id', 'status']);
            $table->index(['shelter_id', 'status']);
            $table->index(['pet_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_applications');
    }
};

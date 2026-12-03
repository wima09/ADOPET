<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grooming_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shelter_id')
                ->constrained('shelters')
                ->cascadeOnDelete();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['shelter_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grooming_services');
    }
};
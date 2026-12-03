
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Pengguna yang melakukan pembayaran
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Relasi ke pengajuan adopsi, konsultasi, atau grooming
            $table->morphs('payable');

            // Jenis layanan
            $table->enum('service_type', [
                'adoption',
                'grooming',
                'doctor',
            ]);

            // Nominal pembayaran dalam rupiah
            $table->unsignedBigInteger('amount');

            // Metode pembayaran
            $table->string('payment_method')->default('bank_transfer');

            // Bukti transfer
            $table->string('proof_path')->nullable();

            // Status pembayaran
            $table->enum('status', [
                'pending',
                'verified',
                'rejected',
            ])->default('pending');

            // Informasi verifikasi admin
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();

            $table->index(['service_type', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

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
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('payment_code', 32)->unique();
            $table->string('bank_name', 100);
            $table->string('account_number', 60);
            $table->string('account_holder', 150);
            $table->string('sender_name', 150)->nullable();
            $table->string('sender_bank', 100)->nullable();
            $table->unsignedBigInteger('amount');
            $table->string('proof_path')->nullable();
            $table->string('status', 30)->default('pending_payment')->index();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('uploaded_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['booking_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

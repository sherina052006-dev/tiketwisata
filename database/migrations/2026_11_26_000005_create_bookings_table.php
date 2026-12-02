<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('destination_id')->constrained('destinations')->restrictOnDelete();
            $table->date('visit_date')->index();
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('unit_price');
            $table->unsignedBigInteger('total_amount');
            $table->string('visitor_name', 150);
            $table->string('visitor_email', 150);
            $table->string('visitor_phone', 25);
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('pending_payment')->index();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['destination_id', 'visit_date', 'status']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

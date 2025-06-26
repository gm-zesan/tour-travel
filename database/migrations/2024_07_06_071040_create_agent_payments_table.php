<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agent_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained();
            $table->string('booking_no')->nullable();
            $table->foreign('booking_no')->references('booking_no')->on('bookings')->onDelete('cascade');
            $table->string('payment_method');
            $table->decimal('available_balance', 10, 2);
            $table->decimal('amount', 10, 2);
            $table->decimal('received_amount', 10, 2);
            $table->string('money_receipt_no');
            $table->text('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_payments');
    }
};

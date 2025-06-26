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
        Schema::create('visa_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visa_id')->constrained();
            $table->foreignId('payment_method_id')->constrained();
            $table->foreignId('payment_account_id')->constrained();
            $table->decimal('amount', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->date('payment_date');
            $table->string('money_receipt_no');
            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visa_payments');
    }
};

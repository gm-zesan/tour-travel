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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expense_category_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->foreignId('payment_method_id')->constrained();
            $table->foreignId('payment_account_id')->constrained();
            $table->decimal('available_balance', 10, 2)->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->date('date')->nullable();
            $table->string('voucher_image_1')->nullable();
            $table->string('voucher_image_2')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

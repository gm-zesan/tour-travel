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
        Schema::create('vendor_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained();
            $table->decimal('present_balance', 15, 2);
            $table->foreignId('payment_method_id')->constrained();
            $table->decimal('available_balance', 15, 2);
            $table->unsignedBigInteger('return_account');
            $table->foreign('return_account')->references('id')->on('users')->onDelete('cascade');
            $table->decimal('advance_amount', 15, 2);

            $table->string('return_balance')->nullable();
            $table->string('return_amount')->nullable();

            $table->string('return_date');
            $table->string('return_note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_returns');
    }
};

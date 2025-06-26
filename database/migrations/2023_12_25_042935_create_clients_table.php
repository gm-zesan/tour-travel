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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->nullable()->constrained();
            $table->foreignId('client_type_id')->nullable()->constrained('client_types');
            $table->foreignId('contact_book_id')->unique()->constrained('contact_books')->onDelete('cascade');
            $table->string('source')->nullable();
            $table->string('trade_license')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};

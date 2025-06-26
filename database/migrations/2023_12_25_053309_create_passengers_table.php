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
        Schema::create('passengers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reference')->nullable();
            $table->foreign('reference')->references('id')->on('contact_books')->onDelete('cascade');
            $table->foreignId('contact_book_id')->unique()->constrained('contact_books')->onDelete('cascade');
            $table->enum('type', ['adult', 'child', 'infant']);
            $table->string('passport_no')->nullable();
            $table->string('nid_front_image')->nullable();
            $table->string('nid_back_image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passengers');
    }
};

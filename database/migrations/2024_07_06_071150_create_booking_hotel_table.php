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
        Schema::create('booking_hotel', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('hotel_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('location_id')->nullable()->constrained('places');
            $table->foreignId('room_type_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('room_no')->nullable();
            $table->integer('person_per_room')->nullable();
            $table->decimal('hotel_cost', 10, 2)->nullable();
            $table->integer('hotel_person_count')->nullable();
            $table->text('hotel_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_hotel');
    }
};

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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('package_categories')->onDelete('cascade');
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->string('duration')->nullable();
            $table->string('passenger_type')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->integer('passenger_limitation')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->string('image')->nullable();
            $table->text('description')->nullable();

            $table->unsignedInteger('country_id')->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->string('visa_type')->nullable();
            $table->text('visa_description')->nullable();

            $table->string('dep_flight_type')->nullable();
            $table->string('dep_ticket_type')->nullable();
            $table->foreignId('dep_from')->nullable()->constrained('places');
            $table->foreignId('dep_to')->nullable()->constrained('places');
            $table->string('arri_flight_type')->nullable();
            $table->string('arri_ticket_type')->nullable();
            $table->foreignId('arri_from')->nullable()->constrained('places');
            $table->foreignId('arri_to')->nullable()->constrained('places');
            $table->text('ticket_description')->nullable();

            $table->foreignId('makkah_hotel_id')->nullable()->constrained('hotels');
            $table->foreignId('makkah_room_type_id')->nullable()->constrained('room_types');
            $table->integer('makkah_person_count')->nullable();
            $table->foreignId('madinah_hotel_id')->nullable()->constrained('hotels');
            $table->foreignId('madinah_room_type_id')->nullable()->constrained('room_types');
            $table->integer('madinah_person_count')->nullable();
            $table->text('hotel_description')->nullable();

            $table->tinyInteger('visa_service')->default(0);
            $table->tinyInteger('ticket_service')->default(0);
            $table->tinyInteger('hotel_service')->default(0);
            $table->tinyInteger('transport_service')->default(0);
            $table->tinyInteger('other_service')->default(0);
            $table->text('other_service_description')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};

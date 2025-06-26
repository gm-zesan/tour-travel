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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_no')->nullable()->unique();
            $table->enum('booking_type', ['custom', 'package']);
            $table->string('source')->nullable();
            $table->foreignId('agent_id')->nullable()->constrained('agents');
            $table->foreignId('package_id')->nullable()->constrained('packages');
            $table->foreignId('client_id')->nullable()->constrained('clients');
            $table->integer('booking_person_count')->nullable();

            // visa details
            $table->unsignedInteger('country_id')->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->string('visa_type')->nullable();
            $table->decimal('visa_cost', 10, 2)->nullable();
            $table->integer('visa_person_count')->nullable();
            $table->decimal('visa_total_cost', 10, 2)->nullable();
            $table->text('visa_description')->nullable();
            // ticket details
            $table->string('dep_flight_type')->nullable();
            $table->string('dep_ticket_type')->nullable();
            $table->foreignId('dep_from')->nullable()->constrained('places');
            $table->foreignId('dep_to')->nullable()->constrained('places');
            $table->string('arri_flight_type')->nullable();
            $table->string('arri_ticket_type')->nullable();
            $table->foreignId('arri_from')->nullable()->constrained('places');
            $table->foreignId('arri_to')->nullable()->constrained('places');
            $table->decimal('ticket_cost', 10, 2)->nullable();
            $table->integer('ticket_person_count')->nullable();
            $table->decimal('ticket_total_cost', 10, 2)->nullable();
            $table->text('ticket_description')->nullable();
            
            $table->decimal('total_hotel_cost', 10, 2)->nullable();
            $table->decimal('transport_total_cost', 10, 2)->nullable();
            
            $table->decimal('other_service_cost', 10, 2)->nullable();
            $table->text('other_service_description')->nullable();
            
            $table->tinyInteger('visa_service')->default(0);
            $table->tinyInteger('ticket_service')->default(0);
            $table->tinyInteger('hotel_service')->default(0);
            $table->tinyInteger('transport_service')->default(0);
            $table->tinyInteger('other_service')->default(0);

            $table->string('makkah_room_no')->nullable();
            $table->string('madinah_room_no')->nullable();
            $table->decimal('payable_amount', 10, 2)->nullable();
            $table->string('payment_status')->default('unpaid');
            $table->string('status')->default('pending');
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

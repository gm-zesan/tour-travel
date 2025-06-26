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
        Schema::create('tour_transports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('from');
            $table->foreign('from')->references('id')->on('places');
            $table->unsignedBigInteger('to');
            $table->foreign('to')->references('id')->on('places');
            $table->unsignedBigInteger('vendor_id');
            $table->foreign('vendor_id')->references('id')->on('vendors');
            $table->string('details')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_transports');
    }
};

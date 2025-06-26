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
        Schema::create('package_transport_type', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('transport_type_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('transport_title')->nullable();
            $table->foreignId('transport_from')->nullable()->constrained('places');
            $table->foreignId('transport_to')->nullable()->constrained('places');
            $table->text('transport_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_transport_type');
    }
};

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
        Schema::create('theme_color_sets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('primary_color');
            $table->string('secondary_color');
            $table->string('border_color');
            $table->string('dark_color');
            $table->string('light_color');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_color_sets');
    }
};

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
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('tour_package_category_id')->constrained('tour_package_categories');
            $table->set('type', ['internal', 'third-party']);
            $table->string('title');
            $table->string('sub_title');
            $table->string('country', 100);
            $table->text('location');
            $table->date('duration_date');
            $table->decimal('price', 10, 2);
            $table->text('description');
            $table->string('thumbnail');
            $table->string('iframe_url')->nullable();
            $table->boolean('is_show_in_home_page')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};

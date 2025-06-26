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
        Schema::create('visas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->nullable(); 
            $table->unsignedBigInteger('sales_by')->nullable();
            $table->foreign('sales_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('agent_id')->constrained();
            $table->foreignId('vendor_id')->constrained();
            $table->foreignId('visa_type_id')->constrained();
            $table->foreignId('passenger_id')->constrained();
            $table->unsignedInteger('country_id');
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->foreignId('service_id')->constrained();
            $table->foreignId('payment_method_id')->constrained();

            $table->string('invoice_no');
            $table->date('sale_date');
            $table->date('due_date');

            $table->integer('cost_price')->nullable();
            $table->integer('profit')->nullable();
            $table->integer('subtotal')->nullable();
            $table->integer('discount')->nullable();
            $table->integer('service_charge')->nullable();
            $table->integer('vat_tax')->nullable();
            $table->integer('agent_commission')->nullable();
            $table->decimal('net_total', 10, 2)->nullable();
            $table->string('note')->nullable();


            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visas');
    }
};

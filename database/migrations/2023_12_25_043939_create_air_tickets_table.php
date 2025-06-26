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
        Schema::create('air_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained();
            $table->foreignId('agent_id')->nullable()->constrained();
            $table->foreignId('vendor_id')->nullable()->constrained();
            $table->foreignId('airline_id')->nullable()->constrained();
            $table->unsignedBigInteger('sales_by')->nullable();
            $table->foreign('sales_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('invoice_no')->nullable();
            $table->date('sales_date')->nullable();
            $table->date('due_date')->nullable();
            $table->string('ticket_no')->nullable();
            $table->string('gross_fare')->nullable();
            $table->string('base_fare')->nullable();
            $table->string('commission_in_percentage')->nullable();
            $table->string('commission_amount')->nullable();
            $table->string('discount')->nullable();
            $table->string('bonus')->nullable();
            $table->string('extra_fee')->nullable();
            $table->string('other_expense')->nullable();
            $table->string('vat')->nullable();
            $table->string('tax')->nullable();
            $table->string('pnr_no')->nullable();
            $table->string('gds')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('journey_date')->nullable();
            $table->date('return_date')->nullable();
            $table->string('airticket_class');
            $table->string('airticket_type');
            $table->string('client_price');
            $table->string('profit');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('air_tickets');
    }
};

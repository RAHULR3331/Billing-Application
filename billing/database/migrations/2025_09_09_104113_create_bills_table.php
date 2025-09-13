<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_no')->unique();
        $table->dateTime('bill_date');
        $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
        $table->string('customer_gst')->nullable();
        $table->decimal('subtotal', 12, 2)->default(0.00);    // sum of price*qty
        $table->decimal('total_gst', 12, 2)->default(0.00);   // sum of gst amounts
        $table->decimal('discount_amount', 12, 2)->default(0.00);
        $table->decimal('other_charges', 12, 2)->default(0.00);
        $table->decimal('grand_total', 12, 2)->default(0.00); // final total after discount & other charges
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};

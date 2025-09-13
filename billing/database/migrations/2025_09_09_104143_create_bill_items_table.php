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
    Schema::create('bill_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bill_id')->constrained('bills')->cascadeOnDelete();
        $table->foreignId('item_id')->nullable()->constrained('items')->nullOnDelete();

        // store product snapshot (so later changes to item master don't affect old bills)
        $table->string('hsn_code')->nullable();
        $table->string('item_name');
        $table->decimal('price', 12, 2);          // price used in this bill
        $table->integer('quantity');
        $table->decimal('gst_percentage', 5, 2);
        $table->decimal('gst_amount', 12, 2);
        $table->decimal('total', 12, 2);          // price*qty + gst_amount
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bill_items');
    }
};

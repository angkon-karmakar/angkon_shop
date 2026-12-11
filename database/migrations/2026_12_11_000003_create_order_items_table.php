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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Removing an order removes its line items together.
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // Restrict deleting a listing that already appears on an existing order receipt.
            $table->foreignId('listing_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            // Snapshots the price at purchase time so later seller edits never alter past receipts.
            $table->decimal('unit_price', 10, 2);
            $table->timestamps();

            // Prevents duplicate rows for the same listing within one order.
            $table->unique(['order_id', 'listing_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

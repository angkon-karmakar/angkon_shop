<?php

use App\Enums\OrderStatus;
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Public unguessable identifier for receipt URLs while keeping integer id for fast InnoDB joins.
            $table->uuid('uuid')->unique();
            // Buyer who placed the order; restrict delete so order history cannot be silently orphaned.
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->decimal('total_amount', 10, 2);
            $table->string('status', 30)->default(OrderStatus::Pending->value)->index();
            $table->timestamps();

            // Speeds up buyer order history queries sorted by newest first.
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

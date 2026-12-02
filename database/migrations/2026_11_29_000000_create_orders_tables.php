<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->nullable()->unique(); // e.g. ORD-2026-0001
            // restrictOnDelete: transaction history must never vanish with an account.
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('coop_id')->constrained('users')->restrictOnDelete();
            $table->string('status', 20)->default('pending')->index();
            $table->decimal('total', 12, 2)->default(0);
            $table->date('delivery_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            // Listing may be deleted later; the order keeps its own snapshot below.
            $table->foreignId('produce_listing_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('category', 30);
            $table->unsignedInteger('quantity_kg');
            $table->decimal('price_per_kg', 8, 2);   // price at the time of purchase
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};

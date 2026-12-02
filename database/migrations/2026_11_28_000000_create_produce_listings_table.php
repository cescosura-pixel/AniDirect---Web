<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produce_listings', function (Blueprint $table) {
            $table->id();
            // Owner: the cooperative account that created the listing.
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('category', 30);
            $table->unsignedInteger('stock_kg')->default(0);
            $table->decimal('price_per_kg', 8, 2)->default(0);
            $table->date('harvest_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produce_listings');
    }
};

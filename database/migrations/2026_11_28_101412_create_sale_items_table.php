<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('meal_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedInteger('quantity');

            // Price at the time of sale
            $table->decimal('unit_price', 14, 2);

            // Estimated ingredient cost at the time of sale
            $table->decimal('unit_cost', 14, 2);

            $table->decimal('line_total', 14, 2);

            $table->timestamps();

            $table->index('meal_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};

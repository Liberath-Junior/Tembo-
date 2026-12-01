<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredient_purchases', function (Blueprint $table) {
            $table->id();

            $table->foreignId('restaurant_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ingredient_id')
                ->constrained()
                ->restrictOnDelete();

            // Quantity purchased in the ingredient's base unit
            $table->decimal('quantity', 14, 4);

            // Total purchase amount
            $table->decimal('total_cost', 14, 2);

            // Cost per base unit at purchase time
            $table->decimal('unit_cost', 14, 4);

            $table->date('purchase_date');

            $table->string('supplier')->nullable();

            $table->timestamps();

            $table->index(['restaurant_id', 'purchase_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredient_purchases');
    }
};

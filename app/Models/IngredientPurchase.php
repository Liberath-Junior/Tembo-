<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IngredientPurchase extends Model
{
    protected $fillable = [
        'restaurant_id',
        'ingredient_id',
        'package_description',
        'quantity',
        'total_cost',
        'unit_cost',
        'purchase_date',
        'supplier',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'total_cost' => 'decimal:2',
            'unit_cost' => 'decimal:4',
            'purchase_date' => 'date',
        ];
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }
}

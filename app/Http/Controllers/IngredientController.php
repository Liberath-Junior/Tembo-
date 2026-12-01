<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\IngredientPurchase;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IngredientController extends Controller
{
    public function index()
    {
        $restaurant = Restaurant::where('owner_id', auth()->id())
            ->firstOrFail();

        $ingredients = $restaurant->ingredients()
            ->orderBy('name')
            ->get();

        $purchases = IngredientPurchase::with('ingredient')
            ->where('restaurant_id', $restaurant->id)
            ->latest('purchase_date')
            ->latest()
            ->get();

        return view('ingredients.index', compact(
            'ingredients',
            'purchases'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingredient_name' => ['required', 'string', 'max:255'],
            'package_description' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'total_cost' => ['required', 'numeric', 'min:0.01'],
            'purchase_date' => ['required', 'date'],
            'supplier' => ['nullable', 'string', 'max:255'],
        ]);

        $restaurant = Restaurant::where('owner_id', auth()->id())
            ->firstOrFail();

        DB::transaction(function () use ($validated, $restaurant) {

            $ingredient = $restaurant->ingredients()->firstOrCreate(
                ['name' => $validated['ingredient_name']],
                [
                    'unit' => 'unit',
                    'unit_cost' => 0,
                ]
            );

            IngredientPurchase::create([
                'restaurant_id' => $restaurant->id,
                'ingredient_id' => $ingredient->id,
                'package_description' => $validated['package_description'],
                'quantity' => $validated['quantity'],
                'total_cost' => $validated['total_cost'],
                'unit_cost' => $validated['total_cost'] / $validated['quantity'],
                'purchase_date' => $validated['purchase_date'],
                'supplier' => $validated['supplier'] ?? null,
            ]);
        });

        return redirect()->route('ingredients.index')
            ->with('success', 'Ingredient purchase recorded successfully.');
    }
}

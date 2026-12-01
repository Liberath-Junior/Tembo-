<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Ingredient;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MealController extends Controller
{
    public function index()
    {
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $meals = $restaurant->meals()
            ->with('ingredients')
            ->latest()
            ->get();

        return view('meals.index', compact('meals'));
    }

    public function create()
    {
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $ingredients = $restaurant->ingredients()->orderBy('name')->get();

        return view('meals.create', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'selling_price' => 'required|numeric|min:0.01',
            'ingredients' => 'required|array|min:1',
            'ingredients.*.id' => 'required|exists:ingredients,id',
            'ingredients.*.quantity' => 'required|numeric|min:0.0001',
        ]);

        DB::transaction(function () use ($validated, $restaurant) {

            $meal = $restaurant->meals()->create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'selling_price' => $validated['selling_price'],
            ]);

            $recipe = [];

            foreach ($validated['ingredients'] as $item) {
                $ingredient = $restaurant->ingredients()
                    ->findOrFail($item['id']);

                $recipe[$ingredient->id] = [
                    'quantity' => $item['quantity'],
                ];
            }

            $meal->ingredients()->sync($recipe);
        });

        return redirect()->route('meals.index')
            ->with('success', 'Meal created successfully.');
    }
}

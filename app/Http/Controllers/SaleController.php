<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $sales = $restaurant->sales()
            ->with('items.meal')
            ->latest('sale_date')
            ->paginate(15);

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $meals = $restaurant->meals()
            ->where('is_available', true)
            ->with('ingredients')
            ->get();

        return view('sales.create', compact('meals'));
    }

    public function store(Request $request)
    {
        $restaurant = Restaurant::where('owner_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'sale_date' => 'required|date',
            'payment_method' => 'nullable|in:cash,mobile_money,card,other',
            'items' => 'required|array|min:1',
            'items.*.meal_id' => 'required|exists:meals,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $restaurant) {

            $sale = $restaurant->sales()->create([
                'sale_date' => $validated['sale_date'],
                'payment_method' => $validated['payment_method'] ?? null,
                'total_amount' => 0,
            ]);

            $totalRevenue = 0;

            foreach ($validated['items'] as $item) {

                $meal = $restaurant->meals()
                    ->with('ingredients')
                    ->findOrFail($item['meal_id']);

                $quantity = (int) $item['quantity'];

                // Calculate ingredient cost for one meal.
                $unitCost = 0;

                foreach ($meal->ingredients as $ingredient) {
                    $unitCost += (float) $ingredient->pivot->quantity
                        * (float) $ingredient->unit_cost;
                }

                $unitCost = round($unitCost, 2);

                $unitPrice = (float) $meal->selling_price;

                $lineTotal = round($unitPrice * $quantity, 2);

                $sale->items()->create([
                    'meal_id' => $meal->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'unit_cost' => $unitCost,
                    'line_total' => $lineTotal,
                ]);

                $totalRevenue += $lineTotal;
            }

            $sale->update([
                'total_amount' => $totalRevenue,
            ]);
        });

        return redirect()->route('sales.index')
            ->with('success', 'Sale recorded successfully.');
    }
}

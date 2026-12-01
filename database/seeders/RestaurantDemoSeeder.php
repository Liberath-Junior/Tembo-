<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Restaurant;
use App\Models\Ingredient;
use App\Models\Meal;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\IngredientPurchase;

class RestaurantDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Find the existing account
            $user = User::where('email', 'junior@example.com')
                ->firstOrFail();

            // Find the existing restaurant
            $restaurant = Restaurant::where('owner_id', $user->id)
                ->where('name', 'Mama Neema Restaurant')
                ->firstOrFail();

            $today = Carbon::today()->toDateString();

            /*
            |--------------------------------------------------------------------------
            | 1. INGREDIENTS
            |--------------------------------------------------------------------------
            */

            $ingredientData = [
                'Rice' => ['unit' => 'g', 'unit_cost' => 2.50],
                'Beef' => ['unit' => 'g', 'unit_cost' => 12.00],
                'Cooking Oil' => ['unit' => 'ml', 'unit_cost' => 5.00],
                'Onion' => ['unit' => 'g', 'unit_cost' => 3.00],
                'Tomato' => ['unit' => 'g', 'unit_cost' => 4.00],
                'Salt' => ['unit' => 'g', 'unit_cost' => 1.50],
                'Pilau Masala' => ['unit' => 'g', 'unit_cost' => 15.00],
            ];

            $ingredients = [];

            foreach ($ingredientData as $name => $data) {
                $ingredient = Ingredient::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'name' => $name,
                    ],
                    [
                        'unit' => $data['unit'],
                        'unit_cost' => $data['unit_cost'],
                    ]
                );

                $ingredients[$name] = $ingredient;
            }


            $purchaseHistory = [
                [
                    'name' => 'Rice',
                    'purchases' => [
                        ['date' => now()->subDays(20), 'cost' => 2200],
                        ['date' => now()->subDays(10), 'cost' => 2350],
                        ['date' => now(), 'cost' => 2500],
                    ],
                ],
                [
                    'name' => 'Beef',
                    'purchases' => [
                        ['date' => now()->subDays(20), 'cost' => 10500],
                        ['date' => now()->subDays(10), 'cost' => 11000],
                        ['date' => now(), 'cost' => 12000],
                    ],
                ],
                [
                    'name' => 'Cooking Oil',
                    'purchases' => [
                        ['date' => now()->subDays(20), 'cost' => 4500],
                        ['date' => now()->subDays(10), 'cost' => 4800],
                        ['date' => now(), 'cost' => 4600],
                    ],
                ],
            ];

            foreach ($purchaseHistory as $history) {
                $ingredient = $restaurant->ingredients()
                    ->where('name', $history['name'])
                    ->firstOrFail();

                foreach ($history['purchases'] as $purchase) {
                    IngredientPurchase::updateOrCreate(
                        [
                            'restaurant_id' => $restaurant->id,
                            'ingredient_id' => $ingredient->id,
                            'purchase_date' => $purchase['date']->toDateString(),
                        ],
                        [
                            'quantity' => 1000,
                            'total_cost' => $purchase['cost'],
                            'unit_cost' => $purchase['cost'] / 1000,
                            'supplier' => 'Demo Supplier',
                        ]
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 2. MEALS AND RECIPES
            |--------------------------------------------------------------------------
            */

            $mealData = [
                'Wali Nyama' => [
                    'selling_price' => 7000,
                    'description' => 'Rice served with beef stew.',
                    'recipe' => [
                        'Rice' => 250,
                        'Beef' => 150,
                        'Cooking Oil' => 20,
                        'Onion' => 30,
                        'Tomato' => 40,
                        'Salt' => 5,
                    ],
                    'quantity_sold' => 20,
                ],

                'Beef Pilau' => [
                    'selling_price' => 8000,
                    'description' => 'Spiced rice prepared with beef.',
                    'recipe' => [
                        'Rice' => 250,
                        'Beef' => 120,
                        'Cooking Oil' => 25,
                        'Onion' => 40,
                        'Tomato' => 30,
                        'Salt' => 5,
                        'Pilau Masala' => 10,
                    ],
                    'quantity_sold' => 15,
                ],
            ];

            $meals = [];
            $mealCosts = [];

            foreach ($mealData as $name => $data) {

                $meal = Meal::updateOrCreate(
                    [
                        'restaurant_id' => $restaurant->id,
                        'name' => $name,
                    ],
                    [
                        'description' => $data['description'],
                        'selling_price' => $data['selling_price'],
                        'is_available' => true,
                    ]
                );

                $recipe = [];

                foreach ($data['recipe'] as $ingredientName => $quantity) {
                    $ingredient = $ingredients[$ingredientName];

                    $recipe[$ingredient->id] = [
                        'quantity' => $quantity,
                    ];
                }

                // Replace recipe with the exact seeded quantities
                $meal->ingredients()->sync($recipe);

                // Calculate ingredient cost per plate
                $unitCost = 0;

                foreach ($data['recipe'] as $ingredientName => $quantity) {
                    $unitCost += $quantity *
                        $ingredients[$ingredientName]->unit_cost;
                }

                $meals[$name] = $meal;
                $mealCosts[$name] = $unitCost;
            }

            /*
            |--------------------------------------------------------------------------
            | 3. SALES
            |--------------------------------------------------------------------------
            */

            foreach ($mealData as $name => $data) {

                $meal = $meals[$name];

                $quantity = $data['quantity_sold'];
                $unitPrice = $data['selling_price'];
                $unitCost = $mealCosts[$name];
                $lineTotal = $quantity * $unitPrice;

                // Find an existing matching seeded sale before creating one
                $saleId = DB::table('sales')
                    ->where('restaurant_id', $restaurant->id)
                    ->where('sale_date', $today)
                    ->where('total_amount', $lineTotal)
                    ->where('payment_method', 'CASH')
                    ->whereExists(function ($query) use ($meal) {
                        $query->select(DB::raw(1))
                            ->from('sale_items')
                            ->whereColumn('sale_items.sale_id', 'sales.id')
                            ->where('sale_items.meal_id', $meal->id);
                    })
                    ->value('id');

                if (!$saleId) {
                    $saleId = DB::table('sales')->insertGetId([
                        'restaurant_id' => $restaurant->id,
                        'sale_date' => $today,
                        'total_amount' => $lineTotal,
                        'payment_method' => 'CASH',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('sale_items')->updateOrInsert(
                    [
                        'sale_id' => $saleId,
                        'meal_id' => $meal->id,
                    ],
                    [
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'unit_cost' => $unitCost,
                        'line_total' => $lineTotal,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 4. OPERATING EXPENSES
            |--------------------------------------------------------------------------
            */

            $expenses = [
                [
                    'description' => 'Charcoal',
                    'category' => 'Fuel',
                    'amount' => 15000,
                ],
                [
                    'description' => 'LUKU Electricity',
                    'category' => 'Utilities',
                    'amount' => 8000,
                ],
                [
                    'description' => 'Water',
                    'category' => 'Utilities',
                    'amount' => 3000,
                ],
                [
                    'description' => 'Staff Wages',
                    'category' => 'Salaries',
                    'amount' => 30000,
                ],
            ];

            foreach ($expenses as $expense) {
                DB::table('expenses')->updateOrInsert(
                    [
                        'restaurant_id' => $restaurant->id,
                        'description' => $expense['description'],
                        'expense_date' => $today,
                    ],
                    [
                        'category' => $expense['category'],
                        'amount' => $expense['amount'],
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            $this->command->info(
                'Mama Neema Restaurant demo data seeded successfully.'
            );
        });
    }
}

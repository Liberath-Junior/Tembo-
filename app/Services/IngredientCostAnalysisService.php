<?php

namespace App\Services;

use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;

class IngredientCostAnalysisService
{
    public function analyse(
        Restaurant $restaurant,
        string $startDate,
        string $endDate
    ): array {
        $purchases = DB::table('ingredient_purchases')
            ->join(
                'ingredients',
                'ingredient_purchases.ingredient_id',
                '=',
                'ingredients.id'
            )
            ->where('ingredient_purchases.restaurant_id', $restaurant->id)
            ->whereDate('ingredient_purchases.purchase_date', '<=', $endDate)
            ->whereNotNull('ingredient_purchases.package_description')
            ->where('ingredient_purchases.package_description', '<>', '')
            ->select(
                'ingredient_purchases.id',
                'ingredient_purchases.ingredient_id',
                'ingredient_purchases.package_description',
                'ingredient_purchases.quantity',
                'ingredient_purchases.total_cost',
                'ingredient_purchases.purchase_date',
                'ingredients.name as ingredient_name'
            )
            ->orderByDesc('ingredient_purchases.purchase_date')
            ->orderByDesc('ingredient_purchases.id')
            ->get()
            ->groupBy(function ($purchase) {
                return $purchase->ingredient_id . '|' .
                    strtolower(trim($purchase->package_description));
            });

        $trends = [];

        foreach ($purchases as $packagePurchases) {
            $latest = $packagePurchases->first();

            if (
                $latest->purchase_date < $startDate ||
                $latest->purchase_date > $endDate
            ) {
                continue;
            }

            if ($packagePurchases->count() < 2) {
                continue;
            }

            $previous = $packagePurchases->skip(1)->first();

            if (
                (float) $latest->quantity <= 0 ||
                (float) $previous->quantity <= 0
            ) {
                continue;
            }

            $latestCost = (float) $latest->total_cost /
                (float) $latest->quantity;

            $previousCost = (float) $previous->total_cost /
                (float) $previous->quantity;

            $change = $latestCost - $previousCost;

            $percentageChange = $previousCost > 0
                ? ($change / $previousCost) * 100
                : null;

            $trends[] = [
                'ingredient_name' => $latest->ingredient_name,
                'package_description' => $latest->package_description,
                'latest_purchase_date' => $latest->purchase_date,
                'latest_package_cost' => round($latestCost, 2),
                'previous_package_cost' => round($previousCost, 2),
                'cost_change' => round($change, 2),
                'percentage_change' => $percentageChange !== null
                    ? round($percentageChange, 2)
                    : null,
                'direction' => $change > 0
                    ? 'increased'
                    : ($change < 0 ? 'decreased' : 'unchanged'),
            ];
        }

        return $trends;
    }
}

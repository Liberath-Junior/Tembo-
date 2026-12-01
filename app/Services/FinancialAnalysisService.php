<?php

namespace App\Services;

use App\Models\IngredientPurchase;
use App\Models\Restaurant;

class FinancialAnalysisService
{
    public function analyse(
        Restaurant $restaurant,
        string $startDate,
        string $endDate
    ): array {
        $sales = $restaurant->sales()
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->get();

        $revenue = (float) $sales->sum('total_amount');

        $ingredientPurchases = (float) IngredientPurchase::where(
            'restaurant_id',
            $restaurant->id
        )
            ->whereBetween('purchase_date', [$startDate, $endDate])
            ->sum('total_cost');

        $operatingExpenses = (float) $restaurant->expenses()
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->sum('amount');

        $totalExpenses = $ingredientPurchases + $operatingExpenses;

        $netOperatingProfit = $revenue - $totalExpenses;

        $netMargin = $revenue > 0
            ? ($netOperatingProfit / $revenue) * 100
            : 0;

        $ingredientPurchaseRatio = $revenue > 0
            ? ($ingredientPurchases / $revenue) * 100
            : 0;

        $operatingExpenseRatio = $revenue > 0
            ? ($operatingExpenses / $revenue) * 100
            : 0;

        $totalExpenseRatio = $revenue > 0
            ? ($totalExpenses / $revenue) * 100
            : 0;

        $salesCount = $sales->count();

        $averageSaleValue = $salesCount > 0
            ? $revenue / $salesCount
            : 0;

        return [
            'revenue' => round($revenue, 2),

            'ingredient_purchases' => round($ingredientPurchases, 2),

            'operating_expenses' => round($operatingExpenses, 2),

            'total_expenses' => round($totalExpenses, 2),

            'net_operating_profit' => round($netOperatingProfit, 2),

            'net_margin' => round($netMargin, 2),

            'ingredient_purchase_ratio' => round($ingredientPurchaseRatio, 2),

            'operating_expense_ratio' => round($operatingExpenseRatio, 2),

            'total_expense_ratio' => round($totalExpenseRatio, 2),

            'sales_count' => $salesCount,

            'average_sale_value' => round($averageSaleValue, 2),
        ];
    }
}

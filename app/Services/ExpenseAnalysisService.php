<?php

namespace App\Services;

use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;

class ExpenseAnalysisService
{
    public function analyse(
        Restaurant $restaurant,
        string $startDate,
        string $endDate,
        string $previousStartDate,
        string $previousEndDate
    ): array {
        $current = $this->categoryTotals(
            $restaurant,
            $startDate,
            $endDate
        );

        $previous = $this->categoryTotals(
            $restaurant,
            $previousStartDate,
            $previousEndDate
        );

        $totalExpenses = array_sum($current);
        $categories = array_unique(array_merge(
            array_keys($current),
            array_keys($previous)
        ));

        $analysis = [];

        foreach ($categories as $category) {
            $currentAmount = (float) ($current[$category] ?? 0);
            $previousAmount = (float) ($previous[$category] ?? 0);

            $change = $currentAmount - $previousAmount;

            $analysis[] = [
                'category' => $category,
                'current_amount' => $currentAmount,
                'previous_amount' => $previousAmount,
                'change' => $change,
                'percentage_change' => $previousAmount > 0
                    ? ($change / $previousAmount) * 100
                    : null,
                'share' => $totalExpenses > 0
                    ? ($currentAmount / $totalExpenses) * 100
                    : 0,
                'is_new' => $previousAmount == 0 && $currentAmount > 0,
            ];
        }

        usort($analysis, fn ($a, $b) =>
            $b['current_amount'] <=> $a['current_amount']
        );

        return [
            'categories' => $analysis,
            'total_expenses' => $totalExpenses,
            'previous_total_expenses' => array_sum($previous),
        ];
    }

    private function categoryTotals(
        Restaurant $restaurant,
        string $startDate,
        string $endDate
    ): array {
        $expenses = DB::table('expenses')
            ->where('restaurant_id', $restaurant->id)
            ->whereBetween('expense_date', [$startDate, $endDate])
            ->get(['category', 'amount']);

        $totals = [];

        foreach ($expenses as $expense) {
            $category = $expense->category ?: 'Uncategorized';

            $totals[$category] = ($totals[$category] ?? 0)
                + (float) $expense->amount;
        }

        return $totals;
    }
}

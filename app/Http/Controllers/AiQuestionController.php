<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Services\FinancialAnalysisService;
use App\Services\IngredientCostAnalysisService;
use App\Services\ExpenseAnalysisService;
use App\Services\AiFinancialAnalysisService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AiQuestionController extends Controller
{
    public function ask(
        Request $request,
        FinancialAnalysisService $financialService,
        IngredientCostAnalysisService $ingredientCostService,
        ExpenseAnalysisService $expenseService,
        AiFinancialAnalysisService $aiService
    ) {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $restaurant = Restaurant::where(
            'owner_id',
            auth()->id()
        )->firstOrFail();

        // Current reporting period
        $currentStart = Carbon::now()->startOfMonth();
        $currentEnd = Carbon::now();

        $startDate = $currentStart->toDateString();
        $endDate = $currentEnd->toDateString();

        // Previous month, same elapsed number of days
        $previousStart = $currentStart->copy()->subMonthNoOverflow();

        $previousEnd = $previousStart->copy()->day(
            min($currentEnd->day, $previousStart->daysInMonth)
        );

        $previousStartDate = $previousStart->toDateString();
        $previousEndDate = $previousEnd->toDateString();

        // Financial calculations remain in Laravel
        $financials = $financialService->analyse(
            $restaurant,
            $startDate,
            $endDate
        );

        $previousFinancials = $financialService->analyse(
            $restaurant,
            $previousStartDate,
            $previousEndDate
        );

        // Compare current and previous periods
        $comparison = [];

        $metrics = [
            'revenue',
            'ingredient_purchases',
            'operating_expenses',
            'total_expenses',
            'net_operating_profit',
            'net_margin',
        ];

        foreach ($metrics as $metric) {
            $current = (float) $financials[$metric];
            $previous = (float) $previousFinancials[$metric];
            $change = $current - $previous;

            $comparison[$metric] = [
                'current' => round($current, 2),
                'previous' => round($previous, 2),
                'change' => round($change, 2),
                'percentage_change' => $previous != 0
                    ? round(($change / abs($previous)) * 100, 2)
                    : null,
                'direction' => $change > 0
                    ? 'increase'
                    : ($change < 0 ? 'decrease' : 'unchanged'),
            ];
        }

        // Ingredient purchase price trends
        $ingredientCostTrends = $ingredientCostService->analyse(
            $restaurant,
            $startDate,
            $endDate
        );

        // Other operating expense categories
        $expenseCategoryAnalysis = $expenseService->analyse(
            $restaurant,
            $startDate,
            $endDate,
            $previousStartDate,
            $previousEndDate
        );

        // Prepare verified business information for AI
        $businessData = [
            'restaurant' => [
                'name' => $restaurant->name,
                'type' => $restaurant->restaurant_type,
                'location' => $restaurant->location,
            ],
            'reporting_period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
            'financials' => $financials,
            'previous_period_financials' => $previousFinancials,
            'comparison' => $comparison,
            'ingredient_purchase_price_trends' => $ingredientCostTrends,
            'other_operating_expense_analysis' => $expenseCategoryAnalysis,
        ];

        $answer = $aiService->answerQuestion(
            $validated['question'],
            $businessData
        );

        return back()
            ->with('ai_answer', $answer)
            ->with('ai_question', $validated['question']);
    }
}

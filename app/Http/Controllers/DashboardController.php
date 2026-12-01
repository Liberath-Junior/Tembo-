<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Services\FinancialAnalysisService;
use App\Services\BusinessInsightsService;
use App\Services\IngredientCostAnalysisService;
use App\Services\ExpenseAnalysisService;
use App\Services\AiFinancialAnalysisService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(
        Request $request,
        FinancialAnalysisService $financialService,
        BusinessInsightsService $insightsService,
        IngredientCostAnalysisService $ingredientCostService,
        ExpenseAnalysisService $expenseService,
        AiFinancialAnalysisService $aiFinancialService
    ) {
        $restaurant = Restaurant::where(
            'owner_id',
            auth()->id()
        )->firstOrFail();

        // Reporting periods
        $currentStart = Carbon::now()->startOfMonth();
        $currentEnd = Carbon::now();

        $startDate = $currentStart->toDateString();
        $endDate = $currentEnd->toDateString();

        $previousStart = $currentStart->copy()->subMonthNoOverflow();

        $previousEnd = $previousStart->copy()->day(
            min(
                $currentEnd->day,
                $previousStart->daysInMonth
            )
        );

        $previousStartDate = $previousStart->toDateString();
        $previousEndDate = $previousEnd->toDateString();

        // Current and previous financial performance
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

        // Period comparison
        $comparisonMetrics = [
            'revenue',
            'ingredient_purchases',
            'operating_expenses',
            'total_expenses',
            'net_operating_profit',
            'net_margin',
        ];

        $comparison = [];

        foreach ($comparisonMetrics as $metric) {
            $current = (float) $financials[$metric];
            $previous = (float) $previousFinancials[$metric];

            $change = $current - $previous;

            $percentageChange = $previous != 0
                ? ($change / abs($previous)) * 100
                : null;

            $comparison[$metric] = [
                'current' => round($current, 2),
                'previous' => round($previous, 2),
                'change' => round($change, 2),

                'percentage_change' => $percentageChange !== null
                    ? round($percentageChange, 2)
                    : null,

                'direction' => $change > 0
                    ? 'increased'
                    : ($change < 0 ? 'decreased' : 'unchanged'),

                'change_type' => $metric === 'net_margin'
                    ? 'percentage_points'
                    : 'amount',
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

        // Automated business insights
        $insights = $insightsService->generate(
            $financials,
            $comparison,
            $ingredientCostTrends,
            $expenseCategoryAnalysis
        );

        // AI financial explanation
        $aiAnalysis = $aiFinancialService->explain(
            $financials,
            $comparison,
            $ingredientCostTrends,
            $expenseCategoryAnalysis,
            $insights
        );

        // Recent sales
        $recentSales = $restaurant->sales()
            ->latest('sale_date')
            ->latest('id')
            ->take(5)
            ->get();

        // Recent operating expenses
        $recentExpenses = $restaurant->expenses()
            ->latest('expense_date')
            ->latest('id')
            ->take(5)
            ->get();

        // Dashboard
        return view('dashboard.index', compact(
            'restaurant',
            'financials',
            'previousFinancials',
            'comparison',
            'ingredientCostTrends',
            'expenseCategoryAnalysis',
            'insights',
            'aiAnalysis',
            'recentSales',
            'recentExpenses',
            'startDate',
            'endDate',
            'previousStartDate',
            'previousEndDate'
        ));
    }
}

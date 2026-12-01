<?php

namespace App\Services;

class BusinessInsightsService
{
    public function generate(
        array $financials,
        array $comparison,
        array $ingredientCostTrends = [],
        array $expenseCategoryAnalysis = []
    ): array {
        $insights = [];

        $revenue = (float) $financials['revenue'];
        $ingredientPurchases = (float) $financials['ingredient_purchases'];
        $expenses = (float) $financials['operating_expenses'];
        $totalExpenses = (float) $financials['total_expenses'];
        $netProfit = (float) $financials['net_operating_profit'];

        if ($revenue <= 0) {
            $this->add(
                $insights,
                'info',
                'No sales recorded',
                'There are no recorded sales for this reporting period.',
                'Record your daily sales to generate meaningful financial insights.'
            );
        }

        if ($netProfit < 0) {
            $this->add(
                $insights,
                'danger',
                'Operating loss detected',
                'Your recorded ingredient purchases and other operating expenses exceed your recorded revenue.',
                'Review ingredient spending, selling prices and other business expenses to identify where costs can be controlled.'
            );
        } elseif ($revenue > 0 && $financials['net_margin'] < 10) {
            $this->add(
                $insights,
                'warning',
                'Low operating profit margin',
                'Less than 10% of your revenue remains after recorded expenses.',
                'Review ingredient purchasing, menu prices and recurring operating expenses.'
            );
        } elseif ($revenue > 0 && $financials['net_margin'] >= 20) {
            $this->add(
                $insights,
                'success',
                'Healthy operating margin',
                'Your current net operating margin is at least 20%.',
                'Monitor spending and maintain the practices contributing to this performance.'
            );
        }

        if (
            $revenue > 0 &&
            $financials['ingredient_purchase_ratio'] > 40
        ) {
            $this->add(
                $insights,
                'warning',
                'High ingredient purchasing expenditure',
                'Recorded ingredient purchases exceed 40% of your sales revenue.',
                'Review purchase prices, supplier options and whether purchases are appropriate for your restaurant’s actual needs.'
            );
        }

        if (
            $revenue > 0 &&
            $financials['operating_expense_ratio'] > 30
        ) {
            $this->add(
                $insights,
                'warning',
                'High operating expenses',
                'Other recorded operating expenses consume more than 30% of revenue.',
                'Review expenses such as rent, wages, electricity, water and charcoal for possible savings.'
            );
        }

        $previousRevenue = (float) ($comparison['revenue']['previous'] ?? 0);
        $previousPurchases = (float) ($comparison['ingredient_purchases']['previous'] ?? 0);

        if ($previousRevenue > 0 && $previousPurchases > 0) {
            $revenueGrowth = (($revenue - $previousRevenue) / $previousRevenue) * 100;

            $purchaseGrowth = (
                    ($ingredientPurchases - $previousPurchases) /
                    $previousPurchases
                ) * 100;

            if ($purchaseGrowth > $revenueGrowth) {
                $this->add(
                    $insights,
                    'warning',
                    'Ingredient spending growing faster than sales',
                    'Recorded ingredient purchase spending is increasing faster than revenue.',
                    'Review purchase records and supplier prices. Check whether the increase reflects higher business activity or higher purchasing costs.'
                );
            }
        }

        $previousExpenses = (float) ($comparison['operating_expenses']['previous'] ?? 0);

        if ($previousRevenue > 0 && $previousExpenses > 0) {
            $revenueGrowth = (($revenue - $previousRevenue) / $previousRevenue) * 100;

            $expenseGrowth = (
                    ($expenses - $previousExpenses) /
                    $previousExpenses
                ) * 100;

            if ($expenseGrowth > $revenueGrowth) {
                $this->add(
                    $insights,
                    'warning',
                    'Operating expenses growing faster than sales',
                    'Other recorded operating expenses are increasing faster than revenue.',
                    'Identify which expense categories are responsible and investigate whether the additional spending is necessary.'
                );
            }
        }

        foreach ($ingredientCostTrends as $trend) {
            $change = $trend['percentage_change'] ?? null;

            if ($change === null) {
                continue;
            }

            if ($change >= 5) {
                $this->add(
                    $insights,
                    'warning',
                    'Ingredient purchase price increase',
                    $trend['ingredient_name'] . ' increased by ' .
                    number_format($change, 2) .
                    '% compared with its previous recorded purchase.',
                    'Compare supplier prices and investigate the reason for the increase before making purchasing decisions.'
                );
            } elseif ($change <= -5) {
                $this->add(
                    $insights,
                    'success',
                    'Ingredient purchase price decreased',
                    $trend['ingredient_name'] . ' decreased by ' .
                    number_format(abs($change), 2) .
                    '% compared with its previous recorded purchase.',
                    'Check whether the lower price is still available and whether the product meets your quality requirements.'
                );
            }
        }

        $categories = $expenseCategoryAnalysis['categories'] ?? [];

        foreach ($categories as $category) {
            $name = $category['category'];
            $amount = (float) $category['current_amount'];
            $share = (float) $category['share'];
            $change = $category['percentage_change'];

            if ($amount <= 0) {
                continue;
            }

            if ($share >= 40) {
                $this->add(
                    $insights,
                    'warning',
                    'High expense concentration',
                    $name . ' accounts for ' .
                    number_format($share, 2) .
                    '% of your other operating expenses.',
                    'Review this expense category for possible savings without affecting restaurant operations.'
                );
            }

            if ($change !== null && $change >= 20) {
                $this->add(
                    $insights,
                    'warning',
                    'Expense category increasing',
                    $name . ' spending increased by ' .
                    number_format($change, 2) .
                    '% compared with the previous period.',
                    'Investigate the reason for the increase and check whether the additional spending is necessary.'
                );
            }

            if ($category['is_new']) {
                $this->add(
                    $insights,
                    'info',
                    'New expense category',
                    'You recorded spending under ' . $name .
                    ' in the current period, but there was no recorded spending in the previous period.',
                    'Review this new expense and determine whether it is recurring or a one-time cost.'
                );
            }
        }

        if (empty($insights)) {
            $this->add(
                $insights,
                'info',
                'No major financial warning detected',
                'The current reporting period has not triggered any of the configured warning rules.',
                'Continue recording sales, ingredient purchases and operating expenses to maintain reliable financial monitoring.'
            );
        }

        return $insights;
    }

    private function add(
        array &$insights,
        string $type,
        string $title,
        string $message,
        string $recommendation
    ): void {
        $insights[] = [
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'recommendation' => $recommendation,
        ];
    }
}

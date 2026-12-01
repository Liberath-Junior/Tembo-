<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiFinancialAnalysisService
{
    private function askGroq(array $messages, int $maxTokens = 1000): ?string
    {
        $key = config('services.groq.key');

        if (!$key) {
            return null;
        }

        try {
            $response = Http::withToken($key)
                ->acceptJson()
                ->timeout(35)
                ->post(config('services.groq.url'), [
                    'model' => config('services.groq.model'),
                    'messages' => $messages,
                    'temperature' => 0.3,
                    'max_completion_tokens' => $maxTokens,
                    'response_format' => [
                        'type' => 'json_object',
                    ],
                ]);

            if (!$response->successful()) {
                Log::warning('TEMBO+ Groq request failed.', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return null;
            }

            return $response->json('choices.0.message.content');

        } catch (Throwable $e) {
            Log::error('TEMBO+ Groq error.', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function explain(
        array $financials,
        array $comparison,
        array $ingredientCostTrends,
        array $expenseCategoryAnalysis,
        array $insights
    ): array {
        $fallback = [
            'available' => false,
            'summary_en' => 'AI analysis is temporarily unavailable. Your financial figures and automated insights are still available.',
            'summary_sw' => 'Uchambuzi wa AI haupatikani kwa sasa. Takwimu zako za kifedha bado zinapatikana.',
            'recommendations_en' => [],
            'recommendations_sw' => [],
        ];

        $data = [
            'financials' => $financials,
            'comparison' => $comparison,
            'ingredient_purchase_price_trends' => $ingredientCostTrends,
            'other_expense_category_analysis' => $expenseCategoryAnalysis,
            'automated_insights' => $insights,
        ];

        $content = $this->askGroq([
            [
                'role' => 'system',
                'content' => <<<'PROMPT'
You are TEMBO+, a financial assistant for small restaurants in Tanzania.

Explain the supplied financial findings in simple English and Swahili.

Rules:
- The application calculates all financial figures. Never invent or alter figures.
- Use only the supplied data.
- Ingredient purchases are recorded purchase expenditures, not verified ingredient consumption.
- Do not claim purchase expenditure represents stock depletion or recipe costs.
- Do not recommend bulk purchasing simply because a purchase price decreased.
- Do not invent stock levels, demand, consumption or supplier prices.
- Give practical recommendations relevant to Tanzanian restaurants.
- Keep explanations concise.
- Return valid JSON only with these exact keys:
  summary_en, summary_sw, recommendations_en, recommendations_sw.
- Recommendation fields must be arrays of short strings.
PROMPT,
            ],
            [
                'role' => 'user',
                'content' => json_encode($data, JSON_PRETTY_PRINT),
            ],
        ], 1000);

        if (!$content) {
            return $fallback;
        }

        $result = json_decode($content, true);

        if (
            !is_array($result) ||
            !isset(
                $result['summary_en'],
                $result['summary_sw'],
                $result['recommendations_en'],
                $result['recommendations_sw']
            )
        ) {
            return $fallback;
        }

        return [
            'available' => true,
            'summary_en' => (string) $result['summary_en'],
            'summary_sw' => (string) $result['summary_sw'],
            'recommendations_en' => is_array($result['recommendations_en'])
                ? array_slice($result['recommendations_en'], 0, 5)
                : [],
            'recommendations_sw' => is_array($result['recommendations_sw'])
                ? array_slice($result['recommendations_sw'], 0, 5)
                : [],
        ];
    }

    public function answerQuestion(
        string $question,
        array $businessData
    ): array {
        $fallback = [
            'available' => false,
            'direct_answer' => 'I could not generate an answer right now. Please try again.',
            'items' => [],
            'actions' => [],
            'limitation' => null,
        ];

        $content = $this->askGroq([
            [
                'role' => 'system',
                'content' => <<<'PROMPT'
You are Ask TEMBO+, a financial and business assistant for small restaurants in Tanzania.

Answer the restaurant owner's question using only the supplied business data.

IMPORTANT RULES:
1. Never invent or alter financial figures.
2. Do not calculate new financial figures.
3. Ingredient purchases represent recorded spending, not verified stock consumption.
4. Never invent stock quantities, consumption, demand or supplier prices.
5. Do not recommend bulk purchasing simply because an ingredient price decreased.
6. If stock levels or usage information is missing, clearly explain that limitation.
7. Give practical advice suitable for Tanzanian restaurants.
8. Answer in the same language as the owner's question.
9. Do not use Markdown.

Return a valid JSON object with exactly these keys:

{
  "direct_answer": "A concise direct response.",
  "items": [
    {
      "name": "Relevant item or expense category",
      "priority": "High, Medium or Low",
      "reason": "Why this deserves attention based on supplied information.",
      "caution": "Important consideration."
    }
  ],
  "actions": [
    "One practical action the owner can take."
  ],
  "limitation": "Missing information or null if none."
}

For questions unrelated to purchasing, use the same structure.
Use an empty items array if there are no relevant items.
Return JSON only.
PROMPT,
            ],
            [
                'role' => 'user',
                'content' => "RESTAURANT FINANCIAL DATA:\n"
                    . json_encode($businessData, JSON_PRETTY_PRINT)
                    . "\n\nOWNER'S QUESTION:\n"
                    . $question,
            ],
        ], 1000);

        if (!$content) {
            return $fallback;
        }

        $result = json_decode($content, true);

        if (
            !is_array($result) ||
            !isset($result['direct_answer']) ||
            !is_string($result['direct_answer'])
        ) {
            return $fallback;
        }

        $items = is_array($result['items'] ?? null)
            ? array_slice($result['items'], 0, 6)
            : [];

        $actions = is_array($result['actions'] ?? null)
            ? array_slice($result['actions'], 0, 5)
            : [];

        return [
            'available' => true,
            'direct_answer' => $result['direct_answer'],
            'items' => array_values(array_filter($items, function ($item) {
                return is_array($item)
                    && isset($item['name'], $item['reason']);
            })),
            'actions' => array_values(array_filter($actions, 'is_string')),
            'limitation' => isset($result['limitation'])
            && is_string($result['limitation'])
                ? $result['limitation']
                : null,
        ];
    }
}


@extends('layouts.app')

@section('title', 'Business Dashboard')

@section('content')

    <h1>{{ $restaurant->name }}</h1>

    <p class="muted">
        Financial performance from
        {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}
        to
        {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}.
    </p>

    {{-- FINANCIAL OVERVIEW --}}

    <div class="grid">

        <div class="card">
            <span class="muted">Revenue</span>
            <div class="metric">
                {{ number_format($financials['revenue']) }}
            </div>
            <small>TZS</small>
        </div>

        <div class="card">
            <span class="muted">Ingredient Purchases</span>
            <div class="metric">
                {{ number_format($financials['ingredient_purchases']) }}
            </div>
            <small>TZS</small>
        </div>

        <div class="card">
            <span class="muted">Other Operating Expenses</span>
            <div class="metric">
                {{ number_format($financials['operating_expenses']) }}
            </div>
            <small>TZS</small>
        </div>

        <div class="card">
            <span class="muted">Total Expenses</span>
            <div class="metric">
                {{ number_format($financials['total_expenses']) }}
            </div>
            <small>TZS</small>
        </div>

        <div class="card">
            <span class="muted">Net Operating Profit</span>
            <div class="metric"
                 style="color: {{ $financials['net_operating_profit'] >= 0 ? '#087e68' : '#dc3545' }}">
                {{ number_format($financials['net_operating_profit']) }}
            </div>
            <small>TZS</small>
        </div>

        <div class="card">
            <span class="muted">Net Operating Margin</span>
            <div class="metric">
                {{ number_format($financials['net_margin'], 1) }}%
            </div>
        </div>

    </div>

    {{-- FINANCIAL PERFORMANCE INDICATORS --}}

    <div class="card">

        <h3>Financial Performance Indicators</h3>

        <p class="muted">
            Understand how your restaurant generates revenue
            and uses its money.
        </p>

        <div class="grid">

            <div>
                <span class="muted">Ingredient Purchase Ratio</span>
                <div class="metric">
                    {{ number_format($financials['ingredient_purchase_ratio'], 1) }}%
                </div>
                <small>Recorded ingredient purchases as a share of revenue.</small>
            </div>

            <div>
                <span class="muted">Operating Expense Ratio</span>
                <div class="metric">
                    {{ number_format($financials['operating_expense_ratio'], 1) }}%
                </div>
                <small>Other operating expenses as a share of revenue.</small>
            </div>

            <div>
                <span class="muted">Total Expense Ratio</span>
                <div class="metric">
                    {{ number_format($financials['total_expense_ratio'], 1) }}%
                </div>
                <small>Total recorded expenses as a share of revenue.</small>
            </div>

            <div>
                <span class="muted">Average Sale Value</span>
                <div class="metric">
                    {{ number_format($financials['average_sale_value']) }}
                </div>
                <small>TZS per recorded sale.</small>
            </div>

            <div>
                <span class="muted">Number of Sales</span>
                <div class="metric">
                    {{ number_format($financials['sales_count']) }}
                </div>
                <small>Recorded transactions.</small>
            </div>

        </div>

    </div>

    {{-- PERIOD COMPARISON --}}

    <div class="card">

        <h3>Performance Comparison</h3>

        <p class="muted">
            Current period compared with
            {{ \Carbon\Carbon::parse($previousStartDate)->format('d M Y') }}
            to
            {{ \Carbon\Carbon::parse($previousEndDate)->format('d M Y') }}.
        </p>

        @php
            $comparisonLabels = [
                'revenue' => 'Revenue',
                'ingredient_purchases' => 'Ingredient Purchases',
                'operating_expenses' => 'Other Operating Expenses',
                'total_expenses' => 'Total Expenses',
                'net_operating_profit' => 'Net Operating Profit',
            ];
        @endphp

        <table>
            <thead>
            <tr>
                <th>Metric</th>
                <th>Previous Period</th>
                <th>Current Period</th>
                <th>Change</th>
                <th>Percentage Change</th>
            </tr>
            </thead>

            <tbody>

            @foreach($comparisonLabels as $key => $label)

                @php
                    $item = $comparison[$key];

                    $isPositive = $item['change'] > 0;
                    $isNegative = $item['change'] < 0;
                @endphp

                <tr>
                    <td>{{ $label }}</td>

                    <td>
                        TZS {{ number_format($item['previous']) }}
                    </td>

                    <td>
                        TZS {{ number_format($item['current']) }}
                    </td>

                    <td style="color: {{ $isPositive ? '#087e68' : ($isNegative ? '#dc3545' : 'inherit') }}">
                        {{ $isPositive ? '+' : '' }}{{ number_format($item['change']) }}
                    </td>

                    <td>
                        @if($item['percentage_change'] !== null)
                            {{ $item['percentage_change'] > 0 ? '+' : '' }}{{ number_format($item['percentage_change'], 1) }}%
                        @else
                            N/A
                        @endif
                    </td>
                </tr>

            @endforeach

            </tbody>
        </table>

    </div>

    {{-- AUTOMATED BUSINESS INSIGHTS --}}

    <div class="card">

        <h3>Business Insights</h3>

        <p class="muted">
            Automated findings based on your restaurant's
            recorded financial performance.
        </p>

        @forelse($insights as $insight)

            @php
                $colors = [
                    'danger' => '#dc3545',
                    'warning' => '#d97706',
                    'success' => '#087e68',
                    'info' => '#3988ca',
                ];

                $color = $colors[$insight['type']] ?? '#3988ca';
            @endphp

            <div style="
                border-left: 4px solid {{ $color }};
                padding: 12px 16px;
                margin-bottom: 16px;
                background: #f8fafc;
                border-radius: 4px;
            ">

                <strong style="color: {{ $color }}">
                    {{ strtoupper($insight['type']) }}
                    — {{ $insight['title'] }}
                </strong>

                <p style="margin: 8px 0">
                    {{ $insight['message'] }}
                </p>

                <p style="margin-bottom: 0">
                    <strong>Recommended action:</strong>
                    {{ $insight['recommendation'] }}
                </p>

            </div>

        @empty

            <p class="muted">
                No business insights are currently available.
            </p>

        @endforelse

    </div>

    {{-- RECENT ACTIVITY --}}

    <div class="grid">

        <div class="card">

            <h3>Recent Sales</h3>

            @forelse($recentSales as $sale)

                <p>
                    {{ $sale->sale_date->format('d M Y') }}
                    — TZS {{ number_format($sale->total_amount) }}
                </p>

            @empty

                <p class="muted">No sales recorded.</p>

            @endforelse

        </div>

        <div class="card">

            <h3>Recent Other Operating Expenses</h3>

            @forelse($recentExpenses as $expense)

                <p>
                    {{ $expense->description }}
                    — TZS {{ number_format($expense->amount) }}
                </p>

            @empty

                <p class="muted">No other operating expenses recorded.</p>

            @endforelse

        </div>

    </div>

    {{-- AI FINANCIAL INTELLIGENCE --}}

    <div class="card">

        <h3>AI Financial Intelligence</h3>

        @if($aiAnalysis['available'])

            <div class="card mb-4">
                <h4>Business Analysis — English</h4>

                <p>{{ $aiAnalysis['summary_en'] }}</p>

                <strong>Recommended Actions</strong>

                <ul>
                    @forelse($aiAnalysis['recommendations_en'] as $recommendation)
                        <li>{{ $recommendation }}</li>
                    @empty
                        <li>No additional recommendations.</li>
                    @endforelse
                </ul>
            </div>

            <div class="card mb-4">
                <h4>Uchambuzi wa Biashara — Kiswahili</h4>

                <p>{{ $aiAnalysis['summary_sw'] }}</p>

                <strong>Hatua Zinazopendekezwa</strong>

                <ul>
                    @forelse($aiAnalysis['recommendations_sw'] as $recommendation)
                        <li>{{ $recommendation }}</li>
                    @empty
                        <li>Hakuna mapendekezo mengine.</li>
                    @endforelse
                </ul>
            </div>

        @else

            <p class="muted">
                {{ $aiAnalysis['summary_en'] }}
            </p>

        @endif

    </div>

    {{-- INGREDIENT PURCHASE PRICE TRENDS --}}

    <div class="card mb-4">

        <h3>Ingredient Purchase Price Trends</h3>

        <p class="muted">
            Compare the prices paid for the same ingredient package over time.
        </p>

        @forelse($ingredientCostTrends as $trend)

            <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                <div>
                    <strong>{{ $trend['ingredient_name'] }}</strong>

                    <div class="text-muted small">
                        Package: {{ $trend['package_description'] }}
                    </div>

                    <div class="text-muted small">
                        Previous: TZS {{ number_format($trend['previous_package_cost'], 2) }}

                        <br>

                        Latest: TZS {{ number_format($trend['latest_package_cost'], 2) }}
                    </div>

                    <div class="text-muted small">
                        Latest purchase:
                        {{ \Carbon\Carbon::parse($trend['latest_purchase_date'])->format('d M Y') }}
                    </div>
                </div>

                <div class="text-end">

                    @if($trend['direction'] === 'increased')

                        <span class="text-danger fw-bold">
                        +{{ number_format($trend['percentage_change'], 2) }}%
                    </span>

                    @elseif($trend['direction'] === 'decreased')

                        <span class="text-success fw-bold">
                        {{ number_format($trend['percentage_change'], 2) }}%
                    </span>

                    @else

                        <span class="text-muted fw-bold">0.00%</span>

                    @endif

                    <div class="small text-muted">
                        {{ ucfirst($trend['direction']) }}
                    </div>

                </div>

            </div>

        @empty

            <p class="text-muted">
                Record at least two purchases of the same package to see its price trend.
            </p>

        @endforelse

    </div>

    {{-- OTHER OPERATING EXPENSE CATEGORY ANALYSIS --}}

    <div class="card mb-4">

        <h3>Other Operating Expense Analysis</h3>

        <p class="muted">
            Understand how your non-ingredient operating expenses are distributed.
        </p>

        <div class="grid">

            <div>
                <div class="muted">Current Period</div>
                <h4>
                    TZS {{ number_format($expenseCategoryAnalysis['total_expenses'], 2) }}
                </h4>
            </div>

            <div>
                <div class="muted">Previous Period</div>
                <h4>
                    TZS {{ number_format($expenseCategoryAnalysis['previous_total_expenses'], 2) }}
                </h4>
            </div>

        </div>

        @forelse($expenseCategoryAnalysis['categories'] as $category)

            <div class="border-bottom py-3">

                <div class="d-flex justify-content-between">
                    <strong>{{ $category['category'] }}</strong>

                    <strong>
                        TZS {{ number_format($category['current_amount'], 2) }}
                    </strong>
                </div>

                <div class="progress my-2" style="height: 8px;">
                    <div
                        class="progress-bar"
                        role="progressbar"
                        style="width: {{ min(100, $category['share']) }}%"
                        aria-valuenow="{{ $category['share'] }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>

                <div class="d-flex justify-content-between small text-muted">

                    <span>
                        {{ number_format($category['share'], 2) }}% of other operating expenses
                    </span>

                    <span>

                        @if($category['is_new'])

                            New category

                        @elseif($category['percentage_change'] !== null)

                            @if($category['change'] > 0)

                                <span class="text-danger">
                                    +{{ number_format($category['percentage_change'], 2) }}%
                                </span>

                            @elseif($category['change'] < 0)

                                <span class="text-success">
                                    {{ number_format($category['percentage_change'], 2) }}%
                                </span>

                            @else

                                No change

                            @endif

                        @else

                            No previous spending

                        @endif

                    </span>

                </div>

                <div class="small text-muted mt-1">
                    Previous: TZS {{ number_format($category['previous_amount'], 2) }}
                </div>

            </div>

        @empty

            <p class="text-muted">
                No other operating expenses recorded for this period.
            </p>

        @endforelse

    </div>

    {{-- ASK TEMBO+ AI --}}

    <div class="card mt-4">

        <h3>Ask TEMBO+ AI</h3>

        <p class="muted">
            Ask questions about your restaurant's financial performance
            and receive practical advice based on your recorded data.
        </p>

        @if(session()->has('ai_answer'))

            @php
                $answer = session('ai_answer');
            @endphp

            <div style="
                background:#fffefa;
                border:1px solid #e9e7df;
                border-radius:8px;
                padding:22px;
                margin:20px 0;
            ">

                <div style="margin-bottom:18px;">

                    <span style="
                        color:#c87545;
                        font-size:11px;
                        font-weight:700;
                        letter-spacing:1.5px;
                    ">
                        TEMBO+ BUSINESS ASSISTANT
                    </span>

                    <h3 style="margin:7px 0;">Your question and answer</h3>

                </div>

                <div style="
                    background:#f7f5ef;
                    padding:15px;
                    border-radius:6px;
                    margin-bottom:22px;
                ">

                    <small class="muted">YOUR QUESTION</small>

                    <p style="margin:6px 0 0;font-weight:600;">
                        {{ session('ai_question') }}
                    </p>

                </div>

                @if(is_array($answer) && !empty($answer['available']))

                    <div style="margin-bottom:22px;">

                        <h3>What you should know</h3>

                        <p style="line-height:1.8;color:#4b554c;">
                            {{ $answer['direct_answer'] }}
                        </p>

                    </div>

                    @if(!empty($answer['items']))

                        <div style="margin-bottom:24px;">

                            <h3>Recommended priorities</h3>

                            <div style="
                                display:grid;
                                grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
                                gap:14px;
                                margin-top:14px;
                            ">

                                @foreach($answer['items'] as $item)

                                    <div style="
                                        border:1px solid #e9e7df;
                                        border-radius:8px;
                                        padding:17px;
                                        background:white;
                                    ">

                                        <div style="
                                            display:flex;
                                            justify-content:space-between;
                                            align-items:center;
                                            gap:8px;
                                        ">

                                            <strong style="color:#183d32;">
                                                {{ $item['name'] }}
                                            </strong>

                                            <span style="
                                                font-size:10px;
                                                font-weight:700;
                                                color:#c87545;
                                            ">
                                                {{ $item['priority'] ?? 'Review' }}
                                            </span>

                                        </div>

                                        <p style="
                                            font-size:13px;
                                            color:#555e55;
                                            line-height:1.7;
                                            margin:13px 0;
                                        ">
                                            {{ $item['reason'] }}
                                        </p>

                                        @if(!empty($item['caution']))

                                            <div style="
                                                border-top:1px solid #e9e7df;
                                                padding-top:10px;
                                            ">

                                                <small style="
                                                    color:#8a674e;
                                                    font-weight:600;
                                                ">
                                                    Consider
                                                </small>

                                                <p style="
                                                    font-size:12px;
                                                    color:#747a72;
                                                    margin:5px 0 0;
                                                ">
                                                    {{ $item['caution'] }}
                                                </p>

                                            </div>

                                        @endif

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @endif

                    @if(!empty($answer['actions']))

                        <div style="margin-bottom:20px;">

                            <h3>Practical next steps</h3>

                            <ol style="
                                padding-left:22px;
                                color:#4b554c;
                                line-height:2;
                            ">

                                @foreach($answer['actions'] as $action)
                                    <li>{{ $action }}</li>
                                @endforeach

                            </ol>

                        </div>

                    @endif

                    @if(!empty($answer['limitation']))

                        <div style="
                            background:#fff6e9;
                            border-left:3px solid #c87545;
                            padding:14px;
                            border-radius:4px;
                        ">

                            <strong style="font-size:12px;color:#8a572e;">
                                Important information
                            </strong>

                            <p style="
                                font-size:13px;
                                margin:6px 0 0;
                                color:#685744;
                            ">
                                {{ $answer['limitation'] }}
                            </p>

                        </div>

                    @endif

                @else

                    <p class="muted">
                        {{ is_array($answer) ? ($answer['direct_answer'] ?? 'Unable to generate an answer.') : 'Unable to generate an answer.' }}
                    </p>

                @endif

            </div>

        @endif

        <form method="POST" action="{{ route('ai.ask') }}">

            @csrf

            <div style="margin-bottom:12px;">

                <textarea
                    name="question"
                    rows="3"
                    maxlength="1000"
                    required
                    placeholder="Example: Why are my operating expenses increasing?"
                    style="
                        width:100%;
                        padding:12px;
                        border:1px solid #ddd;
                        border-radius:6px;
                        resize:vertical;
                    "
                >{{ old('question', session('ai_question')) }}</textarea>

                @error('question')
                <small style="color:#dc3545;">
                    {{ $message }}
                </small>
                @enderror

            </div>

            <button
                type="submit"
                style="
                    background:#183d32;
                    color:white;
                    border:none;
                    padding:12px 22px;
                    border-radius:6px;
                    cursor:pointer;
                "
            >
                Ask TEMBO+ <span aria-hidden="true">→</span>
            </button>

        </form>

        <p class="muted" style="margin-top:12px;font-size:13px;">
            Ask in English or Kiswahili. Answers are based on your restaurant's
            recorded financial information.
        </p>

    </div>

@endsection

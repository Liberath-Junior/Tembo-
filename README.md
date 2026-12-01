# TEMBO+

**Know your numbers. Understand your business. Grow smarter.**

TEMBO+ is an AI-powered financial intelligence platform designed to help small restaurant owners in Tanzania understand their business finances and make better financial decisions.

Instead of simply recording daily transactions, TEMBO+ turns sales, ingredient purchases, and operating expenses into meaningful financial insights.

## The Problem

Many small restaurant owners struggle to:

- Understand how much profit their business actually makes.
- Track changes in ingredient purchase prices.
- Identify where most of their money is going.
- Compare financial performance across different periods.
- Make informed financial decisions using their records.

TEMBO+ addresses this lack of financial visibility by turning everyday business records into understandable financial information.

## The Solution

TEMBO+ helps restaurant owners monitor their financial performance through automated analysis and AI-powered explanations.

The platform follows a simple process:

**Record → Analyse → Understand → Act**

## Key Features

- **Financial Dashboard:** View revenue, ingredient purchases, other operating expenses, total expenses, and net operating profit.
- **Financial Performance Indicators:** Understand net operating margin, expense ratios, average sale value, and sales volume.
- **Ingredient Purchase Tracking:** Record ingredient purchases, package sizes, quantities, and amounts paid.
- **Purchase Price Analysis:** Compare the prices paid for matching ingredient packages over time.
- **Expense Analysis:** Understand spending patterns across operating expense categories.
- **Performance Comparison:** Compare current and previous financial periods.
- **Automated Business Insights:** Identify important financial changes, potential risks, and spending patterns.
- **AI Financial Explanations:** Receive understandable financial explanations and recommendations in English and Swahili.
- **Ask TEMBO+:** Ask questions about your restaurant's financial performance and receive structured AI-generated responses.

## Target Market

TEMBO+ initially focuses on:

- Small independent restaurants.
- Local eateries.
- Food businesses and takeaways.
- Restaurant owners who need a clearer understanding of their finances.

The initial target market is Tanzania, with the potential to expand across Africa.

## Business Model

TEMBO+ is planned as a **freemium SaaS platform**.

- **Free Plan:** Basic business records and financial summaries.
- **Premium Plan:** Advanced financial analysis, deeper business insights, and increased AI usage.

Pricing and premium features will be refined through user feedback and market validation.

## Technology Stack

| Component | Technology |
|---|---|
| Backend | Laravel 13 |
| Programming Language | PHP 8.4 |
| Database | PostgreSQL |
| Frontend | Blade, HTML, CSS |
| AI Integration | Groq API |
| Development Tools | PhpStorm, Composer, Node.js |

## Financial Analysis

TEMBO+ uses deterministic financial calculations to produce its financial indicators.

The main calculations include:

**Total Expenses**

`Ingredient Purchases + Other Operating Expenses`

**Net Operating Profit**

`Revenue - Total Expenses`

**Net Operating Margin**

`(Net Operating Profit / Revenue) × 100`

AI is used to explain calculated financial results and generate recommendations. It does not replace the application's financial calculations.

*Net operating profit is an operational measure based on recorded sales and expenses. It should not be interpreted as fully adjusted accounting profit.*

## Getting Started

### Requirements

- PHP 8.4 or later
- Composer
- PostgreSQL
- Node.js and npm
- Git

### Installation

1. Clone the repository:

```bash
git clone YOUR_REPOSITORY_URL
cd tembo-plus
```

2. Install PHP dependencies:

```bash
composer install
```

3. Create your environment file:

```bash
cp .env.example .env
```

4. Generate the application key:

```bash
php artisan key:generate
```

5. Configure your PostgreSQL database credentials in `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tembo
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. Create the database in PostgreSQL, then run migrations:

```bash
php artisan migrate
```

7. Install frontend dependencies and build assets:

```bash
npm install
npm run build
```

8. Start the Laravel development server:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

### AI Configuration

Configure your Groq API credentials in the environment file using the variable names expected by the application's `config/services.php` configuration.

Never commit API keys or other secrets to GitHub.

## Current Development Status

**TEMBO+ is under active MVP development.**

The current development focuses on:

- Restaurant financial records and dashboard.
- Revenue and expense analysis.
- Ingredient purchase tracking and price comparisons.
- Automated financial insights.
- AI-powered financial explanations.
- English and Swahili support for AI responses.

Future development will focus on testing with restaurant owners, improving usability, and refining the premium subscription model.

## Current Scope and Limitations

TEMBO+ currently focuses on financial visibility rather than full inventory management.

- It does not currently track actual stock levels.
- It does not calculate ingredient consumption from recipes.
- It does not provide meal-level profitability calculations.
- Financial analysis depends on the accuracy and completeness of recorded business data.

## Vision

To make financial intelligence accessible to small restaurant owners, helping them understand their numbers, identify financial challenges, and make smarter business decisions.

---

**TEMBO+ — Know your numbers. Understand your business. Grow smarter.**

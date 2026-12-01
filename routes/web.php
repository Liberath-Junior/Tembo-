<?php

use App\Http\Controllers\AiQuestionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ExpenseController;


Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/meals', [MealController::class, 'index'])
        ->name('meals.index');

    Route::get('/meals/create', [MealController::class, 'create'])
        ->name('meals.create');

    Route::post('/meals', [MealController::class, 'store'])
        ->name('meals.store');

    Route::get('/ingredients', [IngredientController::class, 'index'])
        ->name('ingredients.index');

    Route::post('/ingredients', [IngredientController::class, 'store'])
        ->name('ingredients.store');

    Route::get('/sales', [SaleController::class, 'index'])
        ->name('sales.index');

    Route::get('/sales/create', [SaleController::class, 'create'])
        ->name('sales.create');

    Route::post('/sales', [SaleController::class, 'store'])
        ->name('sales.store');

    Route::get('/expenses', [ExpenseController::class, 'index'])
        ->name('expenses.index');

    Route::post('/expenses', [ExpenseController::class, 'store'])
        ->name('expenses.store');
    Route::post('/ai/ask', [AiQuestionController::class, 'ask'])
        ->middleware('auth')
        ->name('ai.ask');

});


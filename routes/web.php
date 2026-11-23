<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Owner\CategoryController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\FoodItemController;
use App\Http\Controllers\Student\CartController;
use App\Http\Controllers\Student\HomeController;
use App\Http\Controllers\Student\QuickCheckoutController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Root Entry Redirect
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'owner'
            ? redirect()->route('owner.dashboard')
            : redirect()->route('student.home');
    }

    return redirect()->route('login');
});

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Shared Authenticated Logout Route
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected Canteen Owner Portal Routes (Modules 4, 5 & 9)
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Module 4: Category Management
        Route::resource('categories', CategoryController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])
            ->name('categories.toggle');

        // Module 5: Food Menu CRUD, Image Upload & Stock Control
        Route::resource('food-items', FoodItemController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::patch('/food-items/{foodItem}/toggle-availability', [FoodItemController::class, 'toggleAvailability'])
            ->name('food-items.toggle-availability');

        Route::patch('/food-items/{foodItem}/toggle-featured', [FoodItemController::class, 'toggleFeatured'])
            ->name('food-items.toggle-featured');
    });

// Protected Student Portal Routes (Modules 6, 7 & 8)
Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/home', [HomeController::class, 'index'])->name('home');

        // Module 7: Persistent Session Cart
        Route::prefix('cart')->name('cart.')->group(function () {
            Route::get('/summary', [CartController::class, 'summary'])->name('summary');
            Route::post('/add', [CartController::class, 'add'])->name('add');
            Route::patch('/increment/{foodItem}', [CartController::class, 'increment'])->name('increment');
            Route::patch('/decrement/{foodItem}', [CartController::class, 'decrement'])->name('decrement');
            Route::delete('/remove/{foodItem}', [CartController::class, 'remove'])->name('remove');
            Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
        });

        // Quick UPI Checkout & Confirmation Routes
        Route::get('/checkout/{foodItem}', [QuickCheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout/confirm', [QuickCheckoutController::class, 'confirm'])->name('checkout.confirm');
    });
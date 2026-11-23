<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FoodItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the Owner Command Center with live database KPIs and recent orders.
     */
    public function index(): View
    {
        $todayOrdersCount      = Order::whereDate('created_at', today())->count();
        $activeOrdersCount     = Order::whereIn('order_status', ['pending', 'preparing'])->count();
        $totalPaidRevenue      = (float) Order::where('payment_status', 'paid')->sum('total_amount');

        $activeCategoriesCount = Category::where('is_active', true)->count();
        $totalCategoriesCount  = Category::count();

        $activeFoodItemsCount  = FoodItem::where('is_available', true)->count();
        $totalFoodItemsCount   = FoodItem::count();

        $totalStudentsCount    = User::where('role', 'student')->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('owner.dashboard', compact(
            'todayOrdersCount',
            'activeOrdersCount',
            'totalPaidRevenue',
            'activeCategoriesCount',
            'totalCategoriesCount',
            'activeFoodItemsCount',
            'totalFoodItemsCount',
            'totalStudentsCount',
            'recentOrders'
        ));
    }
}
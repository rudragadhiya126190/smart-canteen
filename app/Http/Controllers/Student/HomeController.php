<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the Student Home menu with live search, category & quick filters,
     * and clear In-Stock vs. Out-of-Stock visibility.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category', 'all');
        $quickFilter = $request->query('quick', 'all');

        if (!in_array($quickFilter, ['all', 'veg', 'under50', 'bestseller'], true)) {
            $quickFilter = 'all';
        }

        $selectedCategoryId = null;
        if ($categoryId !== null && $categoryId !== '' && $categoryId !== 'all' && is_numeric($categoryId)) {
            $selectedCategoryId = (int) $categoryId;
        }

        // Active categories with available dish count
        $categories = Category::where('is_active', true)
            ->withCount([
                'foodItems' => fn ($query) => $query->where('is_available', true),
            ])
            ->orderBy('name')
            ->get();

        if ($selectedCategoryId !== null && !$categories->contains('id', $selectedCategoryId)) {
            $selectedCategoryId = null;
        }

        // Base query: dishes belonging to active categories only
        $baseQuery = FoodItem::with('category')
            ->whereHas('category', fn ($query) => $query->where('is_active', true));

        if ($selectedCategoryId !== null) {
            $baseQuery->where('category_id', $selectedCategoryId);
        }

        if ($search !== '') {
            $escaped = addcslashes($search, '%_\\');
            $baseQuery->where(function ($query) use ($escaped) {
                $query->where('name', 'like', "%{$escaped}%")
                    ->orWhere('description', 'like', "%{$escaped}%")
                    ->orWhereHas('category', function ($catQuery) use ($escaped) {
                        $catQuery->where('name', 'like', "%{$escaped}%");
                    });
            });
        }

        if ($quickFilter === 'veg') {
            $baseQuery->where('is_veg', true);
        } elseif ($quickFilter === 'under50') {
            $baseQuery->where('price', '<=', 50);
        } elseif ($quickFilter === 'bestseller') {
            $baseQuery->where('is_featured', true);
        }

        // Order In-Stock items first, then Featured, then latest
        $dishes = (clone $baseQuery)
            ->orderByDesc('is_available')
            ->orderByDesc('is_featured')
            ->latest('id')
            ->get();

        $inStockDishes = $dishes->where('is_available', true)->values();
        $outOfStockDishes = $dishes->where('is_available', false)->values();

        // Highlight counts & featured picks from active categories
        $activeMenuScope = FoodItem::whereHas('category', fn ($query) => $query->where('is_active', true));

        $counts = [
            'total_filtered' => $dishes->count(),
            'in_stock_filtered' => $inStockDishes->count(),
            'out_of_stock_filtered' => $outOfStockDishes->count(),
            'total_in_stock' => (clone $activeMenuScope)->where('is_available', true)->count(),
            'total_bestsellers' => (clone $activeMenuScope)->where('is_available', true)->where('is_featured', true)->count(),
            'total_under50' => (clone $activeMenuScope)->where('is_available', true)->where('price', '<=', 50)->count(),
        ];

        $featuredHighlights = FoodItem::with('category')
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->where('is_available', true)
            ->where('is_featured', true)
            ->latest('id')
            ->take(4)
            ->get();

        return view('student.home', [
            'categories' => $categories,
            'dishes' => $dishes,
            'inStockDishes' => $inStockDishes,
            'outOfStockDishes' => $outOfStockDishes,
            'featuredHighlights' => $featuredHighlights,
            'counts' => $counts,
            'filters' => [
                'search' => $search,
                'category' => $selectedCategoryId ?? 'all',
                'quick' => $quickFilter,
            ],
        ]);
    }
}

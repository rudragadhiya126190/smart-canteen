<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FoodItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class FoodItemController extends Controller
{
    /**
     * Display all food items with search, category, dietary, and stock filters.
     */
    public function index(Request $request): View
    {
        $search     = trim((string) $request->query('search', ''));
        $categoryId = (string) $request->query('category_id', '');
        $diet       = (string) $request->query('diet', 'all');
        $stock      = (string) $request->query('stock', 'all');

        if (!in_array($diet, ['all', 'veg', 'nonveg'], true)) {
            $diet = 'all';
        }

        if (!in_array($stock, ['all', 'available', 'out_of_stock'], true)) {
            $stock = 'all';
        }

        $foodItems = FoodItem::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($catQuery) use ($search) {
                            $catQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($categoryId !== '' && ctype_digit($categoryId), function ($query) use ($categoryId) {
                $query->where('category_id', (int) $categoryId);
            })
            ->when($diet === 'veg', fn ($query) => $query->where('is_veg', true))
            ->when($diet === 'nonveg', fn ($query) => $query->where('is_veg', false))
            ->when($stock === 'available', fn ($query) => $query->where('is_available', true))
            ->when($stock === 'out_of_stock', fn ($query) => $query->where('is_available', false))
            ->latest()
            ->get();

        // Active categories first, followed by inactive ones so existing items remain editable
        $categories = Category::query()
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        $counts = [
            'total'        => FoodItem::count(),
            'in_stock'     => FoodItem::where('is_available', true)->count(),
            'out_of_stock' => FoodItem::where('is_available', false)->count(),
            'featured'     => FoodItem::where('is_featured', true)->count(),
        ];

        return view('owner.food-items.index', compact(
            'foodItems',
            'categories',
            'counts',
            'search',
            'categoryId',
            'diet',
            'stock'
        ));
    }

    /**
     * Store a newly created food item with optional image upload.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'  => ['required', 'exists:categories,id'],
            'name'         => ['required', 'string', 'max:120'],
            'description'  => ['nullable', 'string', 'max:500'],
            'price'        => ['required', 'numeric', 'min:1', 'max:9999'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_veg'       => ['nullable', 'boolean'],
            'is_featured'  => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('food_items', 'public');
        }

        $foodItem = FoodItem::create([
            'category_id'  => $validated['category_id'],
            'name'         => trim($validated['name']),
            'description'  => isset($validated['description']) ? trim($validated['description']) : null,
            'price'        => $validated['price'],
            'image'        => $imagePath,
            'is_veg'       => $request->boolean('is_veg', true),
            'is_featured'  => $request->boolean('is_featured', false),
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()
            ->route('owner.food-items.index')
            ->with('success', "Dish \"{$foodItem->name}\" added to the menu successfully.");
    }

    /**
     * Update an existing food item and replace/remove stored image cleanly.
     */
    public function update(Request $request, FoodItem $foodItem): RedirectResponse
    {
        $validated = $request->validate([
            'category_id'  => ['required', 'exists:categories,id'],
            'name'         => ['required', 'string', 'max:120'],
            'description'  => ['nullable', 'string', 'max:500'],
            'price'        => ['required', 'numeric', 'min:1', 'max:9999'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_veg'       => ['nullable', 'boolean'],
            'is_featured'  => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $imagePath = $foodItem->image;

        if ($request->hasFile('image')) {
            if ($foodItem->image && Storage::disk('public')->exists($foodItem->image)) {
                Storage::disk('public')->delete($foodItem->image);
            }
            $imagePath = $request->file('image')->store('food_items', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($foodItem->image && Storage::disk('public')->exists($foodItem->image)) {
                Storage::disk('public')->delete($foodItem->image);
            }
            $imagePath = null;
        }

        $foodItem->update([
            'category_id'  => $validated['category_id'],
            'name'         => trim($validated['name']),
            'description'  => isset($validated['description']) ? trim($validated['description']) : null,
            'price'        => $validated['price'],
            'image'        => $imagePath,
            'is_veg'       => $request->boolean('is_veg', true),
            'is_featured'  => $request->boolean('is_featured', false),
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()
            ->route('owner.food-items.index')
            ->with('success', "Dish \"{$foodItem->name}\" updated successfully.");
    }

    /**
     * 1-click In-Stock / Out-of-Stock toggle.
     */
    public function toggleAvailability(FoodItem $foodItem): RedirectResponse
    {
        $foodItem->is_available = !$foodItem->is_available;
        $foodItem->save();

        $statusLabel = $foodItem->is_available ? 'In Stock' : 'Out of Stock';

        return back()->with(
            'success',
            "\"{$foodItem->name}\" is now marked as {$statusLabel}."
        );
    }

    /**
     * 1-click Featured / Bestseller toggle.
     */
    public function toggleFeatured(FoodItem $foodItem): RedirectResponse
    {
        $foodItem->is_featured = !$foodItem->is_featured;
        $foodItem->save();

        $message = $foodItem->is_featured
            ? "\"{$foodItem->name}\" marked as a Featured Bestseller."
            : "\"{$foodItem->name}\" removed from Featured items.";

        return back()->with('success', $message);
    }

    /**
     * Delete food item and remove its image file from public storage.
     */
    public function destroy(FoodItem $foodItem): RedirectResponse
    {
        $itemName = $foodItem->name;

        if ($foodItem->image && Storage::disk('public')->exists($foodItem->image)) {
            Storage::disk('public')->delete($foodItem->image);
        }

        $foodItem->delete();

        return redirect()
            ->route('owner.food-items.index')
            ->with('success', "Dish \"{$itemName}\" deleted from the menu.");
    }
}
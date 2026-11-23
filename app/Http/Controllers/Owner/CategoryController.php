<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Reusable Bootstrap Icon presets for Add/Edit modals.
     */
    private const ICON_PRESETS = [
        'bi-cup-hot'   => 'Hot Drinks',
        'bi-egg-fried' => 'Breakfast',
        'bi-fire'      => 'Hot Snacks',
        'bi-cup-straw' => 'Beverages',
        'bi-basket'    => 'Combos',
        'bi-cake2'     => 'Desserts',
        'bi-bowl-hot'  => 'Meals & Bowls',
    ];

    /**
     * Display categories with item counts, search, and status filter.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');

        if (!in_array($status, ['all', 'active', 'inactive'], true)) {
            $status = 'all';
        }

        $categories = Category::query()
            ->withCount('foodItems')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest()
            ->get();

        $counts = [
            'all'      => Category::count(),
            'active'   => Category::where('is_active', true)->count(),
            'inactive' => Category::where('is_active', false)->count(),
        ];

        return view('owner.categories.index', [
            'categories'  => $categories,
            'search'      => $search,
            'status'      => $status,
            'counts'      => $counts,
            'iconPresets' => self::ICON_PRESETS,
        ]);
    }

    /**
     * Store a newly created category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:100', 'unique:categories,name'],
            'icon'      => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $icon = $this->normalizeIcon($validated['icon'] ?? null);

        $category = Category::create([
            'name'      => trim($validated['name']),
            'icon'      => $icon,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('owner.categories.index')
            ->with('success', "Category \"{$category->name}\" created successfully.");
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name'      => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'icon'      => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name'      => trim($validated['name']),
            'icon'      => $this->normalizeIcon($validated['icon'] ?? null),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('owner.categories.index')
            ->with('success', "Category \"{$category->name}\" updated successfully.");
    }

    /**
     * Toggle a category's active/inactive status in 1 click.
     */
    public function toggleStatus(Category $category): RedirectResponse
    {
        $category->is_active = !$category->is_active;
        $category->save();

        $stateLabel = $category->is_active ? 'Active' : 'Inactive';

        return back()->with(
            'success',
            "Category \"{$category->name}\" is now {$stateLabel}."
        );
    }

    /**
     * Delete a category cleanly.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $categoryName = $category->name;
        $category->delete();

        return redirect()
            ->route('owner.categories.index')
            ->with('success', "Category \"{$categoryName}\" deleted successfully.");
    }

    /**
     * Clean optional leading 'bi ' prefix and provide a safe default icon.
     */
    private function normalizeIcon(?string $icon): string
    {
        $cleaned = trim((string) $icon);

        if ($cleaned === '') {
            return 'bi-cup-hot';
        }

        return preg_replace('/^bi\s+/i', '', $cleaned) ?: 'bi-cup-hot';
    }
}
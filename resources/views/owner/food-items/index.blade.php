@extends('layouts.owner')

@section('page_title', 'Food Menu & Stock')
@section('page_subtitle', 'Manage canteen dishes, photos, pricing, bestsellers & live stock')

@section('topbar_actions')
    <button type="button"
            class="z-btn-primary d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal"
            data-bs-target="#addFoodItemModal">
        <i class="bi bi-plus-lg"></i>
        <span>Add Dish</span>
    </button>
@endsection

@push('styles')
<style>
    .z-dish-thumb {
        width: 58px;
        height: 46px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--z-border);
        flex-shrink: 0;
        background-color: var(--z-bg-band);
    }

    .z-dish-thumb-fallback {
        width: 58px;
        height: 46px;
        border-radius: 10px;
        border: 1px dashed #CFD4DC;
        background-color: var(--z-bg-canvas);
        color: var(--z-text-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .z-star-btn {
        border: 1px solid var(--z-border);
        background: #FFFFFF;
        color: #9CA3AF;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .z-star-btn:hover {
        border-color: #F59E0B;
        color: #D97706;
        background: #FFFBEB;
    }

    .z-star-btn.is-featured {
        border-color: #F59E0B;
        background: #FFFBEB;
        color: #F59E0B;
    }

    .z-stock-toggle-btn {
        border: none;
        cursor: pointer;
        transition: transform 0.15s ease, opacity 0.15s ease;
    }

    .z-stock-toggle-btn:hover {
        transform: translateY(-1px);
        opacity: 0.9;
    }

    .z-upload-preview-box {
        width: 100%;
        height: 150px;
        border-radius: 12px;
        border: 1.5px dashed #CBD5E1;
        background-color: var(--z-bg-canvas);
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .z-upload-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .z-diet-radio-card {
        flex: 1;
        cursor: pointer;
    }

    .z-diet-radio-card input {
        display: none;
    }

    .z-diet-radio-pill {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 10px;
        border: 1.5px solid var(--z-border);
        background: #FFFFFF;
        font-weight: 600;
        font-size: 0.88rem;
        color: var(--z-text-secondary);
        transition: all 0.2s ease;
    }

    .z-diet-radio-card input:checked + .z-diet-radio-pill.veg-pill {
        border-color: var(--z-green);
        background-color: #ECFDF3;
        color: var(--z-green);
    }

    .z-diet-radio-card input:checked + .z-diet-radio-pill.nonveg-pill {
        border-color: var(--z-primary);
        background-color: var(--z-primary-tint);
        color: var(--z-primary);
    }

    .z-stock-pill-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 8px;
        border: 1px solid var(--z-border);
        background: #FFFFFF;
        color: var(--z-text-secondary);
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .z-stock-pill-tab:hover {
        border-color: var(--z-primary);
        color: var(--z-primary);
    }

    .z-stock-pill-tab.active {
        background: var(--z-primary-tint);
        border-color: var(--z-primary);
        color: var(--z-primary);
    }
</style>
@endpush

@section('owner_content')
    @php
        $hasActiveFilters = $search !== '' || $categoryId !== '' || $diet !== 'all' || $stock !== 'all';
    @endphp

    <!-- Quick Summary KPI Strip -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Total Dishes</div>
                    <h3 class="z-kpi-value">{{ $counts['total'] }}</h3>
                    <span class="small z-text-muted">Full canteen catalog</span>
                </div>
                <span class="z-kpi-icon" style="background-color: var(--z-primary-tint); color: var(--z-primary);">
                    <i class="bi bi-egg-fried"></i>
                </span>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">In Stock</div>
                    <h3 class="z-kpi-value">{{ $counts['in_stock'] }}</h3>
                    <span class="small z-text-green fw-semibold">Live on Student Menu</span>
                </div>
                <span class="z-kpi-icon" style="background-color: #ECFDF3; color: var(--z-green);">
                    <i class="bi bi-check-circle-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Out of Stock</div>
                    <h3 class="z-kpi-value">{{ $counts['out_of_stock'] }}</h3>
                    <span class="small z-text-brand fw-semibold">Paused for students</span>
                </div>
                <span class="z-kpi-icon" style="background-color: #FEF2F2; color: var(--z-primary);">
                    <i class="bi bi-slash-circle-fill"></i>
                </span>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Featured Bestsellers</div>
                    <h3 class="z-kpi-value">{{ $counts['featured'] }}</h3>
                    <span class="small z-text-secondary">Chef's special picks</span>
                </div>
                <span class="z-kpi-icon" style="background-color: #FFFBEB; color: #D97706;">
                    <i class="bi bi-star-fill"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Filter Toolbar Card -->
    <div class="bg-white rounded-4 border p-3 p-md-4 mb-4" style="box-shadow: var(--shadow-sm); border-color: var(--z-border) !important;">
        <form action="{{ route('owner.food-items.index') }}" method="GET" id="foodFilterForm">
            <input type="hidden" name="stock" value="{{ $stock }}">

            <div class="row g-3 align-items-center">
                <!-- Live Keyword Search -->
                <div class="col-12 col-lg-5">
                    <div class="z-input-group">
                        <span class="z-input-icon"><i class="bi bi-search"></i></span>
                        <input type="text"
                               name="search"
                               id="liveFoodSearch"
                               value="{{ $search }}"
                               class="z-input"
                               placeholder="Search dish name, description or category...">
                    </div>
                </div>

                <!-- Category Dropdown Filter -->
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="z-input-group">
                        <span class="z-input-icon"><i class="bi bi-tags"></i></span>
                        <select name="category_id"
                                class="z-input form-select border-0 shadow-none bg-transparent"
                                onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}{{ $cat->is_active ? '' : ' (Inactive)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Veg / Non-Veg Dietary Filter -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="z-input-group">
                        <span class="z-input-icon"><i class="bi bi-funnel"></i></span>
                        <select name="diet"
                                class="z-input form-select border-0 shadow-none bg-transparent"
                                onchange="this.form.submit()">
                            <option value="all" {{ $diet === 'all' ? 'selected' : '' }}>All Dietary</option>
                            <option value="veg" {{ $diet === 'veg' ? 'selected' : '' }}>Pure Veg Only</option>
                            <option value="nonveg" {{ $diet === 'nonveg' ? 'selected' : '' }}>Non-Veg Only</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Stock Filter Pills + Reset -->
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ route('owner.food-items.index', array_filter(['search' => $search, 'category_id' => $categoryId, 'diet' => $diet !== 'all' ? $diet : null, 'stock' => 'all'])) }}"
                       class="z-stock-pill-tab {{ $stock === 'all' ? 'active' : '' }}">
                        All <span class="badge rounded-pill text-bg-light border">{{ $counts['total'] }}</span>
                    </a>

                    <a href="{{ route('owner.food-items.index', array_filter(['search' => $search, 'category_id' => $categoryId, 'diet' => $diet !== 'all' ? $diet : null, 'stock' => 'available'])) }}"
                       class="z-stock-pill-tab {{ $stock === 'available' ? 'active' : '' }}">
                        <span class="z-live-dot" style="width: 7px; height: 7px;"></span>
                        In Stock <span class="badge rounded-pill text-bg-light border">{{ $counts['in_stock'] }}</span>
                    </a>

                    <a href="{{ route('owner.food-items.index', array_filter(['search' => $search, 'category_id' => $categoryId, 'diet' => $diet !== 'all' ? $diet : null, 'stock' => 'out_of_stock'])) }}"
                       class="z-stock-pill-tab {{ $stock === 'out_of_stock' ? 'active' : '' }}">
                        <i class="bi bi-slash-circle text-danger"></i>
                        Out of Stock <span class="badge rounded-pill text-bg-light border">{{ $counts['out_of_stock'] }}</span>
                    </a>
                </div>

                @if ($hasActiveFilters)
                    <a href="{{ route('owner.food-items.index') }}" class="z-btn-outline py-1 px-3 small">
                        <i class="bi bi-x-circle"></i> Clear Filters
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Food Menu Enterprise Table -->
    <div class="z-table-wrap">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-4 py-3 border-bottom bg-white">
            <div>
                <h2 class="z-heading fs-6 mb-0">Menu Catalog</h2>
                <span class="small z-text-muted">
                    Showing {{ $foodItems->count() }} {{ $foodItems->count() === 1 ? 'dish' : 'dishes' }}
                    {{ $hasActiveFilters ? '(filtered)' : '' }}
                </span>
            </div>

            <button type="button"
                    class="z-btn-primary py-2 px-3 small d-inline-flex align-items-center gap-1"
                    data-bs-toggle="modal"
                    data-bs-target="#addFoodItemModal">
                <i class="bi bi-plus-circle"></i> Add New Dish
            </button>
        </div>

        <div class="table-responsive">
            <table class="z-table align-middle">
                <thead>
                    <tr>
                        <th style="min-width: 280px;">Dish Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th class="text-center">Featured</th>
                        <th>Stock Status</th>
                        <th class="text-end" style="min-width: 130px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($foodItems as $item)
                        <tr>
                            <!-- Thumbnail + Dish Name + Veg/Non-Veg + Description -->
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}"
                                             alt="{{ $item->name }}"
                                             class="z-dish-thumb">
                                    @else
                                        <div class="z-dish-thumb-fallback" title="No photo uploaded">
                                            <i class="bi {{ $item->category->icon ?? 'bi-egg-fried' }}"></i>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="{{ $item->is_veg ? 'z-veg-badge' : 'z-nonveg-badge' }}"
                                                  title="{{ $item->is_veg ? 'Pure Veg' : 'Non-Veg' }}"></span>
                                            <span class="fw-bold z-text-primary text-truncate">{{ $item->name }}</span>
                                        </div>
                                        <p class="small z-text-muted mb-0 text-truncate-2" style="max-width: 310px;">
                                            {{ $item->description ?: 'No description added yet.' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Category Badge -->
                            <td>
                                @if ($item->category)
                                    <span class="z-status-pill {{ $item->category->is_active ? 'z-status-neutral' : 'z-status-amber' }}">
                                        <i class="bi {{ $item->category->icon ?? 'bi-tags' }}"></i>
                                        {{ $item->category->name }}
                                    </span>
                                @else
                                    <span class="z-status-pill z-status-neutral">Uncategorized</span>
                                @endif
                            </td>

                            <!-- Formatted ₹ Price -->
                            <td>
                                <span class="z-price">₹{{ number_format((float) $item->price, 2) }}</span>
                            </td>

                            <!-- 1-Click Featured Star Toggle -->
                            <td class="text-center">
                                <form action="{{ route('owner.food-items.toggle-featured', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="z-star-btn {{ $item->is_featured ? 'is-featured' : '' }}"
                                            title="{{ $item->is_featured ? 'Remove from Featured Bestsellers' : 'Mark as Featured Bestseller' }}">
                                        <i class="bi {{ $item->is_featured ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    </button>
                                </form>
                            </td>

                            <!-- 1-Click Stock Status Toggle -->
                            <td>
                                <form action="{{ route('owner.food-items.toggle-availability', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="z-status-pill z-stock-toggle-btn {{ $item->is_available ? 'z-status-green' : 'z-status-red' }}"
                                            title="Click to switch stock status">
                                        @if ($item->is_available)
                                            <span class="z-live-dot" style="width: 7px; height: 7px;"></span> In Stock
                                        @else
                                            <i class="bi bi-x-circle-fill"></i> Out of Stock
                                        @endif
                                    </button>
                                </form>
                            </td>

                            <!-- Edit & Delete Actions -->
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button"
                                            class="z-btn-outline py-1 px-2.5 small"
                                            title="Edit Dish"
                                            onclick="openEditFoodModal(this)"
                                            data-id="{{ $item->id }}"
                                            data-category-id="{{ $item->category_id }}"
                                            data-name="{{ $item->name }}"
                                            data-description="{{ $item->description ?? '' }}"
                                            data-price="{{ number_format((float) $item->price, 2, '.', '') }}"
                                            data-image-url="{{ $item->image ? asset('storage/' . $item->image) : '' }}"
                                            data-is-veg="{{ $item->is_veg ? '1' : '0' }}"
                                            data-is-featured="{{ $item->is_featured ? '1' : '0' }}"
                                            data-is-available="{{ $item->is_available ? '1' : '0' }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('owner.food-items.destroy', $item) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete \'{{ addslashes($item->name) }}\' permanently from the menu?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="z-btn-outline py-1 px-2.5 small text-danger"
                                                title="Delete Dish">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-egg-fried fs-1 z-text-muted d-block mb-2"></i>
                                <div class="fw-bold z-text-primary mb-1">
                                    {{ $hasActiveFilters ? 'No matching dishes found' : 'Your canteen menu is empty' }}
                                </div>
                                <p class="small z-text-secondary mb-3">
                                    {{ $hasActiveFilters
                                        ? 'Try clearing your search or switching category/stock filters.'
                                        : 'Start by adding your first canteen dish with price, photo, and stock status.' }}
                                </p>
                                @if ($hasActiveFilters)
                                    <a href="{{ route('owner.food-items.index') }}" class="z-btn-outline">
                                        Reset Filters
                                    </a>
                                @else
                                    <button type="button"
                                            class="z-btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#addFoodItemModal">
                                        <i class="bi bi-plus-lg"></i> Add First Dish
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- =========================================================
         ADD FOOD ITEM MODAL
    ========================================================== -->
    <div class="modal fade" id="addFoodItemModal" tabindex="-1" aria-labelledby="addFoodItemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden" style="box-shadow: var(--shadow-md);">
                <div class="modal-header px-4 py-3 border-bottom bg-white">
                    <div>
                        <h5 class="modal-title z-heading fs-5 mb-0" id="addFoodItemModalLabel">Add New Food Dish</h5>
                        <small class="z-text-muted">Upload photo, set ₹ price &amp; dietary preference</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('owner.food-items.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="form_mode" value="create">

                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <!-- Left Column: Core Fields -->
                            <div class="col-md-7">
                                <!-- Category -->
                                <div class="mb-3">
                                    <label for="addCategoryId" class="form-label small fw-semibold z-text-primary">
                                        Category <span class="z-text-brand">*</span>
                                    </label>
                                    <div class="z-input-group {{ $errors->has('category_id') && old('form_mode') === 'create' ? 'is-invalid-group' : '' }}">
                                        <span class="z-input-icon"><i class="bi bi-tags"></i></span>
                                        <select name="category_id"
                                                id="addCategoryId"
                                                class="z-input form-select border-0 shadow-none bg-transparent"
                                                required>
                                            <option value="">-- Select Category --</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}"
                                                    {{ old('form_mode') === 'create' && (string) old('category_id') === (string) $cat->id ? 'selected' : '' }}>
                                                    {{ $cat->name }}{{ $cat->is_active ? '' : ' (Inactive)' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if (old('form_mode') === 'create')
                                        @error('category_id')
                                            <div class="small z-text-brand mt-1">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <!-- Dish Name -->
                                <div class="mb-3">
                                    <label for="addName" class="form-label small fw-semibold z-text-primary">
                                        Dish Name <span class="z-text-brand">*</span>
                                    </label>
                                    <div class="z-input-group {{ $errors->has('name') && old('form_mode') === 'create' ? 'is-invalid-group' : '' }}">
                                        <span class="z-input-icon"><i class="bi bi-egg-fried"></i></span>
                                        <input type="text"
                                               name="name"
                                               id="addName"
                                               maxlength="120"
                                               value="{{ old('form_mode') === 'create' ? old('name') : '' }}"
                                               class="z-input"
                                               placeholder="e.g. Paneer Tikka Sandwich"
                                               required>
                                    </div>
                                    @if (old('form_mode') === 'create')
                                        @error('name')
                                            <div class="small z-text-brand mt-1">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <!-- Price -->
                                <div class="mb-3">
                                    <label for="addPrice" class="form-label small fw-semibold z-text-primary">
                                        Price (₹) <span class="z-text-brand">*</span>
                                    </label>
                                    <div class="z-input-group {{ $errors->has('price') && old('form_mode') === 'create' ? 'is-invalid-group' : '' }}">
                                        <span class="z-input-icon"><i class="bi bi-currency-rupee"></i></span>
                                        <input type="number"
                                               name="price"
                                               id="addPrice"
                                               step="0.50"
                                               min="1"
                                               max="9999"
                                               value="{{ old('form_mode') === 'create' ? old('price') : '' }}"
                                               class="z-input"
                                               placeholder="e.g. 65"
                                               required>
                                    </div>
                                    @if (old('form_mode') === 'create')
                                        @error('price')
                                            <div class="small z-text-brand mt-1">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <!-- Description -->
                                <div class="mb-0">
                                    <label for="addDescription" class="form-label small fw-semibold z-text-primary">
                                        Short Description <span class="z-text-muted fw-normal">(Optional, max 500 chars)</span>
                                    </label>
                                    <textarea name="description"
                                              id="addDescription"
                                              rows="3"
                                              maxlength="500"
                                              class="form-control rounded-3"
                                              style="border-color: var(--z-border); font-size: 0.9rem;"
                                              placeholder="Ingredients, spice level, or serving size...">{{ old('form_mode') === 'create' ? old('description') : '' }}</textarea>
                                    @if (old('form_mode') === 'create')
                                        @error('description')
                                            <div class="small z-text-brand mt-1">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>

                            <!-- Right Column: Image Upload + Switches -->
                            <div class="col-md-5">
                                <!-- Dish Photo Upload with Live JS Preview -->
                                <div class="mb-3">
                                    <label for="addImageInput" class="form-label small fw-semibold z-text-primary">
                                        Dish Photo <span class="z-text-muted fw-normal">(JPG/PNG/WEBP, max 2MB)</span>
                                    </label>
                                    <div class="z-upload-preview-box mb-2" id="addPreviewBox">
                                        <div class="text-center p-3" id="addPreviewPlaceholder">
                                            <i class="bi bi-image fs-2 z-text-muted d-block mb-1"></i>
                                            <span class="small z-text-muted">Live photo preview</span>
                                        </div>
                                        <img src="" alt="Preview" id="addPreviewImg" class="d-none">
                                    </div>
                                    <input type="file"
                                           name="image"
                                           id="addImageInput"
                                           class="form-control form-control-sm rounded-3"
                                           accept=".jpg,.jpeg,.png,.webp,image/*"
                                           onchange="previewUploadedImage(this, 'addPreviewImg', 'addPreviewPlaceholder')">
                                    @if (old('form_mode') === 'create')
                                        @error('image')
                                            <div class="small z-text-brand mt-1">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <!-- Veg / Non-Veg Radio Cards -->
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold z-text-primary d-block">Dietary Type</label>
                                    @php
                                        $addIsVeg = old('form_mode') === 'create' ? (string) old('is_veg', '1') : '1';
                                    @endphp
                                    <div class="d-flex gap-2">
                                        <label class="z-diet-radio-card">
                                            <input type="radio" name="is_veg" value="1" {{ $addIsVeg === '1' ? 'checked' : '' }}>
                                            <span class="z-diet-radio-pill veg-pill">
                                                <span class="z-veg-badge"></span> Pure Veg
                                            </span>
                                        </label>
                                        <label class="z-diet-radio-card">
                                            <input type="radio" name="is_veg" value="0" {{ $addIsVeg === '0' ? 'checked' : '' }}>
                                            <span class="z-diet-radio-pill nonveg-pill">
                                                <span class="z-nonveg-badge"></span> Non-Veg
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Featured & Available Switches -->
                                <div class="p-3 rounded-3 border bg-light">
                                    <div class="form-check form-switch mb-2">
                                        <input type="hidden" name="is_featured" value="0">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               name="is_featured"
                                               id="addIsFeatured"
                                               value="1"
                                               {{ old('form_mode') === 'create' && old('is_featured') ? 'checked' : '' }}>
                                        <label class="form-check-label small fw-semibold z-text-primary" for="addIsFeatured">
                                            <i class="bi bi-star-fill text-warning me-1"></i> Featured Bestseller
                                        </label>
                                    </div>

                                    <div class="form-check form-switch mb-0">
                                        <input type="hidden" name="is_available" value="0">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               name="is_available"
                                               id="addIsAvailable"
                                               value="1"
                                               {{ old('form_mode') === 'create' ? (old('is_available') ? 'checked' : '') : 'checked' }}>
                                        <label class="form-check-label small fw-semibold z-text-green" for="addIsAvailable">
                                            Available (In Stock)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer px-4 py-3 border-top bg-light">
                        <button type="button" class="z-btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="z-btn-primary">
                            <i class="bi bi-check2-circle"></i> Save Dish
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================
         EDIT FOOD ITEM MODAL
    ========================================================== -->
    <div class="modal fade" id="editFoodItemModal" tabindex="-1" aria-labelledby="editFoodItemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 overflow-hidden" style="box-shadow: var(--shadow-md);">
                <div class="modal-header px-4 py-3 border-bottom bg-white">
                    <div>
                        <h5 class="modal-title z-heading fs-5 mb-0" id="editFoodItemModalLabel">Edit Food Dish</h5>
                        <small class="z-text-muted">Update details, replace image, or toggle availability</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="editFoodItemForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="form_mode" value="edit">

                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <!-- Left Column -->
                            <div class="col-md-7">
                                <!-- Category -->
                                <div class="mb-3">
                                    <label for="editCategoryId" class="form-label small fw-semibold z-text-primary">
                                        Category <span class="z-text-brand">*</span>
                                    </label>
                                    <div class="z-input-group">
                                        <span class="z-input-icon"><i class="bi bi-tags"></i></span>
                                        <select name="category_id"
                                                id="editCategoryId"
                                                class="z-input form-select border-0 shadow-none bg-transparent"
                                                required>
                                            <option value="">-- Select Category --</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}">
                                                    {{ $cat->name }}{{ $cat->is_active ? '' : ' (Inactive)' }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Dish Name -->
                                <div class="mb-3">
                                    <label for="editName" class="form-label small fw-semibold z-text-primary">
                                        Dish Name <span class="z-text-brand">*</span>
                                    </label>
                                    <div class="z-input-group">
                                        <span class="z-input-icon"><i class="bi bi-egg-fried"></i></span>
                                        <input type="text"
                                               name="name"
                                               id="editName"
                                               maxlength="120"
                                               class="z-input"
                                               required>
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="mb-3">
                                    <label for="editPrice" class="form-label small fw-semibold z-text-primary">
                                        Price (₹) <span class="z-text-brand">*</span>
                                    </label>
                                    <div class="z-input-group">
                                        <span class="z-input-icon"><i class="bi bi-currency-rupee"></i></span>
                                        <input type="number"
                                               name="price"
                                               id="editPrice"
                                               step="0.50"
                                               min="1"
                                               max="9999"
                                               class="z-input"
                                               required>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="mb-0">
                                    <label for="editDescription" class="form-label small fw-semibold z-text-primary">
                                        Short Description <span class="z-text-muted fw-normal">(Optional)</span>
                                    </label>
                                    <textarea name="description"
                                              id="editDescription"
                                              rows="3"
                                              maxlength="500"
                                              class="form-control rounded-3"
                                              style="border-color: var(--z-border); font-size: 0.9rem;"></textarea>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-5">
                                <!-- Photo Upload & Live Preview -->
                                <div class="mb-3">
                                    <label for="editImageInput" class="form-label small fw-semibold z-text-primary">
                                        Replace Dish Photo <span class="z-text-muted fw-normal">(Max 2MB)</span>
                                    </label>
                                    <div class="z-upload-preview-box mb-2" id="editPreviewBox">
                                        <div class="text-center p-3" id="editPreviewPlaceholder">
                                            <i class="bi bi-image fs-2 z-text-muted d-block mb-1"></i>
                                            <span class="small z-text-muted">No photo uploaded</span>
                                        </div>
                                        <img src="" alt="Preview" id="editPreviewImg" class="d-none">
                                    </div>
                                    <input type="file"
                                           name="image"
                                           id="editImageInput"
                                           class="form-control form-control-sm rounded-3"
                                           accept=".jpg,.jpeg,.png,.webp,image/*"
                                           onchange="handleEditImageSelect(this)">

                                    <!-- Optional Remove Existing Image Checkbox -->
                                    <div class="form-check mt-2 d-none" id="editRemoveImageWrap">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="remove_image"
                                               id="editRemoveImage"
                                               value="1"
                                               onchange="toggleRemoveImagePreview(this)">
                                        <label class="form-check-label small text-danger fw-semibold" for="editRemoveImage">
                                            Remove current uploaded photo
                                        </label>
                                    </div>
                                </div>

                                <!-- Veg / Non-Veg Radio Cards -->
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold z-text-primary d-block">Dietary Type</label>
                                    <div class="d-flex gap-2">
                                        <label class="z-diet-radio-card">
                                            <input type="radio" name="is_veg" id="editVegYes" value="1">
                                            <span class="z-diet-radio-pill veg-pill">
                                                <span class="z-veg-badge"></span> Pure Veg
                                            </span>
                                        </label>
                                        <label class="z-diet-radio-card">
                                            <input type="radio" name="is_veg" id="editVegNo" value="0">
                                            <span class="z-diet-radio-pill nonveg-pill">
                                                <span class="z-nonveg-badge"></span> Non-Veg
                                            </span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Featured & Available Switches -->
                                <div class="p-3 rounded-3 border bg-light">
                                    <div class="form-check form-switch mb-2">
                                        <input type="hidden" name="is_featured" value="0">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               name="is_featured"
                                               id="editIsFeatured"
                                               value="1">
                                        <label class="form-check-label small fw-semibold z-text-primary" for="editIsFeatured">
                                            <i class="bi bi-star-fill text-warning me-1"></i> Featured Bestseller
                                        </label>
                                    </div>

                                    <div class="form-check form-switch mb-0">
                                        <input type="hidden" name="is_available" value="0">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               role="switch"
                                               name="is_available"
                                               id="editIsAvailable"
                                               value="1">
                                        <label class="form-check-label small fw-semibold z-text-green" for="editIsAvailable">
                                            Available (In Stock)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer px-4 py-3 border-top bg-light">
                        <button type="button" class="z-btn-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="z-btn-primary">
                            <i class="bi bi-save"></i> Update Dish
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // 1. Live debounced keyword search submission
    (function () {
        const searchInput = document.getElementById('liveFoodSearch');
        const filterForm  = document.getElementById('foodFilterForm');
        let debounceTimer;

        if (searchInput && filterForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    filterForm.submit();
                }, 450);
            });
        }
    })();

    // 2. Instant Client-Side Image Preview
    function previewUploadedImage(input, imgId, placeholderId) {
        const imgEl = document.getElementById(imgId);
        const placeholderEl = document.getElementById(placeholderId);

        if (input.files && input.files[0]) {
            const file = input.files[0];

            if (file.size > 2 * 1024 * 1024) {
                alert('Selected image exceeds 2MB. Please choose a smaller JPG, PNG, or WEBP image.');
                input.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                imgEl.src = e.target.result;
                imgEl.classList.remove('d-none');
                placeholderEl.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            imgEl.src = '';
            imgEl.classList.add('d-none');
            placeholderEl.classList.remove('d-none');
        }
    }

    // 3. Edit Modal Hydration & Image Handling
    let currentEditImageUrl = '';
    const updateUrlTemplate = "{{ route('owner.food-items.update', '__ID__') }}";

    function openEditFoodModal(btn) {
        const form = document.getElementById('editFoodItemForm');
        form.action = updateUrlTemplate.replace('__ID__', btn.dataset.id);

        document.getElementById('editCategoryId').value  = btn.dataset.categoryId || '';
        document.getElementById('editName').value        = btn.dataset.name || '';
        document.getElementById('editPrice').value       = btn.dataset.price || '';
        document.getElementById('editDescription').value = btn.dataset.description || '';

        const isVeg = btn.dataset.isVeg === '1';
        document.getElementById('editVegYes').checked = isVeg;
        document.getElementById('editVegNo').checked  = !isVeg;

        document.getElementById('editIsFeatured').checked  = btn.dataset.isFeatured === '1';
        document.getElementById('editIsAvailable').checked = btn.dataset.isAvailable === '1';

        // Reset file input & configure existing image preview
        const fileInput       = document.getElementById('editImageInput');
        const imgEl           = document.getElementById('editPreviewImg');
        const placeholderEl   = document.getElementById('editPreviewPlaceholder');
        const removeWrap      = document.getElementById('editRemoveImageWrap');
        const removeCheckbox  = document.getElementById('editRemoveImage');

        fileInput.value = '';
        removeCheckbox.checked = false;
        currentEditImageUrl = btn.dataset.imageUrl || '';

        if (currentEditImageUrl) {
            imgEl.src = currentEditImageUrl;
            imgEl.classList.remove('d-none');
            placeholderEl.classList.add('d-none');
            removeWrap.classList.remove('d-none');
        } else {
            imgEl.src = '';
            imgEl.classList.add('d-none');
            placeholderEl.classList.remove('d-none');
            removeWrap.classList.add('d-none');
        }

        const modalEl = document.getElementById('editFoodItemModal');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    function handleEditImageSelect(input) {
        const removeCheckbox = document.getElementById('editRemoveImage');
        if (input.files && input.files[0]) {
            if (removeCheckbox) removeCheckbox.checked = false;
            previewUploadedImage(input, 'editPreviewImg', 'editPreviewPlaceholder');
        } else if (currentEditImageUrl) {
            const imgEl = document.getElementById('editPreviewImg');
            const placeholderEl = document.getElementById('editPreviewPlaceholder');
            imgEl.src = currentEditImageUrl;
            imgEl.classList.remove('d-none');
            placeholderEl.classList.add('d-none');
        }
    }

    function toggleRemoveImagePreview(checkbox) {
        const imgEl         = document.getElementById('editPreviewImg');
        const placeholderEl = document.getElementById('editPreviewPlaceholder');
        const fileInput     = document.getElementById('editImageInput');

        if (checkbox.checked) {
            fileInput.value = '';
            imgEl.src = '';
            imgEl.classList.add('d-none');
            placeholderEl.classList.remove('d-none');
        } else if (currentEditImageUrl) {
            imgEl.src = currentEditImageUrl;
            imgEl.classList.remove('d-none');
            placeholderEl.classList.add('d-none');
        }
    }

    // 4. Auto-reopen Add Modal when creation validation fails
    @if ($errors->any() && old('form_mode') === 'create')
        document.addEventListener('DOMContentLoaded', function () {
            const addModalEl = document.getElementById('addFoodItemModal');
            if (addModalEl) {
                bootstrap.Modal.getOrCreateInstance(addModalEl).show();
            }
        });
    @endif
</script>
@endpush
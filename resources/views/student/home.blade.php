
```blade
@extends('layouts.app')

@section('title', 'Campus Dining Home — Smart Canteen')

@push('styles')
<style>
    .z-dish-clickable {
        cursor: pointer;
    }

    .z-sold-out-overlay {
        position: absolute;
        inset: 0;
        background: rgba(28, 28, 28, 0.62);
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .z-sold-out-badge {
        background: #DC2626;
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 999px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    .z-card-img-wrap {
        position: relative;
        overflow: hidden;
    }

    .z-info-trigger {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: none;
        background: rgba(28, 28, 28, 0.78);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        transition: transform 0.15s ease, background 0.15s ease;
    }

    .z-info-trigger:hover {
        background: var(--z-primary, #E23744);
        transform: scale(1.06);
    }

    .z-cart-slot {
        min-width: 98px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
    }

    .z-btn-add,
    .z-stepper {
        min-width: 98px;
        height: 34px;
    }

    .z-section-divider {
        border-top: 1px dashed var(--z-border, #E2E5E9);
        margin: 2rem 0 1.25rem;
        padding-top: 1.5rem;
    }
</style>
@endpush

@section('content')
@php
    $resolveDishPhoto = static function ($dish): string {
        if (! empty($dish->image)) {
            return asset('storage/' . ltrim($dish->image, '/'));
        }

        $haystack = strtolower(($dish->name ?? '') . ' ' . ($dish->category->name ?? ''));

        if (str_contains($haystack, 'cold coffee') || str_contains($haystack, 'iced coffee')) {
            return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'coffee') || str_contains($haystack, 'espresso') || str_contains($haystack, 'latte')) {
            return 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'chai') || str_contains($haystack, 'tea')) {
            return 'https://images.unsplash.com/photo-1564890369478-c89ca6d9cde9?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'dosa')) {
            return 'https://images.unsplash.com/photo-1668236543090-82eba5ee5976?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'idli') || str_contains($haystack, 'vada')) {
            return 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'samosa') || str_contains($haystack, 'kachori') || str_contains($haystack, 'pakora')) {
            return 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'sandwich') || str_contains($haystack, 'roll') || str_contains($haystack, 'wrap')) {
            return 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'burger')) {
            return 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=800&q=80';
        }
        if (str_contains($haystack, 'biryani') || str_contains($haystack, 'rice') || str_contains($haystack, 'meal') || str_contains($haystack, 'thali')) {
            return 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=800&q=80';
        }

        return 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80';
    };

    $resolveCategoryPhoto = static function ($category): string {
        $name = strtolower($category->name ?? '');

        if (str_contains($name, 'south')) {
            return 'https://images.unsplash.com/photo-1668236543090-82eba5ee5976?auto=format&fit=crop&w=400&q=80';
        }
        if (str_contains($name, 'beverage') || str_contains($name, 'drink') || str_contains($name, 'tea') || str_contains($name, 'coffee')) {
            return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=400&q=80';
        }
        if (str_contains($name, 'snack')) {
            return 'https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=400&q=80';
        }
        if (str_contains($name, 'meal') || str_contains($name, 'lunch') || str_contains($name, 'rice')) {
            return 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=400&q=80';
        }

        return 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80';
    };

    $currentSearch = $search ?? '';
    $currentCategoryId = $activeCategoryId ?? null;
    $currentQuick = $quick ?? 'all';
@endphp

<header class="z-navbar-dark py-3 px-3 px-lg-5">
    <div class="container-fluid px-0 d-flex align-items-center justify-content-between gap-3">
        <a href="{{ route('student.home') }}" class="z-brand-logo text-decoration-none">
            <span class="z-brand-mark"><i class="bi bi-cup-hot-fill"></i></span>
            <div>
                <span class="d-block lh-1">Smart Canteen</span>
                <small class="text-white-50 fw-semibold" style="font-size: 0.7rem;">CAMPUS MENU</small>
            </div>
        </a>

        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <div class="z-user-pill-dark d-none d-sm-inline-flex align-items-center gap-2">
                <span class="z-avatar-circle">{{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}</span>
                <span class="small fw-semibold">{{ Auth::user()->name }}</span>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn z-btn-dark-outline btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
</header>

<section class="z-hero py-4 py-lg-5 px-3 px-lg-5">
    <div class="z-hero-inner mx-auto" style="max-width: 920px;">
        <div class="z-hero-status-pill mb-3">
            <span class="z-live-dot"></span>
            <span>Live Campus Kitchen • {{ $counts['catalog_live'] ?? $inStockDishes->count() }} Dishes Ready</span>
        </div>

        <h1 class="z-hero-title mb-2">
            Craving something fresh between classes?
        </h1>
        <p class="z-hero-subtitle mb-4">
            Browse active canteen categories, filter by Pure Veg, Under ₹50, or Bestsellers, and inspect dish details anytime.
        </p>

        <form action="{{ route('student.home') }}" method="GET" class="z-search-bar" id="studentFilterForm">
            @if ($currentCategoryId)
                <input type="hidden" name="category" value="{{ $currentCategoryId }}">
            @endif
            @if ($currentQuick !== 'all')
                <input type="hidden" name="quick" value="{{ $currentQuick }}">
            @endif

            <div class="z-search-location d-none d-md-flex align-items-center gap-2">
                <i class="bi bi-geo-alt-fill z-text-brand"></i>
                <span>Campus Canteen</span>
            </div>

            <span class="z-search-divider d-none d-md-inline-block"></span>

            <div class="z-search-field flex-grow-1 d-flex align-items-center gap-2">
                <i class="bi bi-search text-muted"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $currentSearch }}"
                    class="z-search-input flex-grow-1"
                    placeholder="Search for dosa, cold coffee, samosa, sandwich..."
                    aria-label="Search dishes"
                >
                @if ($currentSearch !== '' || $currentCategoryId !== null || $currentQuick !== 'all')
                    <a href="{{ route('student.home') }}" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold">
                        Reset
                    </a>
                @endif
                <button type="submit" class="btn z-btn-primary btn-sm rounded-pill px-4 fw-bold">
                    Search
                </button>
            </div>
        </form>
    </div>
</section>

<section class="z-inspiration-band py-4 px-3 px-lg-5">
    <div class="container-fluid px-0">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="z-heading fs-5 fw-extrabold mb-0">Inspiration for your order</h2>
            <span class="small z-text-secondary fw-semibold">{{ $categories->count() }} Active Categories</span>
        </div>

        <div class="z-cat-circle-scroll d-flex align-items-start gap-3 overflow-auto pb-2">
            @php
                $allQuery = array_filter([
                    'search' => $currentSearch !== '' ? $currentSearch : null,
                    'quick'  => $currentQuick !== 'all' ? $currentQuick : null,
                ]);
            @endphp

            <a
                href="{{ route('student.home', $allQuery) }}"
                class="z-cat-circle-card text-decoration-none {{ is_null($currentCategoryId) ? 'active' : '' }}"
            >
                <div class="z-cat-circle-img-wrap">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80" alt="All Dishes">
                </div>
                <span class="z-cat-circle-label">All Dishes</span>
            </a>

            @foreach ($categories as $category)
                @php
                    $catQuery = array_filter([
                        'category' => $category->id,
                        'search'   => $currentSearch !== '' ? $currentSearch : null,
                        'quick'    => $currentQuick !== 'all' ? $currentQuick : null,
                    ]);
                @endphp

                <a
                    href="{{ route('student.home', $catQuery) }}"
                    class="z-cat-circle-card text-decoration-none {{ (int) $currentCategoryId === (int) $category->id ? 'active' : '' }}"
                >
                    <div class="z-cat-circle-img-wrap">
                        <img src="{{ $resolveCategoryPhoto($category) }}" alt="{{ $category->name }}">
                    </div>
                    <span class="z-cat-circle-label">{{ $category->name }}</span>
                    <small class="d-block z-text-muted" style="font-size: 0.72rem;">
                        {{ $category->available_food_items_count ?? 0 }} available
                    </small>
                </a>
            @endforeach
        </div>
    </div>
</section>

<div class="z-sticky-bar py-3 px-3 px-lg-5 border-bottom">
    <div class="container-fluid px-0 d-flex flex-wrap align-items-center justify-content-between gap-3">
        @php
            $filterChips = [
                'all'        => ['label' => 'All', 'icon' => 'bi-grid'],
                'veg'        => ['label' => 'Pure Veg', 'icon' => 'bi-check-circle'],
                'under50'    => ['label' => 'Under ₹50', 'icon' => 'bi-currency-rupee'],
                'bestseller' => ['label' => 'Bestsellers', 'icon' => 'bi-star-fill'],
            ];
        @endphp

        <div class="z-filter-bar d-flex flex-wrap align-items-center gap-2">
            @foreach ($filterChips as $chipKey => $chipMeta)
                @php
                    $chipParams = array_filter([
                        'category' => $currentCategoryId,
                        'search'   => $currentSearch !== '' ? $currentSearch : null,
                        'quick'    => $chipKey !== 'all' ? $chipKey : null,
                    ]);
                @endphp

                <a
                    href="{{ route('student.home', $chipParams) }}"
                    class="z-filter-chip text-decoration-none {{ $currentQuick === $chipKey ? 'active' : '' }}"
                >
                    <i class="bi {{ $chipMeta['icon'] }}"></i>
                    <span>{{ $chipMeta['label'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="small z-text-secondary fw-semibold">
            Showing <strong>{{ $counts['total_filtered'] ?? $dishes->count() }}</strong> item(s)
            ({{ $counts['in_stock'] ?? $inStockDishes->count() }} In Stock, {{ $counts['out_of_stock'] ?? $outOfStockDishes->count() }} Out of Stock)
        </div>
    </div>
</div>

<main class="py-4 px-3 px-lg-5" style="background: var(--z-bg-canvas, #F2F3F5); min-height: 55vh;">
    <div class="container-fluid px-0">
        @if ($inStockDishes->isEmpty() && $outOfStockDishes->isEmpty())
            <div class="bg-white border rounded-4 p-5 text-center shadow-sm">
                <i class="bi bi-search fs-1 z-text-muted d-block mb-2"></i>
                <h5 class="z-heading fw-bold mb-1">No dishes match your filter</h5>
                <p class="z-text-secondary mb-3">Try clearing your search keyword or switching category / quick filters.</p>
                <a href="{{ route('student.home') }}" class="btn z-btn-primary px-4">Show All Dishes</a>
            </div>
        @else
            @if ($inStockDishes->isNotEmpty())
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="z-heading fs-5 fw-extrabold mb-0">
                        Available Now <span class="z-text-green fw-bold">({{ $inStockDishes->count() }})</span>
                    </h3>
                </div>

                <div class="z-grid mb-4">
                    @foreach ($inStockDishes as $dish)
                        @php
                            $photoUrl = $resolveDishPhoto($dish);
                        @endphp
                        <article class="z-card" data-dish-id="{{ $dish->id }}">
                            <div class="z-card-img-wrap z-dish-clickable" onclick="openDishQuickView({{ $dish->id }})">
                                <img src="{{ $photoUrl }}" alt="{{ $dish->name }}" loading="lazy">

                                @if ($dish->is_featured)
                                    <span class="z-offer-badge"><i class="bi bi-star-fill me-1"></i>Bestseller</span>
                                @endif

                                <button
                                    type="button"
                                    class="z-info-trigger"
                                    onclick="event.stopPropagation(); openDishQuickView({{ $dish->id }});"
                                    title="Quick View"
                                    aria-label="Quick view {{ $dish->name }}"
                                >
                                    <i class="bi bi-info-lg"></i>
                                </button>
                            </div>

                            <div class="z-card-body">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                    <span class="small fw-semibold z-text-muted">
                                        {{ $dish->category->name ?? 'Canteen Special' }}
                                    </span>
                                    <span class="{{ $dish->is_veg ? 'z-veg-badge' : 'z-nonveg-badge' }}" title="{{ $dish->is_veg ? 'Pure Veg' : 'Non-Veg' }}"></span>
                                </div>

                                <h4 class="z-card-title z-dish-clickable mb-1" onclick="openDishQuickView({{ $dish->id }})">
                                    {{ $dish->name }}
                                </h4>

                                <p class="z-card-desc text-truncate-2 mb-3">
                                    {{ $dish->description ?: 'Prepared fresh on order at the campus canteen.' }}
                                </p>

                                <div class="z-card-footer d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                                    <span class="z-price">₹{{ number_format((float) $dish->price, 0) }}</span>

                                    <div class="z-cart-slot" data-preview-slot="{{ $dish->id }}">
                                        <a
                                            href="{{ route('student.checkout.show', ['foodItem' => $dish->id, 'qty' => 1]) }}"
                                            class="btn z-btn-add text-decoration-none d-inline-flex align-items-center justify-content-center"
                                        >
                                            ADD
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($outOfStockDishes->isNotEmpty())
                <div class="z-section-divider">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h3 class="z-heading fs-5 fw-extrabold mb-0">
                            Out of Stock <span class="z-text-muted fw-semibold">({{ $outOfStockDishes->count() }})</span>
                        </h3>
                        <span class="small z-text-muted">Currently unavailable at counter</span>
                    </div>

                    <div class="z-grid">
                        @foreach ($outOfStockDishes as $dish)
                            @php
                                $photoUrl = $resolveDishPhoto($dish);
                            @endphp
                            <article class="z-card z-sold-out" data-dish-id="{{ $dish->id }}">
                                <div class="z-card-img-wrap z-dish-clickable" onclick="openDishQuickView({{ $dish->id }})">
                                    <img src="{{ $photoUrl }}" alt="{{ $dish->name }}" loading="lazy">
                                    <div class="z-sold-out-overlay">
                                        <span class="z-sold-out-badge">Out of Stock</span>
                                    </div>
                                    <button
                                        type="button"
                                        class="z-info-trigger"
                                        onclick="event.stopPropagation(); openDishQuickView({{ $dish->id }});"
                                        title="Quick View"
                                        aria-label="Quick view {{ $dish->name }}"
                                    >
                                        <i class="bi bi-info-lg"></i>
                                    </button>
                                </div>

                                <div class="z-card-body">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <span class="small fw-semibold z-text-muted">
                                            {{ $dish->category->name ?? 'Canteen Special' }}
                                        </span>
                                        <span class="{{ $dish->is_veg ? 'z-veg-badge' : 'z-nonveg-badge' }}" title="{{ $dish->is_veg ? 'Pure Veg' : 'Non-Veg' }}"></span>
                                    </div>

                                    <h4 class="z-card-title z-dish-clickable mb-1" onclick="openDishQuickView({{ $dish->id }})">
                                        {{ $dish->name }}
                                    </h4>

                                    <p class="z-card-desc text-truncate-2 mb-3">
                                        {{ $dish->description ?: 'Prepared fresh on order at the campus canteen.' }}
                                    </p>

                                    <div class="z-card-footer d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                                        <span class="z-price z-text-muted">₹{{ number_format((float) $dish->price, 0) }}</span>
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary border fw-semibold px-3 py-2">
                                            Sold Out
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>
</main>

<div class="modal fade" id="dishQuickViewModal" tabindex="-1" aria-labelledby="qvTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <div class="position-relative" style="height: 220px; background: #1C1C1C;">
                <img id="qvImage" src="" alt="" class="w-100 h-100 object-fit-cover">
                <button
                    type="button"
                    class="btn-close btn-close-white position-absolute top-0 end-0 m-3 bg-dark bg-opacity-50 p-2 rounded-circle"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>

            <div class="modal-body p-4">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <span class="badge rounded-pill bg-light text-dark border fw-bold" id="qvCategory"></span>
                    <div class="d-flex align-items-center gap-2">
                        <span id="qvDietBadge"></span>
                        <span class="badge rounded-pill" id="qvStockBadge"></span>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                    <h4 class="z-heading fw-extrabold mb-0" id="qvTitle"></h4>
                    <span class="fs-5 fw-extrabold text-dark" id="qvPrice"></span>
                </div>

                <p class="z-text-secondary small mb-3" id="qvDescription"></p>

                <div class="d-flex align-items-center justify-content-between gap-2 pt-2 border-top">
                    <a id="qvUpiCheckoutLink" href="#" class="btn z-btn-primary px-4 fw-bold text-decoration-none">
                        ADD &amp; Pay via UPI
                    </a>
                    <button type="button" class="btn z-btn-outline px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@php
    $dishLookup = $dishes->mapWithKeys(static function ($dish) use ($resolveDishPhoto) {
        return [
            $dish->id => [
                'id'              => $dish->id,
                'name'            => $dish->name,
                'description'     => $dish->description ?: 'Prepared fresh on order at the campus canteen counter.',
                'price_formatted' => '₹' . number_format((float) $dish->price, 0),
                'category'        => $dish->category->name ?? 'Canteen Special',
                'is_veg'          => (bool) $dish->is_veg,
                'is_available'    => (bool) $dish->is_available,
                'image'           => $resolveDishPhoto($dish),
                'checkout_url'    => route('student.checkout.show', ['foodItem' => $dish->id, 'qty' => 1]),
            ],
        ];
    });
@endphp
<script>
    const canteenDishes = @json($dishLookup);

    function openDishQuickView(dishId) {
        const dish = canteenDishes[dishId];
        if (!dish) {
            return;
        }

        document.getElementById('qvImage').src = dish.image;
        document.getElementById('qvImage').alt = dish.name;
        document.getElementById('qvCategory').textContent = dish.category;
        document.getElementById('qvTitle').textContent = dish.name;
        document.getElementById('qvPrice').textContent = dish.price_formatted;
        document.getElementById('qvDescription').textContent = dish.description;

        const dietBadge = document.getElementById('qvDietBadge');
        dietBadge.className = dish.is_veg ? 'z-veg-badge' : 'z-nonveg-badge';
        dietBadge.title = dish.is_veg ? 'Pure Veg' : 'Non-Veg';

        const stockBadge = document.getElementById('qvStockBadge');
        const checkoutBtn = document.getElementById('qvUpiCheckoutLink');

        if (dish.is_available) {
            stockBadge.className = 'badge rounded-pill bg-success-subtle text-success border border-success-subtle fw-bold';
            stockBadge.textContent = 'In Stock';
            checkoutBtn.href = dish.checkout_url;
            checkoutBtn.classList.remove('disabled', 'd-none');
        } else {
            stockBadge.className = 'badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle fw-bold';
            stockBadge.textContent = 'Out of Stock';
            checkoutBtn.href = '#';
            checkoutBtn.classList.add('disabled', 'd-none');
        }

        const modalEl = document.getElementById('dishQuickViewModal');
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
</script>
@endpush

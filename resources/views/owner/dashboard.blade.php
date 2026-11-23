@extends('layouts.owner')

@section('page_title', 'Kitchen Command Center')
@section('page_subtitle', 'Real-time overview of your campus canteen')

@section('topbar_actions')
    <a href="{{ route('owner.categories.index') }}" class="z-btn-primary text-decoration-none">
        <i class="bi bi-tags-fill"></i>
        <span class="d-none d-sm-inline">Manage Categories</span>
    </a>
@endsection

@section('owner_content')
    <!-- Vibrant Dark-Red / Charcoal Welcome Banner -->
    <div class="z-owner-banner mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge rounded-pill mb-2 px-3 py-1"
                      style="background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.22); font-size: 0.74rem;">
                    <i class="bi bi-stars text-warning me-1"></i> Smart Canteen Partner Portal
                </span>
                <h2 class="text-white fw-bold fs-3 mb-1">
                    Welcome back, {{ Auth::user()->name }}
                </h2>
                <p class="mb-0" style="color: rgba(255, 255, 255, 0.84); font-size: 0.92rem;">
                    You have <strong>{{ $activeFoodItemsCount }} active dishes</strong> organized across
                    <strong>{{ $activeCategoriesCount }} active categories</strong> serving
                    <strong>{{ $totalStudentsCount }} registered students</strong>.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                <span class="z-token-badge bg-white">
                    <i class="bi bi-calendar3"></i> {{ now()->format('D, d M Y') }}
                </span>
                <a href="{{ route('owner.categories.index') }}"
                   class="z-btn-dark-outline text-decoration-none"
                   style="background: rgba(255, 255, 255, 0.12); border-color: rgba(255, 255, 255, 0.28); color: #FFFFFF;">
                    <i class="bi bi-plus-circle"></i>
                    <span>Categories</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Live KPI Metrics Grid (.z-kpi-card) -->
    <div class="row g-3 g-md-4 mb-4">
        <!-- Today's Orders -->
        <div class="col-sm-6 col-xl-4">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Today's Orders</div>
                    <h3 class="z-kpi-value">{{ $todayOrdersCount }}</h3>
                    <span class="small z-text-secondary">
                        <span class="fw-semibold {{ $activeOrdersCount > 0 ? 'z-text-brand' : 'z-text-muted' }}">
                            {{ $activeOrdersCount }} active
                        </span>
                        (pending / preparing)
                    </span>
                </div>
                <span class="z-kpi-icon" style="background-color: var(--z-primary-tint); color: var(--z-primary);">
                    <i class="bi bi-bag-check-fill"></i>
                </span>
            </div>
        </div>

        <!-- Active Kitchen Queue -->
        <div class="col-sm-6 col-xl-4">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Active Orders</div>
                    <h3 class="z-kpi-value">{{ $activeOrdersCount }}</h3>
                    <span class="small z-text-secondary">Pending &amp; preparing queue</span>
                </div>
                <span class="z-kpi-icon" style="background-color: var(--z-amber-soft, #FEF3C7); color: var(--z-amber, #D97706);">
                    <i class="bi bi-fire"></i>
                </span>
            </div>
        </div>

        <!-- Total Paid Revenue -->
        <div class="col-sm-6 col-xl-4">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Total Paid Revenue</div>
                    <h3 class="z-kpi-value">₹{{ number_format($totalPaidRevenue, 2) }}</h3>
                    <span class="small z-text-green fw-semibold">Verified paid orders</span>
                </div>
                <span class="z-kpi-icon" style="background-color: var(--z-green-soft, #EAF7EE); color: var(--z-green);">
                    <i class="bi bi-currency-rupee"></i>
                </span>
            </div>
        </div>

        <!-- Total Categories (Active / Total) -->
        <div class="col-sm-6 col-xl-4">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Menu Categories</div>
                    <h3 class="z-kpi-value">
                        {{ $activeCategoriesCount }}
                        <span class="fs-6 fw-semibold z-text-muted">/ {{ $totalCategoriesCount }}</span>
                    </h3>
                    <span class="small z-text-secondary">Active out of total groups</span>
                </div>
                <span class="z-kpi-icon" style="background-color: var(--z-primary-tint); color: var(--z-primary);">
                    <i class="bi bi-tags-fill"></i>
                </span>
            </div>
        </div>

        <!-- Active Food Items -->
        <div class="col-sm-6 col-xl-4">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Active Food Items</div>
                    <h3 class="z-kpi-value">
                        {{ $activeFoodItemsCount }}
                        <span class="fs-6 fw-semibold z-text-muted">/ {{ $totalFoodItemsCount }}</span>
                    </h3>
                    <span class="small z-text-secondary">Available on student menu</span>
                </div>
                <span class="z-kpi-icon" style="background-color: var(--z-amber-soft, #FEF3C7); color: var(--z-amber, #D97706);">
                    <i class="bi bi-egg-fried"></i>
                </span>
            </div>
        </div>

        <!-- Registered Students -->
        <div class="col-sm-6 col-xl-4">
            <div class="z-kpi-card h-100">
                <div>
                    <div class="z-kpi-label">Registered Students</div>
                    <h3 class="z-kpi-value">{{ $totalStudentsCount }}</h3>
                    <span class="small z-text-secondary">Campus diner accounts</span>
                </div>
                <span class="z-kpi-icon" style="background-color: #EEF2FF; color: #3730A3;">
                    <i class="bi bi-people-fill"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Recent 5 Orders Table -->
    <div class="z-table-wrap">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-4 py-3 border-bottom bg-white">
            <div>
                <h3 class="z-heading fs-6 mb-0">Recent Kitchen Orders</h3>
                <span class="small z-text-muted">Latest 5 student orders from your MySQL database</span>
            </div>
            <a href="{{ route('owner.categories.index') }}" class="z-btn-outline text-decoration-none">
                <i class="bi bi-tags"></i>
                <span>Manage Categories</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="z-table">
                <thead>
                    <tr>
                        <th>Token</th>
                        <th>Student</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th>Placed</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        @php
                            $status = strtolower($order->order_status ?? 'pending');
                            $statusClass = match ($status) {
                                'completed', 'ready' => 'z-status-green',
                                'cancelled'          => 'z-status-red',
                                'preparing'          => 'z-status-amber',
                                default              => 'z-status-neutral',
                            };
                            $payClass = strtolower($order->payment_status ?? '') === 'paid'
                                ? 'z-status-green'
                                : 'z-status-amber';
                        @endphp
                        <tr>
                            <td>
                                <span class="z-token-badge">#{{ $order->token_number }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold z-text-primary">{{ $order->user->name ?? 'Campus Student' }}</div>
                                @if ($order->user?->email)
                                    <div class="small z-text-muted">{{ $order->user->email }}</div>
                                @endif
                            </td>
                            <td class="fw-bold z-text-primary">₹{{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <span class="z-status-pill {{ $payClass }}">
                                    {{ strtoupper($order->payment_method ?? 'UPI') }} &bull; {{ ucfirst($order->payment_status ?? 'Pending') }}
                                </span>
                            </td>
                            <td>
                                <span class="z-status-pill {{ $statusClass }}">
                                    {{ ucfirst($order->order_status ?? 'Pending') }}
                                </span>
                            </td>
                            <td class="small z-text-secondary">
                                {{ $order->created_at?->diffForHumans() ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-receipt fs-1 z-text-muted d-block mb-2"></i>
                                <div class="fw-bold z-text-primary mb-1">No orders placed yet</div>
                                <p class="small z-text-secondary mx-auto mb-3" style="max-width: 440px;">
                                    Start organizing your canteen categories now. Once students place UPI orders in Modules 7 &amp; 8, live tokens will appear here automatically.
                                </p>
                                <a href="{{ route('owner.categories.index') }}" class="z-btn-primary text-decoration-none d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-tags-fill"></i>
                                    <span>Manage Categories</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
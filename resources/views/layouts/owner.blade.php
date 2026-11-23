@extends('layouts.app')

@section('title')
    @hasSection('page_title')
        @yield('page_title') — Smart Canteen Owner
    @else
        Owner Console — Smart Canteen
    @endif
@endsection

@section('content')
<!-- Mobile Sidebar Backdrop -->
<div class="z-sidebar-backdrop" id="zSidebarBackdrop" onclick="toggleOwnerSidebar()"></div>

<!-- Sleek #1C1C1C Charcoal Owner Sidebar (.z-sidebar) -->
<aside class="z-sidebar" id="zOwnerSidebar">
    <div class="z-sidebar-header d-flex align-items-center justify-content-between">
        <a href="{{ route('owner.dashboard') }}" class="z-brand-logo">
            <span class="z-brand-mark"><i class="bi bi-cup-hot-fill"></i></span>
            <div>
                <span class="d-block lh-1" style="font-size: 1.08rem;">Smart Canteen</span>
                <span class="d-block mt-1" style="font-size: 0.68rem; color: #FCA5A5; letter-spacing: 0.08em;">
                    OWNER CONSOLE
                </span>
            </div>
        </a>
        <button type="button"
                class="btn btn-sm text-white-50 d-lg-none p-1 border-0"
                onclick="toggleOwnerSidebar()"
                aria-label="Close sidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="z-sidebar-label">Kitchen Operations</div>
    <ul class="z-sidebar-nav">
        <li>
            <a href="{{ route('owner.dashboard') }}"
               class="z-sidebar-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </span>
            </a>
        </li>

        <li>
            <a href="{{ route('owner.categories.index') }}"
               class="z-sidebar-link {{ request()->routeIs('owner.categories.*') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-tags"></i> Categories
                </span>
            </a>
        </li>

        <li>
            <a href="{{ route('owner.food-items.index') }}"
               class="z-sidebar-link {{ request()->routeIs('owner.food-items.*') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2">
                    <i class="bi bi-egg-fried"></i> Food Menu
                </span>
            </a>
        </li>

        

    <!-- Sidebar Footer Profile & Logout -->
    <div class="pt-3 mt-auto border-top border-secondary border-opacity-25">
        <div class="d-flex align-items-center gap-2 px-2 mb-3">
            <span class="z-avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            <div class="min-w-0">
                <div class="text-white fw-semibold small text-truncate">{{ Auth::user()->name }}</div>
                <div class="text-white-50 text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="z-btn-dark-outline w-100 justify-content-center">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</aside>

<!-- Main Workspace Canvas (#F2F3F5) -->
<div class="z-main-wrapper">
    <!-- Sticky Owner Topbar -->
    <header class="z-owner-topbar d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3 min-w-0">
            <button type="button"
                    class="z-btn-outline d-lg-none px-2 py-1"
                    onclick="toggleOwnerSidebar()"
                    aria-label="Open sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="min-w-0">
                <h1 class="z-heading fs-5 mb-0 text-truncate">@yield('page_title', 'Owner Dashboard')</h1>
                @hasSection('page_subtitle')
                    <span class="small z-text-muted d-none d-sm-inline text-truncate">@yield('page_subtitle')</span>
                @endif
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-shrink-0">
            @yield('topbar_actions')

            <span class="z-status-pill z-status-green d-none d-md-inline-flex">
                <span class="z-live-dot" style="width: 7px; height: 7px;"></span> Counter Live
            </span>

            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="z-btn-outline">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-sm-inline">Logout</span>
                </button>
            </form>
        </div>
    </header>

    <!-- Page Specific Content -->
    <main class="p-3 p-md-4 flex-grow-1">
        @yield('owner_content')
    </main>
</div>
@endsection

@push('scripts')
<script>
    function toggleOwnerSidebar() {
        document.getElementById('zOwnerSidebar')?.classList.toggle('show');
        document.getElementById('zSidebarBackdrop')?.classList.toggle('show');
    }
</script>
@endpush
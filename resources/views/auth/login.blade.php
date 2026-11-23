@extends('layouts.app')

@section('title', 'Sign In — Smart Canteen')

@section('content')
<div class="z-auth-wrapper">
    <div class="z-auth-card">
        <!-- Left Rich Dark Culinary Showcase Panel -->
        <div class="z-auth-showcase">
            <div>
                <a href="{{ route('login') }}" class="z-brand-logo mb-4">
                    <span class="z-brand-mark"><i class="bi bi-cup-hot-fill"></i></span>
                    <div>
                        <span class="d-block lh-1">Smart Canteen</span>
                        <span class="d-block mt-1" style="font-size: 0.72rem; color: #FCA5A5; letter-spacing: 0.06em;">
                            CAMPUS EXPRESS DINING
                        </span>
                    </div>
                </a>

                <h1 class="text-white fw-bold mt-3 mb-3" style="font-size: clamp(1.65rem, 2.5vw, 2.2rem); line-height: 1.2;">
                    Skip the Counter Line.<br>
                    <span style="color: #FF6B77;">Order Fresh, Pick Up Fast.</span>
                </h1>

                <p class="mb-4" style="color: rgba(255, 255, 255, 0.76); font-size: 0.93rem;">
                    Browse today's hot campus menu, pay seamlessly via UPI QR, and collect your order the moment your digital token turns ready.
                </p>

                <!-- 100% Dish-Matched Mini Food Preview Card (Punjabi Samosa <-> Samosa Photo) -->
                <div class="z-auth-dish-preview mb-4">
                    <img src="https://images.unsplash.com/photo-1601050690597-df0568f70950?auto=format&fit=crop&w=400&q=80"
                         alt="Crispy Punjabi Samosa">
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <span class="badge rounded-pill" style="background-color: var(--z-primary); font-size: 0.68rem;">
                                CAMPUS BESTSELLER
                            </span>
                            <span class="z-rating-pill" style="font-size: 11px;">
                                4.9 <i class="bi bi-star-fill" style="font-size: 8px;"></i>
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="z-veg-badge" style="width: 15px; height: 15px;"></span>
                            <h6 class="text-white fw-bold mb-0 text-truncate">Crispy Punjabi Samosa (2 pcs)</h6>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <span style="font-size: 0.78rem; color: rgba(255, 255, 255, 0.68);">Served hot with mint &amp; tamarind chutney</span>
                            <span class="fw-bold text-white ms-2">₹30</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 1-Click Quick-Fill Demo Credentials -->
            <div>
                <div class="mb-2" style="font-size: 0.74rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255, 255, 255, 0.6);">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Quick Demo Fill
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button"
                            class="z-quick-chip"
                            onclick="fillDemoCredentials('student@canteen.com', 'password123')">
                        <i class="bi bi-mortarboard-fill"></i> Student Account
                    </button>
                    <button type="button"
                            class="z-quick-chip"
                            onclick="fillDemoCredentials('owner@canteen.com', 'password123')">
                        <i class="bi bi-shop-window"></i> Canteen Owner
                    </button>
                </div>
            </div>
        </div>

        <!-- Right Unified Single-Form Login Panel (NO Role Tabs / NO Dropdown) -->
        <div class="z-auth-form">
            <div class="mb-4">
                <span class="z-status-pill z-status-red mb-2">
                    <i class="bi bi-shield-lock-fill"></i> Unified Campus Login
                </span>
                <h2 class="z-heading fs-3 mb-1">Welcome back</h2>
                <p class="z-text-secondary mb-0" style="font-size: 0.9rem;">
                    Enter your campus email and password to continue to your portal.
                </p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" novalidate>
                @csrf

                <!-- Email Field -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold z-text-primary small">Email Address</label>
                    <div class="z-input-group @error('email') is-invalid-group @enderror">
                        <span class="z-input-icon"><i class="bi bi-envelope"></i></span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="z-input"
                               placeholder="you@canteen.com"
                               required
                               autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password Field with Eye Toggle -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold z-text-primary small">Password</label>
                    <div class="z-input-group @error('password') is-invalid-group @enderror">
                        <span class="z-input-icon"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="z-input"
                               placeholder="Enter your password"
                               required>
                        <button type="button"
                                class="z-eye-btn"
                                onclick="togglePassword('password', this)"
                                aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small z-text-secondary" for="remember">
                            Keep me signed in
                        </label>
                    </div>
                    <span class="small z-text-muted">Auto role detection</span>
                </div>

                <!-- Submit CTA -->
                <button type="submit" class="z-btn-primary w-100 mb-3">
                    <span>Sign In</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="text-center pt-3 border-top">
                <span class="small z-text-secondary">New student on campus?</span>
                <a href="{{ route('register') }}" class="small fw-bold z-text-brand text-decoration-none ms-1">
                    Create Student Account
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    function fillDemoCredentials(email, password) {
        const emailEl = document.getElementById('email');
        const passEl = document.getElementById('password');
        if (emailEl && passEl) {
            emailEl.value = email;
            passEl.value = password;
            emailEl.focus();
        }
    }
</script>
@endpush
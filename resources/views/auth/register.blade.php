@extends('layouts.app')

@section('title', 'Create Student Account — Smart Canteen')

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
                            STUDENT DINING PASS
                        </span>
                    </div>
                </a>

                <h1 class="text-white fw-bold mt-3 mb-3" style="font-size: clamp(1.6rem, 2.5vw, 2.15rem); line-height: 1.2;">
                    Hot Campus Meals,<br>
                    <span style="color: #FF6B77;">Ready Between Lectures.</span>
                </h1>

                <p class="mb-4" style="color: rgba(255, 255, 255, 0.76); font-size: 0.92rem;">
                    Register once with your student details to unlock instant menu ordering, live kitchen tracking, and zero-wait pickup tokens.
                </p>

                <!-- 100% Dish-Matched Mini Food Preview Card (Iced Cold Coffee <-> Cold Coffee Photo) -->
                <div class="z-auth-dish-preview mb-4">
                    <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=400&q=80"
                         alt="Chilled Iced Cold Coffee">
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <span class="badge rounded-pill" style="background-color: var(--z-primary); font-size: 0.68rem;">
                                STUDENT FAVORITE
                            </span>
                            <span class="z-rating-pill" style="font-size: 11px;">
                                4.8 <i class="bi bi-star-fill" style="font-size: 8px;"></i>
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="z-veg-badge" style="width: 15px; height: 15px;"></span>
                            <h6 class="text-white fw-bold mb-0 text-truncate">Classic Iced Cold Coffee</h6>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mt-1">
                            <span style="font-size: 0.78rem; color: rgba(255, 255, 255, 0.68);">Rich creamy espresso blended over ice</span>
                            <span class="fw-bold text-white ms-2">₹45</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature Highlights -->
            <div class="d-flex flex-column gap-2">
                <div class="d-flex align-items-center gap-2 small" style="color: rgba(255, 255, 255, 0.85);">
                    <i class="bi bi-check-circle-fill" style="color: #4ADE80;"></i>
                    <span>100% Pure Veg &amp; FSSAI-tagged campus dishes</span>
                </div>
                <div class="d-flex align-items-center gap-2 small" style="color: rgba(255, 255, 255, 0.85);">
                    <i class="bi bi-check-circle-fill" style="color: #4ADE80;"></i>
                    <span>Instant UPI QR checkout with digital pickup token</span>
                </div>
            </div>
        </div>

        <!-- Right Student Registration Form Panel -->
        <div class="z-auth-form">
            <div class="mb-4">
                <span class="z-status-pill z-status-green mb-2">
                    <i class="bi bi-person-plus-fill"></i> Student Registration
                </span>
                <h2 class="z-heading fs-3 mb-1">Create your account</h2>
                <p class="z-text-secondary mb-0" style="font-size: 0.88rem;">
                    Fill in your details below to start ordering from the campus canteen.
                </p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" novalidate>
                @csrf

                <!-- Full Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold z-text-primary small">Full Name</label>
                    <div class="z-input-group @error('name') is-invalid-group @enderror">
                        <span class="z-input-icon"><i class="bi bi-person"></i></span>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="z-input"
                               placeholder="e.g., Aarav Patel"
                               required
                               autofocus>
                    </div>
                    @error('name')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email & Phone Row -->
                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="email" class="form-label fw-semibold z-text-primary small">Email Address</label>
                        <div class="z-input-group @error('email') is-invalid-group @enderror">
                            <span class="z-input-icon"><i class="bi bi-envelope"></i></span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="z-input"
                                   placeholder="aarav@college.edu"
                                   required>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-6">
                        <label for="phone" class="form-label fw-semibold z-text-primary small">Phone Number</label>
                        <div class="z-input-group @error('phone') is-invalid-group @enderror">
                            <span class="z-input-icon"><i class="bi bi-telephone"></i></span>
                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   class="z-input"
                                   placeholder="9876543210">
                        </div>
                        @error('phone')
                            <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold z-text-primary small">Password</label>
                    <div class="z-input-group @error('password') is-invalid-group @enderror">
                        <span class="z-input-icon"><i class="bi bi-lock"></i></span>
                        <input type="password"
                               id="password"
                               name="password"
                               class="z-input"
                               placeholder="Minimum 8 characters"
                               required>
                        <button type="button"
                                class="z-eye-btn"
                                onclick="toggleRegPassword('password', this)"
                                aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold z-text-primary small">Confirm Password</label>
                    <div class="z-input-group">
                        <span class="z-input-icon"><i class="bi bi-shield-check"></i></span>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="z-input"
                               placeholder="Re-enter your password"
                               required>
                        <button type="button"
                                class="z-eye-btn"
                                onclick="toggleRegPassword('password_confirmation', this)"
                                aria-label="Toggle confirm password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="z-btn-primary w-100 mb-3">
                    <span>Create Account</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <div class="text-center pt-3 border-top">
                <span class="small z-text-secondary">Already have an account?</span>
                <a href="{{ route('login') }}" class="small fw-bold z-text-brand text-decoration-none ms-1">
                    Sign In Here
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleRegPassword(inputId, btn) {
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
</script>
@endpush
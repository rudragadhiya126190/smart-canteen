<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Smart Canteen Management System')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS & Bootstrap Icons 1.11.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Enterprise SaaS & Food-Tech Design System -->
    <link rel="stylesheet" href="{{ asset('css/smart-canteen.css') }}">

    @stack('styles')
</head>
<body class="@yield('body_class', '')">

    <!-- Floating Auto-Dismissible Toast Alerts -->
    <div class="sc-toast-container" id="scToastContainer" aria-live="polite" aria-atomic="true">
        @if (session('success'))
            <div class="sc-toast sc-toast-success" role="alert" data-auto-dismiss="4500">
                <i class="bi bi-check-circle-fill text-success fs-5 mt-1"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold text-dark small">Success</div>
                    <div class="sc-text-secondary small">{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close btn-sm" onclick="this.closest('.sc-toast').remove()" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="sc-toast sc-toast-error" role="alert" data-auto-dismiss="5500">
                <i class="bi bi-exclamation-octagon-fill text-danger fs-5 mt-1"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold text-dark small">Action Failed</div>
                    <div class="sc-text-secondary small">{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close btn-sm" onclick="this.closest('.sc-toast').remove()" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="sc-toast sc-toast-error" role="alert" data-auto-dismiss="6500">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-5 mt-1"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold text-dark small">Please check your input</div>
                    <ul class="mb-0 ps-3 sc-text-secondary small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close btn-sm" onclick="this.closest('.sc-toast').remove()" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Main Page Content -->
    @yield('content')

    <!-- Bootstrap 5.3.3 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Auto-Dismiss Toast Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.sc-toast[data-auto-dismiss]').forEach((toast) => {
                const delay = parseInt(toast.getAttribute('data-auto-dismiss'), 10) || 4500;
                setTimeout(() => {
                    toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(24px)';
                    setTimeout(() => toast.remove(), 320);
                }, delay);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
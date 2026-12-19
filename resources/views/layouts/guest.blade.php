<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventory Labkom')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <script>
        (function () {
            var theme = localStorage.getItem('theme') ||
                (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-bs-theme', theme);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app-theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @php $cartCount = count(session('loan_cart', [])); @endphp
    
    <header class="guest-nav">
        <div class="guest-container guest-nav-inner">
            <a href="{{ route('catalog.index') }}" class="brand">
                <span class="brand-mark"><i class="bi bi-pc-display"></i></span>
                <span class="brand-text">Inventory Labkom</span>
            </a>

            <nav class="guest-links" aria-label="Navigasi utama">
                <a href="{{ route('catalog.index') }}"
                   class="guest-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i><span>Katalog</span>
                </a>
                <a href="{{ route('cart.index') }}"
                class="guest-link position-relative {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i><span>Keranjang</span>
                    @if ($cartCount > 0)
                        <span class="badge text-bg-danger rounded-pill ms-1">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('clearances.index') }}"
                class="guest-link {{ request()->routeIs('clearance.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-text"></i><span>Surat Bebas Lab</span>
                </a>
                <a href="{{ route('login') }}"
                   class="guest-link {{ request()->routeIs('login') ? 'active' : '' }}">
                    <i class="bi bi-person"></i><span>Login</span>
                </a>
                <button class="btn btn-icon ms-1" type="button" id="themeToggle" aria-label="Ganti tema">
                    <i class="bi bi-moon-stars theme-icon-light"></i>
                    <i class="bi bi-sun theme-icon-dark"></i>
                </button>
            </nav>
        </div>
    </header>

    <main class="guest-container guest-content">
        @include('partials.alerts')
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app-theme.js') }}"></script>
    @stack('scripts')
</body>
</html>
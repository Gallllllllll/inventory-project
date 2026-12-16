<header class="app-topbar">
    <div class="d-flex align-items-center gap-2">
        {{-- Mobile: buka offcanvas --}}
        <button class="btn btn-icon d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        {{-- Desktop: collapse sidebar --}}
        <button class="btn btn-icon d-none d-lg-inline-flex" type="button" id="sidebarToggle" aria-label="Ciutkan sidebar">
            <i class="bi bi-layout-sidebar-inset"></i>
        </button>
        <span class="topbar-title">@yield('page_title', 'Dashboard')</span>
    </div>

    <div class="d-flex align-items-center gap-2">
        @auth
            <div class="d-none d-md-flex align-items-center gap-2 me-2">
                <span class="small fw-semibold">
                    {{ auth()->user()->name }}
                </span>
                <span class="badge bg-secondary">
                    {{ auth()->user()->getRoleNames()->first() }}
                </span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-sm-inline">Logout</span>
                </button>
            </form>
        @endauth

        <button class="btn btn-icon" type="button" id="themeToggle" aria-label="Ganti tema">
            <i class="bi bi-moon-stars theme-icon-light"></i>
            <i class="bi bi-sun theme-icon-dark"></i>
        </button>
    </div>
</header>
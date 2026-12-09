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
        <button class="btn btn-icon" type="button" id="themeToggle" aria-label="Ganti tema">
            <i class="bi bi-moon-stars theme-icon-light"></i>
            <i class="bi bi-sun theme-icon-dark"></i>
        </button>
    </div>
</header>
{{-- Desktop --}}
<aside class="app-sidebar d-none d-lg-flex" id="appSidebar">
    <div class="sidebar-brand">
        <a href="/" class="brand">
            <span class="brand-mark"><i class="bi bi-pc-display"></i></span>
            <span class="brand-text sidebar-label">Inventory Labkom</span>
        </a>
    </div>
    @include('partials.nav-links')
</aside>

{{-- Mobile (offcanvas) --}}
<div class="offcanvas offcanvas-start app-offcanvas" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header sidebar-brand">
        <a href="/" class="brand" id="mobileSidebarLabel">
            <span class="brand-mark"><i class="bi bi-pc-display"></i></span>
            <span class="brand-text">Inventory Labkom</span>
        </a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body p-0">
        @include('partials.nav-links')
    </div>
</div>
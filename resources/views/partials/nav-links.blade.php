@php
    $navItems = [
        ['label' => 'Kategori',   'icon' => 'bi-tags',     'route' => 'categories.index',  'match' => 'categories.*'],
        ['label' => 'Lokasi',     'icon' => 'bi-geo-alt',  'route' => 'locations.index',   'match' => 'locations.*'],
        ['label' => 'Inventaris', 'icon' => 'bi-box-seam', 'route' => 'inventories.index', 'match' => 'inventories.*'],
        ['label' => 'Peminjaman', 'icon' => 'bi-clipboard-check', 'route' => 'admin.loans.index', 'match' => 'admin.loans.*'],
        ['label' => 'Pengembalian', 'icon' => 'bi-box-arrow-in-down', 'route' => 'admin.returns.index', 'match' => 'admin.returns.*'],
        ['label' => 'Surat Bebas Lab', 'icon' => 'bi-file-earmark-text', 'route' => 'admin.clearances.index', 'match' => 'admin.clearances.*'],
        ['label' => 'Laporan', 'icon' => 'bi-bar-chart-line', 'route' => 'admin.reports.index', 'match' => 'admin.reports.*'],
    ];
@endphp

<nav class="sidebar-nav" aria-label="Navigasi utama">
    <div class="sidebar-section">Menu</div>

    @role('admin')
        <a href="{{ route('categories.index') }}"
           class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
           title="Kategori">
            <i class="bi bi-tags"></i>
            <span class="sidebar-label">Kategori</span>
        </a>

        <a href="{{ route('locations.index') }}"
           class="sidebar-link {{ request()->routeIs('locations.*') ? 'active' : '' }}"
           title="Lokasi">
            <i class="bi bi-geo-alt"></i>
            <span class="sidebar-label">Lokasi</span>
        </a>

        <a href="{{ route('admin.clearances.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.clearances.*') ? 'active' : '' }}"
           title="Surat Bebas Lab">
            <i class="bi bi-file-earmark-text"></i>
            <span class="sidebar-label">Surat Bebas Lab</span>
        </a>

        <a href="{{ route('admin.reports.index') }}"
        class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
        title="Laporan">
            <i class="bi bi-bar-chart-line"></i>
            <span class="sidebar-label">Laporan</span>
        </a>
    @endrole

    @hasanyrole('admin|aslab')
        <a href="{{ route('inventories.index') }}"
           class="sidebar-link {{ request()->routeIs('inventories.*') ? 'active' : '' }}"
           title="Inventaris">
            <i class="bi bi-box-seam"></i>
            <span class="sidebar-label">Inventaris</span>
        </a>
        <a href="{{ route('admin.loans.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}"
           title="Peminjaman">
            <i class="bi bi-clipboard-check"></i>
            <span class="sidebar-label">Peminjaman</span>
        </a>
        <a href="{{ route('admin.returns.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}"
           title="Pengembalian">
            <i class="bi bi-box-arrow-in-down"></i>
            <span class="sidebar-label">Pengembalian</span>
        </a>
    @endhasanyrole
</nav>

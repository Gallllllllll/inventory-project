@php
    $navItems = [
        ['label' => 'Kategori',   'icon' => 'bi-tags',     'route' => 'categories.index',  'match' => 'categories.*'],
        ['label' => 'Lokasi',     'icon' => 'bi-geo-alt',  'route' => 'locations.index',   'match' => 'locations.*'],
        ['label' => 'Inventaris', 'icon' => 'bi-box-seam', 'route' => 'inventories.index', 'match' => 'inventories.*'],
    ];
@endphp

<nav class="sidebar-nav" aria-label="Navigasi utama">
    <div class="sidebar-section">Menu</div>
    @foreach ($navItems as $item)
        @php $active = request()->routeIs($item['match']); @endphp
        <a href="{{ route($item['route']) }}"
           class="sidebar-link {{ $active ? 'active' : '' }}"
           title="{{ $item['label'] }}"
           @if ($active) aria-current="page" @endif>
            <i class="bi {{ $item['icon'] }}"></i>
            <span class="sidebar-label">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
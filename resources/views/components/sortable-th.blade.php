@props(['column', 'label'])

@php
    $active = request('sort') === $column;
    $dir    = request('direction', 'asc') === 'desc' ? 'desc' : 'asc';
    $next   = ($active && $dir === 'asc') ? 'desc' : 'asc';
    $url    = request()->fullUrlWithQuery(['sort' => $column, 'direction' => $next, 'page' => null]);
    $icon   = ! $active ? 'bi-arrow-down-up' : ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down');
@endphp

<th {{ $attributes }} @if ($active) aria-sort="{{ $dir === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a href="{{ $url }}" class="sort-link {{ $active ? 'active' : '' }}">
        {{ $label }} <i class="bi {{ $icon }}"></i>
    </a>
</th>
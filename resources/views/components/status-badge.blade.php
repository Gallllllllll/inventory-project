{{-- type: primary | success | danger | warning | info | secondary --}}
@props(['type' => 'secondary'])

<span {{ $attributes->class(['badge-status', 'badge-status-' . $type]) }}>{{ $slot }}</span>
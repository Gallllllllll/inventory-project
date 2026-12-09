@props(['title', 'subtitle' => null, 'breadcrumbs' => []])

<div class="page-header">
    <div class="min-w-0">
        @if (count($breadcrumbs))
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    @foreach ($breadcrumbs as $label => $url)
                        @if ($url && ! $loop->last)
                            <li class="breadcrumb-item"><a href="{{ $url }}">{{ $label }}</a></li>
                        @else
                            <li class="breadcrumb-item active" aria-current="page">{{ $label }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
        <h1 class="page-title">{{ $title }}</h1>
        @if ($subtitle)
            <p class="page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="page-actions">{{ $actions }}</div>
    @endisset
</div>
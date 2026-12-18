@extends('layouts.guest')

@section('title', 'Katalog Alat')

@section('content')
<x-page-header
    title="Katalog Alat Laboratorium"
    subtitle="Telusuri alat yang tersedia, lalu tambahkan ke keranjang peminjaman." />

<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2">
            <div class="col-md-6">
                <div class="search-field" style="max-width:none">
                    <i class="bi bi-search"></i>
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Cari nama alat...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select" aria-label="Kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1">Cari</button>
                @if (request('q') || request('category'))
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
<div class="row g-3">
    @forelse ($inventories as $inventory)
        @php
            $inCart     = $cart[$inventory->id] ?? 0;
            $borrowable = $inventory->is_borrowable;
            $remaining  = max(0, $inventory->available_quantity - $inCart);
            $canAdd     = $borrowable && $remaining > 0;
        @endphp

        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card catalog-card h-100 {{ $inCart ? 'in-cart' : '' }} {{ $borrowable ? '' : 'is-unavailable' }}">

                <div class="position-relative">
                    @if ($inventory->photo)
                        <img src="{{ asset('storage/' . $inventory->photo) }}"
                             class="catalog-thumb" alt="{{ $inventory->name }}" loading="lazy">
                    @else
                        <div class="catalog-thumb catalog-thumb-empty"><i class="bi bi-image"></i></div>
                    @endif

                    @if ($inCart)
                        <span class="badge text-bg-primary position-absolute top-0 start-0 m-2">
                            <i class="bi bi-cart-check"></i> Di keranjang: {{ $inCart }}
                        </span>
                    @endif

                    @unless ($borrowable)
                        <div class="catalog-overlay">
                            <span>{{ $inventory->condition === 'baik' ? 'Stok habis' : 'Tidak tersedia' }}</span>
                        </div>
                    @endunless
                </div>

                <div class="card-body d-flex flex-column">
                    <span class="catalog-meta">{{ $inventory->category->name ?? '-' }}</span>
                    <h3 class="catalog-title">
                        <a href="{{ route('catalog.show', $inventory) }}">{{ $inventory->name }}</a>
                    </h3>
                    <span class="catalog-meta mb-3">
                        <i class="bi bi-geo-alt"></i> {{ $inventory->location->name ?? '-' }}
                    </span>

                    <div class="mb-3">
                        <x-status-badge :type="$borrowable ? 'success' : 'danger'">
                            Tersedia: {{ $inventory->available_quantity }} alat
                        </x-status-badge>
                    </div>

                    <form action="{{ route('cart.add', $inventory) }}" method="POST" class="mt-auto d-flex gap-2">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1"
                               max="{{ max(1, $remaining) }}"
                               class="form-control form-control-sm qty-input"
                               aria-label="Jumlah"
                               @disabled(! $canAdd)>
                        <button class="btn btn-sm btn-primary flex-grow-1" @disabled(! $canAdd)>
                            @if (! $borrowable)
                                <i class="bi bi-slash-circle"></i> Tidak tersedia
                            @elseif ($remaining < 1)
                                <i class="bi bi-cart-check"></i> Sudah maksimal
                            @else
                                <i class="bi bi-cart-plus"></i> {{ $inCart ? 'Tambah lagi' : 'Tambah' }}
                            @endif
                        </button>
                    </form>

                    <a href="{{ route('catalog.show', $inventory) }}"
                       class="btn btn-sm btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <x-empty-state icon="bi-search"
                    title="Tidak ada alat yang cocok"
                    message="Coba ubah kata kunci atau pilih kategori lain.">
                    @if (request('q') || request('category'))
                        <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary btn-sm">
                            Reset filter
                        </a>
                    @endif
                </x-empty-state>
            </div>
        </div>
    @endforelse
</div>

@if ($inventories->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $inventories->links() }}
    </div>
@endif
@endsection
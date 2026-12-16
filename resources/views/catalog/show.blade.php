@extends('layouts.guest')

@section('title', $inventory->name)

@section('content')
<x-page-header
    :title="$inventory->name"
    :subtitle="'Kode: ' . $inventory->code"
    :breadcrumbs="['Katalog' => route('catalog.index'), $inventory->name => null]">
    <x-slot:actions>
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke katalog
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5">
            @if ($inventory->photo)
                <img src="{{ asset('storage/' . $inventory->photo) }}"
                     class="detail-photo" alt="{{ $inventory->name }}">
            @else
                <div class="detail-photo detail-photo-empty"><i class="bi bi-image"></i></div>
            @endif
        </div>

        <div class="col-md-7">
            <div class="card-body p-4">
                <dl class="detail-list">
                    <dt>Kategori</dt>
                    <dd>{{ $inventory->category->name ?? '-' }}</dd>

                    <dt>Lokasi</dt>
                    <dd>{{ $inventory->location->name ?? '-' }}</dd>

                    <dt>Kondisi</dt>
                    <dd>
                        <x-status-badge :type="$inventory->condition === 'baik' ? 'success' : ($inventory->condition === 'rusak_ringan' ? 'warning' : 'danger')">
                            {{ $inventory->condition_label }}
                        </x-status-badge>
                    </dd>

                    <dt>Ketersediaan</dt>
                    <dd>{{ $inventory->available_quantity }} dari {{ $inventory->quantity }} unit</dd>

                    <dt>Deskripsi</dt>
                    <dd class="text-break">{{ $inventory->description ?: '-' }}</dd>
                </dl>

                @if ($inventory->is_active && $inventory->condition === 'baik' && $inventory->available_quantity > 0)
                    <form action="{{ route('cart.add', $inventory) }}" method="POST"
                          class="d-flex flex-wrap gap-2 pt-3 border-top">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1"
                               max="{{ $inventory->available_quantity }}"
                               class="form-control qty-input" aria-label="Jumlah">
                        <button class="btn btn-primary">
                            <i class="bi bi-cart-plus"></i> Tambah ke keranjang
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>Alat ini sedang tidak tersedia untuk dipinjam.</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Inventaris')
@section('page_title', 'Inventaris')

@section('content')
<x-page-header
    title="Inventaris Alat"
    subtitle="Kelola data alat dan perangkat laboratorium beserta ketersediaannya."
    :breadcrumbs="['Inventaris' => null]">
    <x-slot:actions>
        <a href="{{ route('inventories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Inventaris
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">    
    <div class="table-toolbar">
        <form method="GET" class="d-flex flex-wrap gap-2 flex-grow-1">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" name="search"
                    value="{{ request('search') }}"
                    class="form-control"
                    placeholder="Cari kode, nama, atau kategori...">
            </div>

            <select name="category_id" class="form-select" style="width: auto;">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <select name="location_id" class="form-select" style="width: auto;">
                <option value="">Semua Lokasi</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}"
                        @selected(request('location_id') == $location->id)>
                        {{ $location->name }}
                    </option>
                @endforeach
            </select>

            <select name="condition" class="form-select" style="width: auto;">
                <option value="">Semua Kondisi</option>
                @foreach (\App\Models\Inventory::CONDITIONS as $value => $label)
                    <option value="{{ $value }}"
                        @selected(request('condition') == $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-funnel"></i> Filter
            </button>

            @if (request()->hasAny(['search', 'category_id', 'location_id', 'condition']))
                <a href="{{ route('inventories.index') }}"
                class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
            @endif
        </form>
    </div>


    <div class="table-responsive">
        <table class="table table-modern table-hover">
            <thead>
                <tr>
                    <th class="col-number">#</th>
                    <th>Foto</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Tersedia</th>
                    <th>Kondisi</th>
                    <th class="col-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($inventories as $inventory)
                <tr>    
                    <td class="col-number">{{ $inventories->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($inventory->photo)
                            <img src="{{ asset('storage/' . $inventory->photo) }}"
                                alt="Foto {{ $inventory->name }}"
                                class="rounded border"
                                style="width: 65px; height: 55px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center rounded border bg-light text-muted"
                                style="width: 65px; height: 55px;">
                                <i class="bi bi-image fs-4"></i>
                            </div>
                        @endif
                    </td>
                    <td class="font-monospace text-nowrap">{{ $inventory->code }}</td>
                    <td class="fw-medium text-break-cell">{{ $inventory->name }}</td>
                    <td class="text-nowrap">{{ $inventory->category->name }}</td>
                    <td class="text-nowrap">{{ $inventory->location->name }}</td>
                    <td class="text-end">{{ $inventory->quantity }}</td>
                    <td class="text-end">{{ $inventory->available_quantity }}</td>
                    <td>
                        <x-status-badge :type="$inventory->condition === 'baik' ? 'success' : ($inventory->condition === 'rusak_ringan' ? 'warning' : 'danger')">
                            {{ $inventory->condition_label }}
                        </x-status-badge>
                    </td>
                    <td class="col-actions">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('inventories.show', $inventory) }}"
                               class="btn-action" title="Detail" aria-label="Detail {{ $inventory->name }}">
                               <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('inventories.edit', $inventory) }}"
                               class="btn-action" title="Ubah" aria-label="Ubah {{ $inventory->name }}">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn-action danger"
                                    title="Hapus" aria-label="Hapus {{ $inventory->name }}"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-action="{{ route('inventories.destroy', $inventory) }}"
                                    data-name="{{ $inventory->name }}">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="p-0">
                        @if (request('search'))
                            <x-empty-state icon="bi-search"
                                title="Tidak ada hasil"
                                message="Tidak ada inventaris yang cocok dengan pencarian Anda.">
                                <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Hapus pencarian
                                </a>
                            </x-empty-state>
                        @else
                            <x-empty-state icon="bi-box-seam"
                                title="Belum ada inventaris"
                                message="Tambahkan alat pertama untuk mulai mencatat inventaris laboratorium.">
                                <a href="{{ route('inventories.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i> Tambah Inventaris
                                </a>
                            </x-empty-state>
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($inventories->hasPages())
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $inventories->firstItem() }}&ndash;{{ $inventories->lastItem() }}
            </small>
            {{ $inventories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
@extends('layouts.app')
@section('title', 'Kategori')
@section('page_title', 'Kategori')

@section('content')
<x-page-header
    title="Kategori Inventaris"
    subtitle="Kelola pengelompokan alat dan perangkat laboratorium."
    :breadcrumbs="['Kategori' => null]">
    <x-slot:actions>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="table-toolbar">
        <form method="GET" class="d-flex flex-wrap gap-2 flex-grow-1">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Cari nama kategori...">
            </div>
            <button class="btn btn-outline-secondary">Cari</button>
            @if (request('search'))
                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">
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
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Alat</th>
                    <th class="col-actions">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td class="col-number">{{ $categories->firstItem() + $loop->index }}</td>
                    <td class="fw-medium">{{ $category->name }}</td>
                    <td>
                        <div class="text-clamp-2 text-muted" title="{{ $category->description }}">
                            {{ $category->description ?? '-' }}
                        </div>
                    </td>
                    <td>
                        <x-status-badge :type="$category->inventories_count > 0 ? 'primary' : 'secondary'">
                            {{ $category->inventories_count }} alat
                        </x-status-badge>
                    </td>
                    <td class="col-actions">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('categories.edit', $category) }}"
                               class="btn-action" title="Ubah" aria-label="Ubah {{ $category->name }}">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn-action danger"
                                    title="Hapus" aria-label="Hapus {{ $category->name }}"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-action="{{ route('categories.destroy', $category) }}"
                                    data-name="{{ $category->name }}">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-0">
                        @if (request('search'))
                            <x-empty-state icon="bi-search"
                                title="Tidak ada hasil"
                                message="Tidak ada kategori yang cocok dengan pencarian Anda.">
                                <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Hapus pencarian
                                </a>
                            </x-empty-state>
                        @else
                            <x-empty-state icon="bi-tags"
                                title="Belum ada kategori"
                                message="Tambahkan kategori pertama untuk mulai mengelompokkan inventaris.">
                                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i> Tambah Kategori
                                </a>
                            </x-empty-state>
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($categories->hasPages())
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $categories->firstItem() }}&ndash;{{ $categories->lastItem() }}
            </small>
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
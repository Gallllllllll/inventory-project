@extends('layouts.app')
@section('title', 'Lokasi')
@section('page_title', 'Lokasi')

@section('content')
<x-page-header
    title="Lokasi Penyimpanan"
    subtitle="Kelola ruangan dan tempat penyimpanan alat laboratorium."
    :breadcrumbs="['Lokasi' => null]">
    <x-slot:actions>
        <a href="{{ route('locations.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Lokasi
        </a>
    </x-slot:actions>
</x-page-header>

<div class="card">
    <div class="table-toolbar">
        <form method="GET" class="d-flex flex-wrap gap-2 flex-grow-1">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Cari nama lokasi...">
            </div>
            <button class="btn btn-outline-secondary">Cari</button>
            @if (request('search'))
                <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary">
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
            @forelse ($locations as $location)
                <tr>
                    <td class="col-number">{{ $locations->firstItem() + $loop->index }}</td>
                    <td class="fw-medium">{{ $location->name }}</td>
                    <td>
                        <div class="text-clamp-2 text-muted" title="{{ $location->description }}">
                            {{ $location->description ?? '-' }}
                        </div>
                    </td>
                    <td>
                        <x-status-badge :type="$location->inventories_count > 0 ? 'primary' : 'secondary'">
                            {{ $location->inventories_count }} alat
                        </x-status-badge>
                    </td>
                    <td class="col-actions">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('locations.edit', $location) }}"
                               class="btn-action" title="Ubah" aria-label="Ubah {{ $location->name }}">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn-action danger"
                                    title="Hapus" aria-label="Hapus {{ $location->name }}"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-action="{{ route('locations.destroy', $location) }}"
                                    data-name="{{ $location->name }}">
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
                                message="Tidak ada lokasi yang cocok dengan pencarian Anda.">
                                <a href="{{ route('locations.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Hapus pencarian
                                </a>
                            </x-empty-state>
                        @else
                            <x-empty-state icon="bi-geo-alt"
                                title="Belum ada lokasi"
                                message="Tambahkan lokasi pertama untuk mulai mencatat letak inventaris.">
                                <a href="{{ route('locations.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg"></i> Tambah Lokasi
                                </a>
                            </x-empty-state>
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($locations->hasPages())
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $locations->firstItem() }}&ndash;{{ $locations->lastItem() }}
            </small>
            {{ $locations->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
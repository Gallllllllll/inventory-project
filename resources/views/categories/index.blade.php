@extends('layouts.app')
@section('title', 'Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Kategori Inventaris</h4>
    <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control" placeholder="Cari nama kategori...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Jumlah Alat</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $categories->firstItem() + $loop->index }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description ?? '-' }}</td>
                <td>{{ $category->inventories_count }}</td>
                <td>
                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection
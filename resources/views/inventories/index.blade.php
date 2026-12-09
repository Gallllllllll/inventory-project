@extends('layouts.app')
@section('title', 'Inventaris')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Inventaris Alat</h4>
    <a href="{{ route('inventories.create') }}" class="btn btn-primary">+ Tambah Inventaris</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control" placeholder="Cari kode, nama, atau kategori...">
        <button class="btn btn-outline-secondary">Cari</button>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
    <table class="table table-striped mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Total</th>
                <th>Tersedia</th>
                <th>Kondisi</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($inventories as $inventory)
            <tr>
                <td>{{ $inventories->firstItem() + $loop->index }}</td>
                <td>{{ $inventory->code }}</td>
                <td>{{ $inventory->name }}</td>
                <td>{{ $inventory->category->name }}</td>
                <td>{{ $inventory->location->name }}</td>
                <td>{{ $inventory->quantity }}</td>
                <td>{{ $inventory->available_quantity }}</td>
                <td>
                    <span class="badge {{ $inventory->condition === 'baik' ? 'bg-success' : ($inventory->condition === 'rusak_ringan' ? 'bg-warning text-dark' : 'bg-danger') }}">
                        {{ $inventory->condition_label }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('inventories.edit', $inventory) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('inventories.destroy', $inventory) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('Hapus inventaris ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>

<div class="mt-3">{{ $inventories->links('pagination::bootstrap-5') }}</div>
@endsection
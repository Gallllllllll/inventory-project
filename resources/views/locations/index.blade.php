@extends('layouts.app')
@section('title', 'Lokasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Lokasi Penyimpanan</h4>
    <a href="{{ route('locations.create') }}" class="btn btn-primary">+ Tambah Lokasi</a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control" placeholder="Cari nama lokasi...">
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
        @forelse ($locations as $location)
            <tr>
                <td>{{ $locations->firstItem() + $loop->index }}</td>
                <td>{{ $location->name }}</td>
                <td>{{ $location->description ?? '-' }}</td>
                <td>{{ $location->inventories_count }}</td>
                <td>
                    <a href="{{ route('locations.edit', $location) }}" class="btn btn-sm btn-warning">Ubah</a>
                    <form action="{{ route('locations.destroy', $location) }}" method="POST"
                          class="d-inline" onsubmit="return confirm('Hapus lokasi ini?')">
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

<div class="mt-3">{{ $locations->links('pagination::bootstrap-5') }}</div>
@endsection
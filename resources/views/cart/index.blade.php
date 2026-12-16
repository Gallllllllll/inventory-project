@extends('layouts.guest')

@section('title', 'Keranjang Peminjaman')

@section('content')
<x-page-header
    title="Keranjang Peminjaman"
    subtitle="Periksa dan atur jumlah alat sebelum melanjutkan."
    :breadcrumbs="['Katalog' => route('catalog.index'), 'Keranjang' => null]" />

@if ($items->isEmpty())
    <div class="card">
        <x-empty-state icon="bi-cart3"
            title="Keranjang masih kosong"
            message="Pilih alat dari katalog untuk mulai membuat peminjaman.">
            <a href="{{ route('catalog.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-grid"></i> Buka katalog
            </a>
        </x-empty-state>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-modern table-hover">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th>Tersedia</th>
                        <th style="width:200px">Jumlah</th>
                        <th class="col-actions"><span class="visually-hidden">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        @php $inv = $item['inventory']; @endphp
                        <tr>
                            <td>
                                <div class="fw-medium">{{ $inv->name }}</div>
                                <small class="text-muted font-monospace">{{ $inv->code }}</small>
                            </td>
                            <td>
                                <x-status-badge :type="$inv->available_quantity > 0 ? 'success' : 'danger'">
                                    {{ $inv->available_quantity }}
                                </x-status-badge>
                            </td>
                            <td>
                                <form action="{{ route('cart.update', $inv) }}" method="POST" class="d-flex gap-2">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                           min="1" max="{{ $inv->available_quantity }}"
                                           class="form-control form-control-sm qty-input"
                                           aria-label="Jumlah {{ $inv->name }}">
                                    <button class="btn-action" title="Simpan" aria-label="Simpan jumlah {{ $inv->name }}">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="col-actions">
                                <form action="{{ route('cart.remove', $inv) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn-action danger" title="Hapus" aria-label="Hapus {{ $inv->name }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-3">
            <span class="text-muted">
                <strong class="text-body">{{ $items->count() }}</strong> jenis alat,
                total <strong class="text-body">{{ $items->sum('quantity') }}</strong> unit
            </span>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-plus-lg"></i> Tambah alat lain
                </a>
                {{-- tombol checkout akan diaktifkan di langkah berikutnya --}}
                <a href="{{ route('checkout.create') }}" class="btn btn-primary" aria-disabled="true" tabindex="-1">
                    Lanjut ke Formulir <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
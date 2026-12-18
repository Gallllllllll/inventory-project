@extends('layouts.app')

@section('title', $inventory->name)
@section('page_title', 'Inventaris')

@section('content')
<x-page-header
    :title="$inventory->name"
    :subtitle="'Kode: ' . $inventory->code"
    :breadcrumbs="['Inventaris' => route('inventories.index'), $inventory->name => null]">
    <x-slot:actions>
        <a href="{{ route('inventories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar
        </a>
        <a href="{{ route('inventories.edit', $inventory) }}" class="btn btn-primary">
            <i class="bi bi-pencil-square"></i> Edit
        </a>
    </x-slot:actions>
</x-page-header>

{{-- Rincian Stok Compact --}}
<div class="row g-2 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card stat-card stat-card-compact">
            <div class="stat-icon">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="min-w-0">
                <div class="stat-label">Total aset</div>
                <div class="stat-value">{{ $inventory->quantity }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card stat-card-compact">
            <div class="stat-icon stat-success">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="min-w-0">
                <div class="stat-label">Tersedia</div>
                <div class="stat-value">{{ $inventory->available_quantity }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card stat-card-compact">
            <div class="stat-icon stat-info">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <div class="min-w-0">
                <div class="stat-label">Sedang dipinjam</div>
                <div class="stat-value">{{ $borrowed }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card stat-card stat-card-compact">
            <div class="stat-icon stat-danger">
                <i class="bi bi-tools"></i>
            </div>
            <div class="min-w-0">
                <div class="stat-label">Rusak / diperbaiki</div>
                <div class="stat-value">{{ $inventory->damaged_quantity }}</div>
            </div>
        </div>
    </div>
</div>

@php $diff = $inventory->quantity - ($inventory->available_quantity + $borrowed + $inventory->damaged_quantity); @endphp
@if ($diff !== 0)
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            Angka tidak seimbang (selisih {{ $diff }} unit). Kemungkinan ada edit stok manual
            atau data lama sebelum pelacakan unit rusak. Periksa riwayat di bawah.
        </div>
    </div>
@endif

{{-- Form perbaikan --}}
@if ($inventory->damaged_quantity > 0)
    <div class="card mb-4">
        <div class="card-body p-4">
            <h2 class="section-title mb-1"><i class="bi bi-tools"></i> Perbaikan Alat</h2>
            <p class="text-muted small mb-4">
                Unit rusak saat ini: <strong class="text-body">{{ $inventory->damaged_quantity }}</strong>
            </p>

            <form action="{{ route('inventories.repair', $inventory) }}" method="POST">
                @csrf @method('PATCH')
                <div class="row g-3">
                    <div class="col-md-3 col-lg-2">
                        <label for="repair_quantity" class="form-label required">Jumlah unit</label>
                        <input type="number" id="repair_quantity" name="quantity" min="1"
                               max="{{ $inventory->damaged_quantity }}" value="1"
                               class="form-control @error('quantity') is-invalid @enderror">
                        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-9 col-lg-5">
                        <label for="repair_result" class="form-label required">Hasil</label>
                        <select id="repair_result" name="result" class="form-select">
                            <option value="fixed">Sudah diperbaiki (kembali ke stok)</option>
                            <option value="written_off">Tidak bisa diperbaiki (hapus dari aset)</option>
                        </select>
                    </div>
                    <div class="col-lg-5">
                        <label for="repair_note" class="form-label">Catatan (opsional)</label>
                        <input type="text" id="repair_note" name="note" class="form-control"
                               placeholder="Contoh: ganti kabel, servis di vendor X">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

{{-- Log --}}
<div class="card">
    <div class="card-body p-4 pb-3">
        <h2 class="section-title mb-0"><i class="bi bi-clock-history"></i> Riwayat Kerusakan dan Perbaikan</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-modern table-hover">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Jenis</th>
                    <th class="text-center">Jumlah</th>
                    <th>Keterangan</th>
                    <th>Transaksi</th>
                    <th>Dicatat oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td><x-status-badge :type="$log->type_color">{{ $log->type_label }}</x-status-badge></td>
                        <td class="text-center">{{ $log->quantity }}</td>
                        <td class="text-break-cell">{{ $log->note ?: '-' }}</td>
                        <td class="text-nowrap">
                            @if ($log->loan)
                                <a href="{{ route('admin.loans.show', $log->loan) }}" class="font-monospace small">
                                    {{ $log->loan->transaction_code }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-nowrap">{{ $log->user->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-0">
                            <x-empty-state icon="bi-clock-history"
                                title="Belum ada riwayat"
                                message="Riwayat kerusakan dan perbaikan alat ini akan muncul di sini." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($logs->hasPages())
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $logs->firstItem() }}&ndash;{{ $logs->lastItem() }} dari {{ $logs->total() }}
            </small>
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
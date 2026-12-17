@extends('layouts.app')

@section('title', 'Pengembalian Alat')
@section('page_title', 'Pengembalian')

@section('content')
<x-page-header
    title="Pengembalian Alat"
    subtitle="Daftar transaksi aktif yang alatnya belum dikembalikan sepenuhnya."
    :breadcrumbs="['Pengembalian' => null]" />

<div class="card">
    <div class="table-toolbar">
        <form method="GET" class="d-flex flex-wrap gap-2 flex-grow-1">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari kode, nama, atau NIM...">
            </div>
            <button class="btn btn-outline-secondary">Cari</button>
            @if (request('q'))
                <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-modern table-hover">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Tgl pinjam</th>
                    <th>Rencana kembali</th>
                    <th>Sudah kembali</th>
                    <th class="col-actions"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($loans as $loan)
                @php
                    $late = $loan->planned_return_date->lt(today());
                    $percent = $loan->total_quantity > 0
                        ? min(100, round($loan->total_returned / $loan->total_quantity * 100))
                        : 0;
                @endphp
                <tr>
                    <td class="font-monospace text-nowrap fw-medium">{{ $loan->transaction_code }}</td>
                    <td>
                        <div class="fw-medium">{{ $loan->borrower_name }}</div>
                        <small class="text-muted font-monospace">{{ $loan->nim }}</small>
                    </td>
                    <td class="text-nowrap">{{ $loan->loan_date->format('d/m/Y') }}</td>
                    <td class="text-nowrap">
                        {{ $loan->planned_return_date->format('d/m/Y') }}
                        @if ($late)
                            <x-status-badge type="danger" class="ms-1">Terlambat</x-status-badge>
                        @endif
                    </td>
                    <td style="min-width:150px">
                        <div class="small mb-1">{{ $loan->total_returned }} / {{ $loan->total_quantity }} unit</div>
                        <div class="progress progress-thin" role="progressbar"
                             aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $percent }}%"></div>
                        </div>
                    </td>
                    <td class="col-actions">
                        <a href="{{ route('admin.returns.create', $loan) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-box-arrow-in-down"></i> Catat pengembalian
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-0">
                        @if (request('q'))
                            <x-empty-state icon="bi-search"
                                title="Tidak ada hasil"
                                message="Tidak ada transaksi aktif yang cocok dengan pencarian Anda.">
                                <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Hapus pencarian
                                </a>
                            </x-empty-state>
                        @else
                            <x-empty-state icon="bi-check2-circle"
                                title="Tidak ada transaksi aktif"
                                message="Semua alat sudah dikembalikan atau belum ada pengajuan yang disetujui." />
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($loans->hasPages())
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $loans->firstItem() }}&ndash;{{ $loans->lastItem() }} dari {{ $loans->total() }}
            </small>
            {{ $loans->links() }}
        </div>
    @endif
</div>
@endsection
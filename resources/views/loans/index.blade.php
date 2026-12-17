@extends('layouts.app')

@section('title', 'Pengajuan Peminjaman')
@section('page_title', 'Pengajuan')

@section('content')
@php $hasFilter = request()->hasAny(['q', 'status', 'date_from', 'date_to']); @endphp

<x-page-header
    title="Pengajuan Peminjaman"
    subtitle="Tinjau, setujui, atau tolak pengajuan peminjaman alat."
    :breadcrumbs="['Pengajuan' => null]" />

<div class="card">
    <div class="table-toolbar">
        <form method="GET" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            @if (request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <input type="hidden" name="direction" value="{{ request('direction') }}">
            @endif

            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari kode, nama, atau NIM...">
            </div>

            <select name="status" class="form-select w-auto" aria-label="Status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Loan::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <div class="d-flex align-items-center gap-2">
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="form-control w-auto" aria-label="Tanggal pinjam dari">
                <span class="text-muted small">s/d</span>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="form-control w-auto" aria-label="Tanggal pinjam sampai">
            </div>

            <button class="btn btn-outline-secondary">Terapkan</button>
            @if ($hasFilter || request('sort'))
                <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-modern table-hover">
            <thead>
                <tr>
                    <x-sortable-th column="transaction_code" label="Kode" />
                    <x-sortable-th column="borrower_name" label="Peminjam" />
                    <x-sortable-th column="loan_date" label="Tgl pinjam" />
                    <x-sortable-th column="planned_return_date" label="Rencana kembali" />
                    <x-sortable-th column="total_quantity" label="Alat" class="text-center" />
                    <th>Status</th>
                    <th class="col-actions"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td class="font-monospace text-nowrap fw-medium">{{ $loan->transaction_code }}</td>
                    <td>
                        <div class="fw-medium">{{ $loan->borrower_name }}</div>
                        <small class="text-muted font-monospace">{{ $loan->nim }}</small>
                    </td>
                    <td class="text-nowrap">{{ $loan->loan_date->format('d/m/Y') }}</td>
                    <td class="text-nowrap">{{ $loan->planned_return_date->format('d/m/Y') }}</td>
                    <td class="text-center text-nowrap">
                        {{ $loan->loan_items_count }} jenis
                        <small class="d-block text-muted">{{ $loan->total_quantity }} unit</small>
                    </td>
                    <td>
                        <x-status-badge :type="$loan->status_color">{{ $loan->status_label }}</x-status-badge>
                    </td>
                    <td class="col-actions">
                        <a href="{{ route('admin.loans.show', $loan) }}" class="btn btn-sm btn-outline-secondary">
                            Detail <i class="bi bi-arrow-right"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-0">
                        @if ($hasFilter)
                            <x-empty-state icon="bi-search"
                                title="Tidak ada hasil"
                                message="Tidak ada pengajuan yang cocok dengan pencarian atau filter Anda.">
                                <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Reset filter
                                </a>
                            </x-empty-state>
                        @else
                            <x-empty-state icon="bi-clipboard-check"
                                title="Belum ada pengajuan"
                                message="Pengajuan dari peminjam akan muncul di sini." />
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
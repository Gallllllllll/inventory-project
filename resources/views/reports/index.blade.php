@extends('layouts.app')

@section('title', 'Laporan')
@section('page_title', 'Laporan')

@section('content')
@php
    $keep = request()->except('page');
    $hasFilter = request()->hasAny(['from', 'to', 'status', 'condition', 'q']);

    // [label, nilai, ikon, varian warna]
    $cards = [
        ['Total transaksi',          $summary['total'],                       'bi-receipt',               ''],
        ['Menunggu',                 $summary['by_status']['pending'] ?? 0,   'bi-hourglass-split',       'stat-warning'],
        ['Sedang dipinjam',          $summary['by_status']['approved'] ?? 0,  'bi-arrow-left-right',      'stat-info'],
        ['Selesai',                  $summary['by_status']['completed'] ?? 0, 'bi-check-circle',          'stat-success'],
        ['Ditolak',                  $summary['by_status']['rejected'] ?? 0,  'bi-x-circle',              'stat-danger'],
        ['Terlambat (aktif)',        $summary['late'],                        'bi-alarm',                 'stat-danger'],
        ['Unit dipinjam',            $summary['units'],                       'bi-box-seam',              ''],
        ['Unit dikembalikan rusak',  $summary['damaged'],                     'bi-tools',                 'stat-danger'],
    ];
@endphp

<x-page-header
    title="Laporan"
    subtitle="Riwayat dan rekap transaksi peminjaman serta pengembalian."
    :breadcrumbs="['Laporan' => null]">
    <x-slot:actions>
        <a href="{{ route('admin.reports.csv', $keep) }}"
           class="btn btn-outline-secondary btn-export-csv">
            <i class="bi bi-filetype-csv"></i> Ekspor CSV
        </a>

        <a href="{{ route('admin.reports.pdf', $keep) }}"
           class="btn btn-outline-secondary btn-export-pdf">
            <i class="bi bi-file-earmark-pdf"></i> Ekspor PDF
        </a>
    </x-slot:actions>
</x-page-header>

{{-- Ringkasan --}}
<div class="row g-2 mb-3">
    @foreach ($cards as [$label, $value, $icon, $variant])
        <div class="col-6 col-lg-3">
            <div class="card stat-card stat-card-compact">
                <div class="stat-icon {{ $variant }}">
                    <i class="bi {{ $icon }}"></i>
                </div>

                <div class="min-w-0">
                    <div class="stat-label">{{ $label }}</div>
                    <div class="stat-value">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="col-sm-6 col-lg-2">
                <label for="from" class="form-label">Dari tanggal</label>
                <input type="date" id="from" name="from" value="{{ request('from') }}" class="form-control">
            </div>
            <div class="col-sm-6 col-lg-2">
                <label for="to" class="form-label">Sampai tanggal</label>
                <input type="date" id="to" name="to" value="{{ request('to') }}" class="form-control">
            </div>
            <div class="col-sm-6 col-lg-2">
                @if ($tab === 'loans')
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Loan::STATUSES as $v => $label)
                            <option value="{{ $v }}" @selected(request('status') === $v)>{{ $label }}</option>
                        @endforeach
                    </select>
                @else
                    <label for="condition" class="form-label">Kondisi</label>
                    <select id="condition" name="condition" class="form-select">
                        <option value="">Semua kondisi</option>
                        @foreach (['baik', 'rusak_ringan', 'rusak_berat'] as $c)
                            <option value="{{ $c }}" @selected(request('condition') === $c)>
                                {{ \App\Models\Inventory::CONDITIONS[$c] }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="col-sm-6 col-lg-3">
                <label for="q" class="form-label">Peminjam</label>
                <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Nama, NIM, atau kode transaksi">
            </div>
            <div class="col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel"></i> Terapkan
                </button>
                @if ($hasFilter)
                    <a href="{{ route('admin.reports.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel --}}
<div class="card">
    <ul class="tabs-modern" role="tablist">
        <li>
            <a class="{{ $tab === 'loans' ? 'active' : '' }}"
               href="{{ route('admin.reports.index', array_merge($keep, ['tab' => 'loans'])) }}">
                <i class="bi bi-receipt"></i> Transaksi
            </a>
        </li>
        <li>
            <a class="{{ $tab === 'returns' ? 'active' : '' }}"
               href="{{ route('admin.reports.index', array_merge($keep, ['tab' => 'returns'])) }}">
                <i class="bi bi-box-arrow-in-down"></i> Pengembalian
            </a>
        </li>
    </ul>

    <div class="table-responsive">
        @if ($tab === 'loans')
            <table class="table table-modern table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
                        <th>Tgl pinjam</th>
                        <th>Rencana kembali</th>
                        <th>Alat</th>
                        <th class="text-center">Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $loan)
                        <tr>
                            <td class="font-monospace text-nowrap fw-medium">
                                <a href="{{ route('admin.loans.show', $loan) }}">{{ $loan->transaction_code }}</a>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $loan->borrower_name }}</div>
                                <small class="text-muted">{{ $loan->nim }} &middot; {{ $loan->study_program }}</small>
                            </td>
                            <td class="text-nowrap">{{ $loan->loan_date->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ $loan->planned_return_date->format('d/m/Y') }}</td>
                            <td style="min-width:200px">
                                @foreach ($loan->loanItems as $item)
                                    <div class="small text-break">
                                        {{ $item->inventory->name }}
                                        <span class="text-muted">&times;{{ $item->quantity }}</span>
                                    </div>
                                @endforeach
                            </td>
                            <td class="text-center text-nowrap">{{ $loan->total_returned }} / {{ $loan->total_quantity }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <x-status-badge :type="$loan->status_color">{{ $loan->status_label }}</x-status-badge>
                                    @if ($loan->is_overdue)
                                        <x-status-badge type="danger">Terlambat</x-status-badge>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-0">
                                <x-empty-state icon="bi-search"
                                    title="Tidak ada data"
                                    message="Tidak ada transaksi pada filter ini.">
                                    @if ($hasFilter)
                                        <a href="{{ route('admin.reports.index', ['tab' => $tab]) }}"
                                           class="btn btn-outline-secondary btn-sm">Reset filter</a>
                                    @endif
                                </x-empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @else
            <table class="table table-modern table-hover">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Transaksi</th>
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th class="text-center">Jumlah</th>
                        <th>Kondisi</th>
                        <th>Keterangan</th>
                        <th>Dicatat oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $r)
                        @php $color = ['baik' => 'success', 'rusak_ringan' => 'warning', 'rusak_berat' => 'danger'][$r->condition] ?? 'secondary'; @endphp
                        <tr>
                            <td class="text-nowrap">{{ $r->returned_at->format('d/m/Y H:i') }}</td>
                            <td class="font-monospace text-nowrap fw-medium">
                                <a href="{{ route('admin.loans.show', $r->loan) }}">{{ $r->loan->transaction_code }}</a>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $r->loan->borrower_name }}</div>
                                <small class="text-muted">{{ $r->loan->nim }}</small>
                            </td>
                            <td>
                                <div class="fw-medium text-break-cell">{{ $r->loanItem->inventory->name }}</div>
                                <small class="text-muted font-monospace">{{ $r->loanItem->inventory->code }}</small>
                            </td>
                            <td class="text-center">{{ $r->quantity }}</td>
                            <td><x-status-badge :type="$color">{{ $r->condition_label }}</x-status-badge></td>
                            <td class="text-break-cell">{{ $r->damage_note ?: '-' }}</td>
                            <td class="text-nowrap">{{ $r->receiver->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-0">
                                <x-empty-state icon="bi-search"
                                    title="Tidak ada data"
                                    message="Tidak ada pengembalian pada filter ini.">
                                    @if ($hasFilter)
                                        <a href="{{ route('admin.reports.index', ['tab' => $tab]) }}"
                                           class="btn btn-outline-secondary btn-sm">Reset filter</a>
                                    @endif
                                </x-empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>

    @if ($rows->hasPages())
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $rows->firstItem() }}&ndash;{{ $rows->lastItem() }} dari {{ $rows->total() }}
            </small>
            {{ $rows->links() }}
        </div>
    @endif
</div>
@endsection
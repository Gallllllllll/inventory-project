@extends('layouts.app')

@section('title', 'Surat Bebas Lab')
@section('page_title', 'Surat Bebas Lab')

@section('content')
@php $hasFilter = request()->filled('q') || request()->filled('status'); @endphp

<x-page-header
    title="Permohonan Surat Bebas Lab"
    subtitle="Kelola dan periksa permohonan Surat Keterangan Bebas Laboratorium."
    :breadcrumbs="['Surat Bebas Lab' => null]" />

<div class="card">
    <div class="table-toolbar">
        <form method="GET" action="{{ route('admin.clearances.index') }}"
              class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <div class="search-field">
                <i class="bi bi-search"></i>
                <input type="text" id="search" name="q" value="{{ request('q') }}"
                       class="form-control"
                       placeholder="Cari NIM, nama, kode, atau nomor surat...">
            </div>

            <select name="status" id="status" class="form-select w-auto" aria-label="Status permohonan">
                <option value="">Semua status</option>
                @foreach (\App\Models\ClearanceRequest::STATUSES as $v => $s)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $s['label'] }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-outline-secondary">Cari</button>
            @if ($hasFilter)
                <a href="{{ route('admin.clearances.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Reset
                </a>
            @endif
        </form>

        <x-status-badge type="secondary">{{ $clearances->total() }} data</x-status-badge>
    </div>

    <div class="table-responsive">
        <table class="table table-modern table-hover">
            <thead>
                <tr>
                    <th>Kode Permohonan</th>
                    <th>Mahasiswa</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Nomor Surat</th>
                    <th>Status</th>
                    <th class="col-actions"><span class="visually-hidden">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($clearances as $c)
                <tr>
                    <td class="font-monospace text-nowrap fw-medium">{{ $c->request_code }}</td>
                    <td>
                        <div class="fw-medium">{{ $c->student_name }}</div>
                        <small class="text-muted font-monospace">{{ $c->nim }}</small>
                    </td>
                    <td class="text-nowrap">
                        {{ $c->created_at->format('d/m/Y') }}
                        <small class="d-block text-muted">{{ $c->created_at->format('H:i') }}</small>
                    </td>
                    <td class="text-nowrap">
                        @if ($c->letter_number)
                            <span class="font-monospace small">{{ $c->letter_number }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <x-status-badge :type="$c->status_color">{{ $c->status_label }}</x-status-badge>
                    </td>
                    <td class="col-actions">
                        <a href="{{ route('admin.clearances.show', $c) }}" class="btn btn-sm btn-outline-secondary">
                            Detail <i class="bi bi-arrow-right"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-0">
                        @if ($hasFilter)
                            <x-empty-state icon="bi-search"
                                title="Tidak ada hasil"
                                message="Tidak ditemukan permohonan yang sesuai dengan filter.">
                                <a href="{{ route('admin.clearances.index') }}" class="btn btn-outline-secondary btn-sm">
                                    Reset filter
                                </a>
                            </x-empty-state>
                        @else
                            <x-empty-state icon="bi-file-earmark-check"
                                title="Belum ada permohonan"
                                message="Permohonan surat bebas laboratorium akan muncul di sini." />
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($clearances->hasPages())
        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $clearances->firstItem() }}&ndash;{{ $clearances->lastItem() }} dari {{ $clearances->total() }}
            </small>
            {{ $clearances->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
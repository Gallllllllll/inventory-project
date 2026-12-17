@extends('layouts.app')

@section('title', 'Pengembalian ' . $loan->transaction_code)
@section('page_title', 'Pengembalian')

@section('content')
<x-page-header
    title="Catat Pengembalian"
    :subtitle="$loan->transaction_code"
    :breadcrumbs="['Pengembalian' => route('admin.returns.index'), $loan->transaction_code => null]">
    <x-slot:actions>
        <x-status-badge :type="$loan->status_color">{{ $loan->status_label }}</x-status-badge>
        <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar
        </a>
    </x-slot:actions>
</x-page-header>

{{-- Ringkasan peminjam --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <h2 class="section-title"><i class="bi bi-person-vcard"></i> Ringkasan Peminjam</h2>

        <dl class="detail-list mb-0">
            <dt>Peminjam</dt>
            <dd>
                {{ $loan->borrower_name }}
                <span class="text-muted font-monospace">({{ $loan->nim }})</span>
            </dd>

            <dt>Tanggal pinjam</dt>
            <dd>{{ $loan->loan_date->format('d/m/Y') }}</dd>

            <dt>Rencana kembali</dt>
            <dd>{{ $loan->planned_return_date->format('d/m/Y') }}</dd>
        </dl>
    </div>
</div>

<form action="{{ route('admin.returns.store', $loan) }}" method="POST" novalidate id="returnForm">
    @csrf

    <div class="card mb-4">
        <div class="card-body p-4 pb-3">
            <h2 class="section-title"><i class="bi bi-box-arrow-in-down"></i> Catat Pengembalian</h2>

            <div class="mb-3" style="max-width:300px">
                <label for="returned_at" class="form-label required">Tanggal &amp; waktu pengembalian</label>
                <input type="datetime-local" id="returned_at" name="returned_at"
                       value="{{ old('returned_at', now()->format('Y-m-d\TH:i')) }}"
                       max="{{ now()->format('Y-m-d\TH:i') }}"
                       class="form-control @error('returned_at') is-invalid @enderror">
                @error('returned_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            @error('items')
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ $message }}</div>
                </div>
            @enderror
        </div>

        <div class="table-responsive">
            <table class="table table-modern return-table">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th class="text-center">Dipinjam</th>
                        <th class="text-center">Sudah kembali</th>
                        <th class="text-center">Sisa</th>
                        <th>Kembali sekarang</th>
                        <th>Kondisi</th>
                        <th>Keterangan kerusakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($loan->loanItems as $item)
                        @php $left = $item->outstanding; @endphp
                        <tr>
                            <td>
                                <div class="fw-medium text-break-cell">{{ $item->inventory->name }}</div>
                                <small class="text-muted font-monospace">{{ $item->inventory->code }}</small>
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">{{ $item->returned_quantity }}</td>
                            <td class="text-center fw-semibold">{{ $left }}</td>

                            @if ($left > 0)
                                <td style="width:130px">
                                    <input type="number" min="0" max="{{ $left }}"
                                           name="items[{{ $item->id }}][quantity]"
                                           value="{{ old("items.{$item->id}.quantity", $left) }}"
                                           aria-label="Jumlah kembali {{ $item->inventory->name }}"
                                           class="form-control form-control-sm @error("items.{$item->id}.quantity") is-invalid @enderror">
                                    @error("items.{$item->id}.quantity")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                                <td style="width:180px">
                                    <select name="items[{{ $item->id }}][condition]"
                                            aria-label="Kondisi {{ $item->inventory->name }}"
                                            class="form-select form-select-sm">
                                        @foreach (['baik', 'rusak_ringan', 'rusak_berat'] as $c)
                                            <option value="{{ $c }}"
                                                @selected(old("items.{$item->id}.condition", 'baik') === $c)>
                                                {{ \App\Models\Inventory::CONDITIONS[$c] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td style="min-width:220px">
                                    <input type="text" name="items[{{ $item->id }}][damage_note]"
                                           value="{{ old("items.{$item->id}.damage_note") }}"
                                           placeholder="Wajib diisi jika rusak"
                                           aria-label="Keterangan kerusakan {{ $item->inventory->name }}"
                                           class="form-control form-control-sm @error("items.{$item->id}.damage_note") is-invalid @enderror">
                                    @error("items.{$item->id}.damage_note")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </td>
                            @else
                                <td colspan="3">
                                    <x-status-badge type="success">Sudah dikembalikan semua</x-status-badge>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-3">
            <p class="text-muted small mb-0">
                <i class="bi bi-info-circle"></i>
                Isi jumlah <strong class="text-body">0</strong> untuk alat yang belum dikembalikan.
                Alat dengan kondisi rusak <strong class="text-body">tidak</strong> menambah stok tersedia.
            </p>
            <button type="button" class="btn btn-primary"
                    data-bs-toggle="modal" data-bs-target="#confirmReturnModal">
                <i class="bi bi-save"></i> Simpan Pengembalian
            </button>
        </div>
    </div>
</form>

{{-- Riwayat pengembalian --}}
<div class="card">
    <div class="card-body p-4 pb-3">
        <h2 class="section-title mb-0"><i class="bi bi-clock-history"></i> Riwayat Pengembalian</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-modern table-hover">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Alat</th>
                    <th class="text-center">Jumlah</th>
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                    <th>Dicatat oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loan->loanReturns->sortByDesc('returned_at') as $return)
                    <tr>
                        <td class="text-nowrap">{{ $return->returned_at->format('d/m/Y H:i') }}</td>
                        <td class="fw-medium text-break-cell">{{ $return->loanItem->inventory->name }}</td>
                        <td class="text-center">{{ $return->quantity }}</td>
                        <td class="text-nowrap">{{ $return->condition_label }}</td>
                        <td class="text-break-cell">{{ $return->damage_note ?: '-' }}</td>
                        <td class="text-nowrap">{{ $return->receiver->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-0">
                            <x-empty-state icon="bi-clock-history"
                                title="Belum ada pengembalian"
                                message="Riwayat akan muncul setelah pengembalian pertama dicatat." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal konfirmasi simpan (tombol submit terhubung ke form lewat atribut form) --}}
<div class="modal fade" id="confirmReturnModal" tabindex="-1" aria-labelledby="confirmReturnLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="modal-icon-primary"><i class="bi bi-box-arrow-in-down"></i></div>
                <h5 class="modal-title-center" id="confirmReturnLabel">Simpan pengembalian?</h5>
                <p class="text-muted mb-0">Pencatatan ini akan memperbarui stok alat yang dikembalikan.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="returnForm" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Ya, simpan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
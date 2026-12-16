@extends('layouts.guest')

@section('title', 'Bukti Pengajuan ' . $loan->transaction_code)

@section('content')
<div class="receipt-wrap">
    <div class="card receipt-card">
        <div class="card-body p-4 p-md-5">

            <div class="receipt-hero">
                <div class="receipt-check"><i class="bi bi-check-lg"></i></div>
                <h1 class="receipt-title">Pengajuan Terkirim</h1>
                <p class="text-muted mb-3">Simpan kode transaksi ini, lalu tunjukkan ke admin laboratorium.</p>

                <div class="receipt-code-group d-flex flex-column align-items-center gap-2">
                    <div class="receipt-code">{{ $loan->transaction_code }}</div>
                    <div class="d-inline-flex align-items-center gap-2 text-muted small">
                        Status:
                        <x-status-badge type="warning">{{ $loan->status_label }}</x-status-badge>
                    </div>
                </div>
            </div>
            
            <hr class="section-divider">

            <dl class="detail-list">
                <dt>Nama</dt>
                <dd>{{ $loan->borrower_name }}</dd>

                <dt>NIM</dt>
                <dd class="font-monospace">{{ $loan->nim }}</dd>

                <dt>Program studi</dt>
                <dd>{{ $loan->study_program }}</dd>

                <dt>Tanggal pinjam</dt>
                <dd>{{ $loan->loan_date->format('d/m/Y') }}</dd>

                <dt>Rencana kembali</dt>
                <dd>{{ $loan->planned_return_date->format('d/m/Y') }}</dd>

                <dt>Tujuan</dt>
                <dd class="text-break">{{ $loan->purpose }}</dd>
            </dl>

            <h2 class="section-title"><i class="bi bi-box-seam"></i> Alat yang diajukan</h2>
            <div class="table-responsive receipt-table">
                <table class="table table-modern">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama alat</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loan->items as $item)
                            <tr>
                                <td class="font-monospace text-nowrap">{{ $item->inventory->code }}</td>
                                <td class="fw-medium text-break-cell">{{ $item->inventory->name }}</td>
                                <td class="text-end">{{ $item->quantity }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-center mt-4 no-print">
                <button type="button" onclick="window.print()" class="btn btn-outline-secondary">
                    <i class="bi bi-printer"></i> Cetak
                </button>
                <a href="{{ route('catalog.index') }}" class="btn btn-primary">
                    <i class="bi bi-grid"></i> Kembali ke katalog
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Permohonan ' . $clearance->request_code)
@section('page_title', 'Surat Bebas Lab')

@section('content')
@php
    $loan = $check['latest_loan'];
    $same = fn ($a, $b) => strcasecmp(trim((string) $a), trim((string) $b)) === 0;
@endphp

<x-page-header
    title="Detail Permohonan"
    :subtitle="$clearance->request_code"
    :breadcrumbs="['Surat Bebas Lab' => route('admin.clearances.index'), $clearance->request_code => null]">
    <x-slot:actions>
        <x-status-badge :type="$clearance->status_color">{{ $clearance->status_label }}</x-status-badge>
        <a href="{{ route('admin.clearances.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar
        </a>
    </x-slot:actions>
</x-page-header>

{{-- Data pemohon dan pembanding --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="section-title mb-1"><i class="bi bi-person-vcard"></i> Data Pemohon</h2>
                <p class="text-muted small mb-4">Data dari formulir pengajuan</p>

                <dl class="detail-list mb-0">
                    <dt>NIM</dt>
                    <dd class="font-monospace fw-medium">{{ $clearance->nim }}</dd>

                    <dt>Nama</dt>
                    <dd>{{ $clearance->student_name }}</dd>

                    <dt>Program Studi</dt>
                    <dd>{{ $clearance->study_program }}</dd>

                    <dt>No. HP</dt>
                    <dd>{{ $clearance->phone }}</dd>

                    <dt>Email</dt>
                    <dd class="text-break">{{ $clearance->email }}</dd>

                    <dt>Diajukan</dt>
                    <dd>{{ $clearance->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="section-title mb-1"><i class="bi bi-journal-check"></i> Data Riwayat Peminjaman</h2>
                <p class="text-muted small mb-4">Data pembanding dari transaksi peminjaman</p>

                @if ($loan)
                    <dl class="detail-list mb-0">
                        <dt>Nama</dt>
                        <dd>
                            {{ $loan->borrower_name }}
                            @if ($same($loan->borrower_name, $clearance->student_name))
                                <x-status-badge type="success" class="ms-1">Sesuai</x-status-badge>
                            @else
                                <x-status-badge type="warning" class="ms-1">Berbeda</x-status-badge>
                            @endif
                        </dd>

                        <dt>Program Studi</dt>
                        <dd>
                            {{ $loan->study_program }}
                            @if ($same($loan->study_program, $clearance->study_program))
                                <x-status-badge type="success" class="ms-1">Sesuai</x-status-badge>
                            @else
                                <x-status-badge type="warning" class="ms-1">Berbeda</x-status-badge>
                            @endif
                        </dd>

                        <dt>No. HP</dt>
                        <dd>
                            {{ $loan->phone }}
                            @if ($same($loan->phone, $clearance->phone))
                                <x-status-badge type="success" class="ms-1">Sesuai</x-status-badge>
                            @else
                                <x-status-badge type="warning" class="ms-1">Berbeda</x-status-badge>
                            @endif
                        </dd>

                        <dt>Email</dt>
                        <dd class="text-break">
                            {{ $loan->email }}
                            @if ($same($loan->email, $clearance->email))
                                <x-status-badge type="success" class="ms-1">Sesuai</x-status-badge>
                            @else
                                <x-status-badge type="warning" class="ms-1">Berbeda</x-status-badge>
                            @endif
                        </dd>
                    </dl>

                    <div class="border-top pt-3 mt-4">
                        <small class="text-muted">
                            <i class="bi bi-info-circle"></i>
                            {{ $check['loans']->count() }} transaksi tercatat untuk NIM ini.
                        </small>
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            NIM ini belum memiliki riwayat peminjaman. Tidak ada data pembanding.
                            Petugas perlu melakukan verifikasi identitas melalui KTM.
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Pemeriksaan syarat --}}
<div class="card mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <div class="stat-icon {{ $check['eligible'] ? 'stat-success' : 'stat-danger' }}">
                <i class="bi {{ $check['eligible'] ? 'bi-shield-check' : 'bi-shield-exclamation' }}"></i>
            </div>
            <div>
                <h2 class="section-title mb-0">Pemeriksaan Syarat Bebas Lab</h2>
                <small class="text-muted">Hasil pemeriksaan kewajiban peminjaman alat laboratorium.</small>
            </div>
        </div>

        @if ($check['eligible'])
            <div class="alert alert-success mb-0">
                <i class="bi bi-check-circle-fill"></i>
                <div>
                    <strong>Memenuhi syarat administrasi peminjaman</strong>
                    <p class="mb-0 mt-1">
                        Tidak ditemukan kewajiban peminjaman yang belum diselesaikan
                        berdasarkan data transaksi yang diperiksa.
                    </p>
                </div>
            </div>
        @else
            <div class="alert alert-danger mb-0">
                <i class="bi bi-exclamation-octagon-fill"></i>
                <div>
                    <strong>Belum memenuhi syarat</strong>
                    <p class="mb-2 mt-1">
                        Terdapat kewajiban yang harus diselesaikan sebelum surat dapat diterbitkan:
                    </p>
                    <ul class="mb-0 ps-3">
                        @foreach ($check['issues'] as $issue)
                            <li class="mb-1">{{ $issue }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Riwayat transaksi --}}
@if ($check['loans']->isNotEmpty())
    <div class="card mb-4">
        <div class="card-body p-4 pb-3">
            <h2 class="section-title mb-1"><i class="bi bi-clock-history"></i> Riwayat Transaksi Peminjaman</h2>
            <p class="text-muted small mb-0">Seluruh transaksi yang tercatat berdasarkan NIM pemohon.</p>
        </div>

        <div class="table-responsive">
            <table class="table table-modern table-hover">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th class="col-actions"><span class="visually-hidden">Detail</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($check['loans'] as $l)
                        <tr>
                            <td class="font-monospace text-nowrap fw-medium">{{ $l->transaction_code }}</td>
                            <td class="text-nowrap">{{ $l->loan_date->format('d/m/Y') }}</td>
                            <td><x-status-badge :type="$l->status_color">{{ $l->status_label }}</x-status-badge></td>
                            <td class="col-actions">
                                <a href="{{ route('admin.loans.show', $l) }}" class="btn btn-sm btn-outline-secondary">
                                    Lihat <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- Keputusan permohonan --}}
@if ($clearance->status === 'pending')
    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h2 class="section-title mb-1">Keputusan Permohonan</h2>
                    <p class="text-muted small mb-0">
                        Pastikan identitas dan persyaratan sudah diperiksa sebelum mengambil keputusan.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-danger"
                            data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bi bi-x-circle"></i> Tolak
                    </button>
                    <button type="button" class="btn btn-success"
                            data-bs-toggle="modal" data-bs-target="#issueModal"
                            @disabled(! $check['eligible'])>
                        <i class="bi bi-file-earmark-check"></i> Terbitkan Surat
                    </button>
                </div>
            </div>

            @unless ($check['eligible'])
                <div class="text-muted small mt-3">
                    <i class="bi bi-info-circle"></i>
                    Tombol penerbitan dinonaktifkan karena masih terdapat kewajiban yang belum diselesaikan.
                </div>
            @endunless
        </div>
    </div>

    {{-- Modal konfirmasi terbit --}}
    <div class="modal fade" id="issueModal" tabindex="-1" aria-labelledby="issueModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.clearances.issue', $clearance) }}" method="POST" class="modal-content">
                @csrf
                @method('PATCH')
                <div class="modal-body text-center p-4">
                    <div class="modal-icon-success"><i class="bi bi-file-earmark-check"></i></div>
                    <h5 class="modal-title-center" id="issueModalLabel">Terbitkan surat?</h5>
                    <p class="text-muted mb-0">
                        Pastikan identitas sudah diverifikasi dan seluruh syarat terpenuhi.
                        Surat akan diterbitkan.
                    </p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Ya, terbitkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal penolakan --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.clearances.reject', $clearance) }}" method="POST" class="modal-content">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-semibold" id="rejectModalLabel">Tolak Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            Permohonan yang ditolak akan berstatus ditolak.
                            Pastikan alasan penolakan ditulis dengan jelas.
                        </div>
                    </div>

                    <label for="rejection_reason" class="form-label required">Alasan penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="4"
                              class="form-control @error('rejection_reason') is-invalid @enderror"
                              placeholder="Tuliskan alasan penolakan permohonan..."
                              required>{{ old('rejection_reason') }}</textarea>
                    @error('rejection_reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Tolak Permohonan
                    </button>
                </div>
            </form>
        </div>
    </div>

@elseif ($clearance->status === 'issued')
    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon stat-success"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <h2 class="section-title mb-1">Surat Telah Diterbitkan</h2>
                        <p class="text-muted small mb-1">
                            Nomor surat: <strong class="text-body font-monospace">{{ $clearance->letter_number }}</strong>
                        </p>
                        <small class="text-muted">
                            Diterbitkan {{ $clearance->issued_at->format('d/m/Y H:i') }}
                            oleh {{ $clearance->issuer->name ?? '-' }}.
                        </small>
                    </div>
                </div>

                <a href="{{ route('clearances.download', $clearance) }}" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
                </a>
            </div>
        </div>
    </div>

@else
    <div class="card">
        <div class="card-body p-4">
            <div class="alert alert-danger mb-0">
                <i class="bi bi-x-circle-fill"></i>
                <div>
                    <strong>Permohonan Ditolak</strong>
                    <p class="mb-1 mt-1">Alasan penolakan:</p>
                    <p class="mb-0 text-break">{{ $clearance->rejection_reason }}</p>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
    @if ($errors->has('rejection_reason') && $clearance->status === 'pending')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modalElement = document.getElementById('rejectModal');

                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif
@endpush
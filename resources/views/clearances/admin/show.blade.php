@extends('layouts.app')

@section('title', 'Permohonan ' . $clearance->request_code)

@section('content')
    <a href="{{ route('admin.clearances.index') }}" class="btn btn-link px-0 mb-2">
        <i class="bi bi-arrow-left"></i> Kembali ke daftar
    </a>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold mb-0 font-monospace">{{ $clearance->request_code }}</h4>
        <span class="badge text-bg-{{ $clearance->status_color }} fs-6">{{ $clearance->status_label }}</span>
    </div>

    @php $loan = $check['latest_loan']; @endphp

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100"><div class="card-body">
                <h6 class="fw-semibold mb-3">Data Pemohon</h6>
                <dl class="row mb-0">
                    <dt class="col-sm-4">NIM</dt><dd class="col-sm-8">{{ $clearance->nim }}</dd>
                    <dt class="col-sm-4">Nama</dt><dd class="col-sm-8">{{ $clearance->student_name }}</dd>
                    <dt class="col-sm-4">Prodi</dt><dd class="col-sm-8">{{ $clearance->study_program }}</dd>
                    <dt class="col-sm-4">No. HP</dt><dd class="col-sm-8">{{ $clearance->phone }}</dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $clearance->email }}</dd>
                </dl>
            </div></div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm h-100"><div class="card-body">
                <h6 class="fw-semibold mb-3">Data pada Riwayat Peminjaman</h6>
                @if ($loan)
                    @php
                        $same = fn ($a, $b) => strcasecmp(trim($a), trim($b)) === 0;
                    @endphp
                    <dl class="row mb-2">
                        <dt class="col-sm-4">Nama</dt>
                        <dd class="col-sm-8">{{ $loan->borrower_name }}
                            @unless ($same($loan->borrower_name, $clearance->student_name))
                                <span class="badge text-bg-warning">Beda</span>
                            @endunless</dd>
                        <dt class="col-sm-4">Prodi</dt>
                        <dd class="col-sm-8">{{ $loan->study_program }}
                            @unless ($same($loan->study_program, $clearance->study_program))
                                <span class="badge text-bg-warning">Beda</span>
                            @endunless</dd>
                        <dt class="col-sm-4">No. HP</dt>
                        <dd class="col-sm-8">{{ $loan->phone }}
                            @unless ($same($loan->phone, $clearance->phone))
                                <span class="badge text-bg-warning">Beda</span>
                            @endunless</dd>
                        <dt class="col-sm-4">Email</dt>
                        <dd class="col-sm-8">{{ $loan->email }}
                            @unless ($same($loan->email, $clearance->email))
                                <span class="badge text-bg-warning">Beda</span>
                            @endunless</dd>
                    </dl>
                    <small class="text-secondary">{{ $check['loans']->count() }} transaksi tercatat.</small>
                @else
                    <p class="text-secondary mb-0">NIM ini belum pernah meminjam. Tidak ada data pembanding,
                        verifikasi identitas lewat KTM.</p>
                @endif
            </div></div>
        </div>
    </div>

    <div class="card shadow-sm mt-4"><div class="card-body">
        <h6 class="fw-semibold mb-3">Pemeriksaan Syarat</h6>
        @if ($check['eligible'])
            <div class="alert alert-success mb-0"><i class="bi bi-check-circle"></i>
                Tidak ada kewajiban peminjaman yang belum selesai.</div>
        @else
            <div class="alert alert-danger mb-0">
                <strong>Belum memenuhi syarat:</strong>
                <ul class="mb-0">@foreach ($check['issues'] as $issue)<li>{{ $issue }}</li>@endforeach</ul>
            </div>
        @endif

        @if ($check['loans']->isNotEmpty())
            <h6 class="fw-semibold mt-4 mb-2">Riwayat Transaksi</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Kode</th><th>Tgl pinjam</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($check['loans'] as $l)
                        <tr>
                            <td class="font-monospace">
                                <a href="{{ route('admin.loans.show', $l) }}">{{ $l->transaction_code }}</a>
                            </td>
                            <td>{{ $l->loan_date->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-{{ $l->status_color }}">{{ $l->status_label }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div></div>

    @if ($clearance->status === 'pending')
        <div class="d-flex gap-2 justify-content-end mt-3">
            <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                <i class="bi bi-x-circle"></i> Tolak
            </button>
            <form action="{{ route('admin.clearances.issue', $clearance) }}" method="POST"
                  onsubmit="return confirm('Identitas sudah diverifikasi? Surat akan diterbitkan.')">
                @csrf @method('PATCH')
                <button class="btn btn-success" @disabled(! $check['eligible'])>
                    <i class="bi bi-file-earmark-check"></i> Terbitkan Surat
                </button>
            </form>
        </div>

        <div class="modal fade" id="rejectModal" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('admin.clearances.reject', $clearance) }}" method="POST" class="modal-content">
                    @csrf @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title">Tolak Permohonan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label">Alasan penolakan <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" rows="3"
                                  class="form-control @error('rejection_reason') is-invalid @enderror">{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-danger">Tolak</button>
                    </div>
                </form>
            </div>
        </div>
    @elseif ($clearance->status === 'issued')
        <div class="alert alert-success mt-3">
            Nomor surat: <strong>{{ $clearance->letter_number }}</strong><br>
            Diterbitkan {{ $clearance->issued_at->format('d/m/Y H:i') }} oleh {{ $clearance->issuer->name ?? '-' }}.
            <a href="{{ route('clearances.download', $clearance) }}" class="btn btn-sm btn-primary ms-2">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
        </div>
    @else
        <div class="alert alert-danger mt-3"><strong>Alasan penolakan:</strong> {{ $clearance->rejection_reason }}</div>
    @endif
@endsection

@push('scripts')
    @if ($errors->has('rejection_reason'))
        <script>new bootstrap.Modal(document.getElementById('rejectModal')).show();</script>
    @endif
@endpush
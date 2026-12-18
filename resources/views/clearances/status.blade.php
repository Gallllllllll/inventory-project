
@extends('layouts.guest')

@section('title', 'Status Permohonan')

@section('content')
    <div class="mx-auto" style="max-width: 680px">
        <div class="page-header mb-4">
            <div>
                <h4 class="page-title">Status Permohonan</h4>
                <p class="page-subtitle">
                    Informasi perkembangan permohonan Surat Keterangan Bebas Laboratorium.
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <p class="text-secondary small mb-2">Kode permohonan</p>

                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded"
                         style="background:var(--surface-2)">
                        <span class="fs-3 fw-bold font-monospace">
                            {{ $clearance->request_code }}
                        </span>
                    </div>

                    <div class="mt-3">
                        <x-status-badge :type="$clearance->status_color">{{ $clearance->status_label }}</x-status-badge>
                    </div>

                    <p class="text-secondary small mt-2 mb-0">
                        Simpan kode ini untuk memeriksa status permohonan kembali.
                    </p>
                </div>

                <hr>

                <h2 class="section-title"><i class="bi bi-person-vcard"></i> Informasi Pemohon</h2>

                <div class="row g-3 mb-4">
                    
                    <div class="col-sm-6">
                        <div class="text-secondary small">Nama lengkap</div>
                        <div class="fw-medium">{{ $clearance->nim }}</div>
                        
                    </div>

                    <div class="col-sm-6">
                        <div class="text-secondary small">NIM</div>
                        <div class="fw-medium">{{ $clearance->student_name }}</div>
                    </div>

                    <div class="col-sm-6">
                        <div class="text-secondary small">Program studi</div>
                        <div class="fw-medium">{{ $clearance->study_program }}</div>
                    </div>

                    <div class="col-sm-6">
                        <div class="text-secondary small">Tanggal pengajuan</div>
                        <div class="fw-medium">
                            {{ $clearance->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                </div>

                @if ($clearance->status === 'pending')
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-clock-history"></i>
                        <div>
                            <strong>Permohonan sedang diperiksa</strong>
                            <p class="mb-0 mt-1">
                                Petugas sedang memeriksa data diri dan riwayat peminjaman alat
                                laboratorium Anda. Buka kembali halaman ini menggunakan kode
                                permohonan untuk melihat pembaruan status.
                            </p>
                        </div>
                    </div>

                @elseif ($clearance->status === 'issued')
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <div>
                            <strong>Surat berhasil diterbitkan</strong>
                            <p class="mb-0 mt-1">
                                Permohonan Anda telah disetujui. Surat dapat diunduh melalui tombol di bawah.
                            </p>
                        </div>
                    </div>

                    <div class="info-box mb-3">
                        <span class="info-label">Nomor surat</span>
                        <div class="fw-semibold">{{ $clearance->letter_number }}</div>
                    </div>

                    <a href="{{ route('clearances.download', $clearance) }}" class="btn btn-primary w-100">
                        <i class="bi bi-file-earmark-pdf"></i> Unduh Surat (PDF)
                    </a>

                @else
                    <div class="alert alert-danger mb-0">
                        <i class="bi bi-x-circle-fill"></i>
                        <div>
                            <strong>Permohonan ditolak</strong>
                            <p class="mb-1 mt-1">Permohonan belum dapat diterbitkan karena alasan berikut:</p>
                            <div class="text-break">{{ $clearance->rejection_reason }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <a href="{{ route('clearances.index') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left"></i>Kembali ke menu Surat Bebas Lab</a>
    </div>
@endsection

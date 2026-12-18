
@extends('layouts.guest')

@section('title', 'Verifikasi Surat')

@section('content')
    <div class="mx-auto" style="max-width: 620px">
        <div class="page-header mb-4">
            <div>
                <h4 class="page-title">Verifikasi Surat</h4>
                <p class="page-subtitle">
                    Pemeriksaan keaslian Surat Keterangan Bebas Laboratorium.
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4 text-center">
                @if ($clearance)
                    <div class="stat-icon success mx-auto mb-3"
                         style="width:64px;height:64px;font-size:1.75rem">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>

                    <h5 class="fw-semibold mb-1">Surat Asli dan Terdaftar</h5>
                    <p class="text-secondary mb-4">
                        Data surat ditemukan dan tercatat dalam sistem.
                    </p>

                    <div class="text-start rounded p-3"
                         style="background:var(--surface-2)">
                        <h3 class="section-title"><i class="bi bi-file-earmark-text"></i> Informasi Surat</h3>

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="text-secondary small">Nomor surat</div>
                                <div class="fw-semibold">{{ $clearance->letter_number }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">Nama</div>
                                <div class="fw-medium">{{ $clearance->student_name }}</div>
                            </div>

                            <div class="col-sm-6">
                                <div class="text-secondary small">NIM</div>
                                <div class="fw-medium">{{ $clearance->nim }}</div>
                            </div>

                            <div class="col-12">
                                <div class="text-secondary small">Tanggal diterbitkan</div>
                                <div class="fw-medium">
                                    {{ $clearance->issued_at->locale('id')->translatedFormat('d F Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-success text-start mt-3 mb-0">
                        <i class="bi bi-shield-check"></i>
                        <div>Dokumen ini terdaftar pada sistem Laboratorium Komputer.</div>
                    </div>
                @else
                    <div class="stat-icon danger mx-auto mb-3"
                         style="width:64px;height:64px;font-size:1.75rem">
                        <i class="bi bi-x-octagon-fill"></i>
                    </div>

                    <h5 class="fw-semibold mb-1">Surat Tidak Ditemukan</h5>
                    <p class="text-secondary mb-0">
                        Kode verifikasi tidak terdaftar dalam sistem.
                        Keaslian surat ini tidak dapat dipastikan.
                    </p>
                @endif
            </div>
        </div>
        <a href="{{ route('clearances.index') }}" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left"></i> Kembali ke menu Surat Bebas Lab</a>
    </div>
@endsection

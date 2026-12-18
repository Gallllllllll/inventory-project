@extends('layouts.guest')

@section('title', 'Surat Keterangan Bebas Lab')

@section('content')
    <div class="text-center mb-4">
        <h3 class="fw-semibold">Surat Keterangan Bebas Laboratorium</h3>
        <p class="text-secondary mb-0">Pilih layanan yang Anda butuhkan.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <a href="{{ route('clearances.create') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-file-earmark-plus text-primary" style="font-size:2.5rem"></i>
                        <h5 class="mt-3 text-body">Ajukan Surat</h5>
                        <p class="text-secondary small mb-0">
                            Isi data diri untuk mengajukan surat bebas laboratorium.
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('clearances.track') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-search text-warning" style="font-size:2.5rem"></i>
                        <h5 class="mt-3 text-body">Cek Status Permohonan</h5>
                        <p class="text-secondary small mb-0">
                            Lacak permohonan dengan kode permohonan dan unduh surat jika sudah terbit.
                        </p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('clearances.verify.form') }}" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-patch-check text-success" style="font-size:2.5rem"></i>
                        <h5 class="mt-3 text-body">Verifikasi Dokumen</h5>
                        <p class="text-secondary small mb-0">
                            Periksa keaslian surat dengan kode verifikasi yang tercetak di surat.
                        </p>
                    </div>
                </div>
            </a>
        </div>
    </div>
@endsection
@extends('layouts.guest')

@section('title', 'Surat Keterangan Bebas Lab')

@section('content')
<div class="narrow-wrap">
    <x-page-header
        title="Ajuan Surat Keterangan Bebas Laboratorium"
        subtitle="Lengkapi data diri untuk mengajukan surat. Petugas akan memeriksa data dan riwayat peminjaman Anda." />

    <div class="card">
        <div class="card-body p-4">
            <h2 class="section-title"><i class="bi bi-file-earmark-check"></i> Data Pemohon</h2>
            <p class="text-muted small mb-4">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>

            <form action="{{ route('clearances.store') }}" method="POST" novalidate>
                @csrf

                @foreach ([
                    ['nim', 'NIM', 'text', 'Masukkan NIM'],
                    ['student_name', 'Nama lengkap', 'text', 'Masukkan nama lengkap'],
                    ['study_program', 'Program studi', 'text', 'Masukkan program studi'],
                    ['phone', 'No. HP', 'tel', 'Masukkan nomor HP aktif'],
                    ['email', 'Email', 'email', 'Masukkan alamat email'],
                ] as [$name, $label, $type, $placeholder])
                    <div class="mb-3">
                        <label for="{{ $name }}" class="form-label required">{{ $label }}</label>
                        <input type="{{ $type }}"
                               id="{{ $name }}"
                               name="{{ $name }}"
                               value="{{ old($name) }}"
                               placeholder="{{ $placeholder }}"
                               class="form-control @if($name === 'nim') font-monospace @endif @error($name) is-invalid @enderror"
                               @if ($name === 'nim') autocomplete="off" @endif>
                        @error($name)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach

                <div class="alert alert-info mt-4 mb-0">
                    <i class="bi bi-info-circle-fill"></i>
                    <div>
                        Pastikan NIM dan data diri sudah benar. Data ini dipakai petugas untuk
                        memeriksa riwayat peminjaman.
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i> Kirim Permohonan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <a href="{{ route('clearances.index') }}" class="btn btn-outline-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>
@endsection
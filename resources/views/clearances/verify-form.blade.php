@extends('layouts.guest')

@section('title', 'Verifikasi Dokumen')

@section('content')
    <div class="mx-auto" style="max-width:520px">
        <h4 class="fw-semibold mb-1">Verifikasi Dokumen</h4>
        <p class="text-secondary">
            Masukkan kode verifikasi yang tercetak di bagian bawah surat, atau pindai/buka tautan yang tertera.
        </p>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('clearances.verify.submit') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kode verifikasi <span class="text-danger">*</span></label>
                        <input type="text" name="verification_code" value="{{ old('verification_code') }}"
                               class="form-control font-monospace text-uppercase @error('verification_code') is-invalid @enderror"
                               placeholder="Contoh: AB12CD34EF56" autofocus>
                        @error('verification_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-success w-100"><i class="bi bi-patch-check"></i> Verifikasi</button>
                </form>
            </div>
        </div>
        <a href="{{ route('clearances.index') }}" class="btn btn-outline-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
@endsection
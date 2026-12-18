@extends('layouts.guest')

@section('title', 'Cek Status Permohonan')

@section('content')
    <div class="mx-auto" style="max-width:520px">
        <h4 class="fw-semibold mb-1">Cek Status Permohonan</h4>
        <p class="text-secondary">Masukkan kode permohonan yang Anda terima saat mengajukan.</p>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('clearances.track.submit') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kode permohonan <span class="text-danger">*</span></label>
                        <input type="text" name="request_code" value="{{ old('request_code') }}"
                               class="form-control font-monospace text-uppercase @error('request_code') is-invalid @enderror"
                               placeholder="Contoh: AB12CD34EF" autofocus>
                        @error('request_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Cek Status</button>
                </form>
            </div>
        </div>
        <a href="{{ route('clearances.index') }}" class="btn btn-outline-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
@endsection
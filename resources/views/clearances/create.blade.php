@extends('layouts.guest')

@section('title', 'Surat Keterangan Bebas Lab')

@section('content')
    <div class="mx-auto" style="max-width:640px">
        <h4 class="fw-semibold mb-1">Permohonan Surat Keterangan Bebas Laboratorium</h4>
        <p class="text-secondary">Isi data diri Anda. Petugas akan memeriksa lalu menerbitkan surat.</p>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('clearances.store') }}" method="POST" novalidate>
                    @csrf
                    @foreach ([
                        ['nim', 'NIM', 'text'],
                        ['student_name', 'Nama lengkap', 'text'],
                        ['study_program', 'Program studi', 'text'],
                        ['phone', 'No. HP', 'text'],
                        ['email', 'Email', 'email'],
                    ] as [$name, $label, $type])
                        <div class="mb-3">
                            <label class="form-label">{{ $label }} <span class="text-danger">*</span></label>
                            <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}"
                                   class="form-control @error($name) is-invalid @enderror">
                            @error($name) <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @endforeach
                    <button class="btn btn-primary w-100"><i class="bi bi-send"></i> Kirim Permohonan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.guest')

@section('title', 'Verifikasi Surat')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width:560px">
        <div class="card-body text-center">
            @if ($clearance)
                <i class="bi bi-patch-check-fill text-success" style="font-size:3rem"></i>
                <h5 class="mt-2">Surat Asli dan Terdaftar</h5>
                <dl class="row text-start mt-3 mb-0">
                    <dt class="col-sm-5">Nomor surat</dt><dd class="col-sm-7">{{ $clearance->letter_number }}</dd>
                    <dt class="col-sm-5">Nama</dt><dd class="col-sm-7">{{ $clearance->student_name }}</dd>
                    <dt class="col-sm-5">NIM</dt><dd class="col-sm-7">{{ $clearance->nim }}</dd>
                    <dt class="col-sm-5">Diterbitkan</dt>
                    <dd class="col-sm-7">{{ $clearance->issued_at->locale('id')->translatedFormat('d F Y') }}</dd>
                </dl>
            @else
                <i class="bi bi-x-octagon-fill text-danger" style="font-size:3rem"></i>
                <h5 class="mt-2">Surat Tidak Ditemukan</h5>
                <p class="text-secondary mb-0">Kode verifikasi tidak terdaftar. Surat ini tidak dapat dipastikan keasliannya.</p>
            @endif
        </div>
    </div>
@endsection
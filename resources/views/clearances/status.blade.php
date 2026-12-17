@extends('layouts.guest')

@section('title', 'Status Permohonan')

@section('content')
    <div class="card shadow-sm mx-auto" style="max-width:640px">
        <div class="card-body text-center">
            <p class="text-secondary mb-1">Kode permohonan (simpan kode ini)</p>
            <div class="fs-3 fw-bold font-monospace">{{ $clearance->request_code }}</div>
            <span class="badge text-bg-{{ $clearance->status_color }} mt-2">{{ $clearance->status_label }}</span>

            <hr>
            <p class="mb-1">{{ $clearance->student_name }} ({{ $clearance->nim }})</p>
            <p class="text-secondary small">Diajukan {{ $clearance->created_at->format('d/m/Y H:i') }}</p>

            @if ($clearance->status === 'pending')
                <p class="text-secondary">Permohonan sedang diperiksa petugas. Buka kembali halaman ini
                   dengan kode di atas untuk mengunduh surat setelah diterbitkan.</p>
            @elseif ($clearance->status === 'issued')
                <p>Nomor surat: <strong>{{ $clearance->letter_number }}</strong></p>
                <a href="{{ route('clearances.download', $clearance) }}" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf"></i> Unduh Surat (PDF)
                </a>
            @else
                <div class="alert alert-danger text-start mb-0">
                    <strong>Permohonan ditolak.</strong><br>{{ $clearance->rejection_reason }}
                </div>
            @endif
        </div>
    </div>
@endsection
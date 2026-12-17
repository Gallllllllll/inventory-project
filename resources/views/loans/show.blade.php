@extends('layouts.app')

@section('title', 'Detail Pengajuan ' . $loan->transaction_code)
@section('page_title', 'Pengajuan')

@section('content')
<x-page-header
    title="Detail Pengajuan"
    :subtitle="$loan->transaction_code"
    :breadcrumbs="['Pengajuan' => route('admin.loans.index'), $loan->transaction_code => null]">
    <x-slot:actions>
        <x-status-badge :type="$loan->status_color">{{ $loan->status_label }}</x-status-badge>
        <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali ke daftar
        </a>
    </x-slot:actions>
</x-page-header>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-body p-4">
                <h2 class="section-title"><i class="bi bi-person-vcard"></i> Identitas Peminjam</h2>

                <dl class="detail-list mb-0">
                    <dt>Nama</dt>
                    <dd>{{ $loan->borrower_name }}</dd>

                    <dt>NIM</dt>
                    <dd class="font-monospace">{{ $loan->nim }}</dd>

                    <dt>Program studi</dt>
                    <dd>{{ $loan->study_program }}</dd>

                    <dt>No. HP</dt>
                    <dd>{{ $loan->phone ?: '-' }}</dd>

                    <dt>Email</dt>
                    <dd class="text-break">{{ $loan->email ?: '-' }}</dd>

                    <dt>Tanggal pinjam</dt>
                    <dd>{{ $loan->loan_date->format('d/m/Y') }}</dd>

                    <dt>Rencana kembali</dt>
                    <dd>{{ $loan->planned_return_date->format('d/m/Y') }}</dd>

                    <dt>Tujuan</dt>
                    <dd class="text-break">{{ $loan->purpose }}</dd>

                    <dt>Diajukan</dt>
                    <dd>{{ $loan->created_at->format('d/m/Y H:i') }}</dd>
                </dl>

                @if ($loan->status === 'rejected')
                    <div class="alert alert-danger mt-4 mb-0">
                        <i class="bi bi-x-circle-fill"></i>
                        <div>
                            <strong>Alasan penolakan</strong><br>
                            <span class="text-break">{{ $loan->rejection_reason }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4 pb-3">
                <h2 class="section-title mb-0"><i class="bi bi-box-seam"></i> Alat yang Diajukan</h2>
            </div>

            <div class="table-responsive">
                <table class="table table-modern table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama alat</th>
                            <th class="text-end">Diajukan</th>
                            @if ($loan->status === 'pending')
                                <th class="text-end">Stok tersedia</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loan->loanItems as $item)
                            @php $short = $loan->status === 'pending' && $item->quantity > $item->inventory->available_quantity; @endphp
                            <tr>
                                <td class="font-monospace text-nowrap">{{ $item->inventory->code }}</td>
                                <td class="fw-medium text-break-cell">{{ $item->inventory->name }}</td>
                                <td class="text-end">{{ $item->quantity }}</td>
                                @if ($loan->status === 'pending')
                                    <td class="text-end text-nowrap {{ $short ? 'text-danger fw-semibold' : '' }}">
                                        @if ($short) <i class="bi bi-exclamation-triangle-fill me-1" title="Stok tidak cukup"></i> @endif
                                        {{ $item->inventory->available_quantity }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($loan->status === 'pending')
                <div class="card-footer d-flex flex-wrap gap-2 justify-content-end">
                    <button type="button" class="btn btn-outline-danger"
                            data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bi bi-x-circle"></i> Tolak
                    </button>
                    <button type="button" class="btn btn-success"
                            data-bs-toggle="modal" data-bs-target="#approveModal">
                        <i class="bi bi-check-circle"></i> Setujui
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

@if ($loan->status === 'pending')
    {{-- Modal konfirmasi setujui --}}
    <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.loans.approve', $loan) }}" method="POST" class="modal-content">
                @csrf @method('PATCH')
                <div class="modal-body text-center p-4">
                    <div class="modal-icon-success"><i class="bi bi-check-lg"></i></div>
                    <h5 class="modal-title-center" id="approveModalLabel">Setujui pengajuan?</h5>
                    <p class="text-muted mb-0">Stok alat akan dikurangi sesuai jumlah yang diajukan.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-4 gap-2">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Ya, setujui
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal alasan penolakan --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.loans.reject', $loan) }}" method="POST" class="modal-content">
                @csrf @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title fs-6 fw-semibold" id="rejectModalLabel">Tolak Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="rejection_reason" class="form-label required">Alasan penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="3"
                              class="form-control @error('rejection_reason') is-invalid @enderror"
                              placeholder="Jelaskan alasan penolakan kepada peminjam">{{ old('rejection_reason') }}</textarea>
                    @error('rejection_reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Tolak Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

@if ($loan->status === 'approved')
    <div class="text-end mt-3">
        <a href="{{ route('admin.returns.create', $loan) }}" class="btn btn-primary">
            <i class="bi bi-box-arrow-in-down"></i> Catat Pengembalian
        </a>
    </div>
@endif

@endsection

@push('scripts')
    {{-- buka ulang modal jika validasi alasan gagal --}}
    @if ($errors->has('rejection_reason'))
        <script>
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
        </script>
    @endif
@endpush
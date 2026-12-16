@extends('layouts.guest')

@section('title', 'Formulir Peminjaman')

@section('content')
<x-page-header
    title="Formulir Peminjaman"
    subtitle="Lengkapi data diri dan detail peminjaman. Kolom bertanda * wajib diisi."
    :breadcrumbs="['Katalog' => route('catalog.index'), 'Keranjang' => route('cart.index'), 'Formulir' => null]" />

<form action="{{ route('checkout.store') }}" method="POST" novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="section-title"><i class="bi bi-person-vcard"></i> Identitas Peminjam</h2>

                    <div class="mb-3">
                        <label for="borrower_name" class="form-label required">Nama lengkap</label>
                        <input type="text" id="borrower_name" name="borrower_name" value="{{ old('borrower_name') }}"
                               class="form-control @error('borrower_name') is-invalid @enderror">
                        @error('borrower_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-5 mb-3">
                            <label for="nim" class="form-label required">NIM</label>
                            <input type="text" id="nim" name="nim" value="{{ old('nim') }}"
                                   class="form-control font-monospace @error('nim') is-invalid @enderror">
                            @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-7 mb-3">
                            <label for="study_program" class="form-label required">Program studi</label>
                            <input type="text" id="study_program" name="study_program" value="{{ old('study_program') }}"
                                   class="form-control @error('study_program') is-invalid @enderror">
                            @error('study_program') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label required">No. HP</label>
                            <input type="number" id="phone" name="phone" value="{{ old('phone') }}"
                                   class="form-control @error('phone') is-invalid @enderror">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label required">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="section-divider">

                    <h2 class="section-title"><i class="bi bi-calendar-check"></i> Detail Peminjaman</h2>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="loan_date" class="form-label required">Tanggal peminjaman</label>
                            <input type="date" id="loan_date" name="loan_date" min="{{ now()->toDateString() }}"
                                   value="{{ old('loan_date', now()->toDateString()) }}"
                                   class="form-control @error('loan_date') is-invalid @enderror">
                            @error('loan_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="planned_return_date" class="form-label required">Rencana pengembalian</label>
                            <input type="date" id="planned_return_date" name="planned_return_date"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('planned_return_date') }}"
                                   class="form-control @error('planned_return_date') is-invalid @enderror">
                            @error('planned_return_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="purpose" class="form-label required">Tujuan peminjaman</label>
                        <textarea id="purpose" name="purpose" rows="3"
                                  class="form-control @error('purpose') is-invalid @enderror">{{ old('purpose') }}</textarea>
                        @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card sticky-summary">
                <div class="card-body p-4">
                    <h2 class="section-title"><i class="bi bi-cart3"></i> Rangkuman Keranjang</h2>

                    <ul class="summary-list">
                        @foreach ($items as $item)
                            <li>
                                <div class="min-w-0">
                                    <div class="fw-medium text-break">{{ $item['inventory']->name }}</div>
                                    <small class="text-muted font-monospace">{{ $item['inventory']->code }}</small>
                                </div>
                                <x-status-badge type="primary">{{ $item['quantity'] }} unit</x-status-badge>
                            </li>
                        @endforeach
                    </ul>

                    <div class="summary-total">
                        <span><strong>{{ $items->count() }}</strong> jenis alat</span>
                        <span>Total <strong>{{ $items->sum('quantity') }}</strong> unit</span>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send"></i> Kirim Pengajuan
                        </button>
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali ke keranjang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
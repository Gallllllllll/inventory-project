@extends('layouts.app')

@section('title', 'Surat Bebas Lab')

@section('content')
    <h4 class="fw-semibold mb-3">Permohonan Surat Bebas Lab</h4>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                   placeholder="Cari NIM, nama, kode permohonan, atau nomor surat...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Models\ClearanceRequest::STATUSES as $v => $s)
                    <option value="{{ $v }}" @selected(request('status') === $v)>{{ $s['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-primary">Cari</button></div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Kode</th><th>Mahasiswa</th><th>Diajukan</th><th>No. surat</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($clearances as $c)
                        <tr>
                            <td class="font-monospace">{{ $c->request_code }}</td>
                            <td>{{ $c->student_name }}<small class="d-block text-secondary">{{ $c->nim }}</small></td>
                            <td>{{ $c->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $c->letter_number ?: '-' }}</td>
                            <td><span class="badge text-bg-{{ $c->status_color }}">{{ $c->status_label }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.clearances.show', $c) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada permohonan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $clearances->links() }}</div>
@endsection
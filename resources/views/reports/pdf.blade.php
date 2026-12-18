<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan {{ $tab === 'loans' ? 'Transaksi' : 'Pengembalian' }}</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 8.5pt; color: #000; }
        h2 { margin: 0 0 2px 0; font-size: 13pt; }
        .meta { color: #444; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 3px 5px; vertical-align: top; }
        th { background: #eee; text-align: left; }
        .sum td { border: none; padding: 1px 14px 1px 0; }
        .c { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan {{ $tab === 'loans' ? 'Transaksi Peminjaman' : 'Pengembalian Alat' }}</h2>
    <div class="meta">
        {{ config('lab.lab_name') }} {{ strtoupper(config('lab.campus')) }} &middot; {{ config('lab.university') }}<br>
        Periode:
        @if (($filters['from'] ?? null) || ($filters['to'] ?? null))
            {{ ($filters['from'] ?? null) ? \Carbon\Carbon::parse($filters['from'])->format('d/m/Y') : '...' }}
            s.d.
            {{ ($filters['to'] ?? null) ? \Carbon\Carbon::parse($filters['to'])->format('d/m/Y') : '...' }}
        @else
            Semua periode
        @endif
        @if ($filters['status'] ?? null) &middot; Status: {{ \App\Models\Loan::STATUSES[$filters['status']] }} @endif
        @if ($filters['condition'] ?? null) &middot; Kondisi: {{ \App\Models\Inventory::CONDITIONS[$filters['condition']] }} @endif
        @if ($filters['q'] ?? null) &middot; Pencarian: {{ $filters['q'] }} @endif
        <br>Dicetak: {{ $printedAt->format('d/m/Y H:i') }}
    </div>

    <table class="sum" style="margin-bottom:8px">
        <tr>
            <td>Total transaksi: <strong>{{ $summary['total'] }}</strong></td>
            <td>Menunggu: <strong>{{ $summary['by_status']['pending'] ?? 0 }}</strong></td>
            <td>Disetujui: <strong>{{ $summary['by_status']['approved'] ?? 0 }}</strong></td>
            <td>Selesai: <strong>{{ $summary['by_status']['completed'] ?? 0 }}</strong></td>
            <td>Ditolak: <strong>{{ $summary['by_status']['rejected'] ?? 0 }}</strong></td>
            <td>Terlambat: <strong>{{ $summary['late'] }}</strong></td>
            <td>Unit dipinjam: <strong>{{ $summary['units'] }}</strong></td>
            <td>Unit rusak: <strong>{{ $summary['damaged'] }}</strong></td>
        </tr>
    </table>

    @if ($tab === 'loans')
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Kode</th><th>Peminjam</th><th>Tgl pinjam</th><th>Rencana kembali</th>
                    <th>Alat</th><th class="c">Kembali</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $loan)
                    <tr>
                        <td class="c">{{ $loop->iteration }}</td>
                        <td>{{ $loan->transaction_code }}</td>
                        <td>{{ $loan->borrower_name }}<br>{{ $loan->nim }} - {{ $loan->study_program }}</td>
                        <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td>{{ $loan->planned_return_date->format('d/m/Y') }}</td>
                        <td>@foreach ($loan->loanItems as $i){{ $i->inventory->name }} x{{ $i->quantity }}<br>@endforeach</td>
                        <td class="c">{{ $loan->total_returned }}/{{ $loan->total_quantity }}</td>
                        <td>{{ $loan->status_label }}@if ($loan->is_overdue) (Terlambat)@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="c">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Waktu</th><th>Transaksi</th><th>Peminjam</th><th>Alat</th>
                    <th class="c">Jml</th><th>Kondisi</th><th>Keterangan</th><th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $r)
                    <tr>
                        <td class="c">{{ $loop->iteration }}</td>
                        <td>{{ $r->returned_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $r->loan->transaction_code }}</td>
                        <td>{{ $r->loan->borrower_name }}<br>{{ $r->loan->nim }}</td>
                        <td>{{ $r->loanItem->inventory->name }}<br>{{ $r->loanItem->inventory->code }}</td>
                        <td class="c">{{ $r->quantity }}</td>
                        <td>{{ $r->condition_label }}</td>
                        <td>{{ $r->damage_note ?: '-' }}</td>
                        <td>{{ $r->receiver->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="c">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>
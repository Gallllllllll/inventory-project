<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\LoanReturn;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    private const PDF_MAX_ROWS = 500;

    public function index(Request $request)
    {
        $f   = $this->filters($request);
        $tab = $f['tab'] ?? 'loans';

        $rows = $tab === 'loans'
            ? $this->loansQuery($f)->paginate(15)->withQueryString()
            : $this->returnsQuery($f)->paginate(15)->withQueryString();

        return view('reports.index', [
            'tab'     => $tab,
            'rows'    => $rows,
            'summary' => $this->summary($f),
        ]);
    }

    public function exportCsv(Request $request)
    {
        $f   = $this->filters($request);
        $tab = $f['tab'] ?? 'loans';
        $name = 'laporan-' . ($tab === 'loans' ? 'transaksi' : 'pengembalian')
              . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($f, $tab) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8

            if ($tab === 'loans') {
                $this->csvRow($out, [
                    'Kode transaksi', 'Tgl pinjam', 'Rencana kembali', 'Nama', 'NIM', 'Program studi',
                    'No. HP', 'Email', 'Tujuan', 'Alat', 'Total unit', 'Sudah kembali', 'Status', 'Terlambat',
                ]);

                // data laporan lab berukuran kecil, get() cukup
                foreach ($this->loansQuery($f)->get() as $loan) {
                    $this->csvRow($out, [
                        $loan->transaction_code,
                        $loan->loan_date->format('d/m/Y'),
                        $loan->planned_return_date->format('d/m/Y'),
                        $loan->borrower_name,
                        $loan->nim,
                        $loan->study_program,
                        $loan->phone,
                        $loan->email,
                        $loan->purpose,
                        $loan->loanItems->map(fn ($i) => "{$i->inventory->name} x{$i->quantity}")->implode('; '),
                        $loan->total_quantity,
                        $loan->total_returned,
                        $loan->status_label,
                        $loan->is_overdue ? 'Ya' : 'Tidak',
                    ]);
                }
            } else {
                $this->csvRow($out, [
                    'Waktu', 'Kode transaksi', 'Nama', 'NIM', 'Kode alat', 'Nama alat',
                    'Jumlah', 'Kondisi', 'Keterangan', 'Dicatat oleh',
                ]);

                foreach ($this->returnsQuery($f)->get() as $r) {
                    $this->csvRow($out, [
                        $r->returned_at->format('d/m/Y H:i'),
                        $r->loan->transaction_code,
                        $r->loan->borrower_name,
                        $r->loan->nim,
                        $r->loanItem->inventory->code,
                        $r->loanItem->inventory->name,
                        $r->quantity,
                        $r->condition_label,
                        $r->damage_note,
                        $r->receiver->name ?? '-',
                    ]);
                }
            }

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        $f   = $this->filters($request);
        $tab = $f['tab'] ?? 'loans';

        $query = $tab === 'loans' ? $this->loansQuery($f) : $this->returnsQuery($f);
        $rows  = $query->limit(self::PDF_MAX_ROWS + 1)->get();

        if ($rows->count() > self::PDF_MAX_ROWS) {
            return back()->with('error',
                'Data terlalu banyak untuk PDF (lebih dari ' . self::PDF_MAX_ROWS . ' baris). '
                . 'Persempit periode atau gunakan ekspor CSV.');
        }

        $pdf = Pdf::loadView('reports.pdf', [
            'tab'       => $tab,
            'rows'      => $rows,
            'summary'   => $this->summary($f),
            'filters'   => $f,
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-' . ($tab === 'loans' ? 'transaksi' : 'pengembalian')
            . '-' . now()->format('Ymd-His') . '.pdf');
    }

    // ---------- helper ----------

    private function filters(Request $request): array
    {
        return $request->validate([
            'tab'       => ['nullable', Rule::in(['loans', 'returns'])],
            'from'      => ['nullable', 'date'],
            'to'        => ['nullable', 'date', 'after_or_equal:from'],
            'status'    => ['nullable', Rule::in(array_keys(Loan::STATUSES))],
            'condition' => ['nullable', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'q'         => ['nullable', 'string', 'max:100'],
        ], [
            'from.date'             => 'Tanggal awal tidak valid.',
            'to.date'               => 'Tanggal akhir tidak valid.',
            'to.after_or_equal'     => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);
    }

    // filter dasar transaksi (periode berdasarkan tanggal pinjam)
    private function loansBase(array $f, bool $withStatus = true)
    {
        return Loan::query()
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('loan_date', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('loan_date', '<=', $v))
            ->when($withStatus ? ($f['status'] ?? null) : null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['q'] ?? null, fn ($q, $k) => $q->where(fn ($w) => $w
                ->where('borrower_name', 'like', "%{$k}%")
                ->orWhere('nim', 'like', "%{$k}%")
                ->orWhere('transaction_code', 'like', "%{$k}%")));
    }

    private function loansQuery(array $f)
    {
        return $this->loansBase($f)
            ->with('loanItems.inventory')
            ->withSum('loanItems as total_quantity', 'quantity')
            ->withSum('loanItems as total_returned', 'returned_quantity')
            ->orderByDesc('loan_date')
            ->orderByDesc('id');
    }

    // pengembalian (periode berdasarkan waktu pengembalian)
    private function returnsQuery(array $f)
    {
        return LoanReturn::query()
            ->with(['loan', 'loanItem.inventory', 'receiver'])
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('returned_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('returned_at', '<=', $v))
            ->when($f['condition'] ?? null, fn ($q, $v) => $q->where('condition', $v))
            ->when($f['q'] ?? null, fn ($q, $k) => $q->whereHas('loan', fn ($l) => $l
                ->where('borrower_name', 'like', "%{$k}%")
                ->orWhere('nim', 'like', "%{$k}%")
                ->orWhere('transaction_code', 'like', "%{$k}%")))
            ->orderByDesc('returned_at');
    }

    // ringkasan mengikuti periode dan pencarian, tetapi mengabaikan filter status
    private function summary(array $f): array
    {
        $byStatus = $this->loansBase($f, false)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $units = LoanItem::whereIn('loan_id',
            $this->loansBase($f, false)->whereIn('status', ['approved', 'completed'])->select('id')
        )->sum('quantity');

        $damaged = LoanReturn::whereIn('loan_id', $this->loansBase($f, false)->select('id'))
            ->where('condition', '!=', 'baik')
            ->sum('quantity');

        $late = $this->loansBase($f, false)
            ->where('status', 'approved')
            ->whereDate('planned_return_date', '<', today())
            ->count();

        return [
            'total'     => $byStatus->sum(),
            'by_status' => $byStatus,
            'units'     => (int) $units,
            'damaged'   => (int) $damaged,
            'late'      => $late,
        ];
    }

    // cegah CSV injection: nama/tujuan diketik guest dan bisa berawalan = + - @
    private function csvRow($out, array $row): void
    {
        $row = array_map(function ($v) {
            $v = (string) $v;
            return preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v;
        }, $row);

        fputcsv($out, $row, ',', '"', '');
    }
}
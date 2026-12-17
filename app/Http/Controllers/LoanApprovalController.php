<?php

namespace App\Http\Controllers;

use App\Http\Requests\RejectLoanRequest;
use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanApprovalController extends Controller
{
    public function index(Request $request)
    {
        // whitelist kolom yang boleh diurutkan
        $sorts = [
            'transaction_code', 'borrower_name', 'loan_date',
            'planned_return_date', 'loan_items_count', 'total_quantity',
        ];
        $sortable  = in_array($request->sort, $sorts, true);
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';

        $loans = Loan::withCount('loanItems')
            ->withSum('loanItems as total_quantity', 'quantity')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = $request->q;
                $q->where(fn ($w) => $w
                    ->where('transaction_code', 'like', "%{$keyword}%")
                    ->orWhere('borrower_name', 'like', "%{$keyword}%")
                    ->orWhere('nim', 'like', "%{$keyword}%"));
            })
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('loan_date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('loan_date', '<=', $request->date_to))
            ->when(
                $sortable,
                fn ($q) => $q->orderBy($request->sort, $direction),
                // default: pending paling atas, lalu terbaru
                fn ($q) => $q->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
                            ->latest()
            )
            ->orderByDesc('id') // urutan stabil untuk baris bernilai sama
            ->paginate(10)
            ->withQueryString();

        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load('loanItems.inventory');

        return view('loans.show', compact('loan'));
    }

    public function approve(Loan $loan)
    {
        try {
            DB::transaction(function () use ($loan) {
                // kunci pengajuan agar tidak diproses dua kali
                $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

                if ($loan->status !== 'pending') {
                    throw new \DomainException('Pengajuan ini sudah diproses sebelumnya.');
                }

                $items = $loan->loanItems()->get();

                $inventories = Inventory::whereIn('id', $items->pluck('inventory_id'))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // cek ulang semua stok SEBELUM ada yang dikurangi
                foreach ($items as $item) {
                    $inventory = $inventories->get($item->inventory_id);

                    if (! $inventory || ! $inventory->is_active || $inventory->condition !== 'baik') {
                        $name = $inventory->name ?? 'Salah satu alat';
                        throw new \DomainException("{$name} sudah tidak tersedia untuk dipinjam.");
                    }

                    if ($item->quantity > $inventory->available_quantity) {
                        throw new \DomainException(
                            "Stok {$inventory->name} tidak mencukupi. Diajukan {$item->quantity}, tersedia {$inventory->available_quantity}."
                        );
                    }
                }

                foreach ($items as $item) {
                    $inventories[$item->inventory_id]->decrement('available_quantity', $item->quantity);
                }

                $loan->update(['status' => 'approved']);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Pengajuan disetujui dan stok alat diperbarui.');
    }

    public function reject(RejectLoanRequest $request, Loan $loan)
    {
        try {
            DB::transaction(function () use ($request, $loan) {
                $loan = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

                if ($loan->status !== 'pending') {
                    throw new \DomainException('Pengajuan ini sudah diproses sebelumnya.');
                }

                $loan->update([
                    'status'           => 'rejected',
                    'rejection_reason' => $request->rejection_reason,
                ]);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.loans.show', $loan)
            ->with('success', 'Pengajuan ditolak.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanReturnRequest;
use App\Models\Inventory;
use App\Models\Loan;
use App\Models\LoanReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LoanReturnController extends Controller
{
    // daftar transaksi aktif (sudah disetujui, belum selesai)
    public function index(Request $request)
    {
        $loans = Loan::where('status', 'approved')
            ->withSum('loanItems as total_quantity', 'quantity')
            ->withSum('loanItems as total_returned', 'returned_quantity')
            ->when($request->filled('q'), function ($q) use ($request) {
                $keyword = $request->q;
                $q->where(fn ($w) => $w
                    ->where('transaction_code', 'like', "%{$keyword}%")
                    ->orWhere('borrower_name', 'like', "%{$keyword}%")
                    ->orWhere('nim', 'like', "%{$keyword}%"));
            })
            ->orderBy('planned_return_date') // yang paling mendesak di atas
            ->paginate(10)
            ->withQueryString();

        return view('returns.index', compact('loans'));
    }

    // detail alat + form pengembalian
    public function create(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return redirect()->route('admin.loans.show', $loan)
                ->with('error', 'Hanya transaksi berstatus Disetujui yang bisa dicatat pengembaliannya.');
        }

        $loan->load(['loanItems.inventory', 'loanReturns.loanItem.inventory', 'loanReturns.receiver']);

        return view('returns.create', compact('loan'));
    }

    public function store(StoreLoanReturnRequest $request, Loan $loan)
    {
        $data = $request->validated();
        $returnedAt = Carbon::parse($data['returned_at']);

        $rows = collect($data['items'])
            ->filter(fn ($row) => (int) $row['quantity'] > 0);

        try {
            $completed = DB::transaction(function () use ($loan, $rows, $returnedAt) {
                $locked = Loan::whereKey($loan->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== 'approved') {
                    throw new \DomainException('Transaksi ini tidak dalam status Disetujui.');
                }

                $items = $locked->loanItems()->lockForUpdate()->get()->keyBy('id');

                $inventories = Inventory::whereIn('id', $items->pluck('inventory_id'))
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // validasi semua baris dulu, baru ubah data
                foreach ($rows as $itemId => $row) {
                    $item = $items->get($itemId);

                    if (! $item) {
                        throw new \DomainException('Ada alat yang bukan bagian dari transaksi ini.');
                    }

                    $name = $inventories[$item->inventory_id]->name;

                    if ((int) $row['quantity'] > $item->outstanding) {
                        throw new \DomainException(
                            "Jumlah pengembalian {$name} melebihi sisa yang dipinjam ({$item->outstanding} unit)."
                        );
                    }
                }

                foreach ($rows as $itemId => $row) {
                    $item = $items[$itemId];
                    $qty  = (int) $row['quantity'];

                    LoanReturn::create([
                        'loan_id'      => $locked->id,
                        'loan_item_id' => $item->id,
                        'quantity'     => $qty,
                        'condition'    => $row['condition'],
                        'damage_note'  => $row['condition'] === 'baik' ? null : $row['damage_note'],
                        'returned_at'  => $returnedAt,
                        'received_by'  => auth()->id(),
                    ]);

                    $item->increment('returned_quantity', $qty);

                    // hanya alat yang kondisinya baik masuk stok tersedia dan yang rusak masuk stok rusak
                    if ($row['condition'] === 'baik') {
                        $inventories[$item->inventory_id]->increment('available_quantity', $qty);
                    } else {
                        $inventories[$item->inventory_id]->increment('damaged_quantity', $qty);

                        \App\Models\InventoryLog::create([
                            'inventory_id' => $item->inventory_id,
                            'type'         => 'damaged',
                            'quantity'     => $qty,
                            'note'         => '[' . \App\Models\Inventory::CONDITIONS[$row['condition']] . '] ' . $row['damage_note'],
                            'loan_id'      => $locked->id,
                            'user_id'      => auth()->id(),
                        ]);
                    }
                }

                // selesai jika tidak ada lagi alat yang belum kembali
                $stillOut = $locked->loanItems()
                    ->whereColumn('returned_quantity', '<', 'quantity')
                    ->exists();

                if (! $stillOut) {
                    $locked->update(['status' => 'completed']);
                }

                return ! $stillOut;
            });
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($completed) {
            return redirect()->route('admin.loans.show', $loan)
                ->with('success', 'Seluruh alat sudah dikembalikan. Transaksi selesai.');
        }

        return redirect()->route('admin.returns.create', $loan)
            ->with('success', 'Pengembalian sebagian berhasil dicatat. Transaksi masih aktif.');
    }
}

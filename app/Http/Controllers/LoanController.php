<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreLoanRequest;
use App\Models\Inventory;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    private const SESSION_KEY = 'loan_cart';

    // halaman form checkout
    public function create()
    {
        $cart = session(self::SESSION_KEY, []);

        if (empty($cart)) {
            return redirect()->route('catalog.index')
                ->with('error', 'Keranjang masih kosong. Pilih alat terlebih dahulu.');
        }

        $items = Inventory::whereIn('id', array_keys($cart))->get()
            ->map(fn ($inventory) => [
                'inventory' => $inventory,
                'quantity'  => $cart[$inventory->id],
            ]);

        return view('checkout.create', compact('items'));
    }

    // simpan pengajuan
    public function store(StoreLoanRequest $request)
    {
        $cart = session(self::SESSION_KEY, []);

        if (empty($cart)) {
            return redirect()->route('catalog.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            $loan = DB::transaction(function () use ($request, $cart) {
                // kunci baris inventaris agar pengecekan stok konsisten
                $inventories = Inventory::whereIn('id', array_keys($cart))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($cart as $inventoryId => $quantity) {
                    $inventory = $inventories->get($inventoryId);

                    if (! $inventory || ! $inventory->is_active || $inventory->condition !== 'baik') {
                        $name = $inventory->name ?? 'Salah satu alat';
                        throw new \DomainException("{$name} sudah tidak tersedia untuk dipinjam.");
                    }

                    if ($quantity > $inventory->available_quantity) {
                        throw new \DomainException(
                            "Stok {$inventory->name} tidak mencukupi. Tersedia {$inventory->available_quantity} unit."
                        );
                    }
                }

                $loan = Loan::create($request->validated() + [
                    'transaction_code' => $this->generateCode(),
                    'status'           => 'pending',
                ]);

                foreach ($cart as $inventoryId => $quantity) {
                    $loan->items()->create([
                        'inventory_id' => $inventoryId,
                        'quantity'     => $quantity,
                    ]);
                }

                return $loan;
            });
        } catch (\DomainException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        session()->forget(self::SESSION_KEY);

        return redirect()->route('loan.receipt', $loan->transaction_code)
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    // bukti pengajuan
    public function receipt(Loan $loan)
    {
        $loan->load('items.inventory');

        return view('checkout.receipt', compact('loan'));
    }

    private function generateCode(): string
    {
        do {
            $code = 'PJM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Loan::where('transaction_code', $code)->exists());

        return $code;
    }
}
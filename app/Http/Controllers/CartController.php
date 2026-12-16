<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private const SESSION_KEY = 'loan_cart'; // format: [inventory_id => quantity]

    public function index()
    {
        $cart = session(self::SESSION_KEY, []);

        $inventories = Inventory::with(['category', 'location'])
            ->whereIn('id', array_keys($cart))
            ->get();

        $items = $inventories->map(fn ($inventory) => [
            'inventory' => $inventory,
            'quantity'  => $cart[$inventory->id],
        ]);

        return view('cart.index', compact('items'));
    }

    public function add(Request $request, Inventory $inventory)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.required' => 'Jumlah alat wajib diisi.',
            'quantity.integer'  => 'Jumlah alat harus berupa angka.',
            'quantity.min'      => 'Jumlah alat minimal 1.',
        ]);

        if (! $this->isBorrowable($inventory)) {
            return back()->with('error', 'Alat ini tidak tersedia untuk dipinjam.');
        }

        $cart = session(self::SESSION_KEY, []);
        $newQuantity = ($cart[$inventory->id] ?? 0) + $data['quantity'];

        if ($newQuantity > $inventory->available_quantity) {
            return back()->with('error',
                "Stok tidak mencukupi. Tersedia {$inventory->available_quantity} unit.");
        }

        $cart[$inventory->id] = $newQuantity;
        session([self::SESSION_KEY => $cart]);

        return back()->with('success', "{$inventory->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Inventory $inventory)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.required' => 'Jumlah alat wajib diisi.',
            'quantity.integer'  => 'Jumlah alat harus berupa angka.',
            'quantity.min'      => 'Jumlah alat minimal 1.',
        ]);

        $cart = session(self::SESSION_KEY, []);

        if (! isset($cart[$inventory->id])) {
            return back()->with('error', 'Alat tidak ada di keranjang.');
        }

        if ($data['quantity'] > $inventory->available_quantity) {
            return back()->with('error',
                "Stok tidak mencukupi. Tersedia {$inventory->available_quantity} unit.");
        }

        $cart[$inventory->id] = $data['quantity'];
        session([self::SESSION_KEY => $cart]);

        return back()->with('success', 'Jumlah alat diperbarui.');
    }

    public function remove(Inventory $inventory)
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$inventory->id]);
        session([self::SESSION_KEY => $cart]);

        return back()->with('success', 'Alat dihapus dari keranjang.');
    }

    private function isBorrowable(Inventory $inventory): bool
    {
        return $inventory->is_active
            && $inventory->condition === 'baik'
            && $inventory->available_quantity > 0;
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Inventory;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $inventories = Inventory::with(['category', 'location'])
            ->where('is_active', true) // alat nonaktif tetap disembunyikan
            ->when($request->filled('q'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->q . '%'))
            ->when($request->filled('category'), fn ($q) =>
                $q->where('category_id', $request->category))
            // alat yang bisa dipinjam di atas, yang tidak tersedia di bawah
            ->orderByRaw("CASE WHEN `condition` = 'baik' AND available_quantity > 0 THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $cart = session('loan_cart', []); // [inventory_id => jumlah]

        return view('catalog.index', compact('inventories', 'categories', 'cart'));
    }

    public function show(Inventory $inventory)
    {
        abort_unless($inventory->is_active, 404);

        $inventory->load(['category', 'location']);

        return view('catalog.show', compact('inventory'));
    }
}
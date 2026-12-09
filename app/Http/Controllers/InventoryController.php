<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $inventories = Inventory::with(['category', 'location'])
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('code', 'like', "%{$s}%")
                      ->orWhere('name', 'like', "%{$s}%")
                      ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$s}%"));
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        return view('inventories.create', [
            'categories' => Category::orderBy('name')->get(),
            'locations'  => Location::orderBy('name')->get(),
        ]);
    }

    public function store(StoreInventoryRequest $request)
    {
        $data = $request->validated();

        // Stok siap dipinjam hanya jika kondisi baik (BR-06)
        $data['available_quantity'] = $data['condition'] === 'baik' ? $data['quantity'] : 0;

        Inventory::create($data);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil ditambahkan.');
    }

    public function edit(Inventory $inventory)
    {
        return view('inventories.edit', [
            'inventory'  => $inventory,
            'categories' => Category::orderBy('name')->get(),
            'locations'  => Location::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateInventoryRequest $request, Inventory $inventory)
    {
        $data = $request->validated();
        $data['available_quantity'] = $data['condition'] === 'baik' ? $data['quantity'] : 0;

        $inventory->update($data);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil diperbarui.');
    }

    public function destroy(Inventory $inventory)
    {
        // Pengecekan transaksi aktif ditambahkan di tahap UAS (BR-09)
        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    
    public function index(Request $request)
    {
        $inventories = Inventory::with(['category', 'location'])
            // Pencarian berdasarkan kode, nama, atau kategori
            ->when($request->search, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('code', 'like', "%{$s}%")
                        ->orWhere('name', 'like', "%{$s}%")
                        ->orWhereHas('category', fn ($c) =>
                            $c->where('name', 'like', "%{$s}%")
                        );
                });
            })
            // Filter berdasarkan kategori
            ->when($request->category_id, function ($q, $categoryId) {
                $q->where('category_id', $categoryId);
            })
            // Filter berdasarkan lokasi
            ->when($request->location_id, function ($q, $locationId) {
                $q->where('location_id', $locationId);
            })
            // Filter berdasarkan kondisi
            ->when($request->condition, function ($q, $condition) {
                $q->where('condition', $condition);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('inventories.index', compact(
            'inventories',
            'categories',
            'locations'
        ));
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
        $data['available_quantity'] = $data['condition'] === 'baik'
            ? $data['quantity']
            : 0;

        // Simpan foto jika pengguna mengunggahnya
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('inventories', 'public');
        }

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

        $data['available_quantity'] = $data['condition'] === 'baik'
            ? $data['quantity']
            : 0;

        // Ganti foto hanya jika pengguna mengunggah foto baru
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika tersedia
            if ($inventory->photo) {
                Storage::disk('public')->delete($inventory->photo);
            }

            // Simpan foto baru
            $data['photo'] = $request->file('photo')
                ->store('inventories', 'public');
        } else {
            // Pertahankan foto lama jika tidak ada foto baru
            unset($data['photo']);
        }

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
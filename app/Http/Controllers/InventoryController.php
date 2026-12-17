<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\InventoryLog;
use App\Models\LoanItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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

        // total tidak boleh lebih kecil dari unit yang sedang dipinjam + rusak
        $borrowed = $inventory->borrowed_quantity;
        $damaged  = $inventory->damaged_quantity;
        $minTotal = $borrowed + $damaged;

        if ($data['quantity'] < $minTotal) {
            return back()->withInput()->withErrors([
                'quantity' => "Jumlah total tidak boleh kurang dari {$minTotal} unit "
                            . "(sedang dipinjam {$borrowed}, rusak {$damaged}).",
            ]);
        }

        // stok tersedia dihitung ulang, bukan di-reset ke total
        $data['available_quantity'] = $data['condition'] === 'baik'
            ? $data['quantity'] - $minTotal
            : 0;

        if ($request->hasFile('photo')) {
            if ($inventory->photo) {
                Storage::disk('public')->delete($inventory->photo);
            }
            $data['photo'] = $request->file('photo')->store('inventories', 'public');
        } else {
            unset($data['photo']);
        }

        $inventory->update($data);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil diperbarui.');
    }
    
    public function destroy(Inventory $inventory)
    {
        // alat yang pernah masuk transaksi tidak boleh dihapus (riwayat laporan akan rusak)
        if (LoanItem::where('inventory_id', $inventory->id)->exists()) {
            return back()->with('error',
                'Inventaris tidak dapat dihapus karena sudah pernah dipakai dalam transaksi peminjaman. '
                . 'Nonaktifkan saja (is_active) agar tidak muncul di katalog.');
        }

        if ($inventory->photo) {
            Storage::disk('public')->delete($inventory->photo);
        }

        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil dihapus.');
    }

    public function show(Inventory $inventory)
    {
        $inventory->load(['category', 'location']);
        $borrowed = $inventory->borrowed_quantity;
        $logs = $inventory->logs()->with(['user', 'loan'])->latest()->paginate(10);

        return view('inventories.show', compact('inventory', 'borrowed', 'logs'));
    }

    public function repair(Request $request, Inventory $inventory)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'result'   => ['required', Rule::in(['fixed', 'written_off'])],
            'note'     => ['nullable', 'string', 'max:500'],
        ], [
            'quantity.required' => 'Jumlah unit wajib diisi.',
            'quantity.min'      => 'Jumlah unit minimal 1.',
            'result.required'   => 'Hasil perbaikan wajib dipilih.',
        ]);

        try {
            DB::transaction(function () use ($inventory, $data) {
                $inv = Inventory::whereKey($inventory->id)->lockForUpdate()->firstOrFail();

                if ($data['quantity'] > $inv->damaged_quantity) {
                    throw new \DomainException("Jumlah melebihi unit rusak ({$inv->damaged_quantity} unit).");
                }

                $inv->decrement('damaged_quantity', $data['quantity']);

                if ($data['result'] === 'fixed') {
                    $inv->increment('available_quantity', $data['quantity']);
                } else {
                    $inv->decrement('quantity', $data['quantity']);
                }

                InventoryLog::create([
                    'inventory_id' => $inv->id,
                    'type'         => $data['result'],
                    'quantity'     => $data['quantity'],
                    'note'         => $data['note'] ?? null,
                    'user_id'      => auth()->id(),
                ]);
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Data perbaikan alat diperbarui.');
    }
}
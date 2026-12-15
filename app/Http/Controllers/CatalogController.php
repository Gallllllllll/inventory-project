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
            ->borrowable()
            ->when($request->filled('q'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->q . '%'))
            ->when($request->filled('category'), fn ($q) =>
                $q->where('category_id', $request->category))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('catalog.index', compact('inventories', 'categories'));
    }

    public function show(Inventory $inventory)
    {
        abort_unless($inventory->is_active, 404);

        $inventory->load(['category', 'location']);

        return view('catalog.show', compact('inventory'));
    }
}
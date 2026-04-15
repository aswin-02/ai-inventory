<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InventoryItemController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryItem::query();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $items = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'       => InventoryItem::count(),
            'in_stock'    => InventoryItem::where('status', 'in_stock')->count(),
            'low_stock'   => InventoryItem::where('status', 'low_stock')->count(),
            'out_of_stock'=> InventoryItem::where('status', 'out_of_stock')->count(),
            'total_value' => InventoryItem::selectRaw('SUM(price * quantity) as value')->first()->value ?? 0,
        ];

        return view('inventory.index', compact('items', 'stats'));
    }

    public function create()
    {
        $categories = InventoryItem::categories();
        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|max:100|unique:inventory_items,sku',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:in_stock,low_stock,out_of_stock',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('inventory', 'public');
        }

        InventoryItem::create($validated);

        return redirect()->route('inventory.index')
                         ->with('success', 'Item "' . $validated['name'] . '" added successfully!');
    }

    public function show(InventoryItem $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    public function edit(InventoryItem $inventory)
    {
        $categories = InventoryItem::categories();
        return view('inventory.edit', compact('inventory', 'categories'));
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'sku'         => 'required|string|max:100|unique:inventory_items,sku,' . $inventory->id,
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string|max:1000',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
            'quantity'    => 'required|integer|min:0',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|in:in_stock,low_stock,out_of_stock',
        ]);

        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($inventory->image) {
                Storage::disk('public')->delete($inventory->image);
            }
            $validated['image'] = $request->file('image')->store('inventory', 'public');
        }

        // Allow removing the image via "remove_image" checkbox
        if ($request->boolean('remove_image')) {
            if ($inventory->image) {
                Storage::disk('public')->delete($inventory->image);
            }
            $validated['image'] = null;
        }

        $inventory->update($validated);

        return redirect()->route('inventory.index')
                         ->with('success', 'Item "' . $inventory->name . '" updated successfully!');
    }

    public function destroy(InventoryItem $inventory)
    {
        $name = $inventory->name;

        // Delete image from storage
        if ($inventory->image) {
            Storage::disk('public')->delete($inventory->image);
        }

        $inventory->delete();

        return redirect()->route('inventory.index')
                         ->with('success', 'Item "' . $name . '" deleted successfully!');
    }
}

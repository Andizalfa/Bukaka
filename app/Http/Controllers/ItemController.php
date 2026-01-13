<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\ActivityLog;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with('category');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('code', 'like', '%' . $searchTerm . '%')
                  ->orWhere('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('unit', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('category', function($q) use ($searchTerm) {
                      $q->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        $items = $query->latest()->paginate(10)->appends(['search' => $request->search]);

        $categories = Category::all();

        return view('items', compact('items', 'categories'));
    }

    public function search(Request $request)
    {
        $query = Item::with('category');

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('code', 'like', '%' . $searchTerm . '%')
                  ->orWhere('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('unit', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('category', function($q) use ($searchTerm) {
                      $q->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        $items = $query->latest()->paginate(10);

        return response()->json([
            'items' => $items->items(),
            'pagination' => [
                'current_page' => $items->currentPage(),
                'last_page' => $items->lastPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:255', 'unique:items,code'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $item = Item::create([
            'code' => $request->code,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit' => $request->unit,
            'stok' => $request->stok,
            'description' => $request->description,
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'create_item',
            'description' => "Created new item: {$item->name} (Code: {$item->code})",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Create stock movement if initial stock > 0
        if ($request->stok > 0) {
            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $request->stok,
                'description' => "Initial stock for new item: {$item->name}",
            ]);
        }

        return redirect()->route('superadmin.items')->with('success', 'Item created successfully!');
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:255', Rule::unique('items', 'code')->ignore($item->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:50'],
            'stok' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $oldData = $item->toArray();

        $item->update([
            'code' => $request->code,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'unit' => $request->unit,
            'stok' => $request->stok,
            'description' => $request->description,
        ]);

        // Create stock movement if stock changed
        if ($oldData['stok'] != $request->stok) {
            $difference = $request->stok - $oldData['stok'];
            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => Auth::id(),
                'type' => $difference > 0 ? 'in' : 'out',
                'quantity' => abs($difference),
                'description' => "Stock adjustment from {$oldData['stok']} to {$request->stok}",
            ]);
        }

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update_item',
            'description' => "Updated item: {$item->name} (Code: {$item->code})",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('superadmin.items')->with('success', 'Item updated successfully!');
    }

    public function destroy(Request $request, Item $item)
    {
        $itemName = $item->name;
        $itemCode = $item->code;

        $item->delete();

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete_item',
            'description' => "Deleted item: {$itemName} (Code: {$itemCode})",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('superadmin.items')->with('success', 'Item deleted successfully!');
    }
}

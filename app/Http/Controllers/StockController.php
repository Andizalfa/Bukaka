<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->latest()->paginate(10);
        return view('stock', compact('items'));
    }

    public function addStock(Request $request, Item $item)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $request, $item) {
            $item->increment('stok', $validated['quantity']);

            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $validated['quantity'],
                'description' => $validated['description'] ?? 'Stock added',
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'stock_in',
                'description' => 'Added ' . $validated['quantity'] . ' units to ' . $item->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('superadmin.stock')->with('success', 'Successfully added stock!');
    }

    public function removeStock(Request $request, Item $item)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $item->stok,
            'description' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $request, $item) {
            $item->decrement('stok', $validated['quantity']);

            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => Auth::id(),
                'type' => 'out',
                'quantity' => $validated['quantity'],
                'description' => $validated['description'] ?? 'Stock removed',
            ]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'stock_out',
                'description' => 'Removed ' . $validated['quantity'] . ' units from ' . $item->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        });

        return redirect()->route('superadmin.stock')->with('success', 'Successfully removed stock!');
    }
}

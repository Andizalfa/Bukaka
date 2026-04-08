<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['item.category', 'user']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('item', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('code', 'like', '%' . $search . '%');
            })
            ->orWhereHas('user', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            })
            ->orWhere('description', 'like', '%' . $search . '%')
            ->orWhere('type', 'like', '%' . $search . '%');
        }

        $histories = $query->latest()->paginate(15);

        // Calculate total stock in and out from all records
        $totalStockIn = StockMovement::where('type', 'in')->sum('quantity');
        $totalStockOut = StockMovement::where('type', 'out')->sum('quantity');
        $totalStockInCount = StockMovement::where('type', 'in')->count();
        $totalStockOutCount = StockMovement::where('type', 'out')->count();

        return view('history', compact('histories', 'totalStockIn', 'totalStockOut', 'totalStockInCount', 'totalStockOutCount'));
    }

    public function search(Request $request)
    {
        $query = StockMovement::with(['item.category', 'user.role']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('item', function($subQ) use ($search) {
                    $subQ->where('name', 'like', '%' . $search . '%')
                         ->orWhere('code', 'like', '%' . $search . '%');
                })
                ->orWhereHas('item.category', function($subQ) use ($search) {
                    $subQ->where('name', 'like', '%' . $search . '%');
                })
                ->orWhereHas('user', function($subQ) use ($search) {
                    $subQ->where('name', 'like', '%' . $search . '%');
                })
                ->orWhere('description', 'like', '%' . $search . '%')
                ->orWhere('type', 'like', '%' . $search . '%');
            });
        }

        $histories = $query->latest()->limit(100)->get();

        return response()->json([
            'histories' => $histories
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $lowStockItems = Item::where('stok', '<=', 10)->count();
        $outOfStockItems = Item::where('stok', 0)->count();

        $recentActivities = StockMovement::with(['item', 'user'])
            ->where('created_at', '>=', now()->subWeek())
            ->latest()
            ->take(5)
            ->get();

        $lowStockAlerts = Item::with('category')
            ->where('stok', '<=', 10)
            ->where('stok', '>', 0)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalCategories',
            'lowStockItems',
            'outOfStockItems',
            'recentActivities',
            'lowStockAlerts'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        $histories = StockMovement::with(['item.category', 'user'])
            ->latest()
            ->paginate(15);

        return view('history', compact('histories'));
    }
}

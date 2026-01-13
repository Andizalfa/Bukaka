<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class PublicCategoryController extends Controller
{
    public function steelTower()
    {
        $category = Category::where('name', 'Steel Tower')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.steel_tower', compact('category', 'items'));
    }

    public function boardingBridge()
    {
        $category = Category::where('name', 'Passenger Boarding Bridge')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.passenger_boarding_bridge', compact('category', 'items'));
    }

    public function steelBridge()
    {
        $category = Category::where('name', 'Steel Bridge')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.steel_bridge', compact('category', 'items'));
    }

    public function oilGas()
    {
        $category = Category::where('name', 'Oil & Gas Equipment')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.oil_gas_equipment', compact('category', 'items'));
    }

    public function roadEquipment()
    {
        $category = Category::where('name', 'Road Construction Equipment')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.road_construction_equipment', compact('category', 'items'));
    }

    public function offshore()
    {
        $category = Category::where('name', 'Offshore Maintenance and Services')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.offshore_maintenance_services', compact('category', 'items'));
    }

    public function specialVehicle()
    {
        $category = Category::where('name', 'Special Purpose Vehicle')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.special_purpose_vehicle', compact('category', 'items'));
    }

    public function galvanizing()
    {
        $category = Category::where('name', 'Galvanizing')->first();
        $items = Item::where('category_id', $category->id)->get();

        return view('public.galvanizing', compact('category', 'items'));
    }
}

@extends('layouts.superadmin')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your inventory system')

@section('content')
<div class="p-8">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Items -->
        <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl" style="background-color: #0066B3;">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
            <p class="text-4xl font-bold mb-1" style="color: #0066B3;">{{ $totalItems }}</p>
            <p class="text-sm font-medium" style="color: #6B7280;">Total Items</p>
        </div>

        <!-- Low Stock Items -->
        <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl" style="background-color: #FF6B00;">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-4xl font-bold mb-1" style="color: #0066B3;">{{ $lowStockItems }}</p>
            <p class="text-sm font-medium" style="color: #6B7280;">Low Stock Items</p>
        </div>

        <!-- Total Categories -->
        <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl" style="background-color: #10B981;">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-4xl font-bold mb-1" style="color: #0066B3;">{{ $totalCategories }}</p>
            <p class="text-sm font-medium" style="color: #6B7280;">Total Categories</p>
        </div>

        <!-- Out of Stock -->
        <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl" style="background-color: #EF4444;">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                </div>
            </div>
            <p class="text-4xl font-bold mb-1" style="color: #0066B3;">{{ $outOfStockItems }}</p>
            <p class="text-sm font-medium" style="color: #6B7280;">Out of Stock</p>
        </div>
    </div>

    <!-- Recent Activity & Low Stock Alert -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activity -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-bold" style="color: #0066B3;">Recent Activity</h3>
                <a href="{{ route('superadmin.history') }}" class="text-sm font-medium hover:underline" style="color: #0066B3;">View All</a>
            </div>
            <div class="space-y-4">
                @forelse($recentActivities as $activity)
                <div class="flex items-start space-x-3 pb-4 border-b border-gray-100 last:border-0">
                    <div class="w-2 h-2 rounded-full mt-2 {{ $activity->type === 'in' ? 'bg-green-500' : 'bg-red-500' }}"></div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900">{{ $activity->item->name }}</p>
                        <p class="text-sm" style="color: #6B7280;">
                            {{ $activity->type === 'in' ? 'Added' : 'Removed' }}
                            <span class="font-semibold">{{ $activity->quantity }}</span> units
                            @if($activity->description)
                                - {{ Str::limit($activity->description, 30) }}
                            @endif
                        </p>
                        <p class="text-xs" style="color: #9CA3AF;">By {{ $activity->user->name }}</p>
                    </div>
                    <span class="text-sm whitespace-nowrap" style="color: #9CA3AF;">{{ $activity->created_at->diffForHumans() }}</span>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 mx-auto mb-3" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm" style="color: #6B7280;">No recent activities</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <div class="flex items-center space-x-2 mb-6">
                <svg class="w-6 h-6" style="color: #FF6B00;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <h3 class="text-xl font-bold" style="color: #0066B3;">Low Stock Alert</h3>
            </div>
            <div class="space-y-4">
                @forelse($lowStockAlerts as $alert)
                <div class="pb-4 border-b border-gray-100 last:border-0">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $alert->name }}</p>
                            <p class="text-xs text-gray-500">{{ $alert->category->name }}</p>
                        </div>
                        <span class="text-lg font-bold {{ $alert->stok == 0 ? 'text-red-600' : 'text-yellow-600' }}">{{ $alert->stok }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="flex-1 bg-gray-200 rounded-full h-2">
                            @php
                                $percentage = min(($alert->stok / 10) * 100, 100);
                            @endphp
                            <div class="h-2 rounded-full {{ $alert->stok == 0 ? 'bg-red-500' : 'bg-yellow-500' }}" style="width: {{ $percentage }}%;"></div>
                        </div>
                        <span class="text-xs whitespace-nowrap" style="color: #6B7280;">Target: 10+</span>
                    </div>
                    <a href="{{ route('superadmin.stock') }}" class="inline-block mt-2 text-xs font-medium hover:underline" style="color: #0066B3;">
                        Restock Now →
                    </a>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 mx-auto mb-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm font-medium text-green-700">All stock levels are good!</p>
                    <p class="text-xs text-gray-500 mt-1">No items need restocking</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Category Distribution (if you have items) -->
    @if($totalItems > 0)
    <div class="bg-white rounded-2xl shadow-sm p-6 mt-6">
        <h3 class="text-xl font-bold mb-6" style="color: #0066B3;">Quick Stats by Category</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach(\App\Models\Category::withCount('items')->get() as $category)
            <div class="p-4 rounded-xl border-2 border-gray-100 hover:border-blue-200 transition">
                <p class="text-2xl font-bold mb-1" style="color: #0066B3;">{{ $category->items_count }}</p>
                <p class="text-sm font-medium text-gray-700">{{ $category->name }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

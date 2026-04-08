@extends('layouts.public')

@section('title', 'Special Purpose Vehicle')

@section('content')
<div class="p-4 sm:p-6 md:p-8">
    <!-- Header Section -->
    <div class="bg-white rounded-2xl shadow-sm p-3 sm:p-4 md:p-6 mb-4 sm:mb-6 border-l-4" style="border-color: #0066B3;">
        <div class="flex items-center space-x-2 sm:space-x-4 mb-3 sm:mb-4">
            <div class="p-2 sm:p-3 rounded-xl flex-shrink-0" style="background-color: #E6F3FF;">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <h2 class="text-lg sm:text-2xl md:text-3xl font-bold truncate" style="color: #0066B3;">{{ $category->name }}</h2>
                <p class="text-xs sm:text-sm md:text-base text-gray-600 mt-1 line-clamp-2">{{ $category->description }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 sm:gap-6 mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-200">
            <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="text-xs sm:text-sm md:text-base text-gray-700 font-medium whitespace-nowrap">Total Items: <span style="color: #0066B3;">{{ $items->count() }}</span></span>
            </div>
            <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-xs sm:text-sm md:text-base text-gray-700 font-medium whitespace-nowrap">Total Stock: <span style="color: #0066B3;">{{ $items->sum('stok') }}</span></span>
            </div>
        </div>
    </div>

    <!-- Items Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
        @forelse($items as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
            <div class="p-3 sm:p-4 md:p-6">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start mb-3 sm:mb-4 gap-2">
                    <div class="flex-1 min-w-0">
                        <h3 class="text-sm sm:text-base md:text-lg font-bold text-gray-900 mb-1 line-clamp-2">{{ $item->name }}</h3>
                        <p class="text-xs font-mono text-gray-500 truncate">{{ $item->code }}</p>
                    </div>
                    @if($item->stok == 0)
                        <span class="px-2 sm:px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0 whitespace-nowrap self-start" style="background-color: #FEE2E2; color: #991B1B;">Out of Stock</span>
                    @elseif($item->stok <= 10)
                        <span class="px-2 sm:px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0 whitespace-nowrap self-start" style="background-color: #FEF3C7; color: #92400E;">Low Stock</span>
                    @else
                        <span class="px-2 sm:px-3 py-1 rounded-full text-xs font-semibold flex-shrink-0 whitespace-nowrap self-start" style="background-color: #D1FAE5; color: #065F46;">Available</span>
                    @endif
                </div>

                @if($item->description)
                <p class="text-xs sm:text-sm text-gray-600 mb-3 sm:mb-4 line-clamp-2">{{ $item->description }}</p>
                @endif

                <div class="flex items-center justify-between pt-3 sm:pt-4 border-t border-gray-100">
                    <div>
                        <p class="text-xs text-gray-500 mb-1">Stock Available</p>
                        <p class="text-xl sm:text-2xl font-bold" style="color: #0066B3;">{{ $item->stok }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 mb-1">Unit</p>
                        <p class="text-sm sm:text-base md:text-lg font-semibold text-gray-700 truncate">{{ $item->unit }}</p>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12">
                <div class="flex flex-col items-center justify-center text-center">
                    <svg class="w-20 h-20 mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Items Available</h3>
                    <p class="text-gray-500">There are currently no items in this category.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection

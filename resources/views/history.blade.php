@extends('layouts.superadmin')

@section('title', 'Transaction History')
@section('subtitle', 'View all stock movement records')

@section('content')
<div class="p-8">
    <!-- Header Section -->
    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold mb-2" style="color: #0066B3;">Stock Movement History</h2>
                <p class="text-sm" style="color: #6B7280;">Total {{ $histories->total() }} transactions recorded</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-green-500"></span>
                    <span class="text-sm text-gray-600">Stock In</span>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                    <span class="text-sm text-gray-600">Stock Out</span>
                </div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead style="background-color: #F9FAFB;">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date & Time</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Item</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($histories as $history)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div>
                                <div class="font-medium text-gray-900">{{ $history->created_at->format('d M Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $history->created_at->format('H:i:s') }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <span class="font-medium text-gray-900">{{ $history->item->name }}</span>
                                <p class="text-xs text-gray-500 font-mono">{{ $history->item->code }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-gray-600">{{ $history->item->category->name }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($history->type === 'in')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #D1FAE5; color: #065F46;">
                                    <span class="inline-block mr-1">↑ Stock In</span>
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #FEE2E2; color: #991B1B;">
                                    <span class="inline-block mr-1">↓ Stock Out</span>
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($history->type === 'in')
                                <span class="font-bold text-lg text-green-600">
                                    +{{ $history->quantity }}
                                    <span class="text-sm text-gray-500 ml-1">pcs</span>
                                </span>
                            @else
                                <span class="font-bold text-lg text-red-600">
                                    -{{ $history->quantity }}
                                    <span class="text-sm text-gray-500 ml-1">pcs</span>
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full flex items-center justify-center text-white text-sm font-semibold" style="background-color: #0066B3;">
                                    {{ strtoupper(substr($history->user->name, 0, 1)) }}
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $history->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $history->user->role->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($history->description)
                                <span class="text-sm text-gray-600">{{ Str::limit($history->description, 40) }}</span>
                            @else
                                <span class="text-sm text-gray-400 italic">No notes</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-lg font-medium mb-2" style="color: #6B7280;">No Transaction History</p>
                                <p class="text-sm" style="color: #9CA3AF;">Stock movements will appear here</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($histories->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $histories->links() }}
        </div>
        @endif
    </div>

    <!-- Summary Stats -->
    @if($histories->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-green-800 mb-1">Total Stock In</p>
                    <p class="text-3xl font-bold text-green-900">{{ $histories->where('type', 'in')->sum('quantity') }}</p>
                    <p class="text-sm text-green-700 mt-1">{{ $histories->where('type', 'in')->count() }} transactions</p>
                </div>
                <div class="p-4 bg-green-200 rounded-full">
                    <svg class="w-8 h-8 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-red-800 mb-1">Total Stock Out</p>
                    <p class="text-3xl font-bold text-red-900">{{ $histories->where('type', 'out')->sum('quantity') }}</p>
                    <p class="text-sm text-red-700 mt-1">{{ $histories->where('type', 'out')->count() }} transactions</p>
                </div>
                <div class="p-4 bg-red-200 rounded-full">
                    <svg class="w-8 h-8 text-red-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

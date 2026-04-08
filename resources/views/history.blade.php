@extends('layouts.superadmin')

@section('title', 'Transaction History')
@section('subtitle', 'View all stock movement records')

@section('content')
<div class="p-4 sm:p-6 md:p-8">
    <!-- Header Section -->
    <div class="bg-white rounded-2xl shadow-sm p-3 sm:p-4 md:p-6 mb-4 sm:mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4">
            <div class="w-full sm:w-auto">
                <div class="relative w-full sm:w-auto">
                    <input type="text" id="searchInput" placeholder="Search..." value="{{ request('search') }}" class="w-full sm:w-64 md:w-72 lg:w-80 pl-8 sm:pl-10 pr-8 sm:pr-10 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 absolute left-2 sm:left-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <button type="button" id="clearSearch" class="absolute right-2 sm:right-3 top-1/2 transform -translate-y-1/2 hidden">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-green-500"></span>
                    <span class="text-[10px] sm:text-xs md:text-sm text-gray-600">In</span>
                </div>
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-red-500"></span>
                    <span class="text-[10px] sm:text-xs md:text-sm text-gray-600">Out</span>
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
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold text-gray-600 uppercase tracking-tight">Date</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold text-gray-600 uppercase tracking-tight">Item</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold text-gray-600 uppercase tracking-tight hidden lg:table-cell">Category</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold text-gray-600 uppercase tracking-tight">Type</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold text-gray-600 uppercase tracking-tight">Qty</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold text-gray-600 uppercase tracking-tight">User</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold text-gray-600 uppercase tracking-tight hidden xl:table-cell">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="historiesTableBody">
                    @forelse($histories as $history)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                            <div>
                                <div class="font-medium text-[10px] sm:text-xs md:text-sm text-gray-900 leading-tight">{{ $history->created_at->format('d M') }}</div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 leading-tight">{{ $history->created_at->format('H:i') }}</div>
                            </div>
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                            <div>
                                <span class="font-medium text-[10px] sm:text-xs md:text-sm text-gray-900 break-words leading-tight">{{ $history->item->name }}</span>
                                <p class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-mono leading-tight">{{ $history->item->code }}</p>
                            </div>
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 hidden lg:table-cell">
                            <span class="text-[9px] sm:text-[10px] md:text-xs text-gray-600 break-words leading-tight">{{ $history->item->category->name }}</span>
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                            @if($history->type === 'in')
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[8px] sm:text-[9px] md:text-[10px] font-semibold whitespace-nowrap" style="background-color: #D1FAE5; color: #065F46;">
                                    <span>↑</span><span class="hidden sm:inline ml-0.5">In</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[8px] sm:text-[9px] md:text-[10px] font-semibold whitespace-nowrap" style="background-color: #FEE2E2; color: #991B1B;">
                                    <span>↓</span><span class="hidden sm:inline ml-0.5">Out</span>
                                </span>
                            @endif
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                            @if($history->type === 'in')
                                <span class="font-bold text-xs sm:text-sm md:text-base text-green-600">
                                    +{{ $history->quantity }}
                                </span>
                            @else
                                <span class="font-bold text-xs sm:text-sm md:text-base text-red-600">
                                    -{{ $history->quantity }}
                                </span>
                            @endif
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-6 w-6 sm:h-7 sm:w-7 md:h-8 md:w-8 rounded-full flex items-center justify-center text-white text-[10px] sm:text-xs md:text-sm font-semibold" style="background-color: #0066B3;">
                                    {{ strtoupper(substr($history->user->name, 0, 1)) }}
                                </div>
                                <div class="ml-2">
                                    <div class="text-[10px] sm:text-xs md:text-sm font-medium text-gray-900 break-words leading-tight">{{ $history->user->name }}</div>
                                    <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 leading-tight hidden sm:block">{{ $history->user->role->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 hidden xl:table-cell">
                            @if($history->description)
                                <span class="text-[10px] sm:text-xs md:text-sm text-gray-600 break-words leading-tight">{{ Str::limit($history->description, 40) }}</span>
                            @else
                                <span class="text-[10px] sm:text-xs md:text-sm text-gray-400 italic">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 py-8 sm:py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-sm sm:text-base md:text-lg font-medium mb-1 sm:mb-2" style="color: #6B7280;">No Transaction History</p>
                                <p class="text-xs sm:text-sm" style="color: #9CA3AF;">Stock movements will appear here</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($histories->hasPages())
        <div class="px-3 sm:px-4 md:px-6 py-3 sm:py-4 border-t border-gray-200">
            {{ $histories->links() }}
        </div>
        @endif
    </div>

    <!-- Summary Stats -->
    @if($histories->count() > 0)
    <div class="grid grid-cols-2 gap-3 sm:gap-4 md:gap-6 mt-4 sm:mt-6">
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl shadow-sm p-4 sm:p-5 md:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-green-800 mb-1">Total Stock In</p>
                    <p class="text-2xl sm:text-3xl font-bold text-green-900">{{ $totalStockIn }}</p>
                    <p class="text-xs sm:text-sm text-green-700 mt-0.5 sm:mt-1">{{ $totalStockInCount }} transactions</p>
                </div>
                <div class="p-2.5 sm:p-3 md:p-4 bg-green-200 rounded-full">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-green-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-2xl shadow-sm p-4 sm:p-5 md:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm font-medium text-red-800 mb-1">Total Stock Out</p>
                    <p class="text-2xl sm:text-3xl font-bold text-red-900">{{ $totalStockOut }}</p>
                    <p class="text-xs sm:text-sm text-red-700 mt-0.5 sm:mt-1">{{ $totalStockOutCount }} transactions</p>
                </div>
                <div class="p-2.5 sm:p-3 md:p-4 bg-red-200 rounded-full">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 md:w-8 md:h-8 text-red-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
    // AJAX Search tanpa reload halaman
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearch');
    const tableBody = document.getElementById('historiesTableBody');

    if (searchInput.value) {
        clearSearchBtn.classList.remove('hidden');
    }

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value;

        // Show/hide clear button
        if (searchTerm.length > 0) {
            clearSearchBtn.classList.remove('hidden');
        } else {
            clearSearchBtn.classList.add('hidden');
        }

        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            performSearch(searchTerm);
        }, 300);
    });

    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        this.classList.add('hidden');
        performSearch('');
    });

    function performSearch(searchTerm) {
        fetch(`{{ route('superadmin.history.search') }}?search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                updateTable(data.histories);
            })
            .catch(error => console.error('Error:', error));
    }

    function updateTable(histories) {
        if (histories.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-3 py-8 sm:py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-sm sm:text-base md:text-lg font-medium mb-1 sm:mb-2" style="color: #6B7280;">No Transaction Found</p>
                            <p class="text-xs sm:text-sm" style="color: #9CA3AF;">No transactions match your search criteria</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        histories.forEach(history => {
            const date = new Date(history.created_at);
            const formattedDate = date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' });
            const formattedTime = date.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });

            const typeBadge = history.type === 'in'
                ? '<span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[8px] sm:text-[9px] md:text-[10px] font-semibold whitespace-nowrap" style="background-color: #D1FAE5; color: #065F46;"><span>↑</span><span class="hidden sm:inline ml-0.5">In</span></span>'
                : '<span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[8px] sm:text-[9px] md:text-[10px] font-semibold whitespace-nowrap" style="background-color: #FEE2E2; color: #991B1B;"><span>↓</span><span class="hidden sm:inline ml-0.5">Out</span></span>';

            const quantityClass = history.type === 'in' ? 'text-green-600' : 'text-red-600';
            const quantitySign = history.type === 'in' ? '+' : '-';

            const description = history.description
                ? `<span class="text-[10px] sm:text-xs md:text-sm text-gray-600 break-words leading-tight">${history.description.substring(0, 40)}${history.description.length > 40 ? '...' : ''}</span>`
                : '<span class="text-[10px] sm:text-xs md:text-sm text-gray-400 italic">-</span>';

            const userInitial = history.user.name.charAt(0).toUpperCase();

            html += `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                        <div>
                            <div class="font-medium text-[10px] sm:text-xs md:text-sm text-gray-900 leading-tight">${formattedDate}</div>
                            <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 leading-tight">${formattedTime}</div>
                        </div>
                    </td>
                    <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                        <div>
                            <span class="font-medium text-[10px] sm:text-xs md:text-sm text-gray-900 break-words leading-tight">${history.item.name}</span>
                            <p class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 font-mono leading-tight">${history.item.code}</p>
                        </div>
                    </td>
                    <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 hidden lg:table-cell">
                        <span class="text-[9px] sm:text-[10px] md:text-xs text-gray-600 break-words leading-tight">${history.item.category.name}</span>
                    </td>
                    <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                        ${typeBadge}
                    </td>
                    <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                        <span class="font-bold text-xs sm:text-sm md:text-base ${quantityClass}">
                            ${quantitySign}${history.quantity}
                        </span>
                    </td>
                    <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-6 w-6 sm:h-7 sm:w-7 md:h-8 md:w-8 rounded-full flex items-center justify-center text-white text-[10px] sm:text-xs md:text-sm font-semibold" style="background-color: #0066B3;">
                                ${userInitial}
                            </div>
                            <div class="ml-2">
                                <div class="text-[10px] sm:text-xs md:text-sm font-medium text-gray-900 break-words leading-tight">${history.user.name}</div>
                                <div class="text-[8px] sm:text-[9px] md:text-[10px] text-gray-500 leading-tight hidden sm:block">${history.user.role.name}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 hidden xl:table-cell">
                        ${description}
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;
    }
</script>
@endsection

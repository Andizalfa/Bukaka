@extends('layouts.superadmin')

@section('title', 'Stock Management')
@section('subtitle', 'Monitor and adjust stock levels')

@section('content')
<div class="p-8">
    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center" id="successAlert">
        <svg class="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span class="text-green-700 font-medium">{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
        <ul class="list-disc list-inside text-red-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Normal Stock Card -->
        <div class="bg-white rounded-2xl shadow-sm border-2 border-green-200 p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-green-600 font-semibold text-lg">Normal Stock</h3>
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="text-5xl font-bold text-green-700">{{ $items->where('stok', '>', 10)->count() }}</p>
            <p class="text-sm text-gray-600 mt-2">Items with good stock</p>
        </div>

        <!-- Low Stock Card -->
        <div class="bg-white rounded-2xl shadow-sm border-2 border-yellow-200 p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-yellow-600 font-semibold text-lg">Low Stock</h3>
                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <p class="text-5xl font-bold text-yellow-700">{{ $items->where('stok', '>', 0)->where('stok', '<=', 10)->count() }}</p>
            <p class="text-sm text-gray-600 mt-2">Need restock soon</p>
        </div>

        <!-- Out of Stock Card -->
        <div class="bg-white rounded-2xl shadow-sm border-2 border-red-200 p-6">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-red-600 font-semibold text-lg">Out of Stock</h3>
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <p class="text-5xl font-bold text-red-700">{{ $items->where('stok', 0)->count() }}</p>
            <p class="text-sm text-gray-600 mt-2">Urgent restocking</p>
        </div>
    </div>

    <!-- Stock Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead style="background-color: #F9FAFB;">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Item Code</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Item Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Current Stock</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Stock Level</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($items as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <span class="font-mono text-sm font-semibold text-gray-700">{{ $item->code }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-gray-900">{{ $item->name }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-gray-600">{{ $item->category->name }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-2xl" style="color: #0066B3;">{{ $item->stok }}</span>
                            <span class="text-sm text-gray-500 ml-1">units</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                @php
                                    $percentage = $item->stok > 0 ? min(($item->stok / 100) * 100, 100) : 0;
                                    $color = $item->stok == 0 ? 'bg-red-500' : ($item->stok <= 10 ? 'bg-yellow-500' : 'bg-green-500');
                                @endphp
                                <div class="{{ $color }} h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($item->stok == 0)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #FEE2E2; color: #991B1B;">Out of Stock</span>
                            @elseif($item->stok <= 10)
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #FEF3C7; color: #92400E;">Low Stock</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: #D1FAE5; color: #065F46;">Normal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center space-x-2">
                                <button onclick='openAddStockModal({{ $item->id }}, "{{ $item->name }}", {{ $item->stok }})' class="flex items-center space-x-1 px-4 py-2 text-white rounded-lg font-medium transition hover:shadow-lg text-sm" style="background-color: #0066B3;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    <span>Add</span>
                                </button>
                                <button onclick='openRemoveStockModal({{ $item->id }}, "{{ $item->name }}", {{ $item->stok }})' class="flex items-center space-x-1 px-4 py-2 bg-white border-2 text-gray-700 rounded-lg font-medium transition hover:bg-gray-50 text-sm" style="border-color: #D1D5DB;">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                    </svg>
                                    <span>Remove</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-16 h-16 mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <p class="text-lg font-medium mb-2" style="color: #6B7280;">No Items Found</p>
                                <p class="text-sm" style="color: #9CA3AF;">Add items first to manage stock</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($items->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add Stock Modal -->
<div id="addStockModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-xl font-bold" style="color: #0066B3;">Add Stock</h3>
            <button onclick="closeAddStockModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="addStockForm" method="POST" class="p-6">
            @csrf
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-1">Item</p>
                <p id="addStockItemName" class="text-lg font-bold text-gray-900 mb-3"></p>
                <p class="text-sm text-gray-600">Current Stock: <span id="addStockCurrent" class="font-bold" style="color: #0066B3;"></span> units</p>
            </div>
            <div class="mb-4">
                <label for="add_quantity" class="block text-sm font-medium mb-2" style="color: #374151;">Quantity to Add *</label>
                <input type="number" id="add_quantity" name="quantity" required min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter quantity">
            </div>
            <div class="mb-6">
                <label for="add_description" class="block text-sm font-medium mb-2" style="color: #374151;">Notes (Optional)</label>
                <textarea id="add_description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Reason for adding stock"></textarea>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="closeAddStockModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-4 py-2 rounded-lg text-white font-medium hover:opacity-90 transition" style="background-color: #0066B3;">
                    Add Stock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Remove Stock Modal -->
<div id="removeStockModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-xl font-bold" style="color: #EF4444;">Remove Stock</h3>
            <button onclick="closeRemoveStockModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="removeStockForm" method="POST" class="p-6">
            @csrf
            <div class="mb-4">
                <p class="text-sm text-gray-600 mb-1">Item</p>
                <p id="removeStockItemName" class="text-lg font-bold text-gray-900 mb-3"></p>
                <p class="text-sm text-gray-600">Current Stock: <span id="removeStockCurrent" class="font-bold" style="color: #0066B3;"></span> units</p>
            </div>
            <div class="mb-4">
                <label for="remove_quantity" class="block text-sm font-medium mb-2" style="color: #374151;">Quantity to Remove *</label>
                <input type="number" id="remove_quantity" name="quantity" required min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="Enter quantity">
                <p class="text-xs text-red-600 mt-1">Maximum: <span id="removeStockMax"></span> units</p>
            </div>
            <div class="mb-6">
                <label for="remove_description" class="block text-sm font-medium mb-2" style="color: #374151;">Notes (Optional)</label>
                <textarea id="remove_description" name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent" placeholder="Reason for removing stock"></textarea>
            </div>
            <div class="flex space-x-3">
                <button type="button" onclick="closeRemoveStockModal()" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition">
                    Remove Stock
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddStockModal(id, name, currentStock) {
        document.getElementById('addStockModal').classList.remove('hidden');
        document.getElementById('addStockItemName').textContent = name;
        document.getElementById('addStockCurrent').textContent = currentStock;
        document.getElementById('add_quantity').value = '';
        document.getElementById('add_description').value = '';
        document.getElementById('addStockForm').action = `/superadmin/stock/${id}/add`;
    }

    function closeAddStockModal() {
        document.getElementById('addStockModal').classList.add('hidden');
    }

    function openRemoveStockModal(id, name, currentStock) {
        if (currentStock === 0) {
            alert('Cannot remove stock - item is already out of stock!');
            return;
        }
        document.getElementById('removeStockModal').classList.remove('hidden');
        document.getElementById('removeStockItemName').textContent = name;
        document.getElementById('removeStockCurrent').textContent = currentStock;
        document.getElementById('removeStockMax').textContent = currentStock;
        document.getElementById('remove_quantity').value = '';
        document.getElementById('remove_quantity').max = currentStock;
        document.getElementById('remove_description').value = '';
        document.getElementById('removeStockForm').action = `/superadmin/stock/${id}/remove`;
    }

    function closeRemoveStockModal() {
        document.getElementById('removeStockModal').classList.add('hidden');
    }

    ['addStockModal', 'removeStockModal'].forEach(modalId => {
        document.getElementById(modalId).addEventListener('click', function(e) {
            if (e.target === this) this.classList.add('hidden');
        });
    });

    setTimeout(function() {
        const alert = document.getElementById('successAlert');
        if (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }
    }, 5000);
</script>
@endsection

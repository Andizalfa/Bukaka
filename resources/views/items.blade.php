@extends('layouts.superadmin')

@section('title', 'Items Management')
@section('subtitle', 'Manage and view all inventory items')

@section('content')
<div class="p-4 sm:p-6 md:p-8">
    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-green-50 border border-green-200 rounded-xl flex items-center" id="successAlert">
        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-500 mr-2 sm:mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span class="text-green-700 text-sm sm:text-base font-medium">{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-red-50 border border-red-200 rounded-xl">
        <ul class="list-disc list-inside text-red-700 text-sm sm:text-base">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Header Section -->
    <div class="bg-white rounded-2xl shadow-sm p-3 sm:p-4 md:p-6 mb-4 sm:mb-6">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 sm:gap-4">
            <div class="flex items-center space-x-2 sm:space-x-4 w-full sm:w-auto">
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text" id="searchInput" placeholder="Search items..." value="{{ request('search') }}" class="w-full sm:w-64 md:w-80 pl-10 pr-10 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <button type="button" id="clearSearch" class="absolute right-3 top-1/2 transform -translate-y-1/2 hidden">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-400 hover:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <button onclick="openAddItemModal()" class="flex items-center justify-center space-x-2 px-4 sm:px-6 py-2 sm:py-3 text-white rounded-xl text-sm sm:text-base font-medium transition hover:shadow-lg whitespace-nowrap" style="background-color: #0066B3;">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Add Item</span>
            </button>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead style="background-color: #F9FAFB;">
                    <tr>
                        <th class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Code</th>
                        <th class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Item Name</th>
                        <th class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                        <th class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Stock</th>
                        <th class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider hidden sm:table-cell">Unit</th>
                        <th class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 text-center text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100" id="itemsTableBody">
                    @forelse($items as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                            <span class="font-mono text-[10px] sm:text-xs md:text-sm font-semibold text-gray-700">{{ $item->code }}</span>
                        </td>
                        <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                            <span class="font-medium text-[11px] sm:text-xs md:text-sm xl:text-base text-gray-900 break-words">{{ $item->name }}</span>
                            @if($item->description)
                            <p class="text-[10px] sm:text-xs text-gray-500 mt-0.5 hidden xl:block break-words">{{ Str::limit($item->description, 40) }}</p>
                            @endif
                        </td>
                        <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                            <span class="text-[10px] sm:text-xs md:text-sm text-gray-600 break-words">{{ $item->category->name }}</span>
                        </td>
                        <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                            <span class="font-bold text-sm md:text-base xl:text-lg" style="color: #0066B3;">{{ $item->stok }}</span>
                        </td>
                        <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 hidden sm:table-cell">
                            <span class="text-[10px] sm:text-xs md:text-sm text-gray-600">{{ $item->unit }}</span>
                        </td>
                        <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                            @if($item->stok == 0)
                                <span class="px-2 sm:px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap" style="background-color: #FEE2E2; color: #991B1B;">Out of Stock</span>
                            @elseif($item->stok <= 10)
                                <span class="px-2 sm:px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap" style="background-color: #FEF3C7; color: #92400E;">Low Stock</span>
                            @else
                                <span class="px-2 sm:px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap" style="background-color: #D1FAE5; color: #065F46;">Available</span>
                            @endif
                        </td>
                        <td class="px-2 sm:px-3 md:px-4 lg:px-6 py-2 sm:py-3">
                            <div class="flex items-center justify-center space-x-1 sm:space-x-2">
                                <button onclick='editItem({{ $item->id }}, "{{ $item->code }}", "{{ $item->name }}", {{ $item->category_id }}, "{{ $item->unit }}", {{ $item->stok }}, "{{ addslashes($item->description ?? "") }}")' class="p-1.5 sm:p-2 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick='deleteItem({{ $item->id }}, "{{ $item->name }}")' class="p-1.5 sm:p-2 hover:bg-red-50 rounded-lg transition" title="Delete">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-3 sm:px-6 py-8 sm:py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                <p class="text-sm sm:text-base md:text-lg font-medium mb-1 sm:mb-2" style="color: #6B7280;">No Items Found</p>
                                <p class="text-xs sm:text-sm mb-2 sm:mb-4" style="color: #9CA3AF;">Start by adding your first item</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($items->hasPages())
        <div class="px-3 sm:px-4 md:px-6 py-3 sm:py-4 border-t border-gray-200">
            {{ $items->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Add Item Modal -->
<div id="addItemModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white z-10">
            <h3 class="text-base sm:text-lg md:text-xl font-bold" style="color: #0066B3;">Add New Item</h3>
            <button onclick="closeAddItemModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form action="{{ route('superadmin.items.store') }}" method="POST" class="p-4 sm:p-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div class="col-span-1 sm:col-span-2">
                    <label for="add_code" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Item Code *</label>
                    <input type="text" id="add_code" name="code" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., STW-001" value="{{ old('code') }}">
                </div>
                <div class="col-span-1 sm:col-span-2">
                    <label for="add_name" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Item Name *</label>
                    <input type="text" id="add_name" name="name" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Enter item name" value="{{ old('name') }}">
                </div>
                <div class="col-span-1 sm:col-span-2">
                    <label for="add_category" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Category *</label>
                    <select id="add_category" name="category_id" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-1">
                    <label for="add_unit" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Unit *</label>
                    <input type="text" id="add_unit" name="unit" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., pcs, box, kg" value="{{ old('unit') }}">
                </div>
                <div class="col-span-1">
                    <label for="add_stok" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Initial Stock *</label>
                    <input type="number" id="add_stok" name="stok" required min="0" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="0" value="{{ old('stok', 0) }}">
                </div>
                <div class="col-span-1 sm:col-span-2">
                    <label for="add_description" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Description</label>
                    <textarea id="add_description" name="description" rows="3" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Optional description">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="mt-4 sm:mt-6 flex flex-col sm:flex-row gap-2 sm:gap-3">
                <button type="button" onclick="closeAddItemModal()" class="w-full sm:flex-1 px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="w-full sm:flex-1 px-4 py-2 text-sm sm:text-base rounded-lg text-white font-medium hover:opacity-90 transition" style="background-color: #0066B3;">
                    Add Item
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Item Modal -->
<div id="editItemModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white z-10">
            <h3 class="text-base sm:text-lg md:text-xl font-bold" style="color: #0066B3;">Edit Item</h3>
            <button onclick="closeEditItemModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="editItemForm" method="POST" class="p-4 sm:p-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div class="col-span-1 sm:col-span-2">
                    <label for="edit_code" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Item Code *</label>
                    <input type="text" id="edit_code" name="code" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="col-span-1 sm:col-span-2">
                    <label for="edit_name" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Item Name *</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="col-span-1 sm:col-span-2">
                    <label for="edit_category" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Category *</label>
                    <select id="edit_category" name="category_id" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-1">
                    <label for="edit_unit" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Unit *</label>
                    <input type="text" id="edit_unit" name="unit" required class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="e.g., pcs, box, kg">
                </div>
                <div class="col-span-1">
                    <label for="edit_stok" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Stock *</label>
                    <input type="number" id="edit_stok" name="stok" required min="0" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="col-span-1 sm:col-span-2">
                    <label for="edit_description" class="block text-xs sm:text-sm font-medium mb-1 sm:mb-2" style="color: #374151;">Description</label>
                    <textarea id="edit_description" name="description" rows="3" class="w-full px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
            </div>
            <div class="mt-4 sm:mt-6 flex flex-col sm:flex-row gap-2 sm:gap-3">
                <button type="button" onclick="closeEditItemModal()" class="w-full sm:flex-1 px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="w-full sm:flex-1 px-4 py-2 text-sm sm:text-base rounded-lg text-white font-medium hover:opacity-90 transition" style="background-color: #0066B3;">
                    Update Item
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteItemModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
        <div class="p-4 sm:p-6">
            <div class="flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-red-100 mx-auto mb-3 sm:mb-4">
                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-base sm:text-lg md:text-xl font-bold text-center mb-2" style="color: #374151;">Delete Item</h3>
            <p class="text-xs sm:text-sm md:text-base text-center mb-4 sm:mb-6" style="color: #6B7280;">Are you sure you want to delete <span id="deleteItemName" class="font-semibold"></span>? This action cannot be undone.</p>
            <form id="deleteItemForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <button type="button" onclick="closeDeleteItemModal()" class="w-full sm:flex-1 px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="w-full sm:flex-1 px-4 py-2 text-sm sm:text-base bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openAddItemModal() {
        document.getElementById('addItemModal').classList.remove('hidden');
    }

    function closeAddItemModal() {
        document.getElementById('addItemModal').classList.add('hidden');
    }

    function editItem(id, code, name, categoryId, unit, stok, description) {
        document.getElementById('editItemModal').classList.remove('hidden');
        document.getElementById('edit_code').value = code;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_category').value = categoryId;
        document.getElementById('edit_unit').value = unit;
        document.getElementById('edit_stok').value = stok;
        document.getElementById('edit_description').value = description;
        document.getElementById('editItemForm').action = `/superadmin/items/${id}`;
    }

    function closeEditItemModal() {
        document.getElementById('editItemModal').classList.add('hidden');
    }

    function deleteItem(id, name) {
        document.getElementById('deleteItemModal').classList.remove('hidden');
        document.getElementById('deleteItemName').textContent = name;
        document.getElementById('deleteItemForm').action = `/superadmin/items/${id}`;
    }

    function closeDeleteItemModal() {
        document.getElementById('deleteItemModal').classList.add('hidden');
    }

    ['addItemModal', 'editItemModal', 'deleteItemModal'].forEach(modalId => {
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

    @if($errors->any())
        openAddItemModal();
    @endif

    // AJAX Search tanpa reload halaman
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearch');
    const tableBody = document.getElementById('itemsTableBody');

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
        fetch(`{{ route('superadmin.items.search') }}?search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                updateTable(data.items);
            })
            .catch(error => console.error('Error:', error));
    }

    function updateTable(items) {
        if (items.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-3 sm:px-6 py-8 sm:py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <p class="text-base sm:text-lg font-medium mb-1 sm:mb-2" style="color: #6B7280;">No Items Found</p>
                            <p class="text-xs sm:text-sm mb-2 sm:mb-4" style="color: #9CA3AF;">No items match your search criteria</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        items.forEach(item => {
            let statusBadge = '';
            if (item.stok == 0) {
                statusBadge = '<span class="px-1.5 sm:px-2 md:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-semibold whitespace-nowrap" style="background-color: #FEE2E2; color: #991B1B;">Out of Stock</span>';
            } else if (item.stok <= 10) {
                statusBadge = '<span class="px-1.5 sm:px-2 md:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-semibold whitespace-nowrap" style="background-color: #FEF3C7; color: #92400E;">Low Stock</span>';
            } else {
                statusBadge = '<span class="px-1.5 sm:px-2 md:px-3 py-0.5 sm:py-1 rounded-full text-[10px] sm:text-xs font-semibold whitespace-nowrap" style="background-color: #D1FAE5; color: #065F46;">Available</span>';
            }

            const description = item.description ? `<p class="text-[10px] sm:text-xs text-gray-500 mt-0.5 hidden xl:block break-words">${item.description.substring(0, 40)}${item.description.length > 40 ? '...' : ''}</p>` : '';

            html += `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                        <span class="font-mono text-[10px] sm:text-xs md:text-sm font-semibold text-gray-700">${item.code}</span>
                    </td>
                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                        <span class="font-medium text-[11px] sm:text-xs md:text-sm xl:text-base text-gray-900 break-words">${item.name}</span>
                        ${description}
                    </td>
                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                        <span class="text-[10px] sm:text-xs md:text-sm text-gray-600 break-words">${item.category.name}</span>
                    </td>
                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                        <span class="font-bold text-sm md:text-base xl:text-lg" style="color: #0066B3;">${item.stok}</span>
                    </td>
                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3 hidden sm:table-cell">
                        <span class="text-[10px] sm:text-xs md:text-sm text-gray-600">${item.unit}</span>
                    </td>
                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                        ${statusBadge}
                    </td>
                    <td class="px-2 md:px-3 lg:px-4 xl:px-6 py-2 sm:py-2.5 md:py-3">
                        <div class="flex items-center justify-center space-x-1 sm:space-x-2">
                            <button onclick='editItem(${item.id}, "${item.code}", "${item.name}", ${item.category_id}, "${item.unit}", ${item.stok}, "${(item.description || '').replace(/"/g, '&quot;')}")' class="p-1.5 sm:p-2 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button onclick='deleteItem(${item.id}, "${item.name}")' class="p-1.5 sm:p-2 hover:bg-red-50 rounded-lg transition" title="Delete">
                                <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;
    }
</script>
@endsection

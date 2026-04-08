@extends('layouts.superadmin')

@section('title', 'Admin Accounts')
@section('subtitle', 'Manage admin user accounts')

@section('content')
<div class="p-4 sm:p-6 md:p-8">
    <!-- Success/Error Messages -->
    @if(session('success'))
    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-green-50 border border-green-200 rounded-xl flex items-center" id="successAlert">
        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-green-500 mr-2 sm:mr-3" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span class="text-green-700 font-medium text-xs sm:text-sm">{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-red-50 border border-red-200 rounded-xl">
        <ul class="list-disc list-inside text-red-700 text-xs sm:text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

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
            <button onclick="openCreateModal()" class="w-full sm:w-auto px-4 sm:px-6 py-2 sm:py-3 rounded-xl text-white font-medium hover:opacity-90 transition flex items-center justify-center gap-2 text-xs sm:text-sm" style="background-color: #0066B3;">
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <span>Add New Admin</span>
            </button>
        </div>
    </div>

    <!-- Stats Card -->
    <div class="grid grid-cols-3 gap-3 sm:gap-4 md:gap-6 mb-4 sm:mb-6">
        <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-5 md:p-6">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <div class="p-2 sm:p-2.5 md:p-3 rounded-xl" style="background-color: #E6F3FF;">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-bold mb-0.5 sm:mb-1" style="color: #0066B3;">{{ $admins->total() }}</p>
            <p class="text-xs sm:text-sm font-medium" style="color: #6B7280;">Total Admin Accounts</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-5 md:p-6">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <div class="p-2 sm:p-2.5 md:p-3 rounded-xl" style="background-color: #D1FAE5;">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-bold mb-0.5 sm:mb-1 text-green-600">{{ $admins->total() }}</p>
            <p class="text-xs sm:text-sm font-medium" style="color: #6B7280;">Active Admins</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-5 md:p-6">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <div class="p-2 sm:p-2.5 md:p-3 rounded-xl" style="background-color: #FEF3C7;">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <p class="text-2xl sm:text-3xl font-bold mb-0.5 sm:mb-1 text-yellow-600">{{ $admins->count() }}</p>
            <p class="text-xs sm:text-sm font-medium" style="color: #6B7280;">On Current Page</p>
        </div>
    </div>

    <!-- Admin Table -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-gray-200" style="background-color: #F9FAFB;">
                    <tr>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold uppercase tracking-tight" style="color: #6B7280;">No</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold uppercase tracking-tight" style="color: #6B7280;">Name</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold uppercase tracking-tight" style="color: #6B7280;">Email</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold uppercase tracking-tight hidden md:table-cell" style="color: #6B7280;">Role</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-left text-[9px] sm:text-[10px] md:text-xs font-semibold uppercase tracking-tight hidden xl:table-cell" style="color: #6B7280;">Created</th>
                        <th class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-center text-[9px] sm:text-[10px] md:text-xs font-semibold uppercase tracking-tight" style="color: #6B7280;">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="adminsTableBody">
                    @forelse($admins as $index => $admin)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-[10px] sm:text-xs md:text-sm" style="color: #374151;">{{ $admins->firstItem() + $index }}</td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-7 w-7 sm:h-8 sm:w-8 md:h-10 md:w-10 rounded-full flex items-center justify-center text-white font-semibold text-[10px] sm:text-xs md:text-sm" style="background-color: #0066B3;">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </div>
                                <div class="ml-2 sm:ml-3 md:ml-4">
                                    <div class="text-[10px] sm:text-xs md:text-sm font-medium break-words leading-tight" style="color: #374151;">{{ $admin->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-[10px] sm:text-xs md:text-sm break-words" style="color: #6B7280;">{{ $admin->email }}</td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 hidden md:table-cell">
                            <span class="px-1.5 sm:px-2 md:px-3 py-0.5 sm:py-1 inline-flex text-[9px] sm:text-[10px] md:text-xs leading-5 font-semibold rounded-full whitespace-nowrap" style="background-color: #E6F3FF; color: #0066B3;">
                                {{ ucfirst(str_replace('_', ' ', $admin->role->name)) }}
                            </span>
                        </td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-[10px] sm:text-xs md:text-sm hidden xl:table-cell" style="color: #6B7280;">{{ $admin->created_at->format('d M Y') }}</td>
                        <td class="px-1.5 md:px-2 lg:px-3 xl:px-6 py-2 text-center">
                            <div class="flex justify-center gap-1 sm:gap-2">
                                <button onclick="openEditModal({{ $admin->id }}, '{{ $admin->name }}', '{{ $admin->email }}')" class="p-1.5 sm:p-2 rounded-lg hover:bg-blue-50 transition" title="Edit">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="confirmDelete({{ $admin->id }}, '{{ $admin->name }}')" class="p-1.5 sm:p-2 rounded-lg hover:bg-red-50 transition" title="Delete">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-3 py-8 sm:py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 sm:w-16 sm:h-16 mb-3 sm:mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <p class="text-sm sm:text-base md:text-lg font-medium mb-1 sm:mb-2" style="color: #6B7280;">No Admin Accounts Found</p>
                                <p class="text-xs sm:text-sm mb-3 sm:mb-4" style="color: #9CA3AF;">Start by creating a new admin account</p>
                                <button onclick="openCreateModal()" class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-white font-medium text-xs sm:text-sm" style="background-color: #0066B3;">
                                    Add First Admin
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($admins->hasPages())
        <div class="px-3 sm:px-4 md:px-6 py-3 sm:py-4 border-t border-gray-200 bg-gray-50">
            {{ $admins->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Create Admin Modal -->
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
        <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg sm:text-xl font-bold" style="color: #0066B3;">Create New Admin</h3>
            <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form action="{{ route('admin.store') }}" method="POST" class="p-4 sm:p-6">
            @csrf
            <div class="space-y-3 sm:space-y-4">
                <div>
                    <label for="create_name" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">Full Name</label>
                    <input type="text" id="create_name" name="name" required class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="Enter admin name" value="{{ old('name') }}">
                </div>
                <div>
                    <label for="create_email" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">Email Address</label>
                    <input type="email" id="create_email" name="email" required class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="admin@example.com" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="create_password" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">Password</label>
                    <input type="password" id="create_password" name="password" required class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="Min. 8 characters">
                </div>
                <div>
                    <label for="create_password_confirmation" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">Confirm Password</label>
                    <input type="password" id="create_password_confirmation" name="password_confirmation" required class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="Re-enter password">
                </div>
            </div>
            <div class="mt-4 sm:mt-6 flex flex-col sm:flex-row gap-2 sm:gap-3">
                <button type="button" onclick="closeCreateModal()" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition text-xs sm:text-sm" style="color: #374151;">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-white font-medium hover:opacity-90 transition text-xs sm:text-sm" style="background-color: #0066B3;">
                    Create Admin
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Admin Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
        <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg sm:text-xl font-bold" style="color: #0066B3;">Edit Admin</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="editForm" method="POST" class="p-4 sm:p-6">
            @csrf
            @method('PUT')
            <div class="space-y-3 sm:space-y-4">
                <div>
                    <label for="edit_name" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">Full Name</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="Enter admin name">
                </div>
                <div>
                    <label for="edit_email" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">Email Address</label>
                    <input type="email" id="edit_email" name="email" required class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="admin@example.com">
                </div>
                <div>
                    <label for="edit_password" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">New Password (Optional)</label>
                    <input type="password" id="edit_password" name="password" class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="Leave blank to keep current password">
                    <p class="mt-1 text-[10px] sm:text-xs" style="color: #6B7280;">Only fill if you want to change the password</p>
                </div>
                <div>
                    <label for="edit_password_confirmation" class="block text-xs sm:text-sm font-medium mb-1.5 sm:mb-2" style="color: #374151;">Confirm New Password</label>
                    <input type="password" id="edit_password_confirmation" name="password_confirmation" class="w-full px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-xs sm:text-sm" placeholder="Re-enter new password">
                </div>
            </div>
            <div class="mt-4 sm:mt-6 flex flex-col sm:flex-row gap-2 sm:gap-3">
                <button type="button" onclick="closeEditModal()" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition text-xs sm:text-sm" style="color: #374151;">
                    Cancel
                </button>
                <button type="submit" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-white font-medium hover:opacity-90 transition text-xs sm:text-sm" style="background-color: #0066B3;">
                    Update Admin
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
        <div class="p-4 sm:p-6">
            <div class="flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-red-100 mx-auto mb-3 sm:mb-4">
                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-center mb-2" style="color: #374151;">Delete Admin Account</h3>
            <p class="text-center mb-4 sm:mb-6 text-xs sm:text-sm" style="color: #6B7280;">Are you sure you want to delete <span id="deleteAdminName" class="font-semibold"></span>? This action cannot be undone.</p>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition text-xs sm:text-sm" style="color: #374151;">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition text-xs sm:text-sm">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Create Modal Functions
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
    }

    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
    }

    // Edit Modal Functions
    function openEditModal(id, name, email) {
        document.getElementById('editModal').classList.remove('hidden');
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_password_confirmation').value = '';
        document.getElementById('editForm').action = `/admin/users/${id}`;
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Delete Modal Functions
    function confirmDelete(id, name) {
        document.getElementById('deleteModal').classList.remove('hidden');
        document.getElementById('deleteAdminName').textContent = name;
        document.getElementById('deleteForm').action = `/admin/users/${id}`;
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }

    // Close modals when clicking outside
    document.getElementById('createModal').addEventListener('click', function(e) {
        if (e.target === this) closeCreateModal();
    });

    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) closeEditModal();
    });

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    // AJAX Search functionality
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearch');
    const tableBody = document.getElementById('adminsTableBody');

    if (searchInput.value) {
        clearSearchBtn.classList.remove('hidden');
    }

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value;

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
        fetch(`{{ route('admin.search') }}?search=${encodeURIComponent(searchTerm)}`)
            .then(response => response.json())
            .then(data => {
                updateTable(data.admins);
            })
            .catch(error => console.error('Error:', error));
    }

    function updateTable(admins) {
        if (admins.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 mb-4" style="color: #D1D5DB;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <p class="text-lg font-medium mb-2" style="color: #6B7280;">No Admin Accounts Found</p>
                            <p class="text-sm mb-4" style="color: #9CA3AF;">No admins match your search criteria</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        let html = '';
        admins.forEach((admin, index) => {
            const initial = admin.name.charAt(0).toUpperCase();
            const date = new Date(admin.created_at);
            const formattedDate = date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
            const roleName = admin.role.name.replace('_', ' ');
            const roleDisplay = roleName.charAt(0).toUpperCase() + roleName.slice(1);

            html += `
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm" style="color: #374151;">${index + 1}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10 rounded-full flex items-center justify-center text-white font-semibold" style="background-color: #0066B3;">
                                ${initial}
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium" style="color: #374151;">${admin.name}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm" style="color: #6B7280;">${admin.email}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full" style="background-color: #E6F3FF; color: #0066B3;">
                            ${roleDisplay}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm" style="color: #6B7280;">${formattedDate}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center space-x-2">
                            <button onclick="openEditModal(${admin.id}, '${admin.name}', '${admin.email}')" class="p-2 rounded-lg hover:bg-blue-50 transition" title="Edit">
                                <svg class="w-5 h-5" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button onclick="confirmDelete(${admin.id}, '${admin.name}')" class="p-2 rounded-lg hover:bg-red-50 transition" title="Delete">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    // Auto-hide success alert after 5 seconds
    setTimeout(function() {
        const alert = document.getElementById('successAlert');
        if (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }
    }, 5000);

    // Show create modal if there are validation errors
    @if($errors->any() && old('_method') !== 'PUT')
        openCreateModal();
    @endif

    // Show edit modal if there are validation errors for edit
    @if($errors->any() && old('_method') === 'PUT')
        // You may need to pass the admin data through session or old input
        // For now, we'll just open the modal
        // openEditModal();
    @endif
</script>
@endsection

<!-- Sidebar Overlay (Mobile Only) -->
<div id="sidebarOverlay" class="hidden lg:hidden fixed inset-0 bg-black bg-opacity-50 z-40" onclick="toggleSidebarAdmin()"></div>

<!-- Sidebar -->
<aside id="superadmin-sidebar" class="w-66 bg-white min-h-screen border-r border-gray-200 fixed left-0 top-0 flex flex-col justify-between transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 z-50">

    <div class="p-8 flex-1">
        <!-- Close Button (Mobile Only) -->
        <button onclick="toggleSidebarAdmin()" class="lg:hidden absolute top-2 right-2 p-2 rounded-lg hover:bg-gray-100 transition z-10">
            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <div class="text-center mb-12">
            <img src="{{ asset('images/logo.png') }}" alt="BUKAKA Logo" class="h-16 w-auto mx-auto mb-3">
            <p class="text-sm font-medium" style="color: #6B7280;">INVENTORY SYSTEM</p>
            <div class="w-12 h-1 mx-auto mt-3" style="background-color: #0066B3;"></div>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('superadmin.dashboard') }}" class="flex items-center space-x-3 px-5 py-3.5 rounded-xl transition {{ request()->routeIs('superadmin.dashboard') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->routeIs('superadmin.dashboard') ? 'background-color: #E6F3FF;' : '' }}">
                <svg class="w-5 h-5" style="color: {{ request()->routeIs('superadmin.dashboard') ? '#0066B3' : '#6B7280' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                </svg>
                <span class="font-medium" style="color: {{ request()->routeIs('superadmin.dashboard') ? '#0066B3' : '#374151' }};">Dashboard</span>
            </a>

            <a href="{{ route('superadmin.items') }}" class="flex items-center space-x-3 px-5 py-3.5 rounded-xl transition {{ request()->routeIs('superadmin.items') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->routeIs('superadmin.items') ? 'background-color: #E6F3FF;' : '' }}">
                <svg class="w-5 h-5" style="color: {{ request()->routeIs('superadmin.items') ? '#0066B3' : '#6B7280' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="font-medium" style="color: {{ request()->routeIs('superadmin.items') ? '#0066B3' : '#374151' }};">Items</span>
            </a>

            <a href="{{ route('superadmin.stock') }}" class="flex items-center space-x-3 px-5 py-3.5 rounded-xl transition {{ request()->routeIs('superadmin.stock') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->routeIs('superadmin.stock') ? 'background-color: #E6F3FF;' : '' }}">
                <svg class="w-5 h-5" style="color: {{ request()->routeIs('superadmin.stock') ? '#0066B3' : '#6B7280' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="font-medium" style="color: {{ request()->routeIs('superadmin.stock') ? '#0066B3' : '#374151' }};">Stock</span>
            </a>

            <a href="{{ route('superadmin.history') }}" class="flex items-center space-x-3 px-5 py-3.5 rounded-xl transition {{ request()->routeIs('superadmin.history') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->routeIs('superadmin.history') ? 'background-color: #E6F3FF;' : '' }}">
                <svg class="w-5 h-5" style="color: {{ request()->routeIs('superadmin.history') ? '#0066B3' : '#6B7280' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-medium" style="color: {{ request()->routeIs('superadmin.history') ? '#0066B3' : '#374151' }};">History</span>
            </a>

            @if(Auth::check() && Auth::user()->role->name === 'super_admin')
            <div class="border-t border-gray-200 my-4"></div>
            <a href="{{ route('admin.index') }}" class="flex items-center space-x-3 px-5 py-3.5 rounded-xl transition {{ request()->routeIs('admin.*') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->routeIs('admin.*') ? 'background-color: #E6F3FF;' : '' }}">
                <svg class="w-5 h-5" style="color: {{ request()->routeIs('admin.*') ? '#0066B3' : '#6B7280' }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="font-medium" style="color: {{ request()->routeIs('admin.*') ? '#0066B3' : '#374151' }};">Admin Accounts</span>
            </a>
            @endif
        </nav>
    </div>

    <div class="px-9 py-4 border-t border-gray-200 bg-white">
        <button type="button" onclick="openLogoutModal()" class="flex items-center space-x-2 px-4 py-2 w-full rounded-xl transition hover:bg-gray-50 border border-transparent hover:border-gray-200">
            <svg class="w-5 h-5" style="color: #6B7280;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
            </svg>
            <span class="font-medium text-gray-700">Logout</span>
        </button>
    </div>
</aside>

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
        <div class="p-4 sm:p-6">
            <div class="flex items-center justify-center w-12 h-12 sm:w-16 sm:h-16 rounded-full bg-blue-100 mx-auto mb-3 sm:mb-4">
                <svg class="w-6 h-6 sm:w-8 sm:h-8" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
            </div>
            <h3 class="text-lg sm:text-xl font-bold text-center mb-2" style="color: #374151;">Confirm Logout</h3>
            <p class="text-center mb-4 sm:mb-6 text-xs sm:text-sm" style="color: #6B7280;">Are you sure you want to logout from your account?</p>
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                    <button type="button" onclick="closeLogoutModal()" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 rounded-lg font-medium hover:bg-gray-50 transition text-xs sm:text-sm" style="color: #374151;">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg text-white font-medium hover:opacity-90 transition text-xs sm:text-sm" style="background-color: #0066B3;">
                        Yes, Logout
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        document.getElementById('logoutModal').classList.remove('hidden');
    }

    function closeLogoutModal() {
        document.getElementById('logoutModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('logoutModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeLogoutModal();
        }
    });
</script>

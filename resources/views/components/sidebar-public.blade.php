<aside class="w-64 bg-white border-r border-gray-200 h-screen fixed left-0 top-0 shadow-sm overflow-y-auto">
    <div class="p-6">
        <a href="{{ url('/') }}" class="flex items-center mb-8">
            <img src="{{ asset('images/logo.png') }}" alt="Bukaka Logo" class="h-16 w-auto">
        </a>
        <nav class="space-y-1">
            <a href="{{ url('/steel-tower') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('steel-tower') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('steel-tower') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span class="font-medium">Steel Tower</span>
            </a>
            <a href="{{ url('/boarding-bridge') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('boarding-bridge') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('boarding-bridge') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                </svg>
                <span class="font-medium">Passenger Boarding Bridge</span>
            </a>
            <a href="{{ url('/steel-bridge') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('steel-bridge') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('steel-bridge') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                </svg>
                <span class="font-medium">Steel Bridge</span>
            </a>
            <a href="{{ url('/oil-gas') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('oil-gas') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('oil-gas') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <span class="font-medium">Oil & Gas Equipment</span>
            </a>
            <a href="{{ url('/road-equipment') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('road-equipment') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('road-equipment') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                <span class="font-medium">Road Construction Equipment</span>
            </a>
            <a href="{{ url('/offshore') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('offshore') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('offshore') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                </svg>
                <span class="font-medium">Offshore Maintenance and Services</span>
            </a>
            <a href="{{ url('/special-vehicle') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('special-vehicle') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('special-vehicle') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                <span class="font-medium">Special Purpose Vehicle</span>
            </a>
            <a href="{{ url('/galvanizing') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->is('galvanizing') ? 'text-white' : 'hover:bg-gray-50' }}" style="{{ request()->is('galvanizing') ? 'background-color: #E6F3FF; color: #0066B3;' : 'color: #374151;' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
                <span class="font-medium">Galvanizing</span>
            </a>
        </nav>

        <div class="mt-auto pt-6 border-t border-gray-200">
            @auth
                @if(Auth::user()->role->name === 'super_admin' || Auth::user()->role->name === 'admin')
                    <a href="{{ route('superadmin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-gray-50" style="color: #374151;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-gray-50" style="color: #374151;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg transition hover:bg-gray-50" style="color: #374151;">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium">Masuk</span>
                </a>
            @endauth
        </div>
    </div>
</aside>

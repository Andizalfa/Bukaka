<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased overflow-x-hidden overflow-y-auto m-0 p-0 min-h-screen" style="background-color: #F5F9FC;">
    <div class="flex w-full">
        <!-- Mobile Hamburger Button -->
        <button id="mobile-menu-button-admin" class="lg:hidden fixed top-4 left-4 z-50 p-2 rounded-lg bg-white shadow-lg hover:bg-gray-50 transition-colors">
            <svg id="hamburger-icon-admin" class="w-6 h-6" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <svg id="close-icon-admin" class="w-6 h-6 hidden" style="color: #0066B3;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Overlay for mobile -->
        <div id="sidebar-overlay-admin" class="lg:hidden fixed inset-0 bg-black bg-opacity-50 z-30 hidden"></div>

        <x-sidebar-superadmin />
        <main class="flex-1 ml-0 lg:ml-72 overflow-visible w-full">
            <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
                <div class="px-4 sm:px-6 md:px-8 py-4 sm:py-6 flex justify-between items-center">
                    <div class="ml-12 lg:ml-0">
                        <h1 class="text-xl sm:text-2xl md:text-3xl font-bold mb-1" style="color: #0066B3;">@yield('title', 'Dashboard')</h1>
                        <p class="text-xs sm:text-sm" style="color: #6B7280;">@yield('subtitle', 'Overview of your inventory system')</p>
                    </div>
                    <div class="flex items-center space-x-2 sm:space-x-4">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs" style="color: #0066B3;">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="relative">
                            <button class="flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 md:w-14 md:h-14 rounded-full text-white font-bold text-base sm:text-lg" style="background-color: #0066B3;">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </header>
            @yield('content')
        </main>
    </div>

    <script>
        const mobileMenuButtonAdmin = document.getElementById('mobile-menu-button-admin');
        const sidebarAdmin = document.getElementById('superadmin-sidebar');
        const overlayAdmin = document.getElementById('sidebarOverlay');
        const hamburgerIconAdmin = document.getElementById('hamburger-icon-admin');
        const closeIconAdmin = document.getElementById('close-icon-admin');

        function toggleSidebarAdmin() {
            const isClosed = sidebarAdmin.classList.contains('-translate-x-full');

            sidebarAdmin.classList.toggle('-translate-x-full');
            overlayAdmin.classList.toggle('hidden');
            hamburgerIconAdmin.classList.toggle('hidden');
            closeIconAdmin.classList.toggle('hidden');

            // Show/hide hamburger button
            if (isClosed) {
                // Opening sidebar - hide hamburger
                mobileMenuButtonAdmin.style.display = 'none';
            } else {
                // Closing sidebar - show hamburger
                mobileMenuButtonAdmin.style.display = 'block';
            }
        }

        mobileMenuButtonAdmin.addEventListener('click', toggleSidebarAdmin);
        overlayAdmin.addEventListener('click', toggleSidebarAdmin);

        // Close sidebar on navigation for mobile
        const navLinksAdmin = sidebarAdmin.querySelectorAll('a');
        navLinksAdmin.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    toggleSidebarAdmin();
                }
            });
        });
    </script>
</body>
</html>

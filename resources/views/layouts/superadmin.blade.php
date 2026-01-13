<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" style="background-color: #F5F9FC;">
    <div class="flex">
        <x-sidebar-superadmin />
        <main class="flex-1 ml-72">
            <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold mb-1" style="color: #0066B3;">@yield('title', 'Dashboard')</h1>
                        <p class="text-sm" style="color: #6B7280;">@yield('subtitle', 'Overview of your inventory system')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs" style="color: #0066B3;">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="relative">
                            <button class="flex items-center justify-center w-14 h-14 rounded-full text-white font-bold text-lg" style="background-color: #0066B3;">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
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
</body>
</html>

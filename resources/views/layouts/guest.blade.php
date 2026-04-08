<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Bukaka') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased" style="background-color: #F5F9FC;">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-6">
        <div class="w-full max-w-[90%] sm:max-w-md md:max-w-lg lg:max-w-xl px-4 sm:px-8 md:px-10 py-6 sm:py-8 md:py-10 bg-white shadow-xl overflow-hidden rounded-xl sm:rounded-2xl">
            @yield('content')
        </div>
    </div>
</body>
</html>

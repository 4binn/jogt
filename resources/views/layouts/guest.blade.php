<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Job Order System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden">
            
            <!-- Soft Dynamic Background overlay to maintain premium feel -->
            <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
                <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-gradient-to-br from-blue-100 to-transparent blur-3xl opacity-60"></div>
                <div class="absolute top-[60%] -right-[10%] w-[40%] h-[40%] rounded-full bg-gradient-to-tl from-cyan-100 to-transparent blur-3xl opacity-60"></div>
            </div>

            <!-- Centered Card -->
            <div class="relative z-10 w-full sm:mx-auto sm:max-w-[420px]">
                <div class="bg-white py-10 px-6 shadow-2xl shadow-slate-200/50 sm:rounded-2xl sm:px-10 border border-slate-100 mx-4 sm:mx-0">
                    {{ $slot }}
                </div>
            </div>
            
        </div>
    </body>
</html>

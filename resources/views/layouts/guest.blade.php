<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-[#f2f2f7] font-sans">
        <div class="min-h-screen flex flex-col items-center justify-center px-6">
            <div class="w-full max-w-[400px]">
                <div class="text-center mb-8">
                    <div class="w-16 h-16 bg-[#007aff] rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-[#007aff]/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </div>
                    <h1 class="text-[28px] font-bold text-[#1c1c1e]">ChitChat</h1>
                    <p class="text-[15px] text-[#8e8e93] mt-1">Connect with everyone</p>
                </div>
                <div class="bg-white rounded-2xl shadow-lg shadow-black/5 p-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>

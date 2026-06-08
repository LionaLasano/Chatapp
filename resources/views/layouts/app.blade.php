<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="{{ auth()->user()?->activeTheme?->colors['background'] ?? '#f2f2f7' }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @auth
            @php
                $theme = auth()->user()->activeTheme;
                $colors = $theme?->colors ?? [];
                $primary = $colors['primary'] ?? '#007aff';
                $bg = $colors['background'] ?? '#f2f2f7';
                $bubbleMine = $colors['bubble_mine'] ?? '#007aff';
                $bubbleOther = $colors['bubble_other'] ?? '#ffffff';
                $textPrimary = $colors['text_primary'] ?? '#1c1c1e';
                $textSecondary = $colors['text_secondary'] ?? '#8e8e93';
                $headerBg = $colors['header_bg'] ?? '#ffffff';
                $tabBg = $colors['tab_bg'] ?? '#f2f2f7';
                $fontSize = $theme?->font_size ?? 16;
                $bubbleRadius = $theme?->bubble_corner_radius ?? 18;
            @endphp
            <style>
                :root {
                    --primary: {{ $primary }};
                    --bg: {{ $bg }};
                    --bubble-mine: {{ $bubbleMine }};
                    --bubble-other: {{ $bubbleOther }};
                    --text-primary: {{ $textPrimary }};
                    --text-secondary: {{ $textSecondary }};
                    --header-bg: {{ $headerBg }};
                    --tab-bg: {{ $tabBg }};
                    --font-size: {{ $fontSize }}px;
                    --bubble-radius: {{ $bubbleRadius }}px;
                    --bubble-mine-text: {{ $bubbleMine === '#007aff' ? '#ffffff' : '#ffffff' }};
                }
            </style>
        @endauth
    </head>
    <body class="antialiased bg-[#1c1c1e] font-sans">
        <div class="min-h-screen max-w-[430px] mx-auto bg-[var(--bg)] relative overflow-hidden flex flex-col" style="box-shadow: 0 0 0 1px rgba(0,0,0,0.05), 0 0 40px rgba(0,0,0,0.15);">
            @auth
                <div class="h-[44px] bg-[var(--header-bg)] flex items-center justify-center text-[14px] font-semibold text-[var(--text-primary)] relative shrink-0">
                    <span class="text-[17px] font-semibold">{{ now()->format('h:i') }}</span>
                    <div class="absolute right-4 flex items-center gap-1">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor"><path d="M1 9l2 2c4.97-4.97 13.03-4.97 18 0l2-2C16.93 2.93 7.08 2.93 1 9zm8 8l3 3 3-3c-1.65-1.66-4.34-1.66-6 0zm-4-4l2 2c2.76-2.76 7.24-2.76 10 0l2-2C15.14 9.14 8.87 9.14 5 13z"/></svg>
                    </div>
                </div>
            @endauth
            <main class="flex-1 flex flex-col min-h-0 overflow-hidden">
                {{ $slot }}
            </main>
            @auth
                @php
                    $route = request()->route()->getName();
                @endphp
                <div class="h-[50px] bg-[var(--header-bg)]/90 backdrop-blur-md border-t border-[#c6c6c8]/40 flex items-center justify-around px-1 shrink-0 pb-[4px]">
                    <a href="{{ route('timeline') }}" class="flex flex-col items-center gap-0.5 {{ str_starts_with($route, 'timeline') ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span class="text-[9px] font-medium">Timeline</span>
                    </a>
                    <a href="{{ route('chat.list') }}" class="flex flex-col items-center gap-0.5 {{ $route === 'chat.list' || $route === 'chat.room' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                        <span class="text-[9px] font-medium">Chats</span>
                    </a>
                    <a href="{{ route('channels') }}" class="flex flex-col items-center gap-0.5 {{ str_starts_with($route, 'channels') ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        <span class="text-[9px] font-medium">Channels</span>
                    </a>
                    <a href="{{ route('profile.page') }}" class="flex flex-col items-center gap-0.5 {{ str_starts_with($route, 'profile') ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="text-[9px] font-medium">Profile</span>
                    </a>
                </div>
            @endauth
        </div>
        @auth
        <script>
            // Heartbeat - update last_seen_at every 60s
            setInterval(() => {
                fetch('{{ route('heartbeat') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } });
            }, 60000);
            // Set theme-color meta
            document.querySelector('meta[name="theme-color"]').content = getComputedStyle(document.documentElement).getPropertyValue('--bg').trim() || '#f2f2f7';
        </script>
        @endauth
    </body>
</html>

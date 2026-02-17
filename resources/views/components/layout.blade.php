<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} — Inkwell</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: { DEFAULT: '#0b0b10', card: '#121218', border: '#1c1c28', hover: '#18181f' },
                        ink: { DEFAULT: '#6366f1', light: '#818cf8', dim: '#4f46e5', glow: 'rgba(99,102,241,0.15)' },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        serif: ['Lora', 'Georgia', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,600;1,400&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #2a2a38; border-radius: 2px; }
    </style>
</head>
<body class="h-full bg-dark text-gray-300" x-data="{ sidebarOpen: false }">

    <div class="flex h-full">

        {{-- Sidebar --}}
        <aside class="hidden lg:flex lg:flex-col w-60 bg-dark-card border-r border-dark-border">
            <div class="p-5 border-b border-dark-border">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-ink-glow rounded-lg flex items-center justify-center">
                        <svg class="w-4.5 h-4.5 text-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <div>
                        <h1 class="text-white font-semibold text-sm tracking-tight">Inkwell</h1>
                        <p class="text-[9px] text-gray-600 uppercase tracking-widest">AI Content Studio</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 p-3 space-y-0.5">
                @php
                    $nav = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['route' => 'articles', 'label' => 'Articles', 'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z'],
                        ['route' => 'articles.create', 'label' => 'Generate', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
                        ['route' => 'publish', 'label' => 'Publish', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12'],
                    ];
                @endphp
                @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs($item['route']) ? 'bg-ink-glow text-ink' : 'text-gray-500 hover:text-gray-300 hover:bg-dark-hover' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
                @endforeach
            </nav>
            <div class="p-3 border-t border-dark-border">
                <div class="flex items-center gap-2.5 px-3 py-2">
                    <div class="w-7 h-7 bg-ink-glow rounded-full flex items-center justify-center">
                        <span class="text-[10px] text-ink font-semibold">PS</span>
                    </div>
                    <div>
                        <p class="text-xs text-white font-medium">Priya Sharma</p>
                        <p class="text-[9px] text-gray-600">Editor-in-Chief</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Mobile overlay --}}
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-out duration-200" x-transition:leave="transition-opacity ease-in duration-150" class="fixed inset-0 bg-black/60 z-40 lg:hidden" @click="sidebarOpen = false"></div>
        <aside x-show="sidebarOpen" x-transition:enter="transition-transform ease-out duration-200" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition-transform ease-in duration-150" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="fixed inset-y-0 left-0 w-60 bg-dark-card border-r border-dark-border z-50 lg:hidden">
            <div class="p-5 border-b border-dark-border flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 bg-ink-glow rounded-lg flex items-center justify-center">
                        <svg class="w-4.5 h-4.5 text-ink" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    </div>
                    <h1 class="text-white font-semibold text-sm">Inkwell</h1>
                </div>
                <button @click="sidebarOpen = false" class="text-gray-500 hover:text-white"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
            </div>
            <nav class="p-3 space-y-0.5">
                @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm transition-colors {{ request()->routeIs($item['route']) ? 'bg-ink-glow text-ink' : 'text-gray-500 hover:text-gray-300 hover:bg-dark-hover' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
                @endforeach
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1 overflow-y-auto scrollbar-thin">
            <header class="lg:hidden flex items-center justify-between px-5 py-3 border-b border-dark-border">
                <button @click="sidebarOpen = true" class="text-gray-400 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="text-sm text-white font-medium">Inkwell</span>
                <div class="w-5"></div>
            </header>
            <div class="p-5 lg:p-8 max-w-7xl">
                {{ $slot }}
            </div>
        </main>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="en" x-data>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'AutoShip Pro' }} · AutoShip Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50" x-cloak>

<div class="flex h-screen overflow-hidden">

    {{-- ── Sidebar ──────────────────────────────────────── --}}
    <aside
        x-data="{ open: $persist(true).as('sidebar_open') }"
        :class="open ? 'w-64' : 'w-16'"
        class="flex flex-col flex-shrink-0 bg-slate-900 transition-all duration-300 overflow-hidden"
    >
        {{-- Logo --}}
        <div class="flex items-center gap-3 px-4 py-5 border-b border-slate-700/60 h-[72px]">
            <div class="flex-shrink-0 w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z
                           M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01
                           M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/>
                </svg>
            </div>
            <span x-show="open" x-transition.opacity class="font-display font-bold text-white text-lg tracking-tight whitespace-nowrap">
                AutoShip Pro
            </span>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 space-y-0.5 px-2">
            @php
                $nav = [
                    ['route'=>'dashboard',         'label'=>'Dashboard',     'icon'=>'home'],
                    ['route'=>'vehicles.index',    'label'=>'Vehicles',      'icon'=>'vehicle'],
                    ['route'=>'containers.index',  'label'=>'Containers',    'icon'=>'container'],
                    ['route'=>'parts.index',       'label'=>'Parts',         'icon'=>'parts'],
                    ['route'=>'buyers.index',      'label'=>'Buyers',        'icon'=>'users'],
                    ['route'=>'selections.index',  'label'=>'Selections',    'icon'=>'clipboard'],
                    ['route'=>'loading-lists.index','label'=>'Loading Lists','icon'=>'list'],
                ];
                $nav2 = [
                    ['route'=>'announcements.index','label'=>'Announcements','icon'=>'megaphone'],
                    ['route'=>'messages.index',    'label'=>'Messages',      'icon'=>'chat'],
                ];
            @endphp

            @foreach($nav as $item)
                <x-nav-link :route="$item['route']" :label="$item['label']" :icon="$item['icon']" />
            @endforeach

            <div class="my-2 border-t border-slate-700/50"></div>

            @foreach($nav2 as $item)
                <x-nav-link :route="$item['route']" :label="$item['label']" :icon="$item['icon']" />
            @endforeach

            @role('admin')
            <div class="my-2 border-t border-slate-700/50"></div>
            <x-nav-link route="admin.users.index" label="Users" icon="users" />
            <x-nav-link route="admin.cms.dashboard" label="Website CMS" icon="globe" />
            @endrole
        </nav>

        {{-- Footer / toggle --}}
        <div class="border-t border-slate-700/60 p-3 space-y-2">
            <button @click="open = !open"
                class="w-full flex items-center justify-center h-9 rounded-lg text-slate-400 hover:text-white hover:bg-slate-700/60 transition-colors">
                <svg class="w-5 h-5 transition-transform" :class="open ? '' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>

            <div x-show="open" class="flex items-center gap-3 px-2 py-2">
                <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white font-medium truncate">{{ auth()->user()->name }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs text-slate-400 hover:text-amber-400 transition-colors">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
            <div x-show="!open" class="flex justify-center">
                <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-white text-sm font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </aside>

    {{-- ── Main content ──────────────────────────────────── --}}
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">

        {{-- Topbar --}}
        <header class="flex-shrink-0 bg-white border-b border-gray-200 h-[72px] flex items-center px-6 gap-4">
            <h1 class="text-base font-semibold text-gray-900 flex-1">{{ $title ?? '' }}</h1>

            {{-- Flash --}}
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(()=>show=false,4000)"
                x-transition
                class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 text-sm px-3 py-1.5 rounded-lg">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(()=>show=false,5000)"
                class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 text-sm px-3 py-1.5 rounded-lg">
                {{ session('error') }}
            </div>
            @endif

            {{-- Notification bell --}}
            <a href="{{ route('messages.index') }}" class="relative w-9 h-9 flex items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @php $unread = auth()->user()->messages()->where('is_read',false)->count() @endphp
                @if($unread > 0)
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
                @endif
            </a>
        </header>

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en" x-data>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'My Portal' }} · AutoShip Pro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50" x-cloak>

<div class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside x-data="{ open: $persist(true).as('portal_sidebar') }"
           :class="open ? 'w-60' : 'w-16'"
           class="flex flex-col flex-shrink-0 bg-slate-900 transition-all duration-300 overflow-hidden">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-4 py-5 border-b border-slate-700/60 h-[72px]">
            <div class="flex-shrink-0 w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center shadow-sm">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/>
                </svg>
            </div>
            <div x-show="open" x-transition.opacity class="min-w-0">
                <p class="font-display font-bold text-white text-sm leading-tight whitespace-nowrap">AutoShip Pro</p>
                <p class="text-xs text-slate-400 whitespace-nowrap">Buyer Portal</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto py-4 space-y-0.5 px-2">
            @php
                $portalNav = [
                    ['route'=>'portal.dashboard',  'label'=>'Dashboard',   'icon'=>'home'],
                    ['route'=>'portal.vehicles',   'label'=>'My Vehicles', 'icon'=>'vehicle'],
                    ['route'=>'portal.documents',  'label'=>'Documents',   'icon'=>'docs'],
                    ['route'=>'portal.messages',   'label'=>'Messages',    'icon'=>'chat'],
                ];
            @endphp
            @foreach($portalNav as $item)
                @php $active = request()->routeIs($item['route'].'*') @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors
                          {{ $active ? 'bg-amber-500 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-700/60' }}">
                    <span class="flex-shrink-0 w-5 h-5">
                        @if($item['icon']==='home')
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        @elseif($item['icon']==='vehicle')
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/></svg>
                        @elseif($item['icon']==='docs')
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @elseif($item['icon']==='chat')
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        @endif
                    </span>
                    <span x-show="open" x-transition.opacity class="whitespace-nowrap">{{ $item['label'] }}</span>
                    @if($item['route']==='portal.messages')
                        @php $unread = auth()->user()->messages()->where('is_read',false)->count() @endphp
                        @if($unread > 0)
                        <span x-show="open" class="ml-auto text-xs bg-red-500 text-white rounded-full px-1.5 py-0.5 leading-none font-bold">{{ $unread }}</span>
                        @endif
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Footer --}}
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
                        <button type="submit" class="text-xs text-slate-400 hover:text-amber-400 transition-colors">Sign out</button>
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

    {{-- Main --}}
    <div class="flex flex-col flex-1 min-w-0 overflow-hidden">
        <header class="flex-shrink-0 bg-white border-b border-gray-200 h-[72px] flex items-center px-6 gap-4">
            <h1 class="text-base font-semibold text-gray-900 flex-1">{{ $title ?? '' }}</h1>
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(()=>show=false,4000)" x-transition
                 class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 text-sm px-3 py-1.5 rounded-lg">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(()=>show=false,5000)"
                 class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-700 text-sm px-3 py-1.5 rounded-lg">
                {{ session('error') }}
            </div>
            @endif
        </header>
        <main class="flex-1 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>

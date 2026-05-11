<x-portal-layout title="Dashboard">
<div class="p-6 space-y-6">

    {{-- Welcome --}}
    <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl p-6 text-white">
        <p class="text-slate-400 text-sm mb-1">Welcome back,</p>
        <h2 class="text-2xl font-bold">{{ $buyer->displayName() }}</h2>
        <p class="text-slate-400 text-xs mt-1">{{ $buyer->buyer_code }}</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @php
            $statuses = $vehicles->groupBy('status');
            $inTransit = $vehicles->filter(fn($v) => in_array($v->status,['loading','loaded','in_transit']));
        @endphp
        <div class="card p-5 text-center">
            <div class="text-3xl font-bold text-gray-900">{{ $vehicles->count() }}</div>
            <div class="text-xs text-gray-500 mt-1">Total Vehicles</div>
        </div>
        <div class="card p-5 text-center">
            <div class="text-3xl font-bold text-amber-500">{{ $inTransit->count() }}</div>
            <div class="text-xs text-gray-500 mt-1">In Transit</div>
        </div>
        <div class="card p-5 text-center">
            <div class="text-3xl font-bold text-indigo-600">{{ $containers->count() }}</div>
            <div class="text-xs text-gray-500 mt-1">Active Containers</div>
        </div>
        <div class="card p-5 text-center">
            <div class="text-3xl font-bold {{ $messages > 0 ? 'text-red-500' : 'text-gray-900' }}">{{ $messages }}</div>
            <div class="text-xs text-gray-500 mt-1">Unread Messages</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Recent Vehicles --}}
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="card-title">Recent Vehicles</h2>
                <a href="{{ route('portal.vehicles') }}" class="text-xs text-amber-600 hover:text-amber-700 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($vehicles->take(5) as $v)
                <a href="{{ route('portal.vehicles.show', $v) }}" class="flex items-center gap-3 px-5 py-3.5 hover:bg-gray-50 transition-colors">
                    @if($v->images->first())
                    <img src="{{ $v->images->first()->url() }}" class="w-12 h-9 object-cover rounded-lg flex-shrink-0 border border-gray-100">
                    @else
                    <div class="w-12 h-9 bg-gray-100 rounded-lg flex-shrink-0 flex items-center justify-center">
                        <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/></svg>
                    </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $v->full_name }}</p>
                        <p class="text-xs text-gray-400 font-mono">{{ $v->stock_number }}</p>
                    </div>
                    <x-status-badge :status="$v->status" type="vehicle" />
                </a>
                @empty
                <p class="px-5 py-8 text-center text-sm text-gray-400">No vehicles yet.</p>
                @endforelse
            </div>
        </div>

        {{-- Active Containers --}}
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="card-title">Active Containers</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($containers as $c)
                <a href="{{ route('portal.containers.show', $c) }}" class="flex items-center gap-3 px-5 py-3.5 hover:bg-gray-50 transition-colors">
                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 font-mono">{{ $c->container_number }}</p>
                        <p class="text-xs text-gray-400">{{ $c->origin_port }} → {{ $c->destination_port }}</p>
                    </div>
                    <div class="text-right text-xs text-gray-500">
                        @if($c->eta)<div>ETA {{ $c->eta->format('M j') }}</div>@endif
                        <x-status-badge :status="$c->status" type="container" />
                    </div>
                </a>
                @empty
                <p class="px-5 py-8 text-center text-sm text-gray-400">No active containers.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
</x-portal-layout>

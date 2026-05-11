<x-portal-layout :title="'Container ' . $container->container_number">
<div class="p-6 space-y-6">

    <a href="{{ route('portal.dashboard') }}" class="text-sm text-gray-400 hover:text-gray-600 transition-colors">← Dashboard</a>

    {{-- Header --}}
    <div class="card p-6">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="font-mono font-bold text-lg text-indigo-700">{{ $container->container_number }}</span>
                    <x-status-badge :status="$container->status" type="container" />
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded font-medium">{{ $container->container_type }}</span>
                </div>
                <div class="mt-2 text-sm text-gray-500">
                    <span class="font-medium text-gray-700">{{ $container->origin_port }}</span>
                    <span class="mx-2 text-gray-300">→</span>
                    <span class="font-medium text-gray-700">{{ $container->destination_port }}</span>
                    @if($container->vessel_name) <span class="ml-3">🚢 {{ $container->vessel_name }}</span>@endif
                </div>
            </div>
            @if($container->tracking_url)
            <a href="{{ $container->tracking_url }}" target="_blank" rel="noopener"
               class="btn-primary text-sm">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Track Shipment
            </a>
            @endif
        </div>

        <div class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-4 pt-5 border-t border-gray-100">
            @foreach(['Gate Cutoff'=>$container->gate_cutoff?->format('M j, Y'),'ETD'=>$container->etd?->format('M j, Y'),'ETA'=>$container->eta?->format('M j, Y'),'B/L Number'=>$container->bl_number] as $lbl=>$val)
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">{{ $lbl }}</p>
                <p class="text-sm font-semibold text-gray-700 mt-0.5">{{ $val ?? '—' }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- My vehicles in this container --}}
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="card-title">My Vehicles ({{ $myVehicles->count() }})</h2>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach($myVehicles as $v)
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
                @endforeach
            </div>
        </div>

        {{-- Loading list --}}
        @if($loadingList)
        <div class="card p-5">
            <h2 class="card-title mb-4">Loading List</h2>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">List Number</span>
                    <span class="font-mono font-semibold text-gray-800">{{ $loadingList->list_number }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Status</span>
                    <span class="capitalize text-sm font-medium text-gray-700">{{ $loadingList->status }}</span>
                </div>
                @if($loadingList->scheduled_date)
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Scheduled</span>
                    <span class="text-sm font-medium text-gray-700">{{ $loadingList->scheduled_date->format('M j, Y') }}</span>
                </div>
                @endif
                @if($loadingList->instructions)
                <div class="pt-3 border-t border-gray-100">
                    <p class="text-xs text-gray-400 mb-1">Instructions</p>
                    <p class="text-sm text-gray-600">{{ $loadingList->instructions }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Container photos --}}
        @if($container->images->count())
        <div class="card overflow-hidden lg:col-span-2">
            <div class="card-header"><h2 class="card-title">Container Photos</h2></div>
            <div class="p-4 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2">
                @foreach($container->images as $img)
                <div class="aspect-square rounded-lg overflow-hidden border border-gray-100 cursor-pointer"
                     x-data x-on:click="$dispatch('open-lightbox', '{{ $img->url() }}')">
                    <img src="{{ $img->url() }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-200">
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    {{-- Lightbox --}}
    <div x-data="{ src: null }" @open-lightbox.window="src = $event.detail" x-show="src" x-cloak
         class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4" @click="src=null">
        <img :src="src" class="max-w-full max-h-[90vh] rounded-xl shadow-2xl object-contain">
        <button @click="src=null" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/10 text-white flex items-center justify-center hover:bg-white/20">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

</div>
</x-portal-layout>

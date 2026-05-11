<x-portal-layout :title="$vehicle->full_name">
<div class="p-6 space-y-6">

    <a href="{{ route('portal.vehicles') }}" class="text-sm text-gray-400 hover:text-gray-600 transition-colors">← My Vehicles</a>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Left: details --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Header card --}}
            <div class="card p-6">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">{{ $vehicle->full_name }}</h1>
                        <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $vehicle->stock_number }}</p>
                    </div>
                    <x-status-badge :status="$vehicle->status" type="vehicle" />
                </div>
                <div class="mt-5 grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    @foreach(['VIN'=>$vehicle->vin,'Color'=>$vehicle->color,'Fuel'=>$vehicle->fuel_type,'Transmission'=>$vehicle->transmission,'Mileage'=>$vehicle->mileage ? number_format($vehicle->mileage).' mi' : null,'Destination'=>$vehicle->destination_port] as $lbl=>$val)
                    @if($val)
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wide">{{ $lbl }}</p>
                        <p class="font-medium text-gray-800 font-mono text-xs mt-0.5">{{ $val }}</p>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

            {{-- Photos --}}
            @if($vehicle->images->count())
            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="card-title">Photos ({{ $vehicle->images->count() }})</h2></div>
                <div class="p-4 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2">
                    @foreach($vehicle->images as $img)
                    <div class="aspect-square rounded-lg overflow-hidden border border-gray-100 cursor-pointer"
                         x-data x-on:click="$dispatch('open-lightbox', '{{ $img->url() }}')">
                        <img src="{{ $img->url() }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-200">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Status history --}}
            @if($vehicle->statusLogs->count())
            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="card-title">Status History</h2></div>
                <div class="divide-y divide-gray-50">
                    @foreach($vehicle->statusLogs as $log)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <div class="w-2 h-2 rounded-full bg-amber-400 flex-shrink-0"></div>
                        <div class="flex-1">
                            <span class="text-sm font-medium text-gray-700 capitalize">{{ str_replace('_',' ',$log->status) }}</span>
                            @if($log->notes)<span class="text-xs text-gray-400 ml-2">{{ $log->notes }}</span>@endif
                        </div>
                        <span class="text-xs text-gray-400 flex-shrink-0">{{ $log->created_at->format('M j, Y') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Right: container + condition report --}}
        <div class="space-y-5">

            {{-- Container --}}
            @php $container = $vehicle->activeContainer->first() @endphp
            @if($container)
            <div class="card p-5">
                <h2 class="card-title mb-4">Container</h2>
                <a href="{{ route('portal.containers.show', $container) }}"
                   class="flex items-center gap-3 p-3 rounded-xl bg-indigo-50 hover:bg-indigo-100 transition-colors">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <p class="font-mono font-semibold text-indigo-700 text-sm">{{ $container->container_number }}</p>
                        <p class="text-xs text-indigo-500">{{ $container->origin_port }} → {{ $container->destination_port }}</p>
                    </div>
                </a>
                <div class="mt-4 grid grid-cols-2 gap-3 text-xs">
                    @foreach(['ETD'=>$container->etd?->format('M j, Y'),'ETA'=>$container->eta?->format('M j, Y')] as $lbl=>$val)
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p class="text-gray-400 uppercase tracking-wide mb-0.5">{{ $lbl }}</p>
                        <p class="font-semibold text-gray-700">{{ $val ?? '—' }}</p>
                    </div>
                    @endforeach
                </div>
                @if($container->tracking_url)
                <a href="{{ $container->tracking_url }}" target="_blank" rel="noopener"
                   class="mt-3 flex items-center gap-2 text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Track Shipment
                </a>
                @endif
            </div>
            @endif

            {{-- Condition report --}}
            @if($vehicle->conditionReport)
            @php $cr = $vehicle->conditionReport @endphp
            <div class="card p-5">
                <h2 class="card-title mb-4">Condition Report</h2>
                <div class="space-y-2 text-sm">
                    @foreach(['Overall'=>$cr->overall_condition,'Engine'=>$cr->engine_condition,'Body'=>$cr->body_condition] as $lbl=>$val)
                    @if($val)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500">{{ $lbl }}</span>
                        <span class="font-semibold capitalize text-gray-800">{{ $val }}</span>
                    </div>
                    @endif
                    @endforeach
                    @if($cr->notes)
                    <p class="text-xs text-gray-500 pt-2 border-t border-gray-100">{{ $cr->notes }}</p>
                    @endif
                </div>
            </div>
            @endif

            {{-- Message about this vehicle --}}
            <div class="card p-5">
                <h2 class="card-title mb-3">Ask About This Vehicle</h2>
                <a href="{{ route('portal.messages') }}?vehicle={{ $vehicle->id }}"
                   class="btn-secondary w-full justify-center text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    Send a Message
                </a>
            </div>
        </div>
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

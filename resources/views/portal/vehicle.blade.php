<x-portal-layout :title="$vehicle->full_name">

{{-- Slideshow lightbox --}}
<div x-data="{
        images: [],
        index: 0,
        get src()   { return this.images[this.index] ?? null },
        get multi() { return this.images.length > 1 },
        open(imgs, i) { this.images = imgs; this.index = i; },
        close() { this.images = []; this.index = 0; },
        prev() { this.index = (this.index - 1 + this.images.length) % this.images.length; },
        next() { this.index = (this.index + 1) % this.images.length; },
     }"
     @open-lightbox.window="open($event.detail.images, $event.detail.index)"
     @keydown.escape.window="close()"
     @keydown.arrow-left.window="if(src) prev()"
     @keydown.arrow-right.window="if(src) next()"
     x-show="src"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     style="display:none"
     class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4"
     @click.self="close()">
    <button @click="prev()" x-show="multi"
            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/10 hover:bg-white/25 text-white rounded-full flex items-center justify-center transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <img :src="src" class="max-w-full max-h-[85vh] rounded-xl shadow-2xl object-contain select-none">
    <button @click="next()" x-show="multi"
            class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/10 hover:bg-white/25 text-white rounded-full flex items-center justify-center transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </button>
    <button @click="close()"
            class="absolute top-4 right-4 w-10 h-10 bg-white/10 hover:bg-white/25 text-white rounded-full flex items-center justify-center transition-colors">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div x-show="multi" class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/60 text-sm tabular-nums">
        <span x-text="index + 1"></span> / <span x-text="images.length"></span>
    </div>
</div>

<div class="p-6 space-y-6">

    <a href="{{ route('portal.vehicles') }}"
       class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-700 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        My Vehicles
    </a>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- ── Left column ────────────────────────────────── --}}
        <div class="xl:col-span-2 space-y-6">

            {{-- Header card --}}
            <div class="card p-6">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $vehicle->full_name }}</h1>
                        <p class="text-xs text-gray-400 font-mono mt-1">Stock# {{ $vehicle->stock_number }}</p>
                    </div>
                    <x-status-badge :status="$vehicle->status" type="vehicle" />
                </div>
                <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach([
                        'VIN'          => $vehicle->vin,
                        'Color'        => $vehicle->color,
                        'Fuel Type'    => $vehicle->fuel_type,
                        'Transmission' => $vehicle->transmission,
                        'Mileage'      => $vehicle->mileage ? number_format($vehicle->mileage).' mi' : null,
                        'Destination'  => $vehicle->destination_port,
                    ] as $lbl => $val)
                    @if($val)
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">{{ $lbl }}</p>
                        <p class="font-semibold text-gray-800 text-sm break-all">{{ $val }}</p>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>

            {{-- Photos --}}
            @if($vehicle->images->count())
            @php $allImgs = $vehicle->images->map(fn($i) => $i->url())->values() @endphp
            <div class="card overflow-hidden">
                <div class="card-header">
                    <h2 class="card-title">Photos</h2>
                    <span class="text-xs text-gray-400">{{ $vehicle->images->count() }} photo{{ $vehicle->images->count() !== 1 ? 's' : '' }}</span>
                </div>
                <div class="p-4 space-y-3">
                    {{-- Hero image --}}
                    <div class="aspect-video rounded-xl overflow-hidden cursor-zoom-in"
                         data-images="{{ json_encode($allImgs) }}"
                         @click="$dispatch('open-lightbox', { images: JSON.parse($el.dataset.images), index: 0 })">
                        <img src="{{ $vehicle->images->first()->url() }}"
                             class="h-full w-full object-cover hover:scale-[1.02] transition-transform duration-300">
                    </div>
                    {{-- Thumbnails --}}
                    @if($vehicle->images->count() > 1)
                    <div class="grid grid-cols-5 sm:grid-cols-7 gap-2">
                        @foreach($vehicle->images as $i => $img)
                        <div class="aspect-square rounded-lg overflow-hidden border-2 border-transparent hover:border-amber-400 cursor-zoom-in transition-all"
                             data-images="{{ json_encode($allImgs) }}"
                             @click="$dispatch('open-lightbox', { images: JSON.parse($el.dataset.images), index: {{ $i }} })">
                            <img src="{{ $img->url() }}" class="w-full h-full object-cover">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Condition Report --}}
            @if($vehicle->conditionReport)
            @php
                $cr = $vehicle->conditionReport;
                $conditionStyle = fn($r) => match($r) {
                    'good'      => 'bg-green-50  border-green-200  text-green-700',
                    'excellent' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                    'fair'      => 'bg-amber-50  border-amber-200  text-amber-700',
                    'poor'      => 'bg-orange-50 border-orange-200 text-orange-700',
                    'damaged'   => 'bg-red-50    border-red-200    text-red-700',
                    default     => 'bg-gray-50   border-gray-200   text-gray-600',
                };
            @endphp
            <div class="card overflow-hidden">
                <div class="card-header">
                    <h2 class="card-title">Condition Report</h2>
                    @if($cr->inspected_at)
                    <span class="text-xs text-gray-400">
                        {{ $cr->inspected_at->format('M j, Y') }}
                        @if($cr->inspector) · {{ $cr->inspector->name }}@endif
                    </span>
                    @endif
                </div>
                <div class="p-6 space-y-7">

                    {{-- Condition ratings --}}
                    @php
                        $ratings = array_filter([
                            'Engine'       => $cr->engine_condition,
                            'Transmission' => $cr->transmission_condition,
                            'Body'         => $cr->body_condition,
                            'Interior'     => $cr->interior_condition,
                        ]);
                    @endphp
                    @if($ratings)
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Condition Ratings</p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($ratings as $lbl => $val)
                            <div class="rounded-xl border p-3 text-center {{ $conditionStyle($val) }}">
                                <p class="text-xs opacity-60 uppercase tracking-wide mb-1">{{ $lbl }}</p>
                                <p class="font-bold capitalize text-sm">{{ $val }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Damage areas --}}
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Damage Areas</p>
                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                            @foreach([
                                'Front'        => $cr->front_damage,
                                'Rear'         => $cr->rear_damage,
                                'Left'         => $cr->left_damage,
                                'Right'        => $cr->right_damage,
                                'Top'          => $cr->top_damage,
                                'Undercarriage'=> $cr->undercarriage_damage,
                            ] as $area => $damaged)
                            <div class="rounded-xl border p-3 text-center {{ $damaged ? 'bg-red-50 border-red-200' : 'bg-green-50 border-green-200' }}">
                                @if($damaged)
                                <svg class="w-5 h-5 text-red-400 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                </svg>
                                <p class="text-xs font-semibold text-red-600">{{ $area }}</p>
                                <p class="text-xs text-red-400 mt-0.5">Damage</p>
                                @else
                                <svg class="w-5 h-5 text-green-400 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-xs font-semibold text-green-600">{{ $area }}</p>
                                <p class="text-xs text-green-400 mt-0.5">Clear</p>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Checklist --}}
                    @php
                        $checks = array_filter([
                            'Windshield OK'   => !$cr->windshield_cracked,
                            'Windows OK'      => $cr->windows_ok,
                            'Battery Present' => $cr->battery_present,
                            'Spare Tire'      => $cr->spare_tire_present,
                            'Airbag Deployed' => $cr->airbag_deployed,
                        ], fn($v) => !is_null($v));
                    @endphp
                    @if($checks || $cr->key_count !== null)
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-3">Checklist</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-2.5 gap-x-6">
                            @foreach($checks as $label => $ok)
                            <div class="flex items-center gap-2.5">
                                @if($ok)
                                <span class="w-5 h-5 rounded-full bg-green-100 flex items-center justify-center shrink-0">
                                    <svg class="w-3 h-3 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <span class="text-sm text-gray-700">{{ $label }}</span>
                                @else
                                <span class="w-5 h-5 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                                    <svg class="w-3 h-3 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                </span>
                                <span class="text-sm text-gray-500">{{ $label }}</span>
                                @endif
                            </div>
                            @endforeach
                            @if($cr->key_count !== null)
                            <div class="flex items-center gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                                    <svg class="w-3 h-3 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </span>
                                <span class="text-sm text-gray-700">{{ $cr->key_count }} Key{{ $cr->key_count !== 1 ? 's' : '' }} included</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Damage description --}}
                    @if($cr->damage_description)
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Damage Description</p>
                        <div class="bg-red-50 border border-red-100 rounded-xl p-4 text-sm text-red-800 leading-relaxed">
                            {{ $cr->damage_description }}
                        </div>
                    </div>
                    @endif

                    {{-- Inspector notes --}}
                    @if($cr->inspector_notes)
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-widest mb-2">Inspector Notes</p>
                        <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 text-sm text-gray-700 leading-relaxed">
                            {{ $cr->inspector_notes }}
                        </div>
                    </div>
                    @endif

                </div>
            </div>
            @endif

            {{-- Status timeline --}}
            @if($vehicle->statusLogs->count())
            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="card-title">Status History</h2></div>
                <div class="p-6">
                    <ol class="relative border-l-2 border-gray-100 space-y-6 ml-2">
                        @foreach($vehicle->statusLogs as $log)
                        <li class="pl-7 relative">
                            <span class="absolute -left-2.25 top-1 w-4 h-4 rounded-full border-2 border-amber-400 bg-white flex items-center justify-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                            </span>
                            <div class="flex items-start justify-between gap-3 flex-wrap">
                                <div>
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        @if($log->from_status)
                                        <span class="text-xs text-gray-400 capitalize">{{ str_replace('_', ' ', $log->from_status) }}</span>
                                        <svg class="w-3 h-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        @endif
                                        <span class="text-sm font-semibold text-gray-800 capitalize">{{ str_replace('_', ' ', $log->to_status) }}</span>
                                    </div>
                                    @if($log->note)
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $log->note }}</p>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-400 shrink-0">{{ $log->created_at->format('M j, Y') }}</p>
                            </div>
                        </li>
                        @endforeach
                    </ol>
                </div>
            </div>
            @endif

        </div>

        {{-- ── Right sidebar ───────────────────────────────── --}}
        <div class="space-y-5">

            {{-- Active shipment --}}
            @php $container = $vehicle->activeContainer->first() @endphp
            @if($container)
            <div class="card p-5">
                <h2 class="card-title mb-4">Active Shipment</h2>
                <a href="{{ route('portal.containers.show', $container) }}"
                   class="flex items-center gap-3 p-3 rounded-xl bg-indigo-50 hover:bg-indigo-100 transition-colors">
                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <p class="font-mono font-bold text-indigo-700 text-sm">{{ $container->container_number }}</p>
                        <p class="text-xs text-indigo-400">{{ $container->origin_port }} → {{ $container->destination_port }}</p>
                    </div>
                </a>
                <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                    @foreach(['ETD' => $container->etd, 'ETA' => $container->eta] as $lbl => $date)
                    <div class="bg-gray-50 rounded-xl p-3">
                        <p class="text-gray-400 uppercase tracking-wide mb-0.5">{{ $lbl }}</p>
                        <p class="font-bold text-gray-700">{{ $date?->format('M j, Y') ?? '—' }}</p>
                    </div>
                    @endforeach
                </div>
                @if($container->vessel_name)
                <div class="mt-2 bg-gray-50 rounded-xl p-3 text-xs">
                    <p class="text-gray-400 uppercase tracking-wide mb-0.5">Vessel</p>
                    <p class="font-semibold text-gray-700">{{ $container->vessel_name }}</p>
                </div>
                @endif
                @if($container->tracking_url)
                <a href="{{ $container->tracking_url }}" target="_blank" rel="noopener"
                   class="mt-3 flex items-center justify-center gap-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl py-2.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Track Shipment
                </a>
                @endif
            </div>
            @endif

            {{-- Vehicle details --}}
            <div class="card p-5">
                <h2 class="card-title mb-4">Vehicle Details</h2>
                <dl class="space-y-2.5">
                    @foreach([
                        'Title Status'  => $vehicle->title_status,
                        'Title Number'  => $vehicle->title_number,
                        'Auction'       => $vehicle->auction_name,
                        'Auction Lot'   => $vehicle->auction_lot,
                        'Purchase Date' => $vehicle->purchase_date?->format('M j, Y'),
                        'Origin'        => $vehicle->origin_location,
                    ] as $lbl => $val)
                    @if($val)
                    <div class="flex justify-between items-baseline gap-2 text-sm">
                        <dt class="text-gray-400 shrink-0">{{ $lbl }}</dt>
                        <dd class="font-medium text-gray-700 text-right">{{ $val }}</dd>
                    </div>
                    @endif
                    @endforeach
                </dl>
                <div class="mt-4 pt-4 border-t border-gray-100 grid grid-cols-2 gap-2">
                    @foreach([
                        'Has Keys'       => $vehicle->has_keys,
                        'Has Title'      => $vehicle->has_title,
                        'Vehicle Runs'   => $vehicle->is_running,
                        'Cat. Converter' => $vehicle->catalytic_converter_present,
                    ] as $lbl => $val)
                    <div class="flex items-center gap-1.5 text-xs {{ $val ? 'text-green-700' : 'text-gray-400' }}">
                        @if($val)
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        @else
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        @endif
                        {{ $lbl }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Ask a question --}}
            <div class="card p-5">
                <h2 class="card-title mb-1">Questions?</h2>
                <p class="text-sm text-gray-500 mb-4">Need more information about this vehicle?</p>
                <a href="{{ route('portal.messages') }}?vehicle={{ $vehicle->id }}"
                   class="btn-secondary w-full justify-center text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    Send a Message
                </a>
            </div>

        </div>
    </div>
</div>
</x-portal-layout>

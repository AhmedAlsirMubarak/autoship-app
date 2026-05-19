<x-portal-layout title="My Vehicles">
<div class="p-6 space-y-4">

    @if($vehicles->isEmpty())
    <div class="card p-16 text-center text-gray-400">
        <svg class="w-14 h-14 mx-auto mb-4 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/>
        </svg>
        <p class="text-lg font-semibold text-gray-500 mb-1">No vehicles yet</p>
        <p class="text-sm">Your assigned vehicles will appear here once they are added to your account.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($vehicles as $v)
        <a href="{{ route('portal.vehicles.show', $v) }}"
           class="card overflow-hidden group hover:shadow-lg hover:-translate-y-0.5 border border-gray-100 transition-all duration-200">

            {{-- Photo --}}
            <div class="relative aspect-video bg-gray-100 overflow-hidden">
                @if($v->images->first())
                <img src="{{ $v->images->first()->url() }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                <div class="w-full h-full flex flex-col items-center justify-center gap-2">
                    <svg class="w-10 h-10 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/>
                    </svg>
                    <span class="text-xs text-gray-300">No photo</span>
                </div>
                @endif

                {{-- Status badge overlay --}}
                <div class="absolute top-2.5 left-2.5">
                    <x-status-badge :status="$v->status" type="vehicle" />
                </div>

                {{-- Image count --}}
                @if($v->images->count() > 1)
                <div class="absolute bottom-2 right-2 bg-black/50 text-white text-xs rounded-lg px-2 py-0.5 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $v->images->count() }}
                </div>
                @endif
            </div>

            {{-- Info --}}
            <div class="p-4">
                <div class="mb-3">
                    <p class="font-bold text-gray-900 text-base leading-tight">{{ $v->full_name }}</p>
                    <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $v->stock_number }}</p>
                </div>

                <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs text-gray-600">
                    <div>
                        <span class="text-gray-400">VIN </span>
                        <span class="font-mono text-gray-600">{{ Str::substr($v->vin, 0, 8) }}…</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Color </span>
                        <span>{{ $v->color ?? '—' }}</span>
                    </div>
                    @if($v->mileage)
                    <div>
                        <span class="text-gray-400">Mileage </span>
                        <span>{{ number_format($v->mileage) }} mi</span>
                    </div>
                    @endif
                    @if($v->fuel_type)
                    <div>
                        <span class="text-gray-400">Fuel </span>
                        <span>{{ $v->fuel_type }}</span>
                    </div>
                    @endif
                </div>

                {{-- Container badge --}}
                @if($v->activeContainer->first())
                @php $cnt = $v->activeContainer->first() @endphp
                <div class="mt-3 flex items-center gap-2 text-xs bg-indigo-50 text-indigo-700 rounded-lg px-2.5 py-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span class="font-mono font-semibold">{{ $cnt->container_number }}</span>
                    @if($cnt->eta)
                    <span class="text-indigo-400 ml-auto">ETA {{ $cnt->eta->format('M j') }}</span>
                    @endif
                </div>
                @else
                <div class="mt-3 flex items-center gap-2 text-xs text-gray-400 bg-gray-50 rounded-lg px-2.5 py-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Not yet shipped
                </div>
                @endif

                {{-- Condition report indicator --}}
                @if($v->conditionReport)
                <div class="mt-2 flex items-center gap-1.5 text-xs text-green-600">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Condition report available
                </div>
                @endif
            </div>
        </a>
        @endforeach
    </div>
    @endif

</div>
</x-portal-layout>

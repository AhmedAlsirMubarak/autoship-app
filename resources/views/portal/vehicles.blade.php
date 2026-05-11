<x-portal-layout title="My Vehicles">
<div class="p-6 space-y-4">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($vehicles as $v)
        <a href="{{ route('portal.vehicles.show', $v) }}"
           class="card overflow-hidden group hover:shadow-md hover:border-amber-200 border border-gray-100 transition-all">
            {{-- Photo --}}
            <div class="aspect-video bg-gray-100 overflow-hidden">
                @if($v->images->first())
                <img src="{{ $v->images->first()->url() }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/></svg>
                </div>
                @endif
            </div>
            {{-- Info --}}
            <div class="p-4">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $v->full_name }}</p>
                        <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $v->stock_number }}</p>
                    </div>
                    <x-status-badge :status="$v->status" type="vehicle" />
                </div>
                <div class="grid grid-cols-2 gap-x-3 gap-y-1 text-xs text-gray-500 mt-3">
                    <span><span class="text-gray-400">VIN</span> <span class="font-mono text-gray-600">{{ Str::substr($v->vin,0,8) }}…</span></span>
                    <span><span class="text-gray-400">Color</span> {{ $v->color ?? '—' }}</span>
                    @if($v->activeContainer->first())
                    <span class="col-span-2 text-indigo-600 font-medium">📦 {{ $v->activeContainer->first()->container_number }}</span>
                    @endif
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full card p-16 text-center text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/></svg>
            No vehicles assigned to your account yet.
        </div>
        @endforelse
    </div>

</div>
</x-portal-layout>

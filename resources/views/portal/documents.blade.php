<x-portal-layout title="Documents">
<div class="p-6 space-y-6">

    {{-- Loading Lists --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Loading Lists</h2>
            <span class="text-xs text-gray-400">{{ $loadingLists->count() }} document(s)</span>
        </div>
        @if($loadingLists->count())
        <div class="divide-y divide-gray-50">
            @foreach($loadingLists as $ll)
            <div class="flex items-center gap-4 px-5 py-4">
                <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 font-mono text-sm">{{ $ll->list_number }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        Container <span class="font-medium text-gray-600">{{ $ll->container->container_number }}</span>
                        @if($ll->scheduled_date) · {{ $ll->scheduled_date->format('M j, Y') }}@endif
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-600 capitalize">{{ $ll->status }}</span>
                    <a href="{{ route('portal.containers.show', $ll->container) }}"
                       class="text-xs text-amber-600 hover:text-amber-700 font-medium">View Container →</a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="px-5 py-10 text-center text-sm text-gray-400">No loading lists yet.</p>
        @endif
    </div>

    {{-- Condition Reports --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Condition Reports</h2>
            <span class="text-xs text-gray-400">{{ $vehicles->count() }} report(s)</span>
        </div>
        @if($vehicles->count())
        <div class="divide-y divide-gray-50">
            @foreach($vehicles as $v)
            @php $cr = $v->conditionReport @endphp
            <div class="flex items-center gap-4 px-5 py-4">
                <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-gray-800 text-sm">{{ $v->full_name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5 font-mono">{{ $v->stock_number }}</p>
                </div>
                <div class="text-right text-xs text-gray-500">
                    <div class="capitalize font-medium text-gray-700">{{ $cr->overall_condition ?? '—' }}</div>
                    <div class="text-gray-400 mt-0.5">{{ $cr->created_at->format('M j, Y') }}</div>
                </div>
                <a href="{{ route('portal.vehicles.show', $v) }}"
                   class="text-xs text-amber-600 hover:text-amber-700 font-medium whitespace-nowrap">View →</a>
            </div>
            @endforeach
        </div>
        @else
        <p class="px-5 py-10 text-center text-sm text-gray-400">No condition reports yet.</p>
        @endif
    </div>

</div>
</x-portal-layout>

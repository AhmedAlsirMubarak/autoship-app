<x-app-layout :title="$loadingList->list_number">
    <div class="p-6 max-w-4xl space-y-4">
        <div class="card">
            <div class="card-header">
                <div>
                    <p class="text-xs font-mono text-amber-600 font-bold">{{ $loadingList->list_number }}</p>
                    <h2 class="card-title">Loading List — {{ $loadingList->container->container_number }}</h2>
                </div>
                <div class="flex gap-2 items-center">
                    <x-status-badge :status="$loadingList->status" />
                    <a href="{{ route('loading-lists.edit',$loadingList) }}" class="btn-secondary text-xs">Edit</a>
                    <button onclick="window.print()" class="btn-secondary text-xs">Print</button>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y divide-gray-100">
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Container</p><p class="text-sm font-mono font-bold text-indigo-700">{{ $loadingList->container->container_number }}</p></div>
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Route</p><p class="text-sm font-semibold">{{ $loadingList->container->origin_port }} → {{ $loadingList->container->destination_port }}</p></div>
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Scheduled</p><p class="text-sm font-semibold">{{ $loadingList->scheduled_date?->format('M j, Y') ?? '—' }}</p></div>
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Vehicles</p><p class="text-sm font-semibold">{{ $loadingList->container->vehicles->count() }}</p></div>
            </div>
            @if($loadingList->instructions)
            <div class="px-5 py-4 border-t border-gray-100">
                <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Loading Instructions</p>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $loadingList->instructions }}</p>
            </div>
            @endif
        </div>

        <div class="table-wrap">
            <div class="card-header"><h3 class="card-title">Vehicles to Load</h3></div>
            <table class="table-base">
                <thead><tr>
                    <th class="table-th">#</th>
                    <th class="table-th">Stock #</th>
                    <th class="table-th">Vehicle</th>
                    <th class="table-th">VIN</th>
                    <th class="table-th">Buyer</th>
                    <th class="table-th">Keys</th>
                    <th class="table-th">Running</th>
                </tr></thead>
                <tbody>
                @forelse($loadingList->container->vehicles as $i => $v)
                    <tr class="table-tr">
                        <td class="table-td text-gray-400 text-xs">{{ $i+1 }}</td>
                        <td class="table-td"><a href="{{ route('vehicles.show',$v) }}" class="font-mono text-xs text-indigo-700 font-bold hover:underline">{{ $v->stock_number }}</a></td>
                        <td class="table-td font-medium text-gray-800">{{ $v->year }} {{ $v->make }} {{ $v->model }}</td>
                        <td class="table-td font-mono text-xs text-gray-500">{{ $v->vin }}</td>
                        <td class="table-td text-gray-600">{{ $v->buyer?->company_name ?? '—' }}</td>
                        <td class="table-td">
                            @if($v->has_keys)<span class="badge-green badge">Yes</span>@else<span class="badge-red badge">No</span>@endif
                        </td>
                        <td class="table-td">
                            @if($v->is_running)<span class="badge-green badge">Yes</span>@else<span class="badge-red badge">No</span>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="table-td text-center text-gray-400 py-8">No vehicles assigned to this container.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

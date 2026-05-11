<x-app-layout title="Dashboard">
<div class="p-6 space-y-6">

    {{-- KPI Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-4">
        <x-stat-card label="Total Vehicles"      value="{{ $stats['vehicles'] }}"             color="blue">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/></svg>
        </x-stat-card>
        <x-stat-card label="In Transit"          value="{{ $stats['in_transit'] }}"           color="sky">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 20l1.3-3.9A4 4 0 017.6 14h8.8a4 4 0 014.3 2.1L22 20M12 14V4M8 8h8"/></svg>
        </x-stat-card>
        <x-stat-card label="Awaiting Inspection" value="{{ $stats['pending_inspection'] }}"   color="amber">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        </x-stat-card>
        <x-stat-card label="Delivered This Month" value="{{ $stats['delivered_month'] }}"      color="green">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </x-stat-card>
        <x-stat-card label="Active Containers"   value="{{ $stats['active_containers'] }}"   color="indigo">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
        </x-stat-card>
        <x-stat-card label="Buyers"              value="{{ $stats['buyers'] }}"               color="purple">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </x-stat-card>
        <x-stat-card label="Pending Selections"  value="{{ $stats['pending_selections'] }}"  color="orange">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
        </x-stat-card>
    </div>

    {{-- Charts + Quick Actions --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Vehicle status breakdown --}}
        <div class="card p-5">
            <h2 class="card-title mb-4">Vehicles by Status</h2>
            @php $maxCount = max($byStatus->max() ?? 0, 1) @endphp
            <div class="space-y-2">
                @foreach($byStatus as $status => $count)
                <div class="flex items-center gap-3">
                    <x-status-badge :status="$status" class="w-28 justify-center text-center" />
                    <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                        <div class="h-2 rounded-full bg-amber-400 transition-all duration-500"
                            style="width: {{ round($count / $maxCount * 100) }}%"></div>
                    </div>
                    <span class="text-sm font-semibold text-gray-700 w-6 text-right">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Container status --}}
        <div class="card p-5">
            <h2 class="card-title mb-4">Containers by Status</h2>
            <div class="space-y-3">
                @forelse($containersByStatus as $status => $count)
                <div class="flex items-center justify-between">
                    <x-status-badge :status="$status" type="container" />
                    <span class="text-sm font-bold text-gray-800">{{ $count }}</span>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">No containers yet</p>
                @endforelse
            </div>
        </div>

        {{-- Quick actions --}}
        <div class="card p-5">
            <h2 class="card-title mb-4">Quick Actions</h2>
            <div class="space-y-2">
                @foreach([
                    ['route'=>'vehicles.create',    'label'=>'Add Vehicle',       'color'=>'amber'],
                    ['route'=>'containers.create',  'label'=>'New Container',     'color'=>'indigo'],
                    ['route'=>'buyers.create',      'label'=>'Add Buyer',         'color'=>'purple'],
                    ['route'=>'announcements.create','label'=>'Post Announcement','color'=>'green'],
                ] as $action)
                <a href="{{ route($action['route']) }}"
                    class="flex items-center gap-3 p-3 rounded-lg border border-gray-100 hover:border-{{ $action['color'] }}-300 hover:bg-{{ $action['color'] }}-50 transition-all group">
                    <div class="w-8 h-8 bg-{{ $action['color'] }}-100 rounded-lg flex items-center justify-center group-hover:bg-{{ $action['color'] }}-200 transition-colors">
                        <svg class="w-4 h-4 text-{{ $action['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700">{{ $action['label'] }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Vehicles --}}
    <div class="table-wrap">
        <div class="card-header">
            <h2 class="card-title">Recent Vehicles</h2>
            <a href="{{ route('vehicles.index') }}" class="text-xs text-amber-600 hover:text-amber-700 font-medium">View all →</a>
        </div>
        <table class="table-base">
            <thead>
                <tr>
                    <th class="table-th">Stock #</th>
                    <th class="table-th">Vehicle</th>
                    <th class="table-th">Buyer</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Added</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recent as $v)
                <tr class="table-tr cursor-pointer" onclick="window.location='{{ route('vehicles.show',$v) }}'">
                    <td class="table-td">
                        <span class="font-mono text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded">
                            {{ $v->stock_number }}
                        </span>
                    </td>
                    <td class="table-td font-medium text-gray-800">{{ $v->full_name }}</td>
                    <td class="table-td text-gray-500 text-sm">{{ $v->buyer?->company_name ?? '—' }}</td>
                    <td class="table-td"><x-status-badge :status="$v->status" /></td>
                    <td class="table-td text-gray-400 text-xs">{{ $v->created_at->format('M j, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="table-td text-center text-gray-400 py-10">No vehicles yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</x-app-layout>

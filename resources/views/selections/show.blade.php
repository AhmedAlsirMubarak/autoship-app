<x-app-layout :title="$selection->selection_code">
    <div class="p-6 space-y-4 max-w-4xl">
        {{-- Header card --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <p class="text-xs font-mono text-amber-600 font-bold">{{ $selection->selection_code }}</p>
                    <h2 class="card-title">{{ $selection->buyer->company_name }}</h2>
                </div>
                <div class="flex items-center gap-2">
                    <x-status-badge :status="$selection->status" />
                    @if($selection->status === 'submitted')
                        <form method="POST" action="{{ route('selections.approve',$selection) }}">
                            @csrf
                            <button class="btn-primary text-xs">Approve</button>
                        </form>
                    @endif
                    <a href="{{ route('selections.edit',$selection) }}" class="btn-secondary text-xs">Edit</a>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-y divide-gray-100">
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Created</p><p class="text-sm font-semibold">{{ $selection->created_at->format('M j, Y') }}</p></div>
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Created By</p><p class="text-sm font-semibold">{{ $selection->creator->name }}</p></div>
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Vehicles</p><p class="text-sm font-semibold">{{ $selection->vehicles->count() }}</p></div>
                <div class="px-4 py-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Approved</p><p class="text-sm font-semibold">{{ $selection->approved_at?->format('M j, Y') ?? '—' }}</p></div>
            </div>
            @if($selection->buyer_notes || $selection->admin_notes)
            <div class="grid grid-cols-1 md:grid-cols-2 divide-x divide-t divide-gray-100">
                @if($selection->buyer_notes)
                <div class="px-5 py-3">
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Buyer Notes</p>
                    <p class="text-sm text-gray-700">{{ $selection->buyer_notes }}</p>
                </div>
                @endif
                @if($selection->admin_notes)
                <div class="px-5 py-3">
                    <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Admin Notes</p>
                    <p class="text-sm text-gray-700">{{ $selection->admin_notes }}</p>
                </div>
                @endif
            </div>
            @endif
        </div>

        {{-- Vehicles --}}
        <div class="table-wrap">
            <div class="card-header"><h3 class="card-title">Vehicles in this Selection</h3></div>
            <table class="table-base">
                <thead><tr>
                    <th class="table-th">Stock #</th>
                    <th class="table-th">Vehicle</th>
                    <th class="table-th">VIN</th>
                    <th class="table-th">Buyer</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Condition</th>
                </tr></thead>
                <tbody>
                @forelse($selection->vehicles as $v)
                    <tr class="table-tr">
                        <td class="table-td"><a href="{{ route('vehicles.show',$v) }}" class="font-mono text-xs text-indigo-700 font-bold hover:underline">{{ $v->stock_number }}</a></td>
                        <td class="table-td font-medium text-gray-800">{{ $v->year }} {{ $v->make }} {{ $v->model }}</td>
                        <td class="table-td font-mono text-xs text-gray-500">{{ $v->vin }}</td>
                        <td class="table-td text-gray-600">{{ $v->buyer?->company_name ?? '—' }}</td>
                        <td class="table-td"><x-status-badge :status="$v->status" /></td>
                        <td class="table-td text-gray-500 text-xs">{{ ucfirst($v->conditionReport?->body_condition ?? '—') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="table-td text-center text-gray-400 py-8">No vehicles in this selection.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

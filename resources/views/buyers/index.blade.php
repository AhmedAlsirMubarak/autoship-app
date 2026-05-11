<x-app-layout title="Buyers">
<div class="p-6 space-y-4">
    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" action="{{ route('buyers.index') }}" class="flex gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input name="search" value="{{ request('search') }}" type="text" placeholder="Search buyers..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"/>
            </div>
        </form>
        <a href="{{ route('export.buyers', request()->query()) }}"
           class="btn-secondary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export CSV
        </a>
        <a href="{{ route('buyers.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Buyer
        </a>
    </div>
    <div class="table-wrap">
        <table class="table-base">
            <thead><tr>
                <th class="table-th">Buyer Code</th>
                <th class="table-th">Name</th>
                <th class="table-th">Type</th>
                <th class="table-th">Contact</th>
                <th class="table-th">Country</th>
                <th class="table-th">Vehicles</th>
                <th class="table-th">Status</th>
                <th class="table-th w-10"></th>
            </tr></thead>
            <tbody>
                @forelse($buyers as $b)
                <tr class="table-tr cursor-pointer" onclick="window.location='{{ route('buyers.show',$b) }}'">
                    <td class="table-td"><span class="font-mono text-xs font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded">{{ $b->buyer_code }}</span></td>
                    <td class="table-td font-semibold text-gray-800">{{ $b->displayName() }}</td>
                    <td class="table-td">
                        @if($b->type === 'company')
                            <span class="badge-purple">Company</span>
                        @else
                            <span class="badge-blue">Individual</span>
                        @endif
                    </td>
                    <td class="table-td"><div class="text-gray-700">{{ $b->contact_name }}</div><div class="text-xs text-gray-400">{{ $b->email }}</div></td>
                    <td class="table-td text-gray-500">{{ $b->country ?? '—' }}</td>
                    <td class="table-td font-semibold text-gray-700">{{ $b->vehicles_count }}</td>
                    <td class="table-td">
                        <span class="{{ $b->status==='active' ? 'badge-green' : 'badge-gray' }}">{{ $b->status }}</span>
                    </td>
                    <td class="table-td" onclick="event.stopPropagation()">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('buyers.edit',$b) }}" class="btn-ghost p-1.5" title="Edit">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            @role('admin')
                            <form method="POST" action="{{ route('buyers.destroy',$b) }}"
                                  onsubmit="return confirm('Delete buyer {{ addslashes($b->displayName()) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endrole
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="table-td text-center text-gray-400 py-12">No buyers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <x-pagination :paginator="$buyers" />
    </div>
</div>
</x-app-layout>

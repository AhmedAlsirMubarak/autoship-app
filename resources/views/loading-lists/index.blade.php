<x-app-layout title="Loading Lists">
    <div class="p-6 space-y-4">
        <div class="flex items-center gap-3">
            <form method="GET" class="flex gap-2">
                <select name="status" class="form-select w-44" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['pending','in_progress','completed'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>
                    @endforeach
                </select>
                @if(request('status'))<a href="{{ route('loading-lists.index') }}" class="btn-secondary">Clear</a>@endif
            </form>
            <a href="{{ route('export.loading-lists', request()->query()) }}"
               class="btn-secondary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
            <a href="{{ route('loading-lists.create') }}" class="btn-primary ml-auto">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Loading List
            </a>
        </div>
        <div class="table-wrap">
            <table class="table-base">
                <thead><tr>
                    <th class="table-th">List #</th>
                    <th class="table-th">Container</th>
                    <th class="table-th">Scheduled</th>
                    <th class="table-th">Status</th>
                    <th class="table-th">Created</th>
                    <th class="table-th"></th>
                </tr></thead>
                <tbody>
                @forelse($loadingLists as $ll)
                    <tr class="table-tr">
                        <td class="table-td font-mono text-xs text-indigo-700 font-bold">{{ $ll->list_number }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $ll->container->container_number }}</td>
                        <td class="table-td text-gray-600 text-xs">{{ $ll->scheduled_date?->format('M j, Y') ?? '—' }}</td>
                        <td class="table-td"><x-status-badge :status="$ll->status" /></td>
                        <td class="table-td text-gray-500 text-xs">{{ $ll->created_at->format('M j, Y') }}</td>
                        <td class="table-td">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('loading-lists.show',$ll) }}" class="btn-ghost p-1.5" title="View">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('loading-lists.edit',$ll) }}" class="btn-ghost p-1.5" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                @role('admin')
                                <form method="POST" action="{{ route('loading-lists.destroy',$ll) }}"
                                      onsubmit="return confirm('Delete loading list {{ addslashes($ll->list_number) }}?')">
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
                    <tr><td colspan="6" class="table-td text-center text-gray-400 py-10">No loading lists found.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="px-5 py-3 border-t border-gray-100">{{ $loadingLists->links() }}</div>
        </div>
    </div>
</x-app-layout>

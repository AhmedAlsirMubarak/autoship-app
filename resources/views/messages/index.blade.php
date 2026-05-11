<x-app-layout title="Messages">
<div class="p-6 space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('messages.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Message
        </a>
    </div>
    <div class="table-wrap">
        <table class="table-base">
            <thead><tr>
                <th class="table-th">From</th>
                <th class="table-th">Subject</th>
                <th class="table-th">Received</th>
                <th class="table-th w-10"></th>
            </tr></thead>
            <tbody>
                @forelse($messages as $m)
                <tr class="table-tr cursor-pointer {{ !$m->is_read ? 'bg-amber-50/30 font-medium' : '' }}"
                    onclick="window.location='{{ route('messages.show',$m) }}'">
                    <td class="table-td">
                        <div class="{{ !$m->is_read ? 'font-semibold text-gray-900' : 'text-gray-700' }}">{{ $m->sender?->name }}</div>
                    </td>
                    <td class="table-td text-gray-700">
                        @if(!$m->is_read)<span class="inline-block w-2 h-2 bg-amber-500 rounded-full mr-2"></span>@endif
                        {{ $m->subject }}
                    </td>
                    <td class="table-td text-gray-400 text-xs">{{ $m->created_at->diffForHumans() }}</td>
                    <td class="table-td">
                        <form method="POST" action="{{ route('messages.destroy',$m) }}" onsubmit="return confirm('Delete message?')" onclick="event.stopPropagation()">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-ghost p-1.5 text-red-400 hover:text-red-600">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="table-td text-center text-gray-400 py-12">No messages.</td></tr>
                @endforelse
            </tbody>
        </table>
        <x-pagination :paginator="$messages" />
    </div>
</div>
</x-app-layout>

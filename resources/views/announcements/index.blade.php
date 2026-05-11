<x-app-layout title="Announcements">
<div class="p-6 space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('announcements.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Post Announcement
        </a>
    </div>
    <div class="space-y-3">
        @forelse($announcements as $a)
        <div class="card p-5 {{ $a->priority==='urgent'?'border-red-300 bg-red-50/30':($a->priority==='important'?'border-amber-200 bg-amber-50/20':'') }}">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex-1">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        @if($a->priority!=='normal')
                        <span class="{{ $a->priority==='urgent'?'badge-red':'badge-amber' }}">{{ ucfirst($a->priority) }}</span>
                        @endif
                        <span class="badge-gray">{{ ucfirst($a->audience) }}</span>
                        <span class="text-xs text-gray-400">{{ $a->published_at?->diffForHumans() }}</span>
                    </div>
                    <h3 class="font-semibold text-gray-900">{{ $a->title }}</h3>
                    <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $a->body }}</p>
                    <p class="text-xs text-gray-400 mt-2">Posted by {{ $a->creator?->name }}</p>
                </div>
                @can('delete', $a)
                <form method="POST" action="{{ route('announcements.destroy',$a) }}" onsubmit="return confirm('Delete this announcement?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-ghost p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
                @endcan
            </div>
        </div>
        @empty
        <div class="card p-12 text-center text-gray-400">No announcements yet.</div>
        @endforelse
        <x-pagination :paginator="$announcements" />
    </div>
</div>
</x-app-layout>

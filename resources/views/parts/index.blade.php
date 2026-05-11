<x-app-layout title="Parts">

{{-- Lightbox --}}
<div x-data="{
        images: [],
        index: 0,
        get src()   { return this.images[this.index] ?? null },
        get multi() { return this.images.length > 1 },
        open(imgs, i) { this.images = imgs; this.index = i; },
        close() { this.images = []; this.index = 0; },
        prev() { this.index = (this.index - 1 + this.images.length) % this.images.length; },
        next() { this.index = (this.index + 1) % this.images.length; },
     }"
     @open-lightbox.window="open($event.detail.images, $event.detail.index)"
     @keydown.escape.window="close()"
     @keydown.arrow-left.window="if(src) prev()"
     @keydown.arrow-right.window="if(src) next()"
     x-show="src"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
     style="display:none"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm p-6"
     @click.self="close()">
    <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden w-auto max-w-sm">
        <button @click="close()"
                class="absolute top-2 right-2 z-10 w-7 h-7 bg-black/20 hover:bg-black/40 text-white rounded-full flex items-center justify-center transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img :src="src" class="w-80 h-52 object-cover block">
        <div x-show="multi" class="flex items-center justify-between px-3 py-2 bg-gray-50 border-t border-gray-100">
            <button @click="prev()" class="w-7 h-7 rounded-lg bg-white border border-gray-200 hover:border-amber-400 hover:text-amber-600 text-gray-500 flex items-center justify-center transition-colors shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <span class="text-xs text-gray-400 font-medium tabular-nums">
                <span x-text="index + 1"></span> / <span x-text="images.length"></span>
            </span>
            <button @click="next()" class="w-7 h-7 rounded-lg bg-white border border-gray-200 hover:border-amber-400 hover:text-amber-600 text-gray-500 flex items-center justify-center transition-colors shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
</div>

    <div class="p-6 space-y-4">
        {{-- Header --}}
        <div class="flex items-center gap-3">
            <form method="GET" class="flex gap-2 flex-1">
                <input name="search" value="{{ request('search') }}" type="text" placeholder="Search parts..."
                    class="form-input max-w-xs" />
                <select name="status" class="form-select w-40" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['available','reserved','shipped','delivered'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn-primary">Search</button>
                @if(request()->hasAny(['search','status']))
                    <a href="{{ route('parts.index') }}" class="btn-secondary">Clear</a>
                @endif
            </form>
            <a href="{{ route('export.parts', request()->query()) }}"
               class="btn-secondary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Export CSV
            </a>
            <a href="{{ route('parts.create') }}" class="btn-primary ml-auto">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Part
            </a>
        </div>

        <div class="table-wrap">
            <table class="table-base">
                <thead><tr>
                    <th class="table-th w-24"></th>
                    <th class="table-th">Part #</th>
                    <th class="table-th">Name</th>
                    <th class="table-th">Category</th>
                    <th class="table-th">Buyer</th>
                    <th class="table-th">Condition</th>
                    <th class="table-th">Qty</th>
                    <th class="table-th">Status</th>
                    <th class="table-th"></th>
                </tr></thead>
                <tbody>
                @forelse($parts as $part)
                    <tr class="table-tr">
                        <td class="table-td p-2" onclick="event.stopPropagation()">
                            @if($part->images->first())
                            <img src="{{ $part->images->first()->url() }}"
                                 data-images="{{ json_encode($part->images->map(fn($img) => $img->url())->values()) }}"
                                 @click.stop="$dispatch('open-lightbox', { images: JSON.parse($el.dataset.images), index: 0 })"
                                 class="w-20 h-14 object-cover rounded-lg border border-gray-100 hover:opacity-80 transition-opacity cursor-zoom-in">
                            @else
                            <div class="w-20 h-14 bg-gray-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            @endif
                        </td>
                        <td class="table-td font-mono text-xs text-indigo-700 font-bold">{{ $part->part_number }}</td>
                        <td class="table-td font-medium text-gray-800">{{ $part->name }}</td>
                        <td class="table-td text-gray-500">{{ $part->category ?? '—' }}</td>
                        <td class="table-td text-gray-600">{{ $part->buyer?->company_name ?? '—' }}</td>
                        <td class="table-td text-gray-600">{{ ucfirst($part->condition) }}</td>
                        <td class="table-td text-gray-700 font-semibold">{{ $part->quantity }}</td>
                        <td class="table-td">
                            <x-status-badge :status="$part->status" />
                        </td>
                        <td class="table-td">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('parts.show',$part) }}" class="btn-ghost p-1.5" title="View">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('parts.edit',$part) }}" class="btn-ghost p-1.5" title="Edit">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                @role('admin')
                                <form method="POST" action="{{ route('parts.destroy',$part) }}"
                                      onsubmit="return confirm('Delete part {{ addslashes($part->part_number) }}?')">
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
                    <tr><td colspan="9" class="table-td text-center text-gray-400 py-10">No parts found.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="px-5 py-3 border-t border-gray-100">{{ $parts->links() }}</div>
        </div>
    </div>
</x-app-layout>

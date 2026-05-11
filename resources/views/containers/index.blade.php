<x-app-layout title="Containers">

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
            <button @click="prev()" class="w-7 h-7 rounded-lg bg-white border border-gray-200 hover:border-indigo-400 hover:text-indigo-600 text-gray-500 flex items-center justify-center transition-colors shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <span class="text-xs text-gray-400 font-medium tabular-nums">
                <span x-text="index + 1"></span> / <span x-text="images.length"></span>
            </span>
            <button @click="next()" class="w-7 h-7 rounded-lg bg-white border border-gray-200 hover:border-indigo-400 hover:text-indigo-600 text-gray-500 flex items-center justify-center transition-colors shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </div>
</div>

<div class="p-6 space-y-4">
    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" action="{{ route('containers.index') }}" class="flex flex-wrap gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input name="search" value="{{ request('search') }}" type="text" placeholder="Search container #..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"/>
            </div>
            <select name="status" onchange="this.form.submit()" class="form-select w-auto">
                <option value="">All Statuses</option>
                @foreach(['open','loading','sealed','in_transit','arrived','cleared','delivered'] as $s)
                <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('export.containers', request()->query()) }}"
           class="btn-secondary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export CSV
        </a>
        <a href="{{ route('containers.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Container
        </a>
    </div>

    <div class="table-wrap">
        <table class="table-base">
            <thead><tr>
                <th class="table-th w-20"></th>
                <th class="table-th">Container #</th>
                <th class="table-th">Route</th>
                <th class="table-th">Vessel</th>
                <th class="table-th">ETD / ETA</th>
                <th class="table-th">Capacity</th>
                <th class="table-th">Status</th>
                <th class="table-th">Tracking</th>
                <th class="table-th w-10"></th>
            </tr></thead>
            <tbody>
                @forelse($containers as $c)
                <tr class="table-tr cursor-pointer" onclick="window.location='{{ route('containers.show',$c) }}'">
                    <td class="table-td p-2" onclick="event.stopPropagation()">
                        @if($c->images->first())
                        <img src="{{ $c->images->first()->url() }}"
                             data-images="{{ json_encode($c->images->map(fn($img) => $img->url())->values()) }}"
                             @click.stop="$dispatch('open-lightbox', { images: JSON.parse($el.dataset.images), index: 0 })"
                             class="w-16 h-11 object-cover rounded-lg border border-gray-100 hover:opacity-80 transition-opacity cursor-zoom-in">
                        @else
                        <div class="w-16 h-11 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        @endif
                    </td>
                    <td class="table-td">
                        <span class="font-mono font-bold text-indigo-700">{{ $c->container_number }}</span>
                        <div class="text-xs text-gray-400 mt-0.5">{{ $c->container_type }} · {{ $c->shipping_line }}</div>
                    </td>
                    <td class="table-td text-sm">
                        <span class="font-medium text-gray-700">{{ $c->origin_port }}</span>
                        <span class="text-gray-300 mx-2">→</span>
                        <span class="font-medium text-gray-700">{{ $c->destination_port }}</span>
                    </td>
                    <td class="table-td text-gray-600 text-xs">{{ $c->vessel_name ?? '—' }}</td>
                    <td class="table-td text-xs text-gray-500">
                        <div>ETD: {{ $c->etd?->format('M j, Y') ?? '—' }}</div>
                        <div>ETA: {{ $c->eta?->format('M j, Y') ?? '—' }}</div>
                    </td>
                    <td class="table-td">
                        <span class="{{ $c->is_full ? 'text-red-500' : 'text-green-600' }} font-bold">
                            {{ $c->vehicles_count }}/{{ $c->max_capacity }}
                        </span>
                    </td>
                    <td class="table-td" onclick="event.stopPropagation()">
                        <form method="POST" action="{{ route('containers.status', $c) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="text-xs font-semibold rounded-full px-2.5 py-1 border-0 cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-400
                                    @php echo match($c->status) {
                                        'open'       => 'bg-gray-100 text-gray-600',
                                        'loading'    => 'bg-blue-100 text-blue-700',
                                        'sealed'     => 'bg-indigo-100 text-indigo-700',
                                        'in_transit' => 'bg-amber-100 text-amber-700',
                                        'arrived'    => 'bg-teal-100 text-teal-700',
                                        'cleared'    => 'bg-green-100 text-green-700',
                                        'delivered'  => 'bg-purple-100 text-purple-700',
                                        default      => 'bg-gray-100 text-gray-600',
                                    }; @endphp">
                                @foreach(['open'=>'Open','loading'=>'Loading','sealed'=>'Sealed','in_transit'=>'In Transit','arrived'=>'Arrived','cleared'=>'Cleared','delivered'=>'Delivered'] as $val=>$lbl)
                                <option value="{{ $val }}" {{ $c->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="table-td" onclick="event.stopPropagation()">
                        @if($c->tracking_url)
                        <a href="{{ $c->tracking_url }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1 text-xs text-indigo-600 hover:text-indigo-800 hover:underline">
                            Track
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                        @else
                        <span class="text-xs text-gray-300">—</span>
                        @endif
                    </td>
                    <td class="table-td" onclick="event.stopPropagation()">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('containers.edit', $c) }}"
                               class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors inline-flex"
                               title="Edit">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            @role('admin')
                            <form method="POST" action="{{ route('containers.destroy', $c) }}"
                                  onsubmit="return confirm('Delete container {{ $c->container_number }}? This cannot be undone.')">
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
                <tr><td colspan="9" class="table-td text-center text-gray-400 py-12">No containers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <x-pagination :paginator="$containers" />
    </div>
</div>
</x-app-layout>

<x-app-layout title="Vehicles">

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

    {{-- Card --}}
    <div class="relative bg-white rounded-2xl shadow-2xl overflow-hidden w-auto max-w-sm">

        {{-- Close --}}
        <button @click="close()"
                class="absolute top-2 right-2 z-10 w-7 h-7 bg-black/20 hover:bg-black/40 text-white rounded-full flex items-center justify-center transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        {{-- Image --}}
        <img :src="src" class="w-80 h-52 object-cover block">

        {{-- Footer: nav + counter --}}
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

<div class="p-6 space-y-4"
    x-data="{
        search: '{{ request('search') }}',
        status: '{{ request('status') }}',
        buyer:  '{{ request('buyer_id') }}',
        apply() {
            const p = new URLSearchParams()
            if (this.search) p.set('search', this.search)
            if (this.status) p.set('status', this.status)
            if (this.buyer)  p.set('buyer_id', this.buyer)
            window.location = '{{ route('vehicles.index') }}?' + p.toString()
        }
    }">

    {{-- Toolbar --}}
    <div class="flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-[200px] max-w-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input x-model="search" @keydown.enter="apply()" type="text"
                placeholder="Search VIN, stock, make..."
                class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"/>
        </div>

        <select x-model="status" @change="apply()" class="form-select w-auto">
            <option value="">All Statuses</option>
            @foreach(\App\Models\Vehicle::STATUSES as $s)
            <option value="{{ $s }}" {{ request('status')===$s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>

        <select x-model="buyer" @change="apply()" class="form-select w-auto">
            <option value="">All Buyers</option>
            @foreach($buyers as $b)
            <option value="{{ $b->id }}" {{ request('buyer_id')==$b->id ? 'selected' : '' }}>{{ $b->displayName() }} ({{ $b->buyer_code }})</option>
            @endforeach
        </select>

        <a href="{{ route('export.vehicles', request()->query()) }}"
           class="ml-auto btn-secondary flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export CSV
        </a>
        <a href="{{ route('vehicles.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add Vehicle
        </a>
    </div>

    {{-- Table --}}
    <div class="table-wrap">
        <table class="table-base">
            <thead>
                <tr>
                    <th class="table-th w-20"></th>
                    <th class="table-th">Stock #</th>
                    <th class="table-th">VIN</th>
                    <th class="table-th">Vehicle</th>
                    <th class="table-th">Buyer</th>
                    <th class="table-th">Container</th>
                    <th class="table-th">Status</th>
                    <th class="table-th w-28"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $v)
                <tr class="table-tr">
                    <td class="table-td p-2" onclick="event.stopPropagation()">
                        @if($v->images->first())
                        <img src="{{ $v->images->first()->url() }}"
                             data-images="{{ json_encode($v->images->map(fn($img) => $img->url())->values()) }}"
                             @click.stop="$dispatch('open-lightbox', { images: JSON.parse($el.dataset.images), index: 0 })"
                             class="w-16 h-11 object-cover rounded-lg border border-gray-100 hover:opacity-80 transition-opacity cursor-zoom-in">
                        @else
                        <div class="w-16 h-11 bg-gray-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/></svg>
                        </div>
                        @endif
                    </td>
                    <td class="table-td">
                        <a href="{{ route('vehicles.show',$v) }}"
                            class="font-mono text-xs font-bold text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded hover:bg-amber-100 transition-colors">
                            {{ $v->stock_number }}
                        </a>
                    </td>
                    <td class="table-td font-mono text-xs text-gray-500">{{ $v->vin }}</td>
                    <td class="table-td">
                        <div class="font-medium text-gray-800">{{ $v->full_name }}</div>
                        @if($v->color)<div class="text-xs text-gray-400">{{ $v->color }}</div>@endif
                    </td>
                    <td class="table-td">
                        @if($v->buyer)
                        <div class="font-medium text-gray-700 text-xs">{{ $v->buyer->displayName() }}</div>
                        <div class="text-gray-400 text-xs">{{ $v->buyer->buyer_code }}</div>
                        @else<span class="text-gray-300">—</span>@endif
                    </td>
                    <td class="table-td">
                        @if($v->activeContainer->first())
                        <span class="font-mono text-xs text-indigo-600 font-semibold">{{ $v->activeContainer->first()->container_number }}</span>
                        @else<span class="text-gray-300 text-xs">—</span>@endif
                    </td>
                    <td class="table-td">
                        <form method="POST" action="{{ route('vehicles.set-status', $v) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="text-xs font-semibold rounded-full px-2.5 py-1 border-0 cursor-pointer focus:outline-none focus:ring-2 focus:ring-amber-400
                                    @php echo match($v->status) {
                                        'pending'        => 'bg-gray-100 text-gray-600',
                                        'in_yard'        => 'bg-blue-100 text-blue-700',
                                        'inspected'      => 'bg-indigo-100 text-indigo-700',
                                        'selected'       => 'bg-purple-100 text-purple-700',
                                        'loading'        => 'bg-amber-100 text-amber-700',
                                        'loaded'         => 'bg-orange-100 text-orange-700',
                                        'in_transit'     => 'bg-sky-100 text-sky-700',
                                        'at_destination' => 'bg-teal-100 text-teal-700',
                                        'delivered'      => 'bg-green-100 text-green-700',
                                        'cancelled'      => 'bg-red-100 text-red-700',
                                        default          => 'bg-gray-100 text-gray-600',
                                    }; @endphp">
                                @foreach(\App\Models\Vehicle::STATUSES as $s)
                                <option value="{{ $s }}" {{ $v->status === $s ? 'selected' : '' }}>
                                    {{ ucwords(str_replace('_', ' ', $s)) }}
                                </option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="table-td">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('vehicles.show',$v) }}" class="btn-ghost p-1.5" title="View">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="{{ route('vehicles.condition-report',$v) }}" class="btn-ghost p-1.5" title="Condition Report">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            </a>
                            <a href="{{ route('vehicles.label',$v) }}" class="btn-ghost p-1.5" title="Print Label" target="_blank">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </a>
                            @role('admin')
                            <form method="POST" action="{{ route('vehicles.destroy',$v) }}"
                                  onsubmit="return confirm('Delete vehicle {{ addslashes($v->stock_number) }}?')">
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
                <tr><td colspan="8" class="table-td text-center text-gray-400 py-12">No vehicles found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <x-pagination :paginator="$vehicles" />
    </div>
</div>
</x-app-layout>

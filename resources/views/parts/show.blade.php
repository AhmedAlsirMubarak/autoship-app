<x-app-layout :title="$part->part_number">
    <div class="p-6 max-w-2xl space-y-4">
        <div class="card">
            <div class="card-header">
                <div>
                    <p class="text-xs font-mono text-amber-600 font-bold">{{ $part->part_number }}</p>
                    <h2 class="card-title">{{ $part->name }}</h2>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('parts.edit',$part) }}" class="btn-secondary text-xs">Edit</a>
                    <form method="POST" action="{{ route('parts.destroy',$part) }}" onsubmit="return confirm('Delete this part?')">
                        @csrf @method('DELETE')
                        <button class="btn-danger text-xs">Delete</button>
                    </form>
                </div>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 divide-x divide-y divide-gray-100">
                @foreach([
                    'Category' => $part->category ?? '—',
                    'Condition' => ucfirst($part->condition),
                    'Quantity' => $part->quantity,
                    'Unit Price' => $part->unit_price ? '$'.number_format($part->unit_price,2) : '—',
                    'Weight' => $part->weight_lbs ? $part->weight_lbs.' lbs' : '—',
                    'Origin' => $part->origin_location ?? '—',
                    'Buyer' => $part->buyer?->company_name ?? '—',
                    'Vehicle' => $part->vehicle?->stock_number ?? '—',
                    'Status' => ucfirst($part->status),
                ] as $label => $val)
                <div class="px-4 py-3">
                    <p class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-0.5">{{ $label }}</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $val }}</p>
                </div>
                @endforeach
            </div>
            @if($part->description)
            <div class="px-5 py-4 border-t border-gray-100">
                <p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Description</p>
                <p class="text-sm text-gray-700">{{ $part->description }}</p>
            </div>
            @endif
        </div>

        {{-- Photos (view only, with lightbox) --}}
        @if($part->images->count())
        <div class="card overflow-hidden" x-data="{
            open: false,
            current: 0,
            imgs: @js($part->images->map(fn($i) => $img_url = $i->url())->values()),
            show(i) { this.current = i; this.open = true; },
            prev() { this.current = (this.current - 1 + this.imgs.length) % this.imgs.length; },
            next() { this.current = (this.current + 1) % this.imgs.length; }
        }" @keydown.arrow-left.window="open && prev()"
           @keydown.arrow-right.window="open && next()"
           @keydown.escape.window="open = false">
            <div class="card-header">
                <h2 class="card-title">Photos</h2>
                <span class="text-xs text-gray-400">{{ $part->images->count() }} photo(s)</span>
            </div>
            <div class="p-5 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                @foreach($part->images as $index => $img)
                <button type="button" @click="show({{ $index }})"
                        class="aspect-square rounded-xl overflow-hidden border border-gray-100 bg-gray-50 cursor-zoom-in hover:ring-2 hover:ring-indigo-400 transition-all">
                    <img src="{{ $img->url() }}" alt="{{ $img->caption }}" class="w-full h-full object-cover">
                </button>
                @endforeach
            </div>

            {{-- Lightbox --}}
            <div x-show="open" x-cloak
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 backdrop-blur-sm"
                 @click.self="open = false">
                <div class="relative max-w-4xl w-full mx-4 flex items-center gap-3">
                    {{-- Prev --}}
                    <button @click="prev()" x-show="imgs.length > 1"
                            class="shrink-0 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    {{-- Image --}}
                    <div class="flex-1 flex items-center justify-center">
                        <img :src="imgs[current]" class="max-h-[80vh] max-w-full rounded-xl shadow-2xl object-contain">
                    </div>

                    {{-- Next --}}
                    <button @click="next()" x-show="imgs.length > 1"
                            class="shrink-0 w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>

                    {{-- Close --}}
                    <button @click="open = false"
                            class="absolute -top-10 right-0 w-8 h-8 rounded-full bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Counter --}}
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 text-white/60 text-sm"
                     x-text="(current + 1) + ' / ' + imgs.length" x-show="imgs.length > 1"></div>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>

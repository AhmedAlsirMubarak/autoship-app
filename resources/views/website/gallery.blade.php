@php $hero = $page?->section('hero'); @endphp
<x-website-layout title="Photo Gallery">
<div class="pt-[72px]">
    <section class="relative py-20 bg-slate-900 overflow-hidden">
        @if($hero?->image)
        <div class="absolute inset-0">
            <img src="{{ $hero->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900/90 to-amber-900/30"></div>
        </div>
        @endif
        <div class="relative max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-display font-bold text-white mb-4">{{ $hero?->title ?? 'Photo Gallery' }}</h1>
            <p class="text-lg text-slate-300">{{ $hero?->subtitle ?? '' }}</p>
        </div>
    </section>
    <section class="py-16 bg-white" x-data="{ cat: '', lightbox: null }">
        <div class="max-w-7xl mx-auto px-6">
            @if($categories->count() > 1)
            <div class="flex flex-wrap gap-2 mb-10 justify-center">
                <button @click="cat = ''" :class="cat==='' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-amber-50 hover:text-amber-700'"
                    class="px-5 py-2 rounded-full text-sm font-semibold transition-colors">All Photos</button>
                @foreach($categories as $c)
                <button @click="cat = '{{ $c }}'" :class="cat==='{{ $c }}' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-amber-50 hover:text-amber-700'"
                    class="px-5 py-2 rounded-full text-sm font-semibold transition-colors capitalize">{{ $c }}</button>
                @endforeach
            </div>
            @endif

            <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-4 space-y-4">
                @forelse($images as $img)
                <div x-show="cat === '' || cat === '{{ $img->category }}'"
                    class="break-inside-avoid rounded-2xl overflow-hidden cursor-pointer group relative"
                    @click="lightbox = {{ json_encode(['url'=>$img->url(),'title'=>$img->title,'caption'=>$img->caption]) }}">
                    <img src="{{ $img->url() }}" alt="{{ $img->title ?? '' }}" class="w-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-300 flex items-end">
                        <div class="p-4 text-white translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                            <p x-show="'{{ $img->title }}'" class="font-semibold text-sm">{{ $img->title }}</p>
                            <p x-show="'{{ $img->caption }}'" class="text-xs text-white/80 mt-0.5">{{ $img->caption }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-20 text-gray-400">No images in this category yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Lightbox --}}
        <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4" @click.self="lightbox=null">
            <button @click="lightbox=null" class="absolute top-5 right-5 w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-white/20 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <img :src="lightbox?.url" :alt="lightbox?.title" class="max-w-full max-h-[90vh] rounded-xl shadow-2xl object-contain">
            <div x-show="lightbox?.title || lightbox?.caption" class="absolute bottom-6 left-1/2 -translate-x-1/2 text-center text-white">
                <p x-text="lightbox?.title" class="font-semibold"></p>
                <p x-text="lightbox?.caption" class="text-sm text-white/70 mt-1"></p>
            </div>
        </div>
    </section>
</div>
</x-website-layout>

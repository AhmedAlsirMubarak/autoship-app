@php $hero=$page?->section('hero'); $story=$page?->section('story'); $mission=$page?->section('mission'); $team=$page?->section('team'); $certs=$page?->section('certifications'); @endphp
<x-website-layout title="About Us">
<div class="pt-[72px]">
    <section class="relative py-20 bg-slate-900 overflow-hidden">
        @if($hero?->image)
        <div class="absolute inset-0">
            <img src="{{ $hero->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900/90 to-amber-900/30"></div>
        </div>
        @endif
        <div class="relative max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-display font-bold text-white mb-4">{{ $hero?->title ?? 'About Us' }}</h1>
            <p class="text-lg text-slate-300">{{ $hero?->subtitle ?? '' }}</p>
        </div>
    </section>
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-amber-50 border border-amber-100 rounded-full text-amber-600 text-xs font-bold uppercase tracking-widest mb-4"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Our Story</div>
                    <h2 class="text-4xl font-display font-bold text-gray-900 mb-6">{{ $story?->title ?? '' }}</h2>
                    <div class="prose prose-gray max-w-none text-gray-600 leading-relaxed">{!! $story?->body ?? '' !!}</div>
                </div>
                @if($story?->image)
                <div class="rounded-3xl overflow-hidden shadow-xl"><img src="{{ $story->imageUrl() }}" alt="" class="w-full h-80 object-cover"></div>
                @else
                <div class="rounded-3xl bg-gradient-to-br from-amber-50 to-orange-50 h-80 flex items-center justify-center">
                    <svg class="w-24 h-24 text-amber-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/></svg>
                </div>
                @endif
            </div>
        </div>
    </section>
    @if($mission?->extra['values'] ?? null)
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-4xl font-display font-bold text-gray-900">{{ $mission->title }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($mission->extra['values'] as $v)
                <div class="bg-white rounded-2xl p-7 shadow-sm border border-gray-100 text-center">
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center mx-auto mb-5">
                        <svg class="w-7 h-7 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">{{ $v['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $v['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    @if($certs?->extra['items'] ?? null)
    <section class="py-16 bg-slate-900">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-display font-bold text-white text-center mb-10">{{ $certs->title }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($certs->extra['items'] as $item)
                <div class="flex items-center gap-3 bg-slate-800 rounded-xl px-5 py-4">
                    <svg class="w-5 h-5 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span class="text-slate-300 text-sm">{{ $item }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
</x-website-layout>

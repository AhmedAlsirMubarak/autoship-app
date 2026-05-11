@php $hero=$page?->section('hero'); $process=$page?->section('process'); $shipping=$page?->section('shipping_options'); $destinations=$page?->section('destinations'); $cta=$page?->section('cta'); @endphp
<x-website-layout title="What We Do">
<div class="pt-[72px]">
    <section class="relative py-20 bg-slate-900 overflow-hidden">
        @if($hero?->image)
        <div class="absolute inset-0">
            <img src="{{ $hero->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900/90 to-amber-900/30"></div>
        </div>
        @endif
        <div class="relative max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-display font-bold text-white mb-4">{{ $hero?->title ?? 'What We Do' }}</h1>
            <p class="text-lg text-slate-300">{{ $hero?->subtitle ?? '' }}</p>
        </div>
    </section>

    @if($process?->extra['steps'] ?? null)
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-display font-bold text-gray-900 mb-4">{{ $process->title }}</h2>
                <p class="text-gray-500 max-w-xl mx-auto">{{ $process->subtitle }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-6">
                @foreach($process->extra['steps'] as $step)
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 rounded-2xl bg-amber-500 text-white font-display font-bold text-xl flex items-center justify-center mb-4 shadow-lg shadow-amber-200 flex-shrink-0">{{ $step['step'] }}</div>
                    <h3 class="font-bold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                    <p class="text-gray-500 text-xs leading-relaxed">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($shipping?->extra['options'] ?? null)
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14"><h2 class="text-4xl font-display font-bold text-gray-900">{{ $shipping->title }}</h2></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($shipping->extra['options'] as $opt)
                <div class="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm hover:shadow-md hover:border-amber-200 transition-all">
                    <h3 class="font-display font-bold text-2xl text-gray-900 mb-1">{{ $opt['title'] }}</h3>
                    <div class="inline-block px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full mb-5">{{ $opt['capacity'] }}</div>
                    <p class="text-xs text-gray-500 mb-3"><span class="font-semibold text-gray-700">Best for:</span> {{ $opt['best_for'] }}</p>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $opt['notes'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($destinations?->extra['regions'] ?? null)
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-4xl font-display font-bold text-gray-900 mb-3">{{ $destinations->title }}</h2>
                <p class="text-gray-500 max-w-xl mx-auto">{{ $destinations->subtitle }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($destinations->extra['regions'] as $region)
                <div class="border border-gray-100 rounded-2xl p-6 bg-gray-50/50">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-amber-500"></span>{{ $region['region'] }}</h3>
                    <ul class="space-y-2">
                        @foreach($region['ports'] as $port)
                        <li class="text-sm text-gray-600 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                            {{ $port }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if($cta)
    <section class="relative py-20 bg-amber-500 overflow-hidden">
        @if($cta->image)
        <div class="absolute inset-0">
            <img src="{{ $cta->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-amber-500/80"></div>
        </div>
        @endif
        <div class="relative max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-display font-bold text-white mb-4">{{ $cta->title }}</h2>
            <p class="text-amber-100 mb-8 max-w-lg mx-auto">{{ $cta->subtitle }}</p>
            <a href="{{ $cta->button_url ?? route('website.contact') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-amber-600 font-bold rounded-2xl hover:bg-amber-50 transition-all shadow-lg">{{ $cta->button_label }}</a>
        </div>
    </section>
    @endif
</div>
</x-website-layout>

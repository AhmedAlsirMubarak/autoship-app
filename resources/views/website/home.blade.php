@php $heroTransparent = true; @endphp
<x-website-layout title="{{ \App\Models\SiteSetting::get('company_name') }}" :hero-transparent="true">

{{-- ── HERO ────────────────────────────────────────────────────────────── --}}
@php $hero = $page?->section('hero') @endphp
<section class="relative min-h-screen flex items-center overflow-hidden bg-slate-900">
    @if($hero?->image)
    <div class="absolute inset-0">
        <img src="{{ $hero->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-700 via-slate-900/98 to-amber-900/30"></div>
    </div>
    @endif
    <div class="relative max-w-7xl mx-auto px-6 pt-32 pb-20 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-amber-500/10 border border-amber-500/20 rounded-full text-amber-400 text-xs font-semibold mb-8 tracking-wide uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                Trusted Global Auto Exporter
            </div>
            <h1 class="text-4xl lg:text-5xl font-display font-bold text-white leading-tight mb-6">
                {!! nl2br(e($hero?->title ?? 'Ship Your Vehicle Anywhere in the World')) !!}
            </h1>
            <p class="text-lg text-slate-300 leading-relaxed mb-10 max-w-xl">
                {{ $hero?->subtitle ?? '' }}
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ $hero?->button_url ?? route('website.request') }}"
                    class="px-8 py-4 bg-amber-500 hover:bg-amber-400 text-white font-bold rounded-2xl transition-all hover:shadow-lg hover:shadow-amber-500/25 hover:-translate-y-0.5 text-sm">
                    {{ $hero?->button_label ?? 'Get a Free Quote' }}
                </a>
                @if($hero?->extra['secondary_label'] ?? null)
                <a href="{{ $hero->extra['secondary_url'] ?? '#' }}"
                    class="px-8 py-4 border border-white/20 text-white hover:bg-white/10 font-semibold rounded-2xl transition-all text-sm">
                    {{ $hero->extra['secondary_label'] }}
                </a>
                @endif
            </div>
        </div>
        {{-- Stats grid --}}
        @php $statsSection = $page?->section('stats') @endphp
        @if($statsSection?->extra['stats'] ?? null)
        <div class="hidden lg:grid grid-cols-2 gap-4">
            @foreach($statsSection->extra['stats'] as $stat)
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 text-center">
                <div class="text-3xl font-display font-bold text-amber-400 mb-1">{{ $stat['value'] }}</div>
                <div class="text-sm text-slate-400">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce text-white/30">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>

{{-- ── SERVICES ────────────────────────────────────────────────────────── --}}
@php $svc = $page?->section('services_overview') @endphp
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-amber-50 border border-amber-100 rounded-full text-amber-600 text-xs font-bold uppercase tracking-widest mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Our Services
            </div>
            <h2 class="text-4xl font-display font-bold text-gray-900 mb-4">{{ $svc?->title ?? 'Complete Vehicle Export Solutions' }}</h2>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto">{{ $svc?->subtitle ?? '' }}</p>
        </div>
        @if($svc?->extra['services'] ?? null)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @php $serviceIcons = ['container'=>'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4','ship'=>'M3 20l1.3-3.9A4 4 0 017.6 14h8.8a4 4 0 014.3 2.1L22 20M12 14V4M8 8h8','inspect'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4','docs'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z','auction'=>'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z','track'=>'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'] @endphp
            @foreach($svc->extra['services'] as $service)
            <div class="group p-7 rounded-2xl border border-gray-100 hover:border-amber-200 hover:shadow-lg hover:shadow-amber-50 transition-all duration-300">
                <div class="w-12 h-12 bg-amber-50 group-hover:bg-amber-100 rounded-xl flex items-center justify-center mb-5 transition-colors">
                    <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $serviceIcons[$service['icon']] ?? $serviceIcons['track'] }}"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg mb-2">{{ $service['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $service['desc'] }}</p>
            </div>
            @endforeach
        </div>
        @endif
        <div class="text-center mt-12">
            <a href="{{ route('website.services') }}" class="inline-flex items-center gap-2 text-amber-600 hover:text-amber-700 font-semibold transition-colors">
                Learn more about our services
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- ── TESTIMONIALS ─────────────────────────────────────────────────────── --}}
@if($testimonials->count())
<section class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-14">
            <h2 class="text-4xl font-display font-bold text-gray-900 mb-4">What Our Buyers Say</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($testimonials as $t)
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col">
                <div class="flex gap-0.5 mb-4">
                    @for($i=1;$i<=5;$i++)
                    <svg class="w-4 h-4 {{ $i <= $t->rating ? 'text-amber-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <p class="text-gray-700 text-sm leading-relaxed flex-1 italic">"{{ $t->quote }}"</p>
                <div class="mt-5 pt-4 border-t border-gray-100">
                    <div class="font-semibold text-gray-900 text-sm">{{ $t->client_name }}</div>
                    <div class="text-xs text-gray-400 mt-0.5">{{ collect([$t->client_title,$t->client_company,$t->client_country])->filter()->join(' · ') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ── CTA ───────────────────────────────────────────────────────────────── --}}
@php $cta = $page?->section('cta') @endphp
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
        <p class="text-amber-100 text-lg mb-8 max-w-xl mx-auto">{{ $cta->subtitle }}</p>
        <a href="{{ $cta->button_url ?? route('website.request') }}"
            class="inline-flex items-center gap-2 px-8 py-4 bg-white text-amber-600 font-bold rounded-2xl hover:bg-amber-50 transition-all hover:-translate-y-0.5 shadow-lg">
            {{ $cta->button_label }}
        </a>
    </div>
</section>
@endif

</x-website-layout>

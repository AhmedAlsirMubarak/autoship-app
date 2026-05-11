@php $hero = $page?->section('hero'); $faq = $page?->section('faq'); @endphp
<x-website-layout title="Contact Us">

<div class="pt-[72px]">
    <section class="relative py-20 bg-slate-900 overflow-hidden">
        @if($hero?->image)
        <div class="absolute inset-0">
            <img src="{{ $hero->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900/90 to-amber-900/30"></div>
        </div>
        @endif
        <div class="relative max-w-7xl mx-auto px-6">
            <h1 class="text-4xl lg:text-5xl font-display font-bold text-white leading-tight mb-4">{{ $hero?->title ?? 'Contact Us' }}</h1>
            <p class="text-lg text-slate-300">{{ $hero?->subtitle ?? '' }}</p>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-16">

                {{-- Contact info --}}
                <div class="lg:col-span-2 space-y-5">
                    <h3 class="font-display font-bold text-2xl text-gray-900 mb-6">Get in Touch</h3>
                    @foreach([
                        ['icon'=>'email','key'=>'contact_email','href_prefix'=>'mailto:'],
                        ['icon'=>'phone','key'=>'contact_phone','href_prefix'=>'tel:'],
                        ['icon'=>'location','key'=>'contact_address','href_prefix'=>null],
                        ['icon'=>'clock','key'=>'contact_hours','href_prefix'=>null],
                    ] as $info)
                    @php $val = \App\Models\SiteSetting::get($info['key'],'') @endphp
                    @if($val)
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                @if($info['icon']==='email')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                @elseif($info['icon']==='phone')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                @elseif($info['icon']==='location')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                @endif
                            </svg>
                        </div>
                        <div class="pt-1.5">
                            @if($info['href_prefix'])
                            <a href="{{ $info['href_prefix'].$val }}" class="text-gray-700 hover:text-amber-600 transition-colors text-sm font-medium whitespace-pre-line">{{ $val }}</a>
                            @else
                            <span class="text-gray-600 text-sm whitespace-pre-line">{{ $val }}</span>
                            @endif
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>

                {{-- Contact form --}}
                <div class="lg:col-span-3">
                    @if(session('success'))
                    <div class="mb-6 p-5 bg-green-50 border border-green-200 rounded-2xl text-green-700 flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        {{ session('success') }}
                    </div>
                    @endif
                    <form method="POST" action="{{ route('website.contact.submit') }}" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Your Name *</label><input name="name" type="text" value="{{ old('name') }}" required class="web-input" placeholder="John Smith">@error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address *</label><input name="email" type="email" value="{{ old('email') }}" required class="web-input">@error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone</label><input name="phone" type="tel" value="{{ old('phone') }}" class="web-input"></div>
                            <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Company</label><input name="company" type="text" value="{{ old('company') }}" class="web-input"></div>
                        </div>
                        <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Subject *</label><input name="subject" type="text" value="{{ old('subject') }}" required class="web-input" placeholder="What can we help you with?">@error('subject')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
                        <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Message *</label><textarea name="message" rows="5" required class="web-input" placeholder="Your message...">{{ old('message') }}</textarea>@error('message')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
                        <button type="submit" class="w-full py-4 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-2xl transition-colors shadow-lg shadow-amber-200">Send Message</button>
                    </form>
                </div>
            </div>

            {{-- FAQ --}}
            @if($faq?->extra['faqs'] ?? null)
            <div class="mt-20">
                <h2 class="text-3xl font-display font-bold text-gray-900 mb-10 text-center">{{ $faq->title }}</h2>
                <div class="max-w-3xl mx-auto space-y-3">
                    @foreach($faq->extra['faqs'] as $item)
                    <details class="group bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden">
                        <summary class="flex items-center justify-between px-6 py-5 cursor-pointer font-semibold text-gray-800 text-sm list-none">
                            {{ $item['q'] }}
                            <svg class="w-5 h-5 text-gray-400 flex-shrink-0 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="px-6 pb-5 text-gray-600 text-sm leading-relaxed border-t border-gray-100 pt-4">{{ $item['a'] }}</div>
                    </details>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </section>
</div>
</x-website-layout>

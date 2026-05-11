@php $hero = $page?->section('hero'); @endphp
<x-website-layout title="Request a Quote">
<div class="pt-[72px]">
    <section class="relative py-20 bg-slate-900 overflow-hidden">
        @if($hero?->image)
        <div class="absolute inset-0">
            <img src="{{ $hero->imageUrl() }}" alt="" class="w-full h-full object-cover opacity-20">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900/90 to-amber-900/30"></div>
        </div>
        @endif
        <div class="relative max-w-7xl mx-auto px-6">
            <h1 class="text-4xl font-display font-bold text-white mb-4">{{ $hero?->title ?? 'Request a Free Quote' }}</h1>
            <p class="text-lg text-slate-300">{{ $hero?->subtitle ?? '' }}</p>
        </div>
    </section>
    <section class="py-16 bg-white">
        <div class="max-w-3xl mx-auto px-6">
            @if(session('success'))
            <div class="mb-6 p-5 bg-green-50 border border-green-200 rounded-2xl text-green-700 flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                {{ session('success') }}
            </div>
            @endif
            <form method="POST" action="{{ route('website.request.submit') }}" class="space-y-6">
                @csrf
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest">Personal Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name *</label><input name="name" type="text" required class="web-input" value="{{ old('name') }}">@error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Email *</label><input name="email" type="email" required class="web-input" value="{{ old('email') }}">@error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone</label><input name="phone" type="tel" class="web-input" value="{{ old('phone') }}"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Company</label><input name="company" type="text" class="web-input" value="{{ old('company') }}"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Your Country *</label><input name="country" type="text" required class="web-input" value="{{ old('country') }}" placeholder="e.g. Oman">@error('country')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror</div>
                </div>

                <hr class="border-gray-100">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest">Vehicle Details</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Year</label><input name="vehicle_year" type="text" class="web-input" value="{{ old('vehicle_year') }}" placeholder="2021"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Make</label><input name="vehicle_make" type="text" class="web-input" value="{{ old('vehicle_make') }}" placeholder="Toyota"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Model</label><input name="vehicle_model" type="text" class="web-input" value="{{ old('vehicle_model') }}" placeholder="Land Cruiser"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Qty *</label><input name="vehicle_quantity" type="number" min="1" required class="web-input" value="{{ old('vehicle_quantity',1) }}"></div>
                </div>

                <hr class="border-gray-100">
                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest">Shipping Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Origin Country *</label><input name="origin_country" type="text" required class="web-input" value="{{ old('origin_country','United States') }}"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Destination Country *</label><input name="destination_country" type="text" required class="web-input" value="{{ old('destination_country') }}"></div>
                    <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Destination Port</label><input name="destination_port" type="text" class="web-input" value="{{ old('destination_port') }}" placeholder="e.g. Muscat, Dubai"></div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Shipping Method *</label>
                        <select name="service_type" class="web-input">
                            <option value="container">Container Shipping</option>
                            <option value="roro">RoRo</option>
                            <option value="air">Air Freight</option>
                            <option value="not_sure">Not Sure — Advise Me</option>
                        </select>
                    </div>
                </div>
                <div><label class="block text-sm font-semibold text-gray-700 mb-1.5">Additional Information</label><textarea name="additional_info" rows="4" class="web-input" placeholder="Budget, special requirements, questions...">{{ old('additional_info') }}</textarea></div>
                <button type="submit" class="w-full py-4 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-2xl transition-colors shadow-lg shadow-amber-200">Submit Quote Request</button>
            </form>
        </div>
    </section>
</div>
</x-website-layout>

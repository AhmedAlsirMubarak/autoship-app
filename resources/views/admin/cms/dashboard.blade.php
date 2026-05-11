<x-app-layout title="Website CMS">
<div class="p-6 space-y-6">

    {{-- CMS Nav pills --}}
    <div class="flex flex-wrap gap-2">
        @php
        $cmsPills = [
            ['route'=>'admin.cms.dashboard',      'label'=>'Overview'],
            ['route'=>'admin.cms.settings',       'label'=>'Site Settings'],
            ['route'=>'admin.cms.pages.edit',     'label'=>'Home',        'param'=>'home'],
            ['route'=>'admin.cms.pages.edit',     'label'=>'About',       'param'=>'about'],
            ['route'=>'admin.cms.pages.edit',     'label'=>'Services',    'param'=>'services'],
            ['route'=>'admin.cms.pages.edit',     'label'=>'Gallery',     'param'=>'gallery'],
            ['route'=>'admin.cms.pages.edit',     'label'=>'Request',     'param'=>'request'],
            ['route'=>'admin.cms.pages.edit',     'label'=>'Contact',     'param'=>'contact'],
            ['route'=>'admin.cms.gallery',        'label'=>'Gallery Mgr'],
            ['route'=>'admin.cms.testimonials',   'label'=>'Testimonials'],
            ['route'=>'admin.cms.contacts',       'label'=>'Contacts'],
            ['route'=>'admin.cms.quote-requests', 'label'=>'Quotes'],
        ];
        @endphp
        @foreach($cmsPills as $p)
        @php $url = isset($p['param']) ? route($p['route'], $p['param']) : route($p['route']); @endphp
        <a href="{{ $url }}"
            class="{{ request()->url() === $url ? 'bg-amber-500 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-amber-50 hover:text-amber-700 hover:border-amber-200' }} relative flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold transition-colors">
            {{ $p['label'] }}
            @if(isset($p['badge']) && $p['badge'] > 0)
            <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center">{{ $p['badge'] }}</span>
            @endif
        </a>
        @endforeach
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        @foreach([['label'=>'Pages','value'=>$stats['pages'],'color'=>'bg-indigo-50 text-indigo-700'],['label'=>'Gallery Images','value'=>$stats['gallery_images'],'color'=>'bg-purple-50 text-purple-700'],['label'=>'Testimonials','value'=>$stats['testimonials'],'color'=>'bg-amber-50 text-amber-700'],['label'=>'New Contacts','value'=>$stats['new_contacts'],'color'=>'bg-red-50 text-red-700'],['label'=>'New Quote Requests','value'=>$stats['new_quote_requests'],'color'=>'bg-green-50 text-green-700']] as $s)
        <div class="card p-4 text-center">
            <div class="text-2xl font-bold {{ explode(' ',$s['color'])[1] }}">{{ $s['value'] }}</div>
            <div class="text-xs text-gray-400 mt-1">{{ $s['label'] }}</div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="table-wrap">
            <div class="card-header">
                <h2 class="card-title">Recent Contact Submissions</h2>
                <a href="{{ route('admin.cms.contacts') }}" class="text-xs text-amber-600 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentContacts as $c)
                <div class="px-5 py-3.5 flex items-center justify-between">
                    <div>
                        <div class="font-medium text-gray-800 text-sm">{{ $c->name }}</div>
                        <div class="text-xs text-gray-400">{{ $c->subject }}</div>
                    </div>
                    <span class="{{ $c->status==='new' ? 'badge-red' : 'badge-gray' }}">{{ $c->status }}</span>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-sm">No submissions yet</div>
                @endforelse
            </div>
        </div>
        <div class="table-wrap">
            <div class="card-header">
                <h2 class="card-title">Recent Quote Requests</h2>
                <a href="{{ route('admin.cms.quote-requests') }}" class="text-xs text-amber-600 font-medium">View all →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentQuotes as $q)
                <div class="px-5 py-3.5 flex items-center justify-between">
                    <div>
                        <div class="font-medium text-gray-800 text-sm">{{ $q->name }}</div>
                        <div class="text-xs text-gray-400">{{ $q->origin_country }} → {{ $q->destination_country }}</div>
                    </div>
                    <span class="{{ $q->status==='new' ? 'badge-green' : 'badge-gray' }}">{{ $q->status }}</span>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-sm">No requests yet</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card p-5 flex items-center justify-between">
        <div>
            <div class="font-semibold text-gray-800">View Public Website</div>
            <div class="text-sm text-gray-500 mt-0.5">See your changes live</div>
        </div>
        <a href="{{ route('website.home') }}" target="_blank" class="flex items-center gap-2 px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-xl transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            Open Website
        </a>
    </div>
</div>
</x-app-layout>

<x-app-layout title="Quote Requests">
    <div class="p-6 space-y-4">
        <div class="flex items-center gap-3">
            <form method="GET" class="flex gap-2">
                <select name="status" class="form-select w-44" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['new','reviewing','quoted','converted','declined'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                @if(request('status'))<a href="{{ route('admin.cms.quote-requests') }}" class="btn-secondary">Clear</a>@endif
            </form>
        </div>
        <div class="space-y-3">
        @forelse($quotes as $q)
            <div x-data="{ open: false }" class="card overflow-hidden">
                <div @click="open = !open" class="px-5 py-4 flex items-start gap-4 cursor-pointer hover:bg-gray-50 transition-colors">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-0.5">
                            @if($q->status==='new')<span class="w-2 h-2 rounded-full bg-red-500 flex-shrink-0"></span>@endif
                            <span class="font-semibold text-gray-900 text-sm">{{ $q->name }}</span>
                            <span class="text-gray-400 text-xs">·</span>
                            <span class="text-gray-500 text-xs">{{ $q->email }}</span>
                        </div>
                        <p class="text-sm text-gray-700 font-medium">
                            {{ $q->vehicle_quantity }}× {{ $q->vehicle_year }} {{ $q->vehicle_make }} {{ $q->vehicle_model }}
                            <span class="text-gray-400 mx-1">·</span>
                            {{ $q->origin_country }} → {{ $q->destination_country }}
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $q->created_at->diffForHumans() }} · {{ ucfirst(str_replace('_',' ',$q->service_type)) }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-status-badge :status="$q->status" />
                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open?'rotate-180':''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
                <div x-show="open" x-collapse class="border-t border-gray-100">
                    <div class="px-5 py-4 grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        <div><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Phone</p><p class="text-sm">{{ $q->phone ?? '—' }}</p></div>
                        <div><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Company</p><p class="text-sm">{{ $q->company ?? '—' }}</p></div>
                        <div><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Destination Port</p><p class="text-sm">{{ $q->destination_port ?? '—' }}</p></div>
                        <div><p class="text-xs text-gray-400 uppercase tracking-wide mb-0.5">Country</p><p class="text-sm">{{ $q->country }}</p></div>
                    </div>
                    @if($q->additional_info)
                    <div class="px-5 pb-3"><p class="text-xs text-gray-400 uppercase tracking-wide mb-1">Additional Info</p><p class="text-sm text-gray-700">{{ $q->additional_info }}</p></div>
                    @endif
                    <div class="px-5 pb-4">
                        <form method="POST" action="{{ route('admin.cms.quote-requests.update',$q) }}" class="flex flex-wrap items-end gap-3">
                            @csrf @method('PATCH')
                            <div>
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select w-36">
                                    @foreach(['new','reviewing','quoted','converted','declined'] as $s)
                                        <option value="{{ $s }}" @selected($q->status===$s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1">
                                <label class="form-label">Admin Notes</label>
                                <input name="admin_notes" value="{{ $q->admin_notes }}" class="form-input" placeholder="Notes…" />
                            </div>
                            <button type="submit" class="btn-primary">Save</button>
                            <a href="mailto:{{ $q->email }}?subject=Your Quote Request" class="btn-secondary">Reply</a>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center text-gray-400">No quote requests found.</div>
        @endforelse
        </div>
        <div>{{ $quotes->links() }}</div>
    </div>
</x-app-layout>

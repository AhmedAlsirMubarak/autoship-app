<x-app-layout title="Contact Inbox">
    <div class="p-6 space-y-4">
        <div class="flex items-center gap-3">
            <form method="GET" class="flex gap-2">
                <select name="status" class="form-select w-44" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    @foreach(['new','read','replied','archived'] as $s)
                        <option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                @if(request('status'))<a href="{{ route('admin.cms.contacts') }}" class="btn-secondary">Clear</a>@endif
            </form>
        </div>
        <div class="space-y-3">
        @forelse($contacts as $c)
            <div x-data="{ open: false }" class="card overflow-hidden">
                <div @click="open = !open"
                     class="px-5 py-4 flex items-start gap-4 cursor-pointer hover:bg-gray-50 transition-colors">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-0.5">
                            @if($c->status === 'new')<span class="w-2 h-2 rounded-full bg-red-500 flex-shrink-0"></span>@endif
                            <span class="font-semibold text-gray-900 text-sm">{{ $c->name }}</span>
                            <span class="text-gray-400 text-xs">·</span>
                            <span class="text-gray-500 text-xs">{{ $c->email }}</span>
                        </div>
                        <p class="text-sm text-gray-700 font-medium">{{ $c->subject }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $c->created_at->diffForHumans() }}
                            @if($c->company) · {{ $c->company }}@endif
                            @if($c->country) · {{ $c->country }}@endif
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-status-badge :status="$c->status" />
                        <svg class="w-4 h-4 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
                <div x-show="open" x-collapse class="border-t border-gray-100">
                    <div class="px-5 py-4">
                        <p class="text-sm text-gray-700 mb-4 whitespace-pre-line">{{ $c->message }}</p>
                        <form method="POST" action="{{ route('admin.cms.contacts.update',$c) }}" class="flex flex-wrap items-end gap-3">
                            @csrf @method('PATCH')
                            <div>
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select w-36">
                                    @foreach(['new','read','replied','archived'] as $s)
                                        <option value="{{ $s }}" @selected($c->status===$s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1">
                                <label class="form-label">Admin Notes</label>
                                <input name="admin_notes" value="{{ $c->admin_notes }}" class="form-input" placeholder="Internal notes…" />
                            </div>
                            <button type="submit" class="btn-primary">Save</button>
                            <a href="mailto:{{ $c->email }}?subject=Re: {{ $c->subject }}" class="btn-secondary">Reply by Email</a>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="card p-10 text-center text-gray-400">No contact submissions found.</div>
        @endforelse
        </div>
        <div>{{ $contacts->links() }}</div>
    </div>
</x-app-layout>

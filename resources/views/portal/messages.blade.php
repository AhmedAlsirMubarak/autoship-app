<x-portal-layout title="Messages">
<div class="p-6 space-y-6">

    {{-- Compose --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">New Message</h2>
        </div>
        <form method="POST" action="{{ route('portal.messages.send') }}" class="p-5 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Subject" name="subject" value="{{ old('subject') }}" placeholder="e.g. Update on my shipment" />
                <x-select label="Related Vehicle (optional)" name="vehicle_id">
                    <option value="">— No specific vehicle —</option>
                    @foreach($vehicles as $v)
                    <option value="{{ $v->id }}" {{ (old('vehicle_id') == $v->id || request('vehicle') == $v->id) ? 'selected' : '' }}>
                        {{ $v->stock_number }} — {{ $v->full_name }}
                    </option>
                    @endforeach
                </x-select>
            </div>
            <x-textarea label="Message" name="body" rows="4" placeholder="Write your message here…">{{ old('body') }}</x-textarea>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                Send Message
            </button>
        </form>
    </div>

    {{-- Message thread --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Message History</h2>
            <span class="text-xs text-gray-400">{{ $messages->count() }} message(s)</span>
        </div>
        @forelse($messages as $msg)
        @php $isOutgoing = $msg->from_user_id === auth()->id() @endphp
        <div class="border-b border-gray-50 last:border-0 px-5 py-4 {{ $isOutgoing ? 'bg-amber-50/40' : '' }}">
            <div class="flex items-start justify-between gap-3 mb-2">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full {{ $isOutgoing ? 'bg-amber-500' : 'bg-slate-700' }} flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                        {{ strtoupper(substr($isOutgoing ? auth()->user()->name : ($msg->sender?->name ?? 'T'), 0, 1)) }}
                    </div>
                    <div>
                        <span class="text-sm font-semibold text-gray-800">{{ $isOutgoing ? 'You' : ($msg->sender?->name ?? 'Team') }}</span>
                        @if($msg->vehicle)
                        <span class="ml-2 text-xs bg-gray-100 text-gray-500 px-1.5 py-0.5 rounded font-mono">{{ $msg->vehicle->stock_number }}</span>
                        @endif
                    </div>
                </div>
                <span class="text-xs text-gray-400 flex-shrink-0">{{ $msg->created_at->format('M j, Y · g:i a') }}</span>
            </div>
            <p class="text-sm font-semibold text-gray-700 mb-1">{{ $msg->subject }}</p>
            <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $msg->body }}</p>
        </div>
        @empty
        <div class="px-5 py-12 text-center">
            <svg class="w-10 h-10 text-gray-200 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <p class="text-sm text-gray-400">No messages yet. Send one above.</p>
        </div>
        @endforelse
    </div>

</div>
</x-portal-layout>

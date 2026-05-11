<x-app-layout :title="$message->subject">
<div class="p-6 max-w-2xl mx-auto">
    <div class="card overflow-hidden">
        <div class="card-header">
            <div>
                <h2 class="card-title">{{ $message->subject }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">From {{ $message->sender?->name }} · {{ $message->created_at->format('M j, Y g:i A') }}</p>
            </div>
            <a href="{{ route('messages.index') }}" class="btn-ghost text-xs">← Back</a>
        </div>
        <div class="p-6">
            <div class="prose prose-sm max-w-none text-gray-700 whitespace-pre-line">{{ $message->body }}</div>
            @if($message->vehicle)
            <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <p class="text-xs font-semibold text-amber-700 mb-1">Related Vehicle</p>
                <a href="{{ route('vehicles.show',$message->vehicle) }}" class="font-mono text-sm font-bold text-amber-700 hover:underline">{{ $message->vehicle->stock_number }} — {{ $message->vehicle->full_name }}</a>
            </div>
            @endif
        </div>
    </div>
</div>
</x-app-layout>

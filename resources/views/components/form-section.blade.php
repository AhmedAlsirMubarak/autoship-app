@props(['title'])
<div class="space-y-4">
    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest border-b border-gray-100 pb-2">{{ $title }}</h3>
    {{ $slot }}
</div>

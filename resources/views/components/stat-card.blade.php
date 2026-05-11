@props(['label', 'value', 'color' => 'amber', 'href' => null])
@php
$colors = [
    'amber'  => 'bg-amber-100 text-amber-600',
    'blue'   => 'bg-blue-100 text-blue-600',
    'green'  => 'bg-green-100 text-green-600',
    'indigo' => 'bg-indigo-100 text-indigo-600',
    'purple' => 'bg-purple-100 text-purple-600',
    'sky'    => 'bg-sky-100 text-sky-600',
    'orange' => 'bg-orange-100 text-orange-600',
];
$tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif
    class="card p-4 flex items-center gap-3 {{ $href ? 'hover:border-amber-200 hover:shadow-sm transition-all' : '' }}">
    <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0 {{ $colors[$color] ?? $colors['amber'] }}">
        {{ $slot }}
    </div>
    <div>
        <div class="text-2xl font-bold text-gray-900 leading-none">{{ $value }}</div>
        <div class="text-xs text-gray-400 mt-1">{{ $label }}</div>
    </div>
</{{ $tag }}>

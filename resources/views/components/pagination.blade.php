@if($paginator->hasPages())
<div class="flex items-center justify-between px-5 py-3 border-t border-gray-100">
    <p class="text-sm text-gray-500">
        Showing <span class="font-medium">{{ $paginator->firstItem() }}</span>–<span class="font-medium">{{ $paginator->lastItem() }}</span>
        of <span class="font-medium">{{ $paginator->total() }}</span> results
    </p>
    <div class="flex gap-1">
        @foreach($paginator->links()->elements[0] as $page => $url)
            @if(is_string($page))
                <a href="{{ $url }}"
                    class="px-3 py-1.5 text-sm rounded-md transition-colors {{ $paginator->currentPage() == $page ? 'bg-amber-500 text-white font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                    {{ $page }}
                </a>
            @endif
        @endforeach
    </div>
</div>
@endif

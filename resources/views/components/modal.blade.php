@props(['name', 'title' => ''])
<div x-data x-show="$store.modal === '{{ $name }}'" x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="$store.modal = null"></div>
    <div class="relative bg-white rounded-2xl shadow-xl max-w-lg w-full mx-4 overflow-hidden">
        @if($title)
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900">{{ $title }}</h3>
            <button @click="$store.modal = null" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif
        <div class="p-6">{{ $slot }}</div>
    </div>
</div>

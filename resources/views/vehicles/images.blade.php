<x-app-layout :title="$vehicle->stock_number . ' — Photos'">
<div class="p-6 max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('vehicles.show',$vehicle) }}" class="text-sm text-gray-400 hover:text-gray-600 transition-colors">
                ← {{ $vehicle->stock_number }} — {{ $vehicle->full_name }}
            </a>
            <h1 class="text-xl font-bold text-gray-900 mt-1">Vehicle Photos</h1>
        </div>
        <span class="text-sm text-gray-400">{{ $vehicle->images->count() }} photo(s)</span>
    </div>

    {{-- Upload card --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Upload New Photos</h2>
        </div>
        <div class="p-5">
            <form method="POST" action="{{ route('vehicles.images.upload',$vehicle) }}"
                  enctype="multipart/form-data"
                  x-data="vehicleImageUpload()">
                @csrf

                {{-- Drop zone --}}
                <div @dragover.prevent="dragging=true"
                     @dragleave.prevent="dragging=false"
                     @drop.prevent="handleDrop($event)"
                     :class="dragging ? 'border-amber-400 bg-amber-50' : 'border-gray-200 hover:border-amber-300 hover:bg-gray-50'"
                     class="border-2 border-dashed rounded-xl p-10 text-center transition-colors cursor-pointer"
                     @click="$refs.fileInput.click()">
                    <input type="file" x-ref="fileInput" name="images[]"
                           multiple accept="image/*" class="hidden"
                           @change="handleFiles($event.target.files)">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-gray-500 font-medium">Click or drag &amp; drop photos here</p>
                    <p class="text-sm text-gray-400 mt-1">JPG, PNG, WebP — max 4 MB each — multiple files allowed</p>
                </div>

                {{-- Size errors --}}
                <template x-if="sizeErrors.length">
                    <div class="mt-3 space-y-1">
                        <template x-for="(err, i) in sizeErrors" :key="i">
                            <div class="flex items-start gap-2 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2">
                                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                                <span x-text="err"></span>
                            </div>
                        </template>
                    </div>
                </template>

                {{-- Previews --}}
                <template x-if="previews.length">
                    <div class="mt-4 space-y-3">
                        <p class="text-sm text-gray-500 font-medium" x-text="previews.length + ' file(s) ready to upload'"></p>
                        <div class="grid grid-cols-3 sm:grid-cols-5 gap-3">
                            <template x-for="(p, i) in previews" :key="i">
                                <div class="relative aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-50 group">
                                    <img :src="p.url" class="w-full h-full object-cover">
                                    <button type="button" @click="remove(i)"
                                            class="absolute top-1 right-1 w-6 h-6 bg-red-500 rounded-full text-white text-sm flex items-center justify-center hover:bg-red-600 transition-colors shadow">×</button>
                                    <div class="absolute bottom-0 inset-x-0 bg-black/40 text-white text-xs text-center py-0.5 truncate px-1" x-text="p.name"></div>
                                </div>
                            </template>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="btn-primary">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                Upload <span x-text="previews.length"></span> Photo(s)
                            </button>
                            <button type="button" @click="clear()" class="btn-secondary">Clear</button>
                        </div>
                    </div>
                </template>
            </form>
        </div>
    </div>

    {{-- Existing photos grid --}}
    @if($vehicle->images->count())
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Existing Photos ({{ $vehicle->images->count() }})</h2>
            <span class="text-xs text-gray-400">Hover a photo to edit or delete</span>
        </div>
        <div class="p-5 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($vehicle->images as $img)
            <div class="group relative rounded-xl overflow-hidden border border-gray-200 bg-gray-50 flex flex-col"
                 x-data="{ editing: false }">

                {{-- Image --}}
                <div class="relative aspect-square">
                    <img src="{{ $img->url() }}" alt="{{ $img->caption }}"
                         class="w-full h-full object-cover">

                    {{-- Delete button — top-right corner --}}
                    <form method="POST"
                          action="{{ route('vehicles.images.destroy',[$vehicle,$img]) }}"
                          onsubmit="return confirm('Delete this photo?')"
                          class="absolute top-1.5 right-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-md transition-colors"
                                title="Delete photo">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>

                    {{-- Edit caption button — top-left corner --}}
                    <button type="button" @click="editing=!editing"
                            class="absolute top-1.5 left-1.5 w-7 h-7 bg-white/90 hover:bg-white text-gray-600 rounded-full flex items-center justify-center shadow-md opacity-0 group-hover:opacity-100 transition-opacity duration-150"
                            title="Edit caption">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </button>
                </div>

                {{-- Caption row --}}
                <div class="p-2">
                    <p x-show="!editing" class="text-xs text-gray-400 truncate min-h-5">
                        {{ $img->caption ?: '— no caption —' }}
                    </p>
                    <form x-show="editing"
                          method="POST"
                          action="{{ route('vehicles.images.caption',[$vehicle,$img]) }}"
                          class="flex gap-1">
                        @csrf @method('PATCH')
                        <input type="text" name="caption"
                               value="{{ $img->caption }}"
                               placeholder="Add caption…"
                               class="form-input text-xs py-1 px-2 flex-1 min-w-0">
                        <button type="submit"
                                class="px-2 py-1 bg-amber-500 hover:bg-amber-600 text-white text-xs rounded-lg transition-colors font-semibold">
                            Save
                        </button>
                    </form>
                </div>

            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="card p-10 text-center">
        <svg class="w-12 h-12 text-gray-200 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <p class="text-gray-400 text-sm">No photos yet. Upload some above.</p>
    </div>
    @endif

</div>

<script>
function vehicleImageUpload() {
    return {
        dragging: false,
        previews: [],
        sizeErrors: [],
        handleFiles(fileList) {
            this.sizeErrors = [];
            Array.from(fileList).forEach(file => {
                if (file.size > 4 * 1024 * 1024) {
                    this.sizeErrors.push(`"${file.name}" is too large (${(file.size/1024/1024).toFixed(1)} MB). Max allowed is 4 MB.`);
                } else {
                    this.previews.push({ url: URL.createObjectURL(file), name: file.name, file });
                }
            });
            this.syncInput();
        },
        handleDrop(e) {
            this.dragging = false;
            this.handleFiles(e.dataTransfer.files);
        },
        remove(i) {
            URL.revokeObjectURL(this.previews[i].url);
            this.previews.splice(i, 1);
            this.syncInput();
        },
        clear() {
            this.previews.forEach(p => URL.revokeObjectURL(p.url));
            this.previews = [];
            this.$refs.fileInput.value = '';
        },
        syncInput() {
            const dt = new DataTransfer();
            this.previews.forEach(p => dt.items.add(p.file));
            this.$refs.fileInput.files = dt.files;
        },
    }
}
</script>
</x-app-layout>

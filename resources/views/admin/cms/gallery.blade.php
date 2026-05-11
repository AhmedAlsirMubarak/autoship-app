<x-app-layout title="Gallery Manager">
<div class="p-6 space-y-6" x-data="{
    showUpload: false,
    editImage: null,
}">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Gallery Manager</h1>
            <p class="text-sm text-gray-500 mt-1">{{ $images->total() }} images total</p>
        </div>
        <button @click="showUpload = true" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
            Upload Images
        </button>
    </div>

    {{-- Upload modal --}}
    <div x-show="showUpload" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full mx-4">
            <h3 class="font-bold text-gray-900 mb-5">Upload Gallery Images</h3>
            <form method="POST" action="{{ route('admin.cms.gallery.upload') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <x-select label="Category" name="category">
                    @foreach(['general','vehicles','warehouse','team','events'] as $c)
                    <option value="{{ $c }}">{{ ucfirst($c) }}</option>
                    @endforeach
                </x-select>
                <div>
                    <label class="form-label">Images (max 20)</label>
                    <input type="file" name="images[]" multiple accept="image/*" class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-amber-50 file:text-amber-700 file:font-semibold hover:file:bg-amber-100 cursor-pointer">
                </div>
                <div class="flex gap-3">
                    <button type="button" @click="showUpload=false" class="flex-1 btn-secondary justify-center">Cancel</button>
                    <button type="submit" class="flex-1 btn-primary justify-center">Upload</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Image grid --}}
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
        @foreach($images as $img)
        <div class="group relative aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
            <img src="{{ $img->url() }}" alt="{{ $img->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-all duration-200 flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
                <button @click="editImage = {{ json_encode(['id'=>$img->id,'title'=>$img->title,'caption'=>$img->caption,'category'=>$img->category,'is_published'=>$img->is_published]) }}"
                    class="w-8 h-8 bg-white/90 rounded-lg flex items-center justify-center text-gray-700 hover:bg-white">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>
                <form method="POST" action="{{ route('admin.cms.gallery.delete', $img) }}" onsubmit="return confirm('Delete this image?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-8 h-8 bg-red-500/90 rounded-lg flex items-center justify-center text-white hover:bg-red-600">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
            @if(!$img->is_published)
            <div class="absolute top-1.5 left-1.5">
                <span class="text-xs bg-red-500 text-white px-1.5 py-0.5 rounded font-semibold">Hidden</span>
            </div>
            @endif
            <div class="absolute bottom-1.5 right-1.5">
                <span class="text-xs bg-black/50 text-white px-1.5 py-0.5 rounded capitalize">{{ $img->category }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <x-pagination :paginator="$images" />

    {{-- Edit modal --}}
    <div x-show="editImage" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-xl p-7 max-w-sm w-full mx-4 space-y-4">
            <h3 class="font-bold text-gray-900">Edit Image</h3>
            <template x-if="editImage">
                <form :action="'{{ url('admin/cms/gallery') }}/' + editImage.id" method="POST" class="space-y-4">
                    @csrf @method('PATCH')
                    <div><label class="form-label">Title</label><input type="text" name="title" :value="editImage.title" class="form-input w-full"></div>
                    <div><label class="form-label">Caption</label><input type="text" name="caption" :value="editImage.caption" class="form-input w-full"></div>
                    <div>
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select w-full">
                            @foreach(['general','vehicles','warehouse','team','events'] as $c)
                            <option value="{{ $c }}" :selected="editImage.category === '{{ $c }}'">{{ ucfirst($c) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" :checked="editImage.is_published" class="w-4 h-4 rounded border-gray-300 text-amber-500">
                        <span class="text-sm text-gray-700">Visible on website</span>
                    </label>
                    <div class="flex gap-3">
                        <button type="button" @click="editImage=null" class="flex-1 btn-secondary justify-center">Cancel</button>
                        <button type="submit" class="flex-1 btn-primary justify-center">Save</button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
</x-app-layout>

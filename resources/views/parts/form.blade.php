<x-app-layout :title="isset($part) ? 'Edit Part' : 'Add Part'">
    <div class="p-6 max-w-2xl">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ isset($part) ? 'Edit Part' : 'Add New Part' }}</h2></div>
            <form method="POST" action="{{ isset($part) ? route('parts.update',$part) : route('parts.store') }}" class="p-6 space-y-5">
                @csrf @if(isset($part)) @method('PUT') @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="form-label">Part Name *</label>
                        <input name="name" value="{{ old('name',$part->name??'') }}" class="form-input" required />
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Category</label>
                        <input name="category" value="{{ old('category',$part->category??'') }}" class="form-input" placeholder="Engine, Body, Interior…" />
                    </div>
                    <div>
                        <label class="form-label">Condition *</label>
                        <select name="condition" class="form-select" required>
                            @foreach(['new','used','refurbished','damaged'] as $c)
                                <option value="{{ $c }}" @selected(old('condition',$part->condition??'')===$c)>{{ ucfirst($c) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Quantity *</label>
                        <input name="quantity" type="number" min="1" value="{{ old('quantity',$part->quantity??1) }}" class="form-input" required />
                    </div>
                    <div>
                        <label class="form-label">Unit Price (USD)</label>
                        <input name="unit_price" type="number" step="0.01" value="{{ old('unit_price',$part->unit_price??'') }}" class="form-input" />
                    </div>
                    <div>
                        <label class="form-label">Weight (lbs)</label>
                        <input name="weight_lbs" type="number" step="0.01" value="{{ old('weight_lbs',$part->weight_lbs??'') }}" class="form-input" />
                    </div>
                    <div>
                        <label class="form-label">Origin Location</label>
                        <input name="origin_location" value="{{ old('origin_location',$part->origin_location??'') }}" class="form-input" />
                    </div>
                    <div>
                        <label class="form-label">Linked Buyer</label>
                        <select name="buyer_id" class="form-select">
                            <option value="">None</option>
                            @foreach($buyers as $b)
                                <option value="{{ $b->id }}" @selected(old('buyer_id',$part->buyer_id??'')==$b->id)>{{ $b->company_name }} ({{ $b->buyer_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Linked Vehicle</label>
                        <select name="vehicle_id" class="form-select">
                            <option value="">None</option>
                            @foreach($vehicles as $v)
                                <option value="{{ $v->id }}" @selected(old('vehicle_id',$part->vehicle_id??'')==$v->id)>{{ $v->stock_number }} — {{ $v->year }} {{ $v->make }} {{ $v->model }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if(isset($part))
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['available','reserved','shipped','delivered'] as $s)
                                <option value="{{ $s }}" @selected($part->status===$s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="md:col-span-2">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-textarea">{{ old('description',$part->description??'') }}</textarea>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                    <a href="{{ route('parts.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">{{ isset($part) ? 'Save Changes' : 'Add Part' }}</button>
                </div>
            </form>
        </div>
    </div>

    @if(isset($part))
    {{-- Photo Management (edit only) --}}
    <div class="mt-6 max-w-2xl" x-data="{
        files: [],
        sizeErrors: [],
        previews: [],
        syncInput() {
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f));
            document.getElementById('part-images-input').files = dt.files;
        },
        addFiles(newFiles) {
            this.sizeErrors = [];
            Array.from(newFiles).forEach(f => {
                if (f.size > 4 * 1024 * 1024) { this.sizeErrors.push(f.name); return; }
                this.files.push(f);
                this.previews.push(URL.createObjectURL(f));
            });
            this.syncInput();
        },
        remove(i) {
            URL.revokeObjectURL(this.previews[i]);
            this.files.splice(i, 1);
            this.previews.splice(i, 1);
            this.syncInput();
        }
    }">
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="card-title">Photos</h2>
                <span class="text-xs text-gray-400">{{ $part->images->count() }} saved</span>
            </div>

            {{-- Saved photos --}}
            @if($part->images->count())
            <div class="p-5 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                @foreach($part->images as $img)
                <div class="relative group aspect-square rounded-xl overflow-hidden border border-gray-100 bg-gray-50">
                    <img src="{{ $img->url() }}" class="w-full h-full object-cover">
                    <form method="POST" action="{{ route('parts.images.destroy', [$part, $img]) }}"
                          onsubmit="return confirm('Delete this photo?')"
                          class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 bg-black/40 transition-opacity">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow">
                            Delete
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            @endif

            {{-- New photo upload --}}
            <form method="POST" action="{{ route('parts.images.upload', $part) }}" enctype="multipart/form-data"
                  class="p-5 border-t border-gray-100 space-y-4">
                @csrf
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center cursor-pointer hover:border-indigo-400 transition-colors"
                     @dragover.prevent @drop.prevent="addFiles($event.dataTransfer.files)"
                     @click="$refs.fileInput.click()">
                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Drag & drop photos here or <span class="text-indigo-600 font-medium">browse</span></p>
                    <p class="text-xs text-gray-400 mt-1">Max 4 MB per photo</p>
                    <input id="part-images-input" x-ref="fileInput" type="file" name="images[]" multiple accept="image/*"
                           class="hidden" @change="addFiles($event.target.files)">
                </div>

                <template x-if="sizeErrors.length">
                    <div class="text-xs text-red-600 bg-red-50 border border-red-200 rounded-lg px-3 py-2 space-y-0.5">
                        <p class="font-semibold">File(s) too large (max 4 MB):</p>
                        <template x-for="name in sizeErrors" :key="name"><p x-text="name"></p></template>
                    </div>
                </template>

                <template x-if="previews.length">
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                        <template x-for="(src, i) in previews" :key="i">
                            <div class="relative group aspect-square rounded-xl overflow-hidden border border-gray-100 bg-gray-50">
                                <img :src="src" class="w-full h-full object-cover">
                                <button type="button" @click="remove(i)"
                                        class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 bg-black/40 transition-opacity">
                                    <span class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg shadow">Remove</span>
                                </button>
                            </div>
                        </template>
                    </div>
                </template>

                <div class="flex justify-end">
                    <button type="submit" x-show="previews.length > 0"
                            class="btn-primary text-sm">
                        Upload Photos
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</x-app-layout>

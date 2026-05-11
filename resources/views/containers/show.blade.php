<x-app-layout :title="'Container ' . $container->container_number">
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="card p-6">
        <div class="flex flex-wrap items-start gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="font-mono font-bold text-lg text-indigo-700">{{ $container->container_number }}</span>
                    <x-status-badge :status="$container->status" type="container" />
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded font-medium">{{ $container->container_type }}</span>
                </div>
                <div class="mt-2 flex flex-wrap gap-6 text-sm text-gray-500">
                    <span><span class="font-medium text-gray-700">{{ $container->origin_port }}</span>
                        <span class="mx-2 text-gray-300">→</span>
                        <span class="font-medium text-gray-700">{{ $container->destination_port }}</span></span>
                    @if($container->vessel_name)<span>🚢 {{ $container->vessel_name }}</span>@endif
                    @if($container->shipping_line)<span>{{ $container->shipping_line }}</span>@endif
                </div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold {{ $container->is_full ? 'text-red-500' : 'text-green-600' }}">
                    {{ $container->vehicles->count() }}/{{ $container->max_capacity }}
                </div>
                <div class="text-xs text-gray-400">vehicles</div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-100">
            @foreach(['Gate Cutoff'=>$container->gate_cutoff?->format('M j, Y'),'ETD'=>$container->etd?->format('M j, Y'),'ETA'=>$container->eta?->format('M j, Y'),'B/L Number'=>$container->bl_number] as $lbl=>$val)
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide">{{ $lbl }}</div>
                <div class="text-sm font-semibold {{ $lbl==='Gate Cutoff' && $container->gate_cutoff?->isPast() ? 'text-red-500' : 'text-gray-700' }}">{{ $val ?? '—' }}</div>
            </div>
            @endforeach
        </div>
        @if($container->tracking_url)
        <div class="mt-4 pt-4 border-t border-gray-100">
            <div class="text-xs text-gray-400 uppercase tracking-wide">Tracking URL</div>
            <a href="{{ $container->tracking_url }}" target="_blank" rel="noopener"
               class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 hover:underline break-all">
                {{ $container->tracking_url }}
            </a>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Vehicle manifest --}}
        <div class="xl:col-span-2 table-wrap">
            <div class="card-header">
                <h2 class="card-title">Vehicle Manifest <span class="text-xs font-normal text-gray-400">({{ $container->vehicles->count() }} loaded)</span></h2>
                @if($container->is_full)
                <span class="text-xs bg-red-100 text-red-600 font-semibold px-2 py-0.5 rounded">CONTAINER FULL</span>
                @endif
            </div>
            <table class="table-base">
                <thead><tr>
                    <th class="table-th w-8">#</th>
                    <th class="table-th">Stock / VIN</th>
                    <th class="table-th">Vehicle</th>
                    <th class="table-th">Buyer</th>
                    <th class="table-th w-10"></th>
                </tr></thead>
                <tbody>
                    @forelse($container->vehicles as $i => $v)
                    <tr class="table-tr">
                        <td class="table-td text-gray-400 font-mono text-xs">{{ $i+1 }}</td>
                        <td class="table-td">
                            <a href="{{ route('vehicles.show',$v) }}" class="font-mono text-xs font-bold text-amber-700 hover:text-amber-800">{{ $v->stock_number }}</a>
                            <div class="font-mono text-xs text-gray-400 mt-0.5">{{ $v->vin }}</div>
                        </td>
                        <td class="table-td font-medium text-gray-800">{{ $v->full_name }}</td>
                        <td class="table-td text-gray-500 text-xs">{{ $v->buyer?->displayName() ?? '—' }}</td>
                        <td class="table-td">
                            <form method="POST" action="{{ route('containers.vehicles.remove',[$container,$v]) }}"
                                onsubmit="return confirm('Remove {{ $v->stock_number }} from this container?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="table-td text-center text-gray-400 py-10 text-sm">No vehicles loaded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Add vehicle + capacity --}}
        <div class="space-y-4">
            @if(!$container->is_full)
            <div class="card p-5">
                <h2 class="card-title mb-3">Add Vehicle</h2>
                <form method="POST" action="{{ route('containers.vehicles.add',$container) }}" class="space-y-3">
                    @csrf
                    <x-select label="Select inspected vehicle" name="vehicle_id">
                        <option value="">Choose vehicle...</option>
                        @foreach($availableVehicles as $v)
                        <option value="{{ $v->id }}">{{ $v->stock_number }} — {{ $v->full_name }}{{ $v->buyer ? ' ('.$v->buyer->displayName().')' : '' }}</option>
                        @endforeach
                    </x-select>
                    <x-select label="Position (optional)" name="position">
                        <option value="">Auto-assign</option>
                        @for($i=1;$i<=$container->max_capacity;$i++)
                        <option value="{{ $i }}">Position {{ $i }}</option>
                        @endfor
                    </x-select>
                    <button type="submit" class="btn-primary w-full justify-center">Add to Container</button>
                </form>
            </div>
            @endif

            {{-- Visual capacity --}}
            <div class="card p-5">
                <h2 class="card-title mb-3">Capacity</h2>
                <div class="grid grid-cols-2 gap-2">
                    @for($i=1;$i<=$container->max_capacity;$i++)
                    <div class="h-16 rounded-lg border-2 flex items-center justify-center
                        {{ $i <= $container->vehicles->count() ? 'bg-indigo-100 border-indigo-300' : 'bg-gray-50 border-dashed border-gray-200' }}">
                        <svg class="w-6 h-6 {{ $i <= $container->vehicles->count() ? 'text-indigo-500' : 'text-gray-200' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6m0 0l2 .01M15 16V9.5A1.5 1.5 0 0116.5 8H19l2 4v4"/>
                        </svg>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    {{-- Shipping Documents --}}
    @php $docErrors = $errors->hasAny(['document_type','label','file']); @endphp
    <div class="card overflow-hidden" x-data="{ open: {{ $docErrors ? 'true' : 'false' }} }">
        <div class="card-header">
            <h2 class="card-title">Shipping Documents</h2>
            <span class="text-xs text-gray-400">{{ $container->documents->count() }} document(s)</span>
        </div>
        <div class="p-5 space-y-5">

            {{-- Upload form --}}
            <div>
                <button type="button" @click="open = !open"
                        class="btn-secondary text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span x-text="open ? 'Cancel' : 'Attach Document'"></span>
                </button>

                <div x-show="open" x-transition class="mt-4 bg-gray-50 border border-gray-200 rounded-xl p-5">
                    <form method="POST" action="{{ route('containers.documents.upload', $container) }}"
                          enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        @if($docErrors)
                        <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700 space-y-1">
                            @error('document_type')<div>{{ $message }}</div>@enderror
                            @error('label')<div>{{ $message }}</div>@enderror
                            @error('file')<div>{{ $message }}</div>@enderror
                        </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Document Type <span class="text-red-500">*</span></label>
                                <select name="document_type" required
                                        class="w-full rounded-lg border {{ $errors->has('document_type') ? 'border-red-400' : 'border-gray-300' }} px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                    <option value="">Select type…</option>
                                    @foreach(['export_declaration'=>'Export Declaration','release_of_cargo'=>'Release of Cargo','bill_of_lading'=>'Bill of Lading','other'=>'Other'] as $val=>$lbl)
                                    <option value="{{ $val }}" {{ old('document_type') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Custom Label <span class="text-gray-400">(optional)</span></label>
                                <input type="text" name="label" value="{{ old('label') }}" placeholder="e.g. Final B/L — revised"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">File <span class="text-red-500">*</span></label>
                            <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                                   class="block w-full text-sm text-gray-500
                                          file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                          file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100 cursor-pointer">
                            <p class="mt-1 text-xs text-gray-400">PDF, JPG, PNG, WebP, DOC, DOCX — max 4 MB</p>
                        </div>
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Upload Document
                        </button>
                    </form>
                </div>
            </div>

            {{-- Document list --}}
            @if($container->documents->count())
            <div class="divide-y divide-gray-100 border border-gray-200 rounded-xl overflow-hidden">
                @foreach($container->documents as $doc)
                @php
                    $typeColors = [
                        'export_declaration' => 'bg-blue-100 text-blue-700',
                        'release_of_cargo'   => 'bg-green-100 text-green-700',
                        'bill_of_lading'     => 'bg-amber-100 text-amber-700',
                        'other'              => 'bg-gray-100 text-gray-600',
                    ];
                    $ext = strtolower(pathinfo($doc->original_filename, PATHINFO_EXTENSION));
                    $isPdf = $ext === 'pdf';
                    $isImage = in_array($ext, ['jpg','jpeg','png','webp']);
                @endphp
                <div class="flex items-center gap-4 px-4 py-3 bg-white hover:bg-gray-50 transition-colors">
                    {{-- Icon --}}
                    <div class="shrink-0 w-10 h-10 rounded-lg flex items-center justify-center
                        {{ $isPdf ? 'bg-red-50' : ($isImage ? 'bg-indigo-50' : 'bg-amber-50') }}">
                        @if($isPdf)
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        @elseif($isImage)
                        <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @else
                        <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-medium text-sm text-gray-800 truncate">{{ $doc->displayName() }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $typeColors[$doc->document_type] ?? 'bg-gray-100 text-gray-600' }}">{{ $doc->typeLabel() }}</span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 truncate">
                            {{ $doc->original_filename }}
                            @if($doc->uploader)&nbsp;· {{ $doc->uploader->name }}@endif
                            &nbsp;· {{ $doc->created_at->format('M j, Y') }}
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="shrink-0 flex items-center gap-2">
                        <a href="{{ $doc->url() }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors"
                           title="View">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            View
                        </a>
                        <a href="{{ $doc->url() }}" download="{{ $doc->original_filename }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors"
                           title="Download">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download
                        </a>
                        <form method="POST" action="{{ route('containers.documents.destroy', [$container, $doc]) }}"
                              onsubmit="return confirm('Delete {{ addslashes($doc->displayName()) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 text-center py-4">No documents attached yet.</p>
            @endif
        </div>
    </div>

    {{-- Photos --}}
    <div class="card overflow-hidden" x-data="containerImageUpload()">
        <div class="card-header">
            <h2 class="card-title">Container Photos</h2>
            <span class="text-xs text-gray-400">{{ $container->images->count() }} photo(s)</span>
        </div>
        <div class="p-5 space-y-5">

            {{-- Upload form --}}
            <form method="POST" action="{{ route('containers.images.upload',$container) }}"
                  enctype="multipart/form-data">
                @csrf
                <div @dragover.prevent="dragging=true"
                     @dragleave.prevent="dragging=false"
                     @drop.prevent="handleDrop($event)"
                     :class="dragging ? 'border-indigo-400 bg-indigo-50' : 'border-gray-200 hover:border-indigo-300 hover:bg-gray-50'"
                     class="border-2 border-dashed rounded-xl p-8 text-center transition-colors cursor-pointer"
                     @click="$refs.fileInput.click()">
                    <input type="file" x-ref="fileInput" name="images[]" multiple accept="image/*"
                           class="hidden" @change="handleFiles($event.target.files)">
                    <svg class="w-9 h-9 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-sm text-gray-500 font-medium">Click or drag &amp; drop photos here</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — max 4 MB each</p>
                </div>

                <template x-if="sizeErrors.length > 0">
                    <div class="mt-3 space-y-1">
                        <template x-for="(err, i) in sizeErrors" :key="i">
                            <div class="flex items-start gap-2 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2">
                                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                                <span x-text="err"></span>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="previews.length > 0">
                    <div class="mt-4 space-y-3">
                        <p class="text-sm text-gray-500" x-text="previews.length + ' file(s) ready'"></p>
                        <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 gap-2">
                            <template x-for="(p,i) in previews" :key="i">
                                <div class="relative aspect-square rounded-lg overflow-hidden border border-gray-200">
                                    <img :src="p.url" class="w-full h-full object-cover">
                                    <button type="button" @click="remove(i)"
                                            class="absolute top-0.5 right-0.5 w-5 h-5 bg-red-500 rounded-full text-white text-xs flex items-center justify-center hover:bg-red-600 leading-none">×</button>
                                </div>
                            </template>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="btn-primary">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                Upload <span x-text="previews.length"></span> Photo(s)
                            </button>
                            <button type="button" @click="clear()" class="btn-secondary">Clear</button>
                        </div>
                    </div>
                </template>
            </form>

            {{-- Existing photos --}}
            @if($container->images->count())
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                @foreach($container->images as $img)
                <div class="group relative aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                    <img src="{{ $img->url() }}" alt="{{ $img->caption }}" class="w-full h-full object-cover">

                    {{-- Delete button — top-right corner --}}
                    <form method="POST" action="{{ route('containers.images.destroy',[$container,$img]) }}"
                          onsubmit="return confirm('Delete this photo?')"
                          class="absolute top-1.5 right-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-150">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow-md transition-colors"
                                title="Delete photo">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </form>

                    @if($img->caption)
                    <div class="absolute bottom-0 inset-x-0 bg-black/50 text-white text-xs py-1 px-2 truncate">{{ $img->caption }}</div>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 text-center py-4">No photos uploaded yet.</p>
            @endif
        </div>
    </div>

</div>

<script>
function containerImageUpload() {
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

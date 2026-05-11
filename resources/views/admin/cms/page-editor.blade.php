<x-app-layout :title="'Edit Page: ' . ucfirst($page->slug)">
<div class="p-6 max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.cms.dashboard') }}" class="btn-ghost text-sm">← CMS Dashboard</a>
        <a href="{{ route('website.' . ($page->slug === 'home' ? 'home' : $page->slug)) }}" target="_blank" class="btn-secondary text-xs">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            Preview
        </a>
    </div>

    {{-- Page SEO --}}
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">Page SEO — {{ ucfirst($page->slug) }}</h2>
        </div>
        <form method="POST" action="{{ route('admin.cms.pages.update', $page->slug) }}" class="p-5 space-y-4">
            @csrf @method('PATCH')
            <x-input label="Meta Title" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" />
            <x-textarea label="Meta Description (160 chars)" name="meta_description" rows="2">{{ old('meta_description', $page->meta_description) }}</x-textarea>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_published" value="1" class="w-4 h-4 rounded border-gray-300 text-amber-500" {{ $page->is_published ? 'checked' : '' }}>
                <span class="text-sm text-gray-700 font-medium">Page is published</span>
            </label>
            <button type="submit" class="btn-primary">Save SEO Settings</button>
        </form>
    </div>

    {{-- Sections --}}
    @foreach($page->sections as $section)
    <div class="card overflow-hidden">
        <div class="card-header">
            <div>
                <h3 class="card-title">{{ $section->label }}</h3>
                <span class="font-mono text-xs text-gray-400">{{ $section->section_key }}</span>
            </div>
            <div class="flex items-center gap-3">
                <label class="flex items-center gap-1.5 cursor-pointer text-xs text-gray-500">
                    <form method="POST" action="{{ route('admin.cms.sections.update', $section) }}" id="toggle-{{ $section->id }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="is_visible" value="{{ $section->is_visible ? '0' : '1' }}">
                    </form>
                    <input type="checkbox" {{ $section->is_visible ? 'checked' : '' }}
                        onchange="document.getElementById('toggle-{{ $section->id }}').submit()"
                        class="w-3.5 h-3.5 rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                    Visible
                </label>
                <form method="POST" action="{{ route('admin.cms.sections.destroy', $section) }}"
                      onsubmit="return confirm('Delete section &quot;{{ addslashes($section->label) }}&quot;? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete section">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.cms.sections.update', $section) }}"
            enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf @method('PATCH')
            @php $attrs = $section->getAttributes(); @endphp
            @if(array_key_exists('title', $attrs))
            <x-input label="Title" name="title" value="{{ old('title', $section->title) }}" />
            @endif
            @if(array_key_exists('subtitle', $attrs))
            <x-textarea label="Subtitle" name="subtitle" rows="2">{{ old('subtitle', $section->subtitle) }}</x-textarea>
            @endif
            @if(array_key_exists('body', $attrs))
            <x-textarea label="Body (HTML allowed)" name="body" rows="5" class="font-mono text-xs">{{ old('body', $section->body) }}</x-textarea>
            @endif
            @if(array_key_exists('button_label', $attrs))
            <div class="grid grid-cols-2 gap-4">
                <x-input label="Button Label" name="button_label" value="{{ old('button_label', $section->button_label) }}" />
                <x-input label="Button URL" name="button_url" value="{{ old('button_url', $section->button_url) }}" placeholder="/request or https://..." />
            </div>
            @endif

            <div x-data="{ sizeError: '' }">
                <label class="form-label">Section Image</label>

                @if($section->image)
                {{-- Current image with hover overlay --}}
                <div class="relative group w-36 h-24 rounded-xl overflow-hidden border border-gray-200 mb-3">
                    <img src="{{ $section->imageUrl() }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/55 transition-all duration-200 flex items-center justify-center opacity-0 group-hover:opacity-100">
                        <button type="submit"
                                form="del-img-{{ $section->id }}"
                                onclick="return confirm('Remove this image?')"
                                class="inline-flex items-center gap-1.5 bg-white/15 hover:bg-red-500 backdrop-blur-sm text-white text-xs font-medium px-3 py-1.5 rounded-lg border border-white/30 hover:border-red-500 shadow transition-all duration-150">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Remove
                        </button>
                    </div>
                </div>
                @endif

                {{-- Upload new / replace --}}
                <div class="flex items-center gap-3">
                    <label class="flex items-center gap-2 cursor-pointer px-4 py-2 rounded-lg border border-gray-200 bg-gray-50 hover:bg-amber-50 hover:border-amber-300 text-sm font-medium text-gray-600 hover:text-amber-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        {{ $section->image ? 'Replace image' : 'Upload image' }}
                        <input type="file" name="image" accept="image/*" class="hidden"
                               @change="const f=$event.target.files[0]; sizeError = f && f.size > 4*1024*1024 ? `&quot;${f.name}&quot; is too large (${(f.size/1024/1024).toFixed(1)} MB). Max allowed is 4 MB.` : ''; if(sizeError) $event.target.value=''">
                    </label>
                    <span class="text-xs text-gray-400">JPG, PNG, WebP — max 4 MB</span>
                </div>

                <div x-show="sizeError" class="flex items-start gap-2 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2 mt-2">
                    <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <span x-text="sizeError"></span>
                </div>
            </div>

            <button type="submit" class="btn-primary">Save Section</button>
        </form>

        @if($section->image)
        <form id="del-img-{{ $section->id }}" method="POST"
              action="{{ route('admin.cms.sections.image.destroy', $section) }}" class="hidden">
            @csrf @method('DELETE')
        </form>
        @endif
    </div>
    @endforeach
</div>
</x-app-layout>

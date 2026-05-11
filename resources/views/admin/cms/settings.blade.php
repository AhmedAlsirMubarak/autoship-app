<x-app-layout title="Site Settings">
<div class="p-6 max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Site Settings</h1>
            <p class="text-sm text-gray-500 mt-1">Global settings that appear across all pages</p>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 bg-green-50 border border-green-200 rounded-xl text-green-700 text-sm">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.cms.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PATCH')

        @foreach($settingsGrouped as $group => $settings)
        <div class="card overflow-hidden">
            <div class="card-header">
                <h2 class="card-title capitalize">{{ $group }} Settings</h2>
            </div>
            <div class="p-5 space-y-4">
                @foreach($settings as $setting)
                <div>
                    <label class="form-label">{{ $setting->label }}</label>
                    @if(in_array($setting->type, ['textarea','richtext']))
                    <textarea name="settings[{{ $setting->key }}]" rows="3" class="form-textarea w-full">{{ old("settings.{$setting->key}", $setting->value) }}</textarea>
                    @elseif($setting->type === 'image')
                    <div class="flex items-center gap-4">
                        @if($setting->value)
                        <img src="{{ str_starts_with($setting->value,'http') ? $setting->value : Storage::url($setting->value) }}" class="h-12 rounded-lg border border-gray-200 object-contain bg-gray-50 px-2">
                        @endif
                        <input type="file" name="images[{{ $setting->key }}]" accept="image/*" class="text-sm text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-amber-50 file:text-amber-700 file:font-semibold hover:file:bg-amber-100 cursor-pointer">
                        <input type="hidden" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}">
                    </div>
                    @else
                    <input type="{{ $setting->type === 'email' ? 'email' : ($setting->type === 'url' ? 'url' : 'text') }}"
                        name="settings[{{ $setting->key }}]"
                        value="{{ old("settings.{$setting->key}", $setting->value) }}"
                        class="form-input w-full">
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        <button type="submit" class="btn-primary">Save All Settings</button>
    </form>
</div>
</x-app-layout>

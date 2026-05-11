<x-app-layout title="Post Announcement">
<div class="p-6 max-w-2xl mx-auto">
    <div class="card overflow-hidden">
        <div class="card-header"><h2 class="card-title">Post Announcement</h2></div>
        <form method="POST" action="{{ route('announcements.store') }}" class="p-6 space-y-5">
            @csrf
            <x-input label="Title *" name="title" value="{{ old('title') }}" required :error="$errors->first('title')" />
            <div class="grid grid-cols-2 gap-4">
                <x-select label="Audience" name="audience">
                    <option value="all">All users</option>
                    <option value="buyers">Buyers only</option>
                    <option value="staff">Staff only</option>
                </x-select>
                <x-select label="Priority" name="priority">
                    <option value="normal">Normal</option>
                    <option value="important">Important</option>
                    <option value="urgent">Urgent</option>
                </x-select>
            </div>
            <x-textarea label="Body *" name="body" rows="8" :error="$errors->first('body')">{{ old('body') }}</x-textarea>
            <x-input label="Expires At (optional)" name="expires_at" type="datetime-local" value="{{ old('expires_at') }}" />
            <div class="flex justify-between pt-2">
                <a href="{{ route('announcements.index') }}" class="btn-ghost">← Cancel</a>
                <button type="submit" class="btn-primary">Publish Announcement</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

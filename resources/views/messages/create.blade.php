<x-app-layout title="New Message">
<div class="p-6 max-w-xl mx-auto">
    <div class="card overflow-hidden">
        <div class="card-header"><h2 class="card-title">New Message</h2></div>
        <form method="POST" action="{{ route('messages.store') }}" class="p-6 space-y-4">
            @csrf
            <x-select label="To *" name="to_user_id" :error="$errors->first('to_user_id')">
                <option value="">Select recipient...</option>
                @foreach($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </x-select>
            <x-input  label="Subject *" name="subject" value="{{ old('subject') }}" required :error="$errors->first('subject')" />
            <x-textarea label="Message *" name="body" rows="6" :error="$errors->first('body')">{{ old('body') }}</x-textarea>
            <div class="flex justify-between pt-2">
                <a href="{{ route('messages.index') }}" class="btn-ghost">← Cancel</a>
                <button type="submit" class="btn-primary">Send Message</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

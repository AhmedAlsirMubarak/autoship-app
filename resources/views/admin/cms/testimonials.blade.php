<x-app-layout title="Testimonials">
    <div class="p-6 space-y-6 max-w-3xl">
        {{-- Add form --}}
        <div class="card">
            <div class="card-header"><h2 class="card-title">Add Testimonial</h2></div>
            <form method="POST" action="{{ route('admin.cms.testimonials.store') }}" class="p-5 space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><label class="form-label">Client Name *</label><input name="client_name" class="form-input" required /></div>
                    <div><label class="form-label">Title</label><input name="client_title" class="form-input" placeholder="CEO, Manager…" /></div>
                    <div><label class="form-label">Company</label><input name="client_company" class="form-input" /></div>
                    <div><label class="form-label">Country</label><input name="client_country" class="form-input" /></div>
                    <div>
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select">
                            @foreach([5,4,3,2,1] as $r)<option value="{{ $r }}">{{ $r }} Stars</option>@endforeach
                        </select>
                    </div>
                    <div class="flex items-center gap-2 pt-5">
                        <input type="hidden" name="is_published" value="0"/>
                        <input type="checkbox" name="is_published" value="1" id="pub_new" checked class="w-4 h-4 rounded border-gray-300 text-amber-500" />
                        <label for="pub_new" class="text-sm text-gray-700">Published</label>
                    </div>
                    <div class="md:col-span-2"><label class="form-label">Quote *</label><textarea name="quote" rows="3" class="form-textarea" required></textarea></div>
                </div>
                <div class="flex justify-end"><button type="submit" class="btn-primary">Add Testimonial</button></div>
            </form>
        </div>

        {{-- Existing --}}
        <div class="space-y-3">
            @forelse($testimonials as $t)
            <div class="card p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $t->client_name }}</p>
                        <p class="text-xs text-gray-500">{{ $t->client_title }} @if($t->client_company)· {{ $t->client_company }}@endif @if($t->client_country)· {{ $t->client_country }}@endif</p>
                        <p class="text-amber-500 text-sm mt-1">{{ str_repeat('★',$t->rating) }}{{ str_repeat('☆',5-$t->rating) }}</p>
                        <p class="text-sm text-gray-700 mt-2 italic">"{{ $t->quote }}"</p>
                    </div>
                    <div class="flex gap-2 flex-shrink-0">
                        @if(!$t->is_published)<span class="badge-gray">Hidden</span>@endif
                        <form method="POST" action="{{ route('admin.cms.testimonials.delete',$t) }}" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button class="btn-ghost text-xs text-red-500 hover:text-red-700">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="card p-8 text-center text-gray-400">No testimonials yet.</div>
            @endforelse
        </div>
    </div>
</x-app-layout>

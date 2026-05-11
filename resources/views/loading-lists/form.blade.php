<x-app-layout :title="isset($loadingList) ? 'Edit Loading List' : 'New Loading List'">
    <div class="p-6 max-w-xl">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ isset($loadingList) ? 'Edit Loading List' : 'New Loading List' }}</h2></div>
            <form method="POST" action="{{ isset($loadingList) ? route('loading-lists.update',$loadingList) : route('loading-lists.store') }}" class="p-6 space-y-4">
                @csrf @if(isset($loadingList)) @method('PUT') @endif
                <div>
                    <label class="form-label">Container *</label>
                    <select name="container_id" class="form-select" required>
                        <option value="">Select container…</option>
                        @foreach($containers as $c)
                            <option value="{{ $c->id }}" @selected(old('container_id',$loadingList?->container_id??'')==$c->id)>
                                {{ $c->container_number }} — {{ $c->origin_port }} → {{ $c->destination_port }}
                            </option>
                        @endforeach
                    </select>
                    @error('container_id')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="form-label">Scheduled Date</label>
                    <input type="date" name="scheduled_date" value="{{ old('scheduled_date',$loadingList?->scheduled_date?->format('Y-m-d')??'') }}" class="form-input" />
                </div>
                @if(isset($loadingList))
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(['pending','in_progress','completed'] as $s)
                            <option value="{{ $s }}" @selected($loadingList->status===$s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div>
                    <label class="form-label">Loading Instructions</label>
                    <textarea name="instructions" rows="4" class="form-textarea" placeholder="Loading sequence, special handling notes…">{{ old('instructions',$loadingList->instructions??'') }}</textarea>
                </div>
                <div class="flex justify-between pt-2 border-t border-gray-100">
                    <a href="{{ route('loading-lists.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">{{ isset($loadingList) ? 'Save Changes' : 'Create List' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<x-app-layout :title="isset($selection) ? 'Edit Selection' : 'New Selection'">
    <div class="p-6 max-w-3xl space-y-4">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ isset($selection) ? 'Edit Selection' : 'New Vehicle Selection' }}</h2></div>
            <form method="POST" action="{{ isset($selection) ? route('selections.update',$selection) : route('selections.store') }}" class="p-6 space-y-5">
                @csrf @if(isset($selection)) @method('PUT') @endif
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Buyer *</label>
                        <select name="buyer_id" class="form-select" required>
                            <option value="">Select buyer…</option>
                            @foreach($buyers as $b)
                                <option value="{{ $b->id }}" @selected(old('buyer_id',$selection->buyer_id??'')==$b->id)>{{ $b->company_name }} ({{ $b->buyer_code }})</option>
                            @endforeach
                        </select>
                        @error('buyer_id')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                    @if(isset($selection))
                    <div>
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['draft','submitted','approved','processing','completed','cancelled'] as $s)
                                <option value="{{ $s }}" @selected($selection->status===$s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="md:col-span-2">
                        <label class="form-label">Buyer Notes</label>
                        <textarea name="buyer_notes" rows="2" class="form-textarea">{{ old('buyer_notes',$selection->buyer_notes??'') }}</textarea>
                    </div>
                    @if(isset($selection))
                    <div class="md:col-span-2">
                        <label class="form-label">Admin Notes</label>
                        <textarea name="admin_notes" rows="2" class="form-textarea">{{ old('admin_notes',$selection->admin_notes??'') }}</textarea>
                    </div>
                    @endif
                </div>

                @if(!isset($selection))
                <div x-data="{ selected: [] }">
                    <label class="form-label">Vehicles to Include</label>
                    <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-lg divide-y divide-gray-100">
                        @forelse($vehicles as $v)
                        <label class="flex items-center gap-3 px-4 py-2.5 hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="vehicle_ids[]" value="{{ $v->id }}" class="w-4 h-4 rounded border-gray-300 text-amber-500" />
                            <div>
                                <span class="font-mono text-xs text-amber-600 font-bold">{{ $v->stock_number }}</span>
                                <span class="text-sm text-gray-700 ml-2">{{ $v->year }} {{ $v->make }} {{ $v->model }}</span>
                                @if($v->buyer)<span class="text-xs text-gray-400 ml-1">· {{ $v->buyer->company_name }}</span>@endif
                            </div>
                        </label>
                        @empty
                        <div class="px-4 py-6 text-center text-gray-400 text-sm">No inspected vehicles available.</div>
                        @endforelse
                    </div>
                </div>
                @endif

                <div class="flex justify-between pt-2 border-t border-gray-100">
                    <a href="{{ route('selections.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">{{ isset($selection) ? 'Save Changes' : 'Create Selection' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

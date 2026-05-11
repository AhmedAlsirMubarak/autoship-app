<x-app-layout :title="$buyer ? 'Edit '.$buyer->displayName() : 'Add Buyer'">
<div class="p-6 max-w-2xl mx-auto">
    <div class="card overflow-hidden">
        <div class="card-header"><h2 class="card-title">{{ $buyer ? 'Edit Buyer' : 'Add Buyer' }}</h2></div>

        <form method="POST"
              action="{{ $buyer ? route('buyers.update',$buyer) : route('buyers.store') }}"
              class="p-6 space-y-5"
              x-data="{ type: '{{ old('type', $buyer?->type ?? 'company') }}' }">
            @csrf @if($buyer) @method('PUT') @endif

            {{-- Type toggle --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Buyer Type</label>
                <div class="inline-flex rounded-xl border border-gray-200 overflow-hidden">
                    <label class="flex items-center gap-2 px-5 py-2.5 cursor-pointer text-sm font-medium transition-colors"
                           :class="type==='company' ? 'bg-amber-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'">
                        <input type="radio" name="type" value="company" x-model="type" class="hidden">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        Company
                    </label>
                    <label class="flex items-center gap-2 px-5 py-2.5 cursor-pointer text-sm font-medium transition-colors border-l border-gray-200"
                           :class="type==='individual' ? 'bg-amber-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50'">
                        <input type="radio" name="type" value="individual" x-model="type" class="hidden">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Individual
                    </label>
                </div>
                @error('type')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                {{-- Company name — only for companies --}}
                <div x-show="type==='company'" x-transition>
                    <x-input label="Company Name *" name="company_name"
                             value="{{ old('company_name',$buyer?->company_name??'') }}"
                             :error="$errors->first('company_name')" />
                </div>

                {{-- Contact name label changes by type --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <span x-text="type==='company' ? 'Contact Person *' : 'Full Name *'"></span>
                    </label>
                    <input type="text" name="contact_name"
                           value="{{ old('contact_name',$buyer?->contact_name??'') }}"
                           required
                           class="form-input w-full">
                    @error('contact_name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <x-input label="Email *" name="email" type="email"
                         value="{{ old('email',$buyer?->email??'') }}"
                         required :error="$errors->first('email')" />

                <x-input label="Phone" name="phone"
                         value="{{ old('phone',$buyer?->phone??'') }}" />

                <x-input label="Country" name="country"
                         value="{{ old('country',$buyer?->country??'') }}"
                         placeholder="UAE, Ghana, USA…" />

                <x-input label="City" name="city"
                         value="{{ old('city',$buyer?->city??'') }}" />

                {{-- Tax ID — more relevant for companies but keep for both --}}
                <div x-show="type==='company'" x-transition>
                    <x-input label="Tax ID / VAT" name="tax_id"
                             value="{{ old('tax_id',$buyer?->tax_id??'') }}" />
                </div>

                @if($buyer)
                <x-select label="Status" name="status">
                    <option value="active"   {{ old('status',$buyer->status)==='active'   ?'selected':'' }}>Active</option>
                    <option value="inactive" {{ old('status',$buyer->status)==='inactive' ?'selected':'' }}>Inactive</option>
                </x-select>
                @endif

            </div>

            <x-textarea label="Address" name="address" rows="2">{{ old('address',$buyer?->address??'') }}</x-textarea>
            <x-textarea label="Notes"   name="notes"   rows="2">{{ old('notes',$buyer?->notes??'') }}</x-textarea>

            {{-- Portal Access --}}
            <div class="border-t border-gray-100 pt-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="text-sm font-semibold text-gray-700">Portal Access</p>
                        <p class="text-xs text-gray-400">Login credentials for the buyer self-service portal</p>
                    </div>
                    @if($buyer?->user)
                    <span class="inline-flex items-center gap-1.5 text-xs text-green-700 bg-green-50 border border-green-200 px-2.5 py-1 rounded-lg font-medium">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Active · {{ $buyer->user->email }}
                    </span>
                    @endif
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Login Email</label>
                        <input type="email" name="portal_email"
                               value="{{ old('portal_email', $buyer?->user?->email ?? $buyer?->email ?? '') }}"
                               placeholder="buyer@email.com"
                               class="form-input w-full"
                               {{ $buyer?->user ? 'readonly' : '' }}>
                        @if($buyer?->user)
                        <p class="text-xs text-gray-400 mt-1">Email is locked to the existing account.</p>
                        @endif
                    </div>
                    <div>
                        <label class="form-label">
                            {{ $buyer?->user ? 'New Password (leave blank to keep current)' : 'Password (optional)' }}
                        </label>
                        <input type="password" name="portal_password" minlength="8"
                               placeholder="{{ $buyer?->user ? 'Enter to reset password' : 'Set portal password' }}"
                               class="form-input w-full">
                        <p class="text-xs text-gray-400 mt-1">Minimum 8 characters.</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-between pt-2">
                <a href="{{ route('buyers.index') }}" class="btn-ghost">← Cancel</a>
                <button type="submit" class="btn-primary">{{ $buyer ? 'Save Changes' : 'Add Buyer' }}</button>
            </div>
        </form>
    </div>

</div>
</x-app-layout>

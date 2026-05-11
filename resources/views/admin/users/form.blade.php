<x-app-layout :title="$user ? 'Edit User' : 'Add User'">
<div class="p-6 max-w-xl mx-auto">

    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="btn-ghost text-sm">← Users</a>
    </div>

    <div class="card p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-5">{{ $user ? 'Edit User' : 'Add User' }}</h2>

        <form method="POST"
              action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}"
              class="space-y-4">
            @csrf
            @if($user) @method('PATCH') @endif

            {{-- Name --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user?->name) }}" required
                       class="w-full rounded-lg border {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }} px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Email Address <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user?->email) }}" required
                       class="w-full rounded-lg border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }} px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Role --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Role <span class="text-red-500">*</span></label>
                <select name="role" required
                        class="w-full rounded-lg border {{ $errors->has('role') ? 'border-red-400' : 'border-gray-300' }} px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="">Select role…</option>
                    @foreach($roles as $r)
                    <option value="{{ $r }}" {{ old('role', $user?->roles->first()?->name) === $r ? 'selected' : '' }}>
                        {{ ucfirst($r) }}
                    </option>
                    @endforeach
                </select>
                @error('role')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">
                    Password {{ $user ? '(leave blank to keep current)' : '' }}
                    @if(!$user)<span class="text-red-500">*</span>@endif
                </label>
                <input type="password" name="password" autocomplete="new-password"
                       {{ $user ? '' : 'required' }}
                       class="w-full rounded-lg border {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }} px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" autocomplete="new-password"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            {{-- Active --}}
            <label class="flex items-center gap-2.5 cursor-pointer">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $user ? $user->is_active : true) ? 'checked' : '' }}
                       class="w-4 h-4 rounded border-gray-300 text-indigo-500 focus:ring-indigo-400">
                <span class="text-sm text-gray-700 font-medium">Account is active</span>
            </label>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-primary">
                    {{ $user ? 'Save Changes' : 'Create User' }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

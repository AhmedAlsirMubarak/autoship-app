<x-app-layout title="User Management">
<div class="p-6 space-y-4">

    {{-- Toolbar --}}
    <div class="flex flex-wrap items-center gap-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-3 flex-1">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input name="search" value="{{ request('search') }}" type="text" placeholder="Search name or email…"
                       class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"/>
            </div>
            <select name="role" onchange="this.form.submit()" class="form-select w-auto">
                <option value="">All Roles</option>
                @foreach($roles as $r)
                <option value="{{ $r }}" {{ request('role') === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
            @if(request()->hasAny(['search','role']))
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Clear</a>
            @endif
        </form>
        <a href="{{ route('admin.users.create') }}" class="btn-primary">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add User
        </a>
    </div>

    {{-- Table --}}
    <div class="table-wrap">
        <table class="table-base">
            <thead><tr>
                <th class="table-th">Name</th>
                <th class="table-th">Email</th>
                <th class="table-th">Role</th>
                <th class="table-th">Status</th>
                <th class="table-th">Joined</th>
                <th class="table-th w-10"></th>
            </tr></thead>
            <tbody>
                @forelse($users as $u)
                <tr class="table-tr {{ !$u->is_active ? 'opacity-60' : '' }}">
                    <td class="table-td">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <span class="font-medium text-gray-800">{{ $u->name }}</span>
                            @if($u->id === auth()->id())
                            <span class="text-xs bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full font-medium">You</span>
                            @endif
                        </div>
                    </td>
                    <td class="table-td text-gray-500 text-sm">{{ $u->email }}</td>
                    <td class="table-td">
                        @php
                            $role = $u->roles->first()?->name;
                            $roleColors = ['admin'=>'bg-red-100 text-red-700','operations'=>'bg-blue-100 text-blue-700','viewer'=>'bg-gray-100 text-gray-600'];
                        @endphp
                        @if($role)
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $roleColors[$role] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($role) }}
                        </span>
                        @else
                        <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="table-td">
                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                            @csrf @method('PATCH')
                            <button type="submit"
                                    {{ $u->id === auth()->id() ? 'disabled' : '' }}
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full transition-colors
                                    {{ $u->is_active
                                        ? 'bg-green-100 text-green-700 hover:bg-red-100 hover:text-red-700'
                                        : 'bg-gray-100 text-gray-500 hover:bg-green-100 hover:text-green-700' }}
                                    disabled:cursor-not-allowed disabled:opacity-50">
                                <span class="w-1.5 h-1.5 rounded-full {{ $u->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $u->is_active ? 'Active' : 'Disabled' }}
                            </button>
                        </form>
                    </td>
                    <td class="table-td text-gray-400 text-xs">{{ $u->created_at->format('M j, Y') }}</td>
                    <td class="table-td">
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.users.edit', $u) }}"
                               class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                               title="Edit">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($u->name) }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="table-td text-center text-gray-400 py-12">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <x-pagination :paginator="$users" />
    </div>
</div>
</x-app-layout>

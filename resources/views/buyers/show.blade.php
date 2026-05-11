<x-app-layout :title="$buyer->displayName()">
<div class="p-6 space-y-6">
    <div class="card p-6 flex flex-wrap items-start gap-4">
        <div class="w-14 h-14 rounded-xl {{ $buyer->isCompany() ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }} flex items-center justify-center font-display font-bold text-2xl shrink-0">
            {{ strtoupper(substr($buyer->displayName(),0,1)) }}
        </div>
        <div class="flex-1">
            <div class="flex items-center gap-3 flex-wrap">
                <h1 class="text-xl font-bold text-gray-900">{{ $buyer->displayName() }}</h1>
                <span class="font-mono text-xs font-bold text-purple-700 bg-purple-50 border border-purple-200 px-2 py-0.5 rounded">{{ $buyer->buyer_code }}</span>
                <span class="badge-gray capitalize">{{ $buyer->type }}</span>
                <span class="{{ $buyer->status==='active'?'badge-green':'badge-gray' }}">{{ $buyer->status }}</span>
            </div>
            <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-500">
                @if($buyer->isCompany() && $buyer->company_name)
                    <span class="font-medium text-gray-700">{{ $buyer->company_name }}</span>
                @endif
                <span>{{ $buyer->contact_name }}</span>
                <span>{{ $buyer->email }}</span>
                @if($buyer->phone)<span>{{ $buyer->phone }}</span>@endif
                @if($buyer->country)<span>{{ $buyer->country }}</span>@endif
            </div>
        </div>
        <div class="flex flex-col items-end gap-3">
            <a href="{{ route('buyers.edit',$buyer) }}" class="btn-secondary">Edit Buyer</a>

            @if($buyer->user)
            {{-- Portal active — show reset password form --}}
            <div x-data="{ open: false }" class="text-right">
                <div class="inline-flex items-center gap-1.5 text-xs text-green-700 bg-green-50 border border-green-200 px-2.5 py-1 rounded-lg font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Portal active · {{ $buyer->user->email }}
                </div>
                <button @click="open = !open" class="block text-xs text-amber-600 hover:text-amber-700 font-medium mt-1 ml-auto">
                    Reset password
                </button>
                <div x-show="open" x-transition class="mt-2">
                    <form method="POST" action="{{ route('buyers.link-user', $buyer) }}" class="flex flex-col gap-2 items-end">
                        @csrf
                        <input type="hidden" name="email" value="{{ $buyer->user->email }}">
                        <input type="password" name="password" placeholder="New password" required minlength="8"
                               class="form-input text-xs py-1.5 px-3 w-52">
                        <button type="submit" class="btn-primary text-xs py-1.5">Update Password</button>
                    </form>
                </div>
            </div>

            @else
            {{-- No portal account yet — create one --}}
            <form method="POST" action="{{ route('buyers.link-user', $buyer) }}" class="flex flex-col gap-2 items-end">
                @csrf
                <input type="email" name="email" placeholder="Login email" required
                       class="form-input text-xs py-1.5 px-3 w-52" value="{{ old('email', $buyer->email) }}">
                <input type="password" name="password" placeholder="Set password" required minlength="8"
                       class="form-input text-xs py-1.5 px-3 w-52">
                <button type="submit" class="btn-primary text-xs py-1.5 w-full justify-center">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    Create Portal Login
                </button>
            </form>
            @endif
        </div>
    </div>

    <div class="table-wrap">
        <div class="card-header">
            <h2 class="card-title">Vehicles ({{ $buyer->vehicles->count() }})</h2>
            <a href="{{ route('vehicles.index', ['buyer_id'=>$buyer->id]) }}" class="text-xs text-amber-600 font-medium">View all →</a>
        </div>
        <table class="table-base">
            <thead><tr>
                <th class="table-th">Stock #</th>
                <th class="table-th">Vehicle</th>
                <th class="table-th">Status</th>
                <th class="table-th">Date Added</th>
            </tr></thead>
            <tbody>
                @forelse($buyer->vehicles as $v)
                <tr class="table-tr cursor-pointer" onclick="window.location='{{ route('vehicles.show',$v) }}'">
                    <td class="table-td font-mono text-xs font-bold text-amber-700">{{ $v->stock_number }}</td>
                    <td class="table-td font-medium text-gray-800">{{ $v->full_name }}</td>
                    <td class="table-td"><x-status-badge :status="$v->status" /></td>
                    <td class="table-td text-gray-400 text-xs">{{ $v->created_at->format('M j, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="table-td text-center text-gray-400 py-8">No vehicles yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>

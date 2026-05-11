<x-app-layout :title="$vehicle->stock_number . ' — ' . $vehicle->full_name">
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="card p-6">
        <div class="flex flex-wrap items-start gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="font-mono text-sm font-bold text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1 rounded-lg">{{ $vehicle->stock_number }}</span>
                    <x-status-badge :status="$vehicle->status" />
                </div>
                <h1 class="mt-2 text-2xl font-bold text-gray-900">{{ $vehicle->full_name }}
                    @if($vehicle->trim)<span class="text-gray-400 text-lg font-normal"> {{ $vehicle->trim }}</span>@endif
                </h1>
                <p class="mt-1 font-mono text-sm text-gray-500">VIN: {{ $vehicle->vin }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('vehicles.edit',$vehicle) }}" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <a href="{{ route('vehicles.images',$vehicle) }}" class="btn border border-amber-200 text-amber-700 bg-amber-50 hover:bg-amber-100">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Photos ({{ $vehicle->images->count() }})
                </a>
                <a href="{{ route('vehicles.condition-report',$vehicle) }}" class="btn border border-indigo-200 text-indigo-700 bg-indigo-50 hover:bg-indigo-100">
                    Condition Report
                </a>
                <a href="{{ route('vehicles.label',$vehicle) }}" class="btn border border-teal-200 text-teal-700 bg-teal-50 hover:bg-teal-100" target="_blank">
                    Print Label
                </a>
                <a href="{{ route('vehicles.delivery-receipt',$vehicle) }}" class="btn border border-green-200 text-green-700 bg-green-50 hover:bg-green-100">
                    Delivery Receipt
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Left: Details --}}
        <div class="xl:col-span-2 space-y-5">

            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="card-title">Vehicle Details</h2></div>
                <div class="grid grid-cols-2 md:grid-cols-3 divide-x divide-y divide-gray-100">
                    @foreach(['Year'=>$vehicle->year,'Make'=>$vehicle->make,'Model'=>$vehicle->model,'Trim'=>$vehicle->trim,'Color'=>$vehicle->color,'Fuel Type'=>$vehicle->fuel_type,'Transmission'=>$vehicle->transmission,'Mileage'=>$vehicle->mileage?number_format($vehicle->mileage).' mi':null,'Weight'=>$vehicle->weight_lbs?$vehicle->weight_lbs.' lbs':null,'Has Keys'=>$vehicle->has_keys?'Yes':'No','Has Title'=>$vehicle->has_title?'Yes':'No','Is Running'=>$vehicle->is_running?'Yes':'No'] as $lbl=>$val)
                    <div class="px-4 py-3">
                        <div class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-0.5">{{ $lbl }}</div>
                        <div class="text-sm font-semibold text-gray-800">{{ $val ?? '—' }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-header"><h2 class="card-title">Purchase & Routing</h2></div>
                <div class="grid grid-cols-2 md:grid-cols-3 divide-x divide-y divide-gray-100">
                    @foreach(['Auction'=>$vehicle->auction_name,'Lot #'=>$vehicle->auction_lot,'Purchase Price'=>$vehicle->purchase_price?'$'.number_format($vehicle->purchase_price):null,'Purchase Date'=>$vehicle->purchase_date?->format('M j, Y'),'Origin'=>$vehicle->origin_location,'Destination Port'=>$vehicle->destination_port] as $lbl=>$val)
                    <div class="px-4 py-3">
                        <div class="text-xs text-gray-400 font-medium uppercase tracking-wide mb-0.5">{{ $lbl }}</div>
                        <div class="text-sm font-semibold text-gray-800">{{ $val ?? '—' }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if($vehicle->buyer)
            <div class="card p-5">
                <h2 class="card-title mb-3">Assigned Buyer</h2>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-sm">
                        {{ strtoupper(substr($vehicle->buyer->displayName(),0,1)) }}
                    </div>
                    <div>
                        <a href="{{ route('buyers.show',$vehicle->buyer) }}" class="font-semibold text-gray-800 hover:text-amber-600 transition-colors">{{ $vehicle->buyer->displayName() }}</a>
                        <div class="text-xs text-gray-500">{{ $vehicle->buyer->buyer_code }}@if($vehicle->buyer->isCompany()) · {{ $vehicle->buyer->contact_name }}@endif</div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Update Status --}}
            <div class="card p-5">
                <h2 class="card-title mb-4">Update Status</h2>
                @php
                $transitions = [
                    'pending'=>['in_yard','cancelled'],'in_yard'=>['inspected','cancelled'],
                    'inspected'=>['selected','loading','cancelled'],'selected'=>['loading','cancelled'],
                    'loading'=>['loaded','inspected'],'loaded'=>['in_transit'],
                    'in_transit'=>['at_destination','cancelled'],'at_destination'=>['delivered'],
                    'delivered'=>[],'cancelled'=>['pending'],
                ];
                $allowed = $transitions[$vehicle->status] ?? [];
                @endphp

                @if(count($allowed))
                <form method="POST" action="{{ route('vehicles.status',$vehicle) }}"
                    x-data="{ status: '' }">
                    @csrf
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach($allowed as $s)
                        <button type="button" @click="status = '{{ $s }}'"
                            :class="status === '{{ $s }}' ? 'bg-amber-500 border-amber-500 text-white' : 'border-gray-200 text-gray-600 hover:border-amber-300 hover:text-amber-700'"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg border transition-all">
                            {{ ucwords(str_replace('_',' ',$s)) }}
                        </button>
                        @endforeach
                    </div>
                    <input type="hidden" name="status" :value="status">
                    <textarea name="note" rows="2" placeholder="Add a note (optional)..." class="form-textarea w-full mb-3"></textarea>
                    <button type="submit" :disabled="!status"
                        class="btn-primary disabled:opacity-50 disabled:cursor-not-allowed">
                        Update Status
                    </button>
                </form>
                @else
                <p class="text-sm text-gray-400">No further status transitions available.</p>
                @endif
            </div>
        </div>

        {{-- Right: Timeline --}}
        <div class="space-y-5">
            <div class="card p-5">
                <h2 class="card-title mb-4">Status Timeline</h2>
                <ol class="relative border-l-2 border-gray-100 ml-3 space-y-5">
                    @forelse($vehicle->statusLogs as $log)
                    <li class="ml-5">
                        <span class="absolute -left-2.5 w-5 h-5 rounded-full flex items-center justify-center ring-4 ring-white
                            {{ $log->to_status === 'delivered' ? 'bg-green-500' : ($log->to_status === 'cancelled' ? 'bg-red-400' : 'bg-amber-400') }}">
                            <span class="w-2 h-2 bg-white rounded-full"></span>
                        </span>
                        <x-status-badge :status="$log->to_status" />
                        <time class="block text-xs text-gray-400 mt-1">{{ $log->created_at->format('M j, Y · g:i A') }}</time>
                        @if($log->note)<p class="text-xs text-gray-600 mt-0.5 italic">"{{ $log->note }}"</p>@endif
                        <p class="text-xs text-gray-400 mt-0.5">by {{ $log->changedBy?->name ?? 'System' }}</p>
                    </li>
                    @empty
                    <li class="ml-5 text-sm text-gray-400">No status history yet.</li>
                    @endforelse
                </ol>
            </div>

            @if($vehicle->notes)
            <div class="card p-5">
                <h2 class="card-title mb-2">Notes</h2>
                <p class="text-sm text-gray-600 whitespace-pre-line">{{ $vehicle->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Vehicle Documents --}}
    @php $docErrors = $errors->hasAny(['document_type','label','file']); @endphp
    <div class="card overflow-hidden" x-data="{ open: {{ $docErrors ? 'true' : 'false' }} }">
        <div class="card-header">
            <h2 class="card-title">Documents</h2>
            <span class="text-xs text-gray-400">{{ $vehicle->documents->count() }} document(s)</span>
        </div>
        <div class="p-5 space-y-5">

            {{-- Upload form --}}
            <div>
                <button type="button" @click="open = !open"
                        class="btn-secondary text-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span x-text="open ? 'Cancel' : 'Attach Document'"></span>
                </button>

                <div x-show="open" x-transition class="mt-4 bg-gray-50 border border-gray-200 rounded-xl p-5">
                    <form method="POST" action="{{ route('vehicles.documents.upload', $vehicle) }}"
                          enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        @if($docErrors)
                        <div class="bg-red-50 border border-red-200 rounded-lg px-4 py-3 text-sm text-red-700 space-y-1">
                            @error('document_type')<div>{{ $message }}</div>@enderror
                            @error('label')<div>{{ $message }}</div>@enderror
                            @error('file')<div>{{ $message }}</div>@enderror
                        </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Document Type <span class="text-red-500">*</span></label>
                                <select name="document_type" required
                                        class="w-full rounded-lg border {{ $errors->has('document_type') ? 'border-red-400' : 'border-gray-300' }} px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                    <option value="">Select type…</option>
                                    @foreach(['invoice'=>'Invoice','title'=>'Title','bill_of_sale'=>'Bill of Sale','customs'=>'Customs Document','other'=>'Other'] as $val=>$lbl)
                                    <option value="{{ $val }}" {{ old('document_type') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Custom Label <span class="text-gray-400">(optional)</span></label>
                                <input type="text" name="label" value="{{ old('label') }}" placeholder="e.g. Final Invoice"
                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">File <span class="text-red-500">*</span></label>
                            <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp,.doc,.docx"
                                   class="block w-full text-sm text-gray-500
                                          file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                          file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700
                                          hover:file:bg-indigo-100 cursor-pointer">
                            <p class="mt-1 text-xs text-gray-400">PDF, JPG, PNG, WebP, DOC, DOCX — max 4 MB</p>
                        </div>
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Upload Document
                        </button>
                    </form>
                </div>
            </div>

            {{-- Document list --}}
            @if($vehicle->documents->count())
            <div class="divide-y divide-gray-100 border border-gray-200 rounded-xl overflow-hidden">
                @foreach($vehicle->documents as $doc)
                @php
                    $typeColors = [
                        'invoice'      => 'bg-amber-100 text-amber-700',
                        'title'        => 'bg-blue-100 text-blue-700',
                        'bill_of_sale' => 'bg-green-100 text-green-700',
                        'customs'      => 'bg-purple-100 text-purple-700',
                        'other'        => 'bg-gray-100 text-gray-600',
                    ];
                    $ext    = strtolower(pathinfo($doc->original_filename, PATHINFO_EXTENSION));
                    $isPdf  = $ext === 'pdf';
                    $isImage = in_array($ext, ['jpg','jpeg','png','webp']);
                @endphp
                <div class="flex items-center gap-4 px-4 py-3 bg-white hover:bg-gray-50 transition-colors">
                    <div class="shrink-0 w-10 h-10 rounded-lg flex items-center justify-center
                        {{ $isPdf ? 'bg-red-50' : ($isImage ? 'bg-indigo-50' : 'bg-amber-50') }}">
                        @if($isPdf)
                        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        @elseif($isImage)
                        <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @else
                        <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-medium text-sm text-gray-800 truncate">{{ $doc->displayName() }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium {{ $typeColors[$doc->document_type] ?? 'bg-gray-100 text-gray-600' }}">{{ $doc->typeLabel() }}</span>
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 truncate">
                            {{ $doc->original_filename }}
                            @if($doc->uploader)&nbsp;· {{ $doc->uploader->name }}@endif
                            &nbsp;· {{ $doc->created_at->format('M j, Y') }}
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center gap-2">
                        <a href="{{ $doc->url() }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            View
                        </a>
                        <a href="{{ $doc->url() }}" download="{{ $doc->original_filename }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download
                        </a>
                        <form method="POST" action="{{ route('vehicles.documents.destroy', [$vehicle, $doc]) }}"
                              onsubmit="return confirm('Delete {{ addslashes($doc->displayName()) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-1.5 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400 text-center py-4">No documents attached yet.</p>
            @endif
        </div>
    </div>

</div>
</x-app-layout>

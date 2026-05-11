<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Receipt — {{ $vehicle->stock_number }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            #receipt {
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                max-width: 100% !important;
                padding: 24px !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">

    <div id="receipt" class="w-full max-w-2xl bg-white rounded-xl border border-gray-200 p-8 shadow-lg">

        {{-- Header --}}
        <div class="flex justify-between items-start mb-8">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <div class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6"/>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-900 text-lg">AutoShip Pro</span>
                </div>
                <h1 class="font-bold text-2xl text-gray-900">Delivery Receipt</h1>
            </div>
            <div class="text-right text-sm">
                <p class="text-gray-500">Date: {{ now()->format('M j, Y') }}</p>
                <p class="font-mono font-bold text-amber-700 mt-1">{{ $vehicle->stock_number }}</p>
            </div>
        </div>

        {{-- Vehicle + Buyer --}}
        <div class="grid grid-cols-2 gap-8 mb-8">
            <div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Vehicle</h3>
                <div class="space-y-1.5 text-sm">
                    <div><span class="text-gray-500">Make/Model:</span> <span class="font-semibold">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</span></div>
                    <div><span class="text-gray-500">VIN:</span> <span class="font-mono text-xs">{{ $vehicle->vin }}</span></div>
                    <div><span class="text-gray-500">Color:</span> {{ $vehicle->color ?? '—' }}</div>
                    <div><span class="text-gray-500">Keys:</span> {{ $vehicle->has_keys ? 'Yes' : 'No' }}</div>
                </div>
            </div>
            @if($vehicle->buyer)
            <div>
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Buyer</h3>
                <div class="space-y-1.5 text-sm">
                    <div class="font-semibold">{{ $vehicle->buyer->displayName() }}</div>
                    @if($vehicle->buyer->isCompany())<div class="text-gray-500">{{ $vehicle->buyer->contact_name }}</div>@endif
                    <div class="text-gray-500">{{ $vehicle->buyer->email }}</div>
                    <div class="text-gray-500 font-mono text-xs">{{ $vehicle->buyer->buyer_code }}</div>
                </div>
            </div>
            @endif
        </div>

        {{-- Signature lines --}}
        <div class="border-t border-gray-200 pt-8 grid grid-cols-2 gap-8">
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide mb-10">Receiver Signature</div>
                <div class="border-t border-gray-400 pt-1 text-xs text-gray-400">Name / Date</div>
            </div>
            <div>
                <div class="text-xs text-gray-400 uppercase tracking-wide mb-10">AutoShip Representative</div>
                <div class="border-t border-gray-400 pt-1 text-xs text-gray-400">Name / Date</div>
            </div>
        </div>
    </div>

    {{-- Buttons (hidden when printing) --}}
    <div class="no-print mt-6 flex gap-3">
        <a href="{{ route('vehicles.show', $vehicle) }}"
           class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors shadow-sm">
            ← Back
        </a>
        <button onclick="window.print()"
                class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-sm font-semibold transition-colors shadow-sm">
            Print Receipt
        </button>
    </div>

</body>
</html>

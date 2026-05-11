<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label — {{ $vehicle->stock_number }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            #label {
                border: 2px solid #1e293b !important;
                box-shadow: none !important;
                margin: 0 !important;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center p-6">

    {{-- Label --}}
    <div id="label" class="w-80 border-2 border-gray-800 rounded-xl p-6 bg-white shadow-xl">
        {{-- Header --}}
        <div class="flex items-center gap-2 mb-5 border-b border-gray-200 pb-4">
            <div class="w-8 h-8 bg-amber-500 rounded-lg flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10l2 .01M9 16h6"/>
                </svg>
            </div>
            <span class="font-bold text-gray-900 text-lg">AutoShip Pro</span>
        </div>

        {{-- Stock + VIN --}}
        <div class="text-center mb-5">
            <p class="text-xs text-gray-400 uppercase tracking-widest mb-1">Stock Number</p>
            <p class="text-3xl font-mono font-black text-amber-700 tracking-wider">{{ $vehicle->stock_number }}</p>
            <p class="text-xs font-mono text-gray-400 mt-1">{{ $vehicle->vin }}</p>
        </div>

        {{-- Vehicle name --}}
        <p class="text-center font-bold text-lg text-gray-900 mb-5">
            {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}
        </p>

        {{-- Origin / Destination --}}
        <div class="grid grid-cols-2 gap-2 text-xs border-t border-b border-gray-100 py-3 mb-4">
            <div>
                <span class="text-gray-400 block">Origin</span>
                <span class="font-semibold text-gray-800">{{ $vehicle->origin_location ?? '—' }}</span>
            </div>
            <div class="text-right">
                <span class="text-gray-400 block">Destination</span>
                <span class="font-semibold text-gray-800">{{ $vehicle->destination_port ?? '—' }}</span>
            </div>
        </div>

        {{-- Buyer --}}
        @if($vehicle->buyer)
        <div class="bg-gray-50 rounded-lg p-3 text-xs">
            <p class="text-gray-400 mb-0.5">Buyer</p>
            <p class="font-bold text-gray-900">{{ $vehicle->buyer->displayName() }}</p>
            <p class="text-gray-500">{{ $vehicle->buyer->buyer_code }}</p>
        </div>
        @endif
    </div>

    {{-- Buttons (hidden when printing) --}}
    <div class="no-print mt-6 flex gap-3">
        <a href="{{ route('vehicles.show', $vehicle) }}"
           class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors shadow-sm">
            ← Back
        </a>
        <button onclick="window.print()"
                class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-sm font-semibold transition-colors shadow-sm">
            Print Label
        </button>
    </div>

</body>
</html>

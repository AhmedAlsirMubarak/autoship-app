<x-app-layout :title="isset($container) ? 'Edit Container' : 'New Container'">
<div class="p-6 max-w-2xl mx-auto">
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">{{ isset($container) ? 'Edit Container' : 'New Container' }}</h2>
        </div>
        <form method="POST" action="{{ isset($container) ? route('containers.update',$container) : route('containers.store') }}" class="p-6 space-y-5">
            @csrf
            @if(isset($container)) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-input label="Container Number *" name="container_number" value="{{ old('container_number',$container?->container_number??'') }}" placeholder="MSCU1234567" required class="font-mono uppercase" :error="$errors->first('container_number')" />
                <x-select label="Container Type *" name="container_type" :error="$errors->first('container_type')">
                    @foreach(['20ft','40ft','40ft_hq','45ft'] as $t)
                    <option value="{{ $t }}" {{ old('container_type',$container?->container_type??'40ft')===$t?'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </x-select>
                <x-input label="Origin Port *"      name="origin_port"      value="{{ old('origin_port',$container?->origin_port??'') }}" placeholder="Houston, TX" required :error="$errors->first('origin_port')" />
                <x-input label="Destination Port *" name="destination_port" value="{{ old('destination_port',$container?->destination_port??'') }}" placeholder="Dubai, UAE" required :error="$errors->first('destination_port')" />
                <x-input label="Shipping Line"  name="shipping_line"  value="{{ old('shipping_line',$container?->shipping_line??'') }}" placeholder="MSC, Maersk..." />
                <x-input label="Vessel Name"    name="vessel_name"    value="{{ old('vessel_name',$container?->vessel_name??'') }}" />
                <x-input label="Booking Number" name="booking_number" value="{{ old('booking_number',$container?->booking_number??'') }}" />
                <x-input label="Gate Cutoff"    name="gate_cutoff"    type="date" value="{{ old('gate_cutoff',$container?->gate_cutoff?->format('Y-m-d')??'') }}" />
                <x-input label="ETD"            name="etd"            type="date" value="{{ old('etd',$container?->etd?->format('Y-m-d')??'') }}" />
                <x-input label="ETA"            name="eta"            type="date" value="{{ old('eta',$container?->eta?->format('Y-m-d')??'') }}" />
                <x-input label="Max Capacity"   name="max_capacity"   type="number" min="1" max="12" value="{{ old('max_capacity',$container?->max_capacity??4) }}" />
                <div class="md:col-span-2">
                    <x-input label="Tracking URL" name="tracking_url" type="url"
                             value="{{ old('tracking_url',$container?->tracking_url??'') }}"
                             placeholder="https://www.track-trace.com/container?..."
                             :error="$errors->first('tracking_url')" />
                </div>
            </div>
            <x-textarea label="Notes" name="notes" rows="2">{{ old('notes',$container?->notes??'') }}</x-textarea>

            <div class="flex justify-between pt-2">
                <a href="{{ route('containers.index') }}" class="btn-ghost">← Cancel</a>
                <button type="submit" class="btn-primary">{{ isset($container) ? 'Save Changes' : 'Create Container' }}</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>

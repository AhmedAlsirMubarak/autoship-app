@php
$makes = ['Acura','Alfa Romeo','Audi','BMW','Buick','Cadillac','Chevrolet','Chrysler',
          'Dodge','Ferrari','Fiat','Ford','Genesis','GMC','Honda','Hyundai','Infiniti',
          'Jaguar','Jeep','Kia','Lamborghini','Land Rover','Lexus','Lincoln','Maserati',
          'Mazda','Mercedes-Benz','MINI','Mitsubishi','Nissan','Porsche','Ram',
          'Rolls-Royce','Subaru','Tesla','Toyota','Volkswagen','Volvo'];

$modelsByMake = [
    'Toyota'        => ['Camry','Corolla','RAV4','Highlander','4Runner','Tacoma','Tundra','Prius','Sienna','Land Cruiser','Sequoia','Venza','C-HR'],
    'Honda'         => ['Accord','Civic','CR-V','Pilot','HR-V','Passport','Ridgeline','Odyssey','Fit','Insight'],
    'Ford'          => ['F-150','F-250','F-350','Mustang','Explorer','Escape','Edge','Ranger','Bronco','Expedition','Maverick','EcoSport'],
    'Chevrolet'     => ['Silverado 1500','Silverado 2500','Equinox','Traverse','Tahoe','Suburban','Malibu','Colorado','Blazer','Trax','Camaro','Corvette'],
    'GMC'           => ['Sierra 1500','Sierra 2500','Terrain','Acadia','Yukon','Canyon','Envoy'],
    'Dodge'         => ['Charger','Challenger','Durango','RAM 1500','RAM 2500','Grand Caravan','Journey'],
    'Ram'           => ['1500','2500','3500','ProMaster'],
    'Jeep'          => ['Wrangler','Grand Cherokee','Cherokee','Compass','Renegade','Gladiator','Wagoneer'],
    'BMW'           => ['3 Series','5 Series','7 Series','X3','X5','X7','M3','M5','4 Series','2 Series','1 Series','X1','X6'],
    'Mercedes-Benz' => ['C-Class','E-Class','S-Class','GLC','GLE','GLS','A-Class','CLA','CLS','G-Class','AMG GT'],
    'Audi'          => ['A4','A6','A8','Q5','Q7','Q8','A3','TT','R8','e-tron'],
    'Lexus'         => ['RX','ES','IS','GX','LX','NX','UX','LS','RC'],
    'Hyundai'       => ['Sonata','Elantra','Tucson','Santa Fe','Kona','Palisade','Veloster','Genesis'],
    'Kia'           => ['Sportage','Sorento','Telluride','Optima','Stinger','Soul','Forte','Seltos'],
    'Nissan'        => ['Altima','Sentra','Maxima','Rogue','Murano','Pathfinder','Frontier','Titan','Armada','370Z','GT-R'],
    'Subaru'        => ['Outback','Forester','Impreza','Legacy','Crosstrek','Ascent','WRX','BRZ'],
    'Volkswagen'    => ['Jetta','Passat','Golf','Tiguan','Atlas','Touareg','ID.4','Arteon'],
    'Volvo'         => ['XC90','XC60','XC40','S60','S90','V60','V90'],
    'Tesla'         => ['Model 3','Model Y','Model S','Model X','Cybertruck'],
    'Mazda'         => ['CX-5','CX-9','Mazda3','Mazda6','MX-5 Miata','CX-30','CX-50'],
    'Land Rover'    => ['Range Rover','Range Rover Sport','Defender','Discovery','Freelander'],
    'Porsche'       => ['911','Cayenne','Macan','Panamera','Taycan','718'],
    'Infiniti'      => ['Q50','Q60','QX50','QX60','QX80'],
    'Acura'         => ['MDX','RDX','TLX','ILX','NSX'],
    'Cadillac'      => ['Escalade','XT5','CT5','XT4','CT4'],
    'Buick'         => ['Enclave','Encore','Envision','LaCrosse'],
    'Lincoln'       => ['Navigator','Aviator','Corsair','Nautilus'],
    'Genesis'       => ['GV80','GV70','G80','G70','GV60'],
    'Mitsubishi'    => ['Outlander','Eclipse Cross','Galant','Lancer'],
    'MINI'          => ['Cooper','Countryman','Clubman','Paceman'],
];

$currentYear = (int) date('Y');
$years = range($currentYear + 1, 1970);

$knownMake = isset($vehicle) && in_array($vehicle->make, $makes);
$knownYear = isset($vehicle) && in_array($vehicle->year, $years);
@endphp

<x-app-layout :title="isset($vehicle) ? 'Edit '.$vehicle->stock_number : 'Add Vehicle'">
<div class="p-6 max-w-3xl mx-auto">
    <div class="card overflow-hidden">
        <div class="card-header">
            <h2 class="card-title">{{ isset($vehicle) ? 'Edit Vehicle — '.$vehicle->stock_number : 'Add New Vehicle' }}</h2>
        </div>

        <form method="POST"
              action="{{ isset($vehicle) ? route('vehicles.update',$vehicle) : route('vehicles.store') }}"
              enctype="multipart/form-data"
              class="p-6 space-y-6">
            @csrf
            @if(isset($vehicle)) @method('PUT') @endif

            {{-- ── Identification ──────────────────────────────── --}}
            <x-form-section title="Identification">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div class="md:col-span-2">
                        <x-input label="VIN *" name="vin" value="{{ old('vin',$vehicle?->vin??'') }}"
                            maxlength="17" placeholder="17-character VIN" required
                            class="font-mono uppercase {{ isset($vehicle) ? 'bg-gray-50 cursor-not-allowed' : '' }}"
                            {{ isset($vehicle) ? 'disabled' : '' }}
                            :error="$errors->first('vin')" />
                    </div>

                    {{-- Year --}}
                    <div x-data="{
                            custom: {{ !$knownYear && isset($vehicle) ? 'true' : 'false' }},
                            val: '{{ old('year', $vehicle?->year ?? '') }}'
                         }">
                        <label class="form-label">Year *</label>
                        <select x-show="!custom"
                                :disabled="custom"
                                name="year"
                                x-model="val"
                                @change="if(val==='__other__'){custom=true;val=''}"
                                class="form-select">
                            <option value="">Select year…</option>
                            @foreach($years as $y)
                            <option value="{{ $y }}">{{ $y }}</option>
                            @endforeach
                            <option value="__other__">Other / not listed →</option>
                        </select>
                        <div x-show="custom" class="flex gap-2">
                            <input type="text" name="year" x-model="val" :disabled="!custom"
                                   placeholder="e.g. 1968" maxlength="4" class="form-input flex-1">
                            <button type="button" @click="custom=false;val=''"
                                    class="text-xs text-gray-400 hover:text-gray-600 px-2 whitespace-nowrap">← List</button>
                        </div>
                        @error('year')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Make --}}
                    <div x-data="{
                            custom: {{ !$knownMake && isset($vehicle) ? 'true' : 'false' }},
                            val: '{{ old('make', $vehicle?->make ?? '') }}'
                         }"
                         x-on:make-changed.window="val=$event.detail">
                        <label class="form-label">Make *</label>
                        <select x-show="!custom"
                                :disabled="custom"
                                name="make"
                                x-model="val"
                                @change="if(val==='__other__'){custom=true;val=''}else{$dispatch('make-updated',{make:val})}"
                                class="form-select">
                            <option value="">Select make…</option>
                            @foreach($makes as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                            @endforeach
                            <option value="__other__">Other / not listed →</option>
                        </select>
                        <div x-show="custom" class="flex gap-2">
                            <input type="text" name="make" x-model="val" :disabled="!custom"
                                   placeholder="e.g. Rivian" class="form-input flex-1">
                            <button type="button" @click="custom=false;val=''"
                                    class="text-xs text-gray-400 hover:text-gray-600 px-2 whitespace-nowrap">← List</button>
                        </div>
                        @error('make')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    {{-- Model --}}
                    <div x-data="{ make: '{{ old('make', $vehicle?->make ?? '') }}' }"
                         @make-updated.window="make=$event.detail.make">
                        <label class="form-label">Model *</label>
                        <input type="text" name="model"
                               value="{{ old('model',$vehicle?->model??'') }}"
                               list="model-suggestions"
                               placeholder="e.g. Camry, F-150…"
                               class="form-input w-full" required>
                        <datalist id="model-suggestions"
                                  x-effect="$el.innerHTML = (carModelsByMake[make] || []).map(m => '<option>' + m + '</option>').join('')">
                        </datalist>
                        @error('model')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <x-input label="Trim"  name="trim"  value="{{ old('trim',$vehicle?->trim??'') }}"  placeholder="XLE, Lariat…" />
                    <x-input label="Color" name="color" value="{{ old('color',$vehicle?->color??'') }}" />
                </div>
            </x-form-section>

            {{-- ── Specifications ───────────────────────────────── --}}
            <x-form-section title="Specifications">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <x-select label="Fuel Type" name="fuel_type">
                        <option value="">Select…</option>
                        @foreach(['Gasoline','Diesel','Electric','Hybrid'] as $f)
                        <option value="{{ $f }}" {{ old('fuel_type',$vehicle?->fuel_type??'')===$f?'selected':'' }}>{{ $f }}</option>
                        @endforeach
                    </x-select>
                    <x-select label="Transmission" name="transmission">
                        <option value="">Select…</option>
                        @foreach(['Automatic','Manual','CVT'] as $t)
                        <option value="{{ $t }}" {{ old('transmission',$vehicle?->transmission??'')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </x-select>
                    <x-input label="Mileage (mi)"  name="mileage"    type="number" value="{{ old('mileage',$vehicle?->mileage??'') }}" />
                    <x-input label="Weight (lbs)"  name="weight_lbs" type="number" value="{{ old('weight_lbs',$vehicle?->weight_lbs??'') }}" />
                    <x-select label="Title Status" name="title_status">
                        <option value="">Select…</option>
                        @foreach(['Clean','Salvage','Rebuilt','Parts Only'] as $t)
                        <option value="{{ $t }}" {{ old('title_status',$vehicle?->title_status??'')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </x-select>
                    <x-input label="Title Number" name="title_number" value="{{ old('title_number',$vehicle?->title_number??'') }}" />
                </div>
                <div class="flex flex-wrap gap-6 mt-4">
                    @foreach(['has_keys'=>'Has keys','has_title'=>'Has title','is_running'=>'Vehicle runs','catalytic_converter_present'=>'Catalytic converter present'] as $field=>$lbl)
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="{{ $field }}" value="1" class="w-4 h-4 rounded border-gray-300 text-amber-500 focus:ring-amber-400"
                            {{ old($field, $vehicle?->$field ?? ($field==='has_keys'||$field==='is_running'||$field==='catalytic_converter_present')) ? 'checked' : '' }}>
                        <span class="text-sm text-gray-700">{{ $lbl }}</span>
                    </label>
                    @endforeach
                </div>
            </x-form-section>

            {{-- ── Purchase & Auction ───────────────────────────── --}}
            <x-form-section title="Purchase & Auction">
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <x-input label="Auction Name"   name="auction_name"  value="{{ old('auction_name',$vehicle?->auction_name??'') }}" placeholder="IAAI, Copart…" />
                    <x-input label="Auction Lot #"  name="auction_lot"   value="{{ old('auction_lot',$vehicle?->auction_lot??'') }}" />
                    <x-input label="Purchase Price" name="purchase_price" type="number" step="0.01" value="{{ old('purchase_price',$vehicle?->purchase_price??'') }}" />
                    <x-input label="Purchase Date"  name="purchase_date"  type="date" value="{{ old('purchase_date',$vehicle?->purchase_date?->format('Y-m-d')??'') }}" />
                </div>
            </x-form-section>

            {{-- ── Routing ──────────────────────────────────────── --}}
            <x-form-section title="Routing">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <x-select label="Buyer" name="buyer_id">
                        <option value="">No buyer assigned</option>
                        @foreach($buyers as $b)
                        <option value="{{ $b->id }}" {{ old('buyer_id',$vehicle?->buyer_id??'')==$b->id?'selected':'' }}>
                            {{ $b->displayName() }}{{ $b->isCompany() && $b->company_name !== $b->contact_name ? ' — '.$b->contact_name : '' }} ({{ $b->buyer_code }})
                        </option>
                        @endforeach
                    </x-select>
                    <x-input label="Origin Location"  name="origin_location"  value="{{ old('origin_location',$vehicle?->origin_location??'') }}" placeholder="City, State" />
                    <x-input label="Destination Port" name="destination_port" value="{{ old('destination_port',$vehicle?->destination_port??'') }}" />
                </div>
            </x-form-section>

            {{-- ── Photos ───────────────────────────────────────── --}}
            <x-form-section title="Photos">
                <div x-data="vehicleImages()" class="space-y-4">

                    {{-- Existing images (edit) --}}
                    @if(isset($vehicle) && $vehicle->images->count())
                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-3">
                        @foreach($vehicle->images as $img)
                        <div class="relative group aspect-square rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                            <img src="{{ $img->url() }}" alt="" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <form method="POST" action="{{ route('vehicles.images.destroy',[$vehicle,$img]) }}"
                                      onsubmit="return confirm('Delete this image?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="w-8 h-8 bg-red-500 rounded-lg text-white flex items-center justify-center hover:bg-red-600 transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    {{-- New upload drop zone --}}
                    <div @dragover.prevent="dragging=true"
                         @dragleave.prevent="dragging=false"
                         @drop.prevent="handleDrop($event)"
                         :class="dragging ? 'border-amber-400 bg-amber-50' : 'border-gray-200 hover:border-amber-300 hover:bg-gray-50'"
                         class="border-2 border-dashed rounded-xl p-8 text-center transition-colors cursor-pointer"
                         @click="$refs.fileInput.click()">
                        <input type="file" x-ref="fileInput" name="images[]" multiple accept="image/*"
                               class="hidden" @change="handleFiles($event.target.files)">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-gray-400">Click or drag &amp; drop images here</p>
                        <p class="text-xs text-gray-300 mt-1">JPG, PNG, WebP — max 4 MB each</p>
                    </div>

                    {{-- New image previews --}}
                    <template x-if="previews.length">
                        <div>
                            <p class="text-xs text-gray-400 mb-2" x-text="previews.length + ' image(s) selected'"></p>
                            <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                                <template x-for="(p, i) in previews" :key="i">
                                    <div class="relative aspect-square rounded-lg overflow-hidden border border-gray-200">
                                        <img :src="p.url" class="w-full h-full object-cover">
                                        <button type="button" @click="remove(i)"
                                                class="absolute top-0.5 right-0.5 w-5 h-5 bg-red-500 rounded-full text-white text-xs flex items-center justify-center hover:bg-red-600 leading-none">×</button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </x-form-section>

            {{-- ── Notes ───────────────────────────────────────── --}}
            <x-form-section title="Notes">
                <x-textarea name="notes" rows="3" placeholder="Any additional notes…">{{ old('notes',$vehicle?->notes??'') }}</x-textarea>
            </x-form-section>

            <div class="flex items-center justify-between pt-2">
                <a href="{{ isset($vehicle) ? route('vehicles.show',$vehicle) : route('vehicles.index') }}" class="btn-ghost">← Cancel</a>
                <button type="submit" class="btn-primary">
                    {{ isset($vehicle) ? 'Save Changes' : 'Add Vehicle' }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const carModelsByMake = {!! json_encode($modelsByMake, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!};

function vehicleImages() {
    return {
        dragging: false,
        previews: [],
        handleFiles(fileList) {
            Array.from(fileList).forEach(file => {
                this.previews.push({ url: URL.createObjectURL(file), name: file.name, file });
            });
            this.syncInput();
        },
        handleDrop(e) {
            this.dragging = false;
            this.handleFiles(e.dataTransfer.files);
        },
        remove(i) {
            URL.revokeObjectURL(this.previews[i].url);
            this.previews.splice(i, 1);
            this.syncInput();
        },
        syncInput() {
            const dt = new DataTransfer();
            this.previews.forEach(p => dt.items.add(p.file));
            this.$refs.fileInput.files = dt.files;
        },
    }
}
</script>
</x-app-layout>

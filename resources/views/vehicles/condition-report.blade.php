<x-app-layout title="Condition Report">
    <div class="p-6 max-w-3xl">
        <div class="card">
            <div class="card-header">
                <div>
                    <p class="text-xs font-mono text-amber-600 font-bold">{{ $vehicle->stock_number }}</p>
                    <h2 class="card-title">Condition Report — {{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</h2>
                </div>
            </div>
            <form method="POST" action="{{ route('vehicles.condition-report.store',$vehicle) }}" class="p-6 space-y-7">
                @csrf
                @php $r = $vehicle->conditionReport; @endphp

                {{-- Exterior --}}
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Exterior Damage</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach(['front'=>'Front','rear'=>'Rear','left'=>'Left Side','right'=>'Right Side','top'=>'Roof / Top','undercarriage'=>'Undercarriage'] as $key => $label)
                        @php $field = $key.'_damage'; @endphp
                        <div x-data="{ on: {{ old($field, $r?->$field ?? false) ? 'true' : 'false' }} }"
                             @click="on = !on"
                             :class="on ? 'border-red-400 bg-red-50 text-red-700' : 'border-gray-200 bg-gray-50 text-gray-500 hover:border-gray-300'"
                             class="flex items-center gap-2 px-4 py-3 rounded-xl border-2 text-sm font-semibold cursor-pointer transition-all select-none">
                            <span :class="on ? 'bg-red-500 border-red-500' : 'border-gray-300'"
                                  class="w-5 h-5 rounded-full border-2 flex-shrink-0 flex items-center justify-center transition-colors">
                                <svg x-show="on" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </span>
                            <input type="hidden" :name="'{{ $field }}'" :value="on ? '1' : '0'" />
                            {{ $label }}
                            <span x-show="on" class="ml-auto text-xs text-red-500 font-normal">DAMAGED</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="form-label">Body Condition</label>
                            <select name="body_condition" class="form-select">
                                <option value="">Select…</option>
                                @foreach(['excellent','good','fair','poor'] as $c)
                                    <option value="{{ $c }}" @selected(old('body_condition',$r?->body_condition)===$c)>{{ ucfirst($c) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Interior Condition</label>
                            <select name="interior_condition" class="form-select">
                                <option value="">Select…</option>
                                @foreach(['excellent','good','fair','poor'] as $c)
                                    <option value="{{ $c }}" @selected(old('interior_condition',$r?->interior_condition)===$c)>{{ ucfirst($c) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Mechanical --}}
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Mechanical</h3>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <div>
                            <label class="form-label">Engine</label>
                            <select name="engine_condition" class="form-select">
                                @foreach(['ok'=>'OK','leaking'=>'Leaking','not_running'=>'Not Running','missing'=>'Missing'] as $v => $l)
                                    <option value="{{ $v }}" @selected(old('engine_condition',$r?->engine_condition??'ok')===$v)>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Transmission</label>
                            <select name="transmission_condition" class="form-select">
                                @foreach(['ok'=>'OK','slipping'=>'Slipping','not_working'=>'Not Working'] as $v => $l)
                                    <option value="{{ $v }}" @selected(old('transmission_condition',$r?->transmission_condition??'ok')===$v)>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Key Count</label>
                            <input name="key_count" type="number" min="0" max="5" value="{{ old('key_count',$r?->key_count??1) }}" class="form-input" required />
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-5 mt-4">
                        @foreach([
                            'battery_present'   => ['Battery Present', true, false],
                            'spare_tire_present'=> ['Spare Tire Present', false, false],
                            'windows_ok'        => ['Windows OK', true, false],
                            'windshield_cracked'=> ['Windshield Cracked', false, true],
                            'airbag_deployed'   => ['Airbag Deployed', false, true],
                        ] as $name => [$label, $default, $isDanger])
                        @php $checked = old($name, $r?->$name ?? $default); @endphp
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="{{ $name }}" value="0" />
                            <input type="checkbox" name="{{ $name }}" value="1" @checked($checked)
                                class="w-4 h-4 rounded border-gray-300 {{ $isDanger ? 'text-red-500' : 'text-amber-500' }}" />
                            <span class="text-sm {{ $isDanger ? 'text-red-700' : 'text-gray-700' }}">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Notes --}}
                <div>
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Notes</h3>
                    <div class="space-y-3">
                        <div>
                            <label class="form-label">Damage Description</label>
                            <textarea name="damage_description" rows="3" class="form-textarea" placeholder="Describe visible damage in detail…">{{ old('damage_description',$r?->damage_description??'') }}</textarea>
                        </div>
                        <div>
                            <label class="form-label">Inspector Notes</label>
                            <textarea name="inspector_notes" rows="2" class="form-textarea" placeholder="Additional inspector observations…">{{ old('inspector_notes',$r?->inspector_notes??'') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                    <a href="{{ route('vehicles.show',$vehicle) }}" class="btn-secondary">← Back</a>
                    <button type="submit" class="btn-primary">Save Condition Report</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

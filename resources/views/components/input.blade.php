@props(['label' => null, 'error' => null, 'help' => null])
<div>
    @if($label)
    <label class="form-label">{{ $label }}
        @if(isset($attributes['required'])) <span class="text-red-400">*</span> @endif
    </label>
    @endif
    <input {{ $attributes->merge(['class' => 'form-input' . ($error ? ' border-red-400 ring-1 ring-red-400' : '')]) }}>
    @if($error)  <p class="form-error">{{ $error }}</p> @endif
    @if($help)   <p class="mt-1 text-xs text-gray-400">{{ $help }}</p> @endif
</div>

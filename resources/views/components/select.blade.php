@props(['label' => null, 'error' => null])
<div>
    @if($label) <label class="form-label">{{ $label }}</label> @endif
    <select {{ $attributes->merge(['class' => 'form-select' . ($error ? ' border-red-400' : '')]) }}>
        {{ $slot }}
    </select>
    @if($error) <p class="form-error">{{ $error }}</p> @endif
</div>

@props(['label' => null, 'error' => null, 'rows' => 3])
<div>
    @if($label) <label class="form-label">{{ $label }}</label> @endif
    <textarea rows="{{ $rows }}" {{ $attributes->merge(['class' => 'form-textarea' . ($error ? ' border-red-400' : '')]) }}>{{ $slot }}</textarea>
    @if($error) <p class="form-error">{{ $error }}</p> @endif
</div>

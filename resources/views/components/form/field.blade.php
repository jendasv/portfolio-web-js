@props(['name', 'label', 'required' => false, 'hint' => null])

<div {{ $attributes->class(['field', 'field--invalid' => $errors->has($name)]) }}>
    <label class="field__label" for="cf-{{ $name }}">
        {{ $label }}
        @if ($required)
            <span class="field__required" aria-hidden="true">*</span><span class="visually-hidden"> ({{ __('contact.form.required') }})</span>
        @endif
        @if ($hint)
            <span class="field__hint">{{ $hint }}</span>
        @endif
    </label>
    {{ $slot }}
    @error($name)
        <p class="field__error" id="cf-{{ $name }}-error">{{ $message }}</p>
    @enderror
</div>

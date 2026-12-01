{{-- Override of spatie/laravel-honeypot: hidden via CSS class (no inline style), Livewire 4 wire:model. --}}
@if ($enabled)
    <div class="honeypot" aria-hidden="true">
        <label for="{{ $nameFieldName }}">Leave this field empty</label>
        <input id="{{ $nameFieldName }}"
               name="{{ $nameFieldName }}"
               type="text"
               value=""
               @if ($livewireModel ?? false) wire:model="{{ $livewireModel }}.{{ $unrandomizedNameFieldName }}" @endif
               autocomplete="off"
               tabindex="-1">
        <input name="{{ $validFromFieldName }}"
               type="text"
               value="{{ $encryptedValidFrom }}"
               @if ($livewireModel ?? false) wire:model="{{ $livewireModel }}.{{ $validFromFieldName }}" @endif
               autocomplete="off"
               tabindex="-1">
    </div>
@endif

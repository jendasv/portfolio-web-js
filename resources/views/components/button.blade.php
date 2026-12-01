@props([
    'href' => null,
    'variant' => 'primary',
    'size' => null,
    'external' => false,
])

@php
    $classes = ['btn', 'btn--'.$variant, $size ? 'btn--'.$size : null];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }} @if ($external) target="_blank" rel="noopener" @endif>{{ $slot }}</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => 'button']) }}>{{ $slot }}</button>
@endif

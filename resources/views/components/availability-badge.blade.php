@props([
    'status' => \App\Enums\AvailabilityStatus::Available,
    'until' => null,
    'href' => null,
])

@php
    $href ??= route('contact');
@endphp

<a href="{{ $href }}" {{ $attributes->class([
    'availability-badge',
    'availability-badge--'.$status->value,
    'availability-badge--pulse' => $status->pulses(),
]) }}>
    <span class="availability-badge__dot" aria-hidden="true"></span>
    <span>{{ $status->label($until) }}</span>
</a>

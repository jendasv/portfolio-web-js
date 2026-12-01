@props([
    'href' => null,
    'as' => 'div',
])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['card', 'card--interactive']) }}>{{ $slot }}</a>
@else
    <{{ $as }} {{ $attributes->class(['card']) }}>{{ $slot }}</{{ $as }}>
@endif

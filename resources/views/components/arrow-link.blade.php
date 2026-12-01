@props(['href'])

<a href="{{ $href }}" {{ $attributes->class(['btn', 'btn--link']) }}>{{ $slot }} <x-icon name="arrow-right" class="icon--md" /></a>

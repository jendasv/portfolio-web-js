@props(['href' => null])

<a href="{{ $href ?? route('home') }}" {{ $attributes->class(['back-link']) }}>
    <x-icon name="arrow-left" class="icon--md" />
    <span>{{ $slot->isEmpty() ? __('common.back_home') : $slot }}</span>
</a>

@if ($src)
    <picture {{ $attributes }}>
        <source type="image/avif" srcset="{{ $srcsets['avif'] }}" sizes="{{ $sizes }}">
        <source type="image/webp" srcset="{{ $srcsets['webp'] }}" sizes="{{ $sizes }}">
        <img src="{{ $src }}" srcset="{{ $srcsets['jpg'] }}" sizes="{{ $sizes }}" width="640" height="400" alt="{{ $alt }}"
             @if ($priority) fetchpriority="high" @else loading="lazy" @endif decoding="async">
    </picture>
@else
    <span {{ $attributes->class(['screenshot-placeholder']) }} aria-hidden="true">{{ $placeholder ?: __('projects.screenshot') }}</span>
@endif

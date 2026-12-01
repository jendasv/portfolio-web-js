<picture {{ $attributes }}>
    <source type="image/avif" srcset="{{ $srcsets['avif'] }}" sizes="{{ $sizes }}">
    <source type="image/webp" srcset="{{ $srcsets['webp'] }}" sizes="{{ $sizes }}">
    <img
        src="{{ $fallback }}"
        srcset="{{ $srcsets['jpg'] }}"
        sizes="{{ $sizes }}"
        width="{{ $width }}"
        height="{{ $height }}"
        alt="{{ $alt }}"
        @if ($imgClass) class="{{ $imgClass }}" @endif
        @if ($priority) fetchpriority="high" loading="eager" @else loading="lazy" @endif
        decoding="async"
    >
</picture>

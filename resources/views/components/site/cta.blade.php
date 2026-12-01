@props(['title', 'text' => null, 'button', 'href' => null, 'badge' => false, 'inline' => false])

<section {{ $attributes->class(['section', 'cta', 'cta--inline' => $inline]) }} aria-labelledby="cta-title">
    <div class="section__inner cta__inner">
        @if ($badge)
            <x-availability-badge />
        @endif
        <div class="cta__text">
            <h2 class="cta__title" id="cta-title">{{ $title }}</h2>
            @if ($text)
                <p class="cta__lead">{{ $text }}</p>
            @endif
        </div>
        <x-button :href="$href ?? route('contact')" :size="$inline ? null : 'lg'">{{ $button }}</x-button>
    </div>
</section>

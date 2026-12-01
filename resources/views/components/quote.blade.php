@props(['reference'])

<figure {{ $attributes->class(['card', 'card--l', 'quote']) }}>
    <svg class="quote__mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M0 24V13.7C0 5.7 4.4 1.1 12.3 0l1.2 3.4C9.1 4.6 7.2 7.1 7 10.6h6v13.4H0zm18.5 0V13.7c0-8 4.4-12.6 12.3-13.7L32 3.4c-4.4 1.2-6.3 3.7-6.5 7.2h6V24H18.5z"/></svg>
    <blockquote class="quote__text">{{ $reference->quote }}</blockquote>
    <figcaption class="quote__author">
        <span class="quote__name">{{ $reference->name }}</span>
        @if ($reference->role || $reference->company)
            <span class="quote__role">{{ collect([$reference->role, $reference->company])->filter()->implode(', ') }}</span>
        @endif
    </figcaption>
</figure>

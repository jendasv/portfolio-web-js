@props([
    'eyebrow' => null,
    'title',
    'id' => null,
    'link' => null,
    'linkLabel' => null,
    'intro' => null,
])

<div {{ $attributes->class(['section-heading']) }}>
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    <div class="section-heading__row">
        <h2 class="section-heading__title" @if ($id) id="{{ $id }}" @endif>{{ $title }}</h2>
        @if ($link && $linkLabel)
            <x-arrow-link :href="$link">{{ $linkLabel }}</x-arrow-link>
        @endif
    </div>
    @if ($intro)
        <p class="section-heading__intro">{{ $intro }}</p>
    @endif
</div>

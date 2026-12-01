@props(['title', 'description'])

{{-- Legal pages are German only (binding version). EN/CS show the German text with lang="de" and a short note. --}}
<x-layouts.site :title="$title" :description="$description">
    <div class="legal">
        @if (app()->getLocale() !== 'de')
            <p class="legal__note" role="note">{{ __('legal.german_only') }}</p>
        @endif
        <div class="legal__content" lang="de">
            {{ $slot }}
        </div>
    </div>
</x-layouts.site>

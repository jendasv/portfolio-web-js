@props(['contact', 'cv' => true])

@if ($contact->github_url)
    <x-button :href="$contact->github_url" variant="ghost" size="sm" :external="true">
        <x-icon name="github" class="icon--md" /> GitHub<span class="visually-hidden"> ({{ __('common.external_link') }})</span>
    </x-button>
@endif
@if ($contact->linkedin_url)
    <x-button :href="$contact->linkedin_url" variant="ghost" size="sm" :external="true">
        <x-icon name="linkedin" class="icon--md" /> LinkedIn<span class="visually-hidden"> ({{ __('common.external_link') }})</span>
    </x-button>
@endif
@if ($cv && $contact->cvUrl())
    <x-button :href="$contact->cvUrl()" variant="ghost" size="sm" download>
        <x-icon name="download" class="icon--md" /> {{ __('common.download_cv') }}
    </x-button>
@endif

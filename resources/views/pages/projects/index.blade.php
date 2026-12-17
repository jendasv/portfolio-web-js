<x-layouts.site :title="__('projects.meta_title')" :description="__('projects.meta_description')">
    <div class="page-intro page-intro--compact">
        <x-back-link />
        <p class="eyebrow">{{ __('projects.eyebrow') }}</p>
        <h1 class="page-intro__title page-intro__title--wide">{{ __('projects.title') }}</h1>
        <p class="page-intro__lead">{{ __('projects.lead') }}</p>
    </div>

    <section class="section" aria-label="{{ __('nav.projects') }}">
        <div class="section__inner">
            <livewire:project-list :page="$page" />
        </div>
    </section>

    <x-site.cta :title="__('projects.cta.title')" :button="__('projects.cta.button')" :inline="true" />
</x-layouts.site>

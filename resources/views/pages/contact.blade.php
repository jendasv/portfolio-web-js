<x-layouts.site :title="__('contact.meta_title')" :description="__('contact.meta_description')">
    <section class="contact-page" aria-labelledby="contact-title">
        <div class="contact-page__info">
            <div class="contact-page__intro">
                <p class="eyebrow">{{ __('contact.eyebrow') }}</p>
                <x-availability-badge />
                <h1 class="contact-page__title" id="contact-title">{{ __('contact.title') }}</h1>
                <p class="lead">{{ __('contact.lead') }}</p>
            </div>

            <div class="contact-page__direct">
                <x-picture name="avatar" :alt="__('images.avatar')" img-class="avatar avatar--l" sizes="72px" />
                <p><strong>{{ __('contact.direct_strong') }}</strong> {{ __('contact.direct') }}</p>
            </div>

            <dl class="contact-facts">
                <div><dt>{{ __('contact.facts.name') }}</dt><dd>{{ __('common.name') }}</dd></div>
                <div><dt>{{ __('contact.facts.role') }}</dt><dd>{{ __('common.role') }}</dd></div>
                <div><dt>{{ __('contact.facts.based') }}</dt><dd>{{ __('common.location_full') }}</dd></div>
                <div><dt>{{ __('contact.facts.languages') }}</dt><dd>{{ __('contact.facts.languages_value') }}</dd></div>
                <div><dt>{{ __('contact.facts.reply') }}</dt><dd>{{ __('contact.facts.reply_value') }}</dd></div>
            </dl>

            <div class="btn-group">
                <x-site.profile-links :contact="$contact" :cv="false" />
            </div>
        </div>

        <div class="contact-page__form">
            <livewire:contact-form />
        </div>
    </section>
</x-layouts.site>

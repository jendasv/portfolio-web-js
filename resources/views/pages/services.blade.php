<x-layouts.site :title="__('services.meta_title')" :description="__('services.meta_description')">
    <div class="page-intro">
        <x-back-link />
        <x-availability-badge />
        <h1 class="page-intro__title page-intro__title--wide">{{ __('services.title') }}</h1>
        <p class="page-intro__lead">{{ __('services.lead') }}</p>
        <div class="page-intro__actions">
            <x-button :href="route('contact')">{{ __('services.cta_primary') }}</x-button>
            <x-button href="#process" variant="ghost">{{ __('services.cta_secondary') }}</x-button>
        </div>
    </div>

    <section class="section" aria-labelledby="offer-title">
        <div class="section__inner services-offer">
            <p class="eyebrow" id="offer-title">{{ __('services.offer.eyebrow') }}</p>
            @foreach (__('services.offer.items') as $anchor => $service)
                <article class="card card--l service" id="{{ $anchor }}">
                    <div class="service__intro">
                        <h2 class="card__title--l">{{ $service['title'] }}</h2>
                        <p class="muted">{{ $service['text'] }}</p>
                    </div>
                    <div class="service__details">
                        <ul class="service__points">
                            @foreach ($service['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                        <p class="service__proof">
                            {{ __('services.offer.'.$service['proof_label']) }}
                            @foreach ($service['proof'] as $proof)
                                <a href="{{ route($proof['route'], isset($proof['slug']) ? ['slug' => $proof['slug']] : []) }}">{{ $proof['label'] }}</a>@if (! $loop->last) · @endif
                            @endforeach
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section" id="process" aria-labelledby="process-title">
        <div class="section__inner">
            <x-section-heading :eyebrow="__('services.process.eyebrow')" :title="__('services.process.title')" id="process-title" />
            <ol class="steps" role="list">
                @foreach (__('services.process.steps') as $step)
                    <li @class(['steps__item', 'steps__item--active' => $loop->first])>
                        <span class="steps__number">{{ __('services.process.step', ['number' => $loop->iteration]) }}</span>
                        <h3 class="steps__title">{{ $step['title'] }}</h3>
                        <p class="steps__text">{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section" id="direct" aria-labelledby="direct-title">
        <div class="section__inner services-direct">
            <figure class="media media--portrait services-direct__media">
                <x-picture name="whiteboard" :alt="__('images.whiteboard')" sizes="(min-width: 1024px) 380px, 100vw" />
            </figure>
            <div class="services-direct__text">
                <p class="eyebrow">{{ __('services.direct.eyebrow') }}</p>
                <h2 id="direct-title">{{ __('services.direct.title') }}</h2>
                @foreach (__('services.direct.text') as $paragraph)
                    <p class="services-direct__paragraph">{{ $paragraph }}</p>
                @endforeach
                <x-arrow-link :href="route('experience').'#story'">{{ __('services.direct.link') }}</x-arrow-link>
            </div>
        </div>
    </section>

    @if ($showPricing)
        <section class="section" id="pricing" aria-labelledby="pricing-title">
            <div class="section__inner">
                <x-section-heading :eyebrow="__('services.pricing.eyebrow')" :title="__('services.pricing.title')" id="pricing-title" />
                <ul class="grid pricing" role="list">
                    @foreach (__('services.pricing.models') as $model)
                        <li @class(['card', 'pricing__card', 'pricing__card--highlight' => $model['highlight'] ?? false])>
                            <div class="pricing__head">
                                <h3 class="pricing__title">{{ $model['title'] }}</h3>
                                @if ($model['highlight'] ?? false)
                                    <span class="pricing__badge">{{ __('services.pricing.most_common') }}</span>
                                @endif
                            </div>
                            <p class="pricing__price">{{ $model['price'] }} @if ($model['unit'])<span class="pricing__unit">{{ $model['unit'] }}</span>@endif</p>
                            <p class="card__text">{{ $model['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="pricing__vat">{{ __('services.pricing.vat') }}</p>
            </div>
        </section>
    @endif

    <section class="section" id="references" aria-labelledby="references-title">
        <div class="section__inner">
            <x-section-heading :eyebrow="__('services.references.eyebrow')" :title="__('services.references.title')" id="references-title" />
            @if ($references->isNotEmpty())
                <div class="grid grid--gap-l references">
                    @foreach ($references as $reference)
                        <x-quote :reference="$reference" />
                    @endforeach
                </div>
            @endif
            <div class="companies">
                <p class="companies__label">{{ __('services.references.companies') }}</p>
                <ul class="companies__list" role="list">
                    @foreach ($companies as $company)
                        <li>{{ $company }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section" id="faq" aria-labelledby="faq-title">
            <div class="section__inner--narrow">
                <x-section-heading :eyebrow="__('services.faq.eyebrow')" :title="__('services.faq.title')" id="faq-title" />
                <div class="faq">
                    @foreach ($faqs as $faq)
                        <details class="faq__item" name="faq">
                            <summary class="faq__question">
                                <span>{{ $faq->question }}</span>
                                <x-icon name="plus" class="icon--lg faq__icon" />
                            </summary>
                            <p class="faq__answer">{{ $faq->answer }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-site.cta :title="__('services.cta.title')" :text="__('services.cta.text')" :button="__('services.cta.button')" :badge="true" />
</x-layouts.site>

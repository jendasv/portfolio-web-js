@php
    use App\Support\Markdown;
@endphp

<x-layouts.site :title="$caseStudy->title" :description="$caseStudy->lead" type="article">
    <div class="page-intro case-intro">
        <x-back-link :href="route('projects.index')">{{ __('projects.show.back') }}</x-back-link>
        <p class="eyebrow">{{ __('projects.show.eyebrow', ['kind' => $category]) }}</p>
        <h1 class="page-intro__title page-intro__title--wide">{{ $caseStudy->title }}</h1>
        @if ($caseStudy->lead)
            <p class="page-intro__lead">{{ $caseStudy->lead }}</p>
        @endif
        <dl class="case-facts">
            @foreach (['client' => $caseStudy->client, 'role' => $caseStudy->role, 'period' => $caseStudy->period, 'stack' => $caseStudy->stack] as $key => $value)
                @if (filled($value))
                    <div class="case-facts__item">
                        <dt class="case-facts__term">{{ __('projects.show.'.$key) }}</dt>
                        <dd class="case-facts__value">{{ $value }}</dd>
                    </div>
                @endif
            @endforeach
        </dl>
    </div>

    <div class="case-hero">
        <x-project-screenshot :project="$project" class="case-hero__media" sizes="(min-width: 1200px) 1136px, 100vw"
                              :priority="true" :placeholder="__('projects.show.illustration')" />
    </div>

    <article class="case-study">
        @if ($caseStudy->problem)
            <section class="case-study__section" aria-labelledby="problem">
                <div class="case-study__head">
                    <span class="card__number">01</span>
                    <h2 class="case-study__title" id="problem">{{ __('projects.show.problem') }}</h2>
                </div>
                <div class="case-study__body">{{ Markdown::block($caseStudy->problem) }}</div>
            </section>
        @endif

        @if ($caseStudy->solution)
            <section class="case-study__section" aria-labelledby="solution">
                <div class="case-study__head">
                    <span class="card__number">02</span>
                    <h2 class="case-study__title" id="solution">{{ __('projects.show.solution') }}</h2>
                </div>
                <div class="case-study__body">
                    {{ Markdown::block($caseStudy->solution) }}

                    @if (filled($caseStudy->diagram['source'] ?? null))
                        <figure class="flow">
                            <div class="flow__row" role="list" aria-label="{{ __('projects.show.diagram') }}">
                                <div class="flow__node" role="listitem">{{ $caseStudy->diagram['source'] }}</div>
                                <span class="flow__arrow" aria-hidden="true">→</span>
                                <div class="flow__node flow__node--hub" role="listitem">{{ $caseStudy->diagram['hub'] ?? '' }}</div>
                                <span class="flow__arrow" aria-hidden="true">→</span>
                                <ul class="flow__targets" role="listitem">
                                    @foreach ($caseStudy->diagram['targets'] ?? [] as $target)
                                        <li @class(['flow__target', 'flow__target--placeholder' => str_contains($target, '[')])>{{ $target }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @if ($caseStudy->diagram_caption)
                                <figcaption class="flow__caption">{{ $caseStudy->diagram_caption }}</figcaption>
                            @endif
                        </figure>
                    @endif

                    @if (filled($caseStudy->decisions))
                        <h3 class="case-study__subtitle">{{ __('projects.show.decisions') }}</h3>
                        <ul class="case-study__list">
                            @foreach ($caseStudy->decisions as $decision)
                                <li>{{ Markdown::inline($decision) }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </section>
        @endif

        @if ($caseStudy->result || $caseStudy->localizedMetrics() !== [])
            <section class="case-study__section" aria-labelledby="result">
                <div class="case-study__head">
                    <span class="card__number">03</span>
                    <h2 class="case-study__title" id="result">{{ __('projects.show.result') }}</h2>
                </div>
                <div class="case-study__body">
                    @if ($caseStudy->localizedMetrics() !== [])
                        <dl class="metrics">
                            @foreach ($caseStudy->localizedMetrics() as $metric)
                                <div class="metrics__item">
                                    <dt class="metrics__label">{{ $metric['label'] }}</dt>
                                    <dd class="metrics__value">{{ $metric['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                    {{ Markdown::block($caseStudy->result) }}
                </div>
            </section>
        @endif

        @if ($caseStudy->takeaway)
            <section class="case-study__section" aria-labelledby="takeaway">
                <div class="case-study__head">
                    <span class="card__number">04</span>
                    <h2 class="case-study__title" id="takeaway">{{ __('projects.show.takeaway') }}</h2>
                </div>
                <div class="case-study__body">{{ Markdown::block($caseStudy->takeaway) }}</div>
            </section>
        @endif
    </article>

    <x-site.cta
        :title="__('projects.show.cta_title')"
        :text="$ctaText"
        :button="__('projects.show.cta_button')"
        :inline="true"
        class="case-cta"
    />
</x-layouts.site>

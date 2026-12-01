<x-layouts.site :title="__('experience.meta_title')" :description="__('experience.meta_description')">
    <div class="page-intro">
        <x-back-link />
        <p class="eyebrow">{{ __('experience.eyebrow') }}</p>
        <h1 class="page-intro__title page-intro__title--wide">{{ __('experience.title') }}</h1>
        <p class="page-intro__lead">{{ __('experience.lead') }}</p>
        <ul class="chip-list" role="list">
            @foreach (__('experience.chips') as $chip)
                <li class="chip chip--mono">{{ $chip }}</li>
            @endforeach
        </ul>
    </div>

    <section class="section" id="story" aria-labelledby="story-title">
        <div class="section__inner story">
            <div class="story__aside">
                <p class="eyebrow">{{ __('experience.story.eyebrow') }}</p>
                <h2 class="story__title" id="story-title">{{ __('experience.story.title') }}</h2>
                <figure class="story__figure">
                    <div class="media media--tall">
                        <x-picture name="at-work" :alt="__('images.at_work')" sizes="(min-width: 1024px) 340px, 100vw" />
                    </div>
                    <figcaption class="media__caption--below">{{ __('experience.story.caption') }}</figcaption>
                </figure>
            </div>
            <div class="story__text">
                @foreach (__('experience.story.paragraphs') as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
                <blockquote class="pull-quote">{{ __('experience.story.quote') }}</blockquote>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="career-title">
        <div class="section__inner career">
            <h2 class="visually-hidden" id="career-title">{{ __('experience.timeline.title') }}</h2>
            @foreach (__('experience.timeline.items') as $job)
                <article class="career__item">
                    <div class="career__when">
                        <span class="career__period">{{ $job['period'] }}</span>
                        <span class="career__context">{{ $job['context'] }}</span>
                    </div>
                    <div class="career__body">
                        <h3 class="career__title">{{ $job['role'] }} <span class="career__company">· {{ $job['company'] }}</span></h3>
                        <p class="muted">{{ $job['text'] }}</p>
                        @if ($job['points'] !== [])
                            <ul class="career__points">
                                @foreach ($job['points'] as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        @endif
                        @isset($job['stack'])
                            <p class="career__stack">{{ $job['stack'] }}</p>
                        @endisset
                        @isset($job['note'])
                            <p class="subtle">{{ $job['note'] }}</p>
                        @endisset
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section" id="beyond" aria-labelledby="beyond-title">
        <div class="section__inner">
            <div class="beyond__intro">
                <p class="eyebrow">{{ __('experience.beyond.eyebrow') }}</p>
                <h2 id="beyond-title">{{ __('experience.beyond.title') }}</h2>
                <p class="beyond__text">{{ __('experience.beyond.text') }}</p>
            </div>
            <div class="grid beyond__grid">
                @foreach (__('experience.beyond.hobbies') as $hobby)
                    <figure class="beyond__figure">
                        <div class="media media--portrait">
                            <x-picture :name="'hobby-'.$loop->iteration" :alt="__('images.hobby_'.$loop->iteration)" sizes="(min-width: 1024px) 380px, 100vw" />
                        </div>
                        <figcaption class="beyond__caption">
                            <span class="beyond__hobby">{{ $hobby['title'] }}</span>
                            <span class="subtle">{{ $hobby['text'] }}</span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" aria-label="{{ __('experience.languages.title') }}, {{ __('experience.certificates.title') }}">
        <div class="section__inner">
            <div class="grid facts">
                <div class="card">
                    <h2 class="facts__title">{{ __('experience.languages.title') }}</h2>
                    <ul class="facts__languages" role="list">
                        @foreach (__('experience.languages.items') as $language => $level)
                            <li><span>{{ $language }}</span><span class="facts__level">{{ $level }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="card">
                    <h2 class="facts__title">{{ __('experience.certificates.title') }}</h2>
                    <ul class="chip-list" role="list">
                        @foreach (__('experience.certificates.items') as $certificate)
                            <li class="tag tag--plain">{{ $certificate }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="card">
                    <h2 class="facts__title">{{ __('experience.learning.title') }}</h2>
                    <p class="muted">{{ __('experience.learning.text') }}</p>
                </div>
                <div class="card facts__cv" id="cv">
                    <h2 class="facts__title">{{ __('experience.cv.title') }}</h2>
                    @if ($contact->cvUrl())
                        <p class="muted">{{ __('experience.cv.text') }}</p>
                        <x-button :href="$contact->cvUrl()" download>
                            <x-icon name="download" class="icon--md" /> {{ __('common.download_cv') }}
                        </x-button>
                    @else
                        <p class="muted">{{ __('experience.cv.missing') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>

<x-layouts.site :title="__('home.meta_title')" :description="__('home.meta_description')">
    <section class="hero" aria-labelledby="hero-title">
        <div class="hero__text">
            <x-availability-badge />
            <p class="eyebrow">{{ __('home.hero.eyebrow') }}</p>
            <h1 class="hero__title" id="hero-title">{{ __('common.name') }}</h1>
            <p class="hero__lead">{{ __('home.hero.lead') }}</p>
            <div class="btn-group">
                <x-button :href="route('services')">{{ __('home.hero.cta_primary') }}</x-button>
                <x-button href="#projects" variant="ghost">{{ __('home.hero.cta_secondary') }}</x-button>
            </div>
        </div>
        <div class="hero__media">
            <figure class="media media--portrait hero__portrait">
                <x-picture name="portrait" :alt="__('images.portrait')" sizes="(min-width: 1024px) 440px, 100vw" :priority="true" />
                <figcaption class="media__caption">{{ __('home.hero.caption') }}</figcaption>
            </figure>
            <x-code-window class="hero__code" />
        </div>
    </section>

    <section class="section" id="stack" aria-labelledby="stack-title">
        <div class="section__inner">
            <x-section-heading :eyebrow="__('home.stack.eyebrow')" :title="__('home.stack.title')" id="stack-title"
                               :link="route('stack')" :link-label="__('home.stack.link')" />
            <ul class="grid home-stack" role="list">
                @foreach (__('home.stack.groups') as $group)
                    <li class="card">
                        <h3 class="card__title">{{ $group['title'] }}</h3>
                        <p class="card__list">
                            @foreach ($group['items'] as $item)
                                {{ $item }}@if (! $loop->last)<br>@endif
                            @endforeach
                        </p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section" id="experience" aria-labelledby="experience-title">
        <div class="section__inner">
            <div class="split">
                <div class="split__aside">
                    <p class="eyebrow">{{ __('home.experience.eyebrow') }}</p>
                    <h2 id="experience-title">{{ __('home.experience.title') }}</h2>
                    <p class="subtle">{{ __('home.experience.intro') }}</p>
                    <x-arrow-link :href="route('experience')">{{ __('home.experience.link') }}</x-arrow-link>
                </div>
                <ol class="timeline split__main" role="list">
                    @foreach (__('home.experience.items') as $item)
                        <li class="timeline__item">
                            <span class="timeline__period">{{ $item['period'] }}</span>
                            <div class="timeline__body">
                                <h3 class="timeline__title">{{ $item['title'] }}</h3>
                                <p class="muted">{{ $item['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="section" id="projects" aria-labelledby="projects-title">
        <div class="section__inner">
            <x-section-heading :eyebrow="__('home.projects.eyebrow')" :title="__('home.projects.title')" id="projects-title"
                               :link="route('projects.index')" :link-label="__('home.projects.link')" />
            @if ($projects->isNotEmpty())
                <ul class="project-grid" role="list">
                    @foreach ($projects as $project)
                        <li><x-project-tile :project="$project" :compact="true" /></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="section" id="services" aria-labelledby="services-title">
        <div class="section__inner">
            <x-section-heading :eyebrow="__('home.services.eyebrow')" :title="__('home.services.title')" id="services-title"
                               :link="route('services')" :link-label="__('home.services.link')" />
            <ul class="grid home-services" role="list">
                @foreach (__('home.services.items') as $anchor => $service)
                    <li>
                        <a href="{{ route('services') }}#{{ $anchor }}" class="card card--interactive home-services__card">
                            <span class="card__number">{{ sprintf('%02d', $loop->iteration) }}</span>
                            <span class="home-services__title">{{ $service['title'] }}</span>
                            <span class="card__text">{{ $service['text'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section" id="contact" aria-labelledby="contact-title">
        <div class="section__inner home-contact">
            <p class="eyebrow">{{ __('home.contact.eyebrow') }}</p>
            <div class="home-contact__direct">
                <x-picture name="avatar" :alt="__('images.avatar')" img-class="avatar" sizes="56px" />
                <p>{{ __('home.contact.direct') }}</p>
            </div>
            <x-availability-badge />
            <h2 class="home-contact__title" id="contact-title">{{ __('home.contact.title') }}</h2>
            <div class="btn-group">
                <x-button :href="route('contact')" size="lg">{{ __('home.contact.cta') }}</x-button>
                <x-site.profile-links :contact="$contact" />
            </div>
        </div>
    </section>
</x-layouts.site>

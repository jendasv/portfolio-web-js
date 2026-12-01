<x-layouts.site :title="__('stack.meta_title')" :description="__('stack.meta_description')">
    <div class="page-intro">
        <x-back-link />
        <p class="eyebrow">{{ __('stack.eyebrow') }}</p>
        <h1 class="page-intro__title page-intro__title--wide">{{ __('stack.title') }}</h1>
        <p class="page-intro__lead">{{ __('stack.lead') }}</p>
    </div>

    <section class="section">
        <div class="section__inner stack-groups">
            @foreach (__('stack.groups') as $group)
                <article class="card card--l stack-group" aria-labelledby="stack-{{ $loop->iteration }}">
                    <div class="stack-group__head">
                        <span class="card__number">{{ sprintf('%02d', $loop->iteration) }}</span>
                        <h2 class="stack-group__title" id="stack-{{ $loop->iteration }}">{{ $group['title'] }}</h2>
                        @isset($group['subtitle'])
                            <p class="stack-group__subtitle">{{ $group['subtitle'] }}</p>
                        @endisset
                    </div>
                    <div class="stack-group__body">
                        <dl class="stack-group__list">
                            @foreach ($group['items'] as $term => $description)
                                <div>
                                    <dt class="stack-group__term">{{ $term }}</dt>
                                    <dd class="stack-group__description">{{ $description }}</dd>
                                </div>
                            @endforeach
                        </dl>
                        @isset($group['note'])
                            <div class="stack-group__note">
                                <span aria-hidden="true">//</span>
                                <p>{{ $group['note'] }}</p>
                            </div>
                        @endisset
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-site.cta :title="__('stack.cta.title')" :button="__('stack.cta.button')" :href="route('projects.index')" :inline="true" />
</x-layouts.site>

<article {{ $attributes->class(['project-tile', 'project-tile--link' => $href !== null && ! ($compact && $caseStudy), 'project-tile--compact' => $compact]) }}>
    <div class="project-tile__media">
        @if ($screenshot)
            <picture>
                <source type="image/avif" srcset="{{ $srcsets['avif'] }}" sizes="(min-width: 1024px) 380px, 100vw">
                <source type="image/webp" srcset="{{ $srcsets['webp'] }}" sizes="(min-width: 1024px) 380px, 100vw">
                <img src="{{ $screenshot }}" srcset="{{ $srcsets['jpg'] }}" sizes="(min-width: 1024px) 380px, 100vw"
                     width="640" height="400" loading="lazy" decoding="async"
                     alt="{{ __('projects.screenshot_alt', ['title' => $project->title]) }}">
            </picture>
        @else
            <span class="project-tile__placeholder" aria-hidden="true">{{ __('projects.screenshot') }}</span>
        @endif
    </div>

    <div class="project-tile__body">
        @unless ($compact)
            <div class="project-tile__meta">
                <p class="project-tile__kind">{{ $project->kind }}</p>
                @if ($href)
                    <x-icon :name="$external ? 'arrow-up-right' : 'arrow-right'" class="icon--lg project-tile__arrow" />
                @endif
            </div>
            @if ($caseStudy)
                <x-tag class="tag--accent project-tile__tag">{{ __('projects.case_study') }}</x-tag>
            @endif
        @endunless

        <{{ $headingLevel }} class="project-tile__title">
            @if ($external)
                <a href="{{ $href }}" class="project-tile__link" target="_blank" rel="noopener">{{ $project->title }}<span class="visually-hidden"> {{ __('projects.opens_in_new_tab', ['host' => $project->host()]) }}</span></a>
            @elseif ($caseStudy && ! $compact)
                <a href="{{ $href }}" class="project-tile__link">{{ $project->title }}<span class="visually-hidden"> {{ __('projects.read_case_study') }}</span></a>
            @else
                {{ $project->title }}
            @endif
        </{{ $headingLevel }}>

        <p class="project-tile__summary">{{ $project->summary }}</p>

        @if (! $compact && filled($project->points))
            <ul class="project-tile__points">
                @foreach ($project->points as $point)
                    <li>{{ $point }}</li>
                @endforeach
            </ul>
        @endif

        @if ($project->stack)
            <p class="project-tile__stack">{{ $project->stack }}</p>
        @endif

        @if ($compact && $caseStudy)
            <x-arrow-link :href="$href" class="project-tile__cta">{{ __('home.projects.case_study') }}</x-arrow-link>
        @endif
    </div>
</article>

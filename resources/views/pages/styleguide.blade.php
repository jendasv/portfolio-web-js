<x-layouts.site title="Styleguide" :noindex="true">
    <div class="page-intro">
        <p class="eyebrow">// Development only</p>
        <h1 class="page-intro__title">Styleguide</h1>
        <p class="page-intro__lead">All public site components with design tokens from <code>docs/design/tokens.md</code>.</p>
    </div>

    <section class="section" aria-labelledby="sg-colors">
        <div class="section__inner">
            <x-section-heading eyebrow="01 — Tokens" title="Colors" id="sg-colors" />
            <ul class="styleguide__swatches" role="list">
                @foreach (['bg', 'surface', 'surface-2', 'surface-3', 'border', 'border-strong', 'border-hover', 'text', 'text-muted', 'text-subtle', 'text-faint', 'placeholder', 'accent', 'accent-hover', 'danger', 'success'] as $name)
                    <li class="styleguide__swatch">
                        <span class="styleguide__chip styleguide__chip--{{ $name }}"></span>
                        <code>{{ $name }}</code>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section" aria-labelledby="sg-type">
        <div class="section__inner">
            <x-section-heading eyebrow="02 — Tokens" title="Typography" id="sg-type" />
            <div class="styleguide__stack">
                <p class="styleguide__display-xl">Display XL — Ing. Jan Svoboda</p>
                <p class="styleguide__display-l">Display L — Reliable PHP development</p>
                <h2>H2 — Selected projects</h2>
                <h3>H3 — Web applications &amp; e-commerce</h3>
                <p class="lead">Lead — I build and modernise web applications in PHP. Příliš žluťoučký kůň úpěl ďábelské ódy. Größenwahn.</p>
                <p>Body — Development and maintenance of a custom e-commerce platform built in PHP without a framework.</p>
                <p class="eyebrow">// Eyebrow — PHP Full-Stack Developer</p>
                <p class="meta">Meta — PHP · Laravel · PostgreSQL</p>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="sg-buttons">
        <div class="section__inner">
            <x-section-heading eyebrow="03 — Components" title="Buttons, badges, tags" id="sg-buttons" />
            <div class="btn-group">
                <x-button href="#">Primary</x-button>
                <x-button href="#" variant="ghost">Ghost</x-button>
                <x-button variant="primary" size="lg">Large</x-button>
                <x-button variant="ghost" size="sm">Small</x-button>
                <x-button variant="primary" disabled>Disabled</x-button>
                <x-arrow-link href="#">Arrow link</x-arrow-link>
            </div>
            <div class="btn-group">
                @foreach ($statuses as $status)
                    <x-availability-badge :status="$status" until="February 2027" />
                @endforeach
            </div>
            <div class="btn-group">
                <x-tag>Case study</x-tag>
                <x-tag class="tag--accent">2026</x-tag>
                <ul class="chip-list" role="list">
                    <li class="chip">SaaS</li>
                    <li class="chip">E-commerce</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="sg-cards">
        <div class="section__inner">
            <x-section-heading eyebrow="04 — Components" title="Cards and code window" id="sg-cards" link="#" link-label="Section link" />
            <div class="grid">
                <x-card>
                    <span class="card__number">01</span>
                    <h3 class="card__title">Backend</h3>
                    <p class="card__list">PHP 8 · Laravel<br>Symfony · Nette</p>
                </x-card>
                <x-card href="#">
                    <span class="card__number">02</span>
                    <h3 class="card__title">Interactive card</h3>
                    <p class="card__text">Hover and focus states.</p>
                </x-card>
            </div>
            <x-code-window />
        </div>
    </section>
</x-layouts.site>

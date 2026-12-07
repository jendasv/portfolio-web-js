<x-layouts.site :title="__('errors.maintenance.title')" :noindex="true" :minimal="true">
    <div class="error-page">
        <div class="error-page__text">
            <p class="error-page__status">HTTP 503 · {{ __('errors.maintenance.reason') }}</p>
            <h1 class="error-page__title">{{ __('errors.maintenance.title') }}</h1>
            <p class="error-page__lead">{{ __('errors.maintenance.text') }}</p>
            <p class="subtle">{{ __('errors.maintenance.contact') }} <a href="mailto:{{ $email }}">{{ $email }}</a></p>
        </div>
        <div class="code-window error-page__code" aria-hidden="true">
            <div class="code-window__bar">
                <span class="code-window__light"></span>
                <span class="code-window__light"></span>
                <span class="code-window__light"></span>
                <span class="code-window__file">terminal</span>
            </div>
            <div class="error-page__code-body">
                <div class="error-page__number">503</div>
                <pre class="code-window__code"><span class="code-window__keyword">$</span> <span class="code-window__plain">php artisan down</span>
<span class="code-window__string">'Back soon.'</span></pre>
            </div>
        </div>
    </div>
</x-layouts.site>

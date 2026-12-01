<x-layouts.site :title="__('errors.404.title')" :noindex="true">
    <div class="error-page">
        <div class="error-page__text">
            <p class="error-page__status">HTTP 404 · {{ __('errors.404.reason') }}</p>
            <h1 class="error-page__title">{{ __('errors.404.title') }}</h1>
            <p class="error-page__lead">{{ __('errors.404.text') }}</p>
            <div class="btn-group">
                <x-button :href="route('home')">{{ __('errors.back_home') }}</x-button>
                <x-button :href="route('projects.index')" variant="ghost">{{ __('errors.404.projects') }}</x-button>
            </div>
            <p class="subtle">{{ __('errors.404.help') }} <a href="{{ route('contact') }}">{{ __('errors.contact') }}</a>.</p>
        </div>
        <div class="code-window error-page__code" aria-hidden="true">
            <div class="code-window__bar">
                <span class="code-window__light"></span>
                <span class="code-window__light"></span>
                <span class="code-window__light"></span>
                <span class="code-window__file">routes/web.php</span>
            </div>
            <div class="error-page__code-body">
                <div class="error-page__number">404</div>
                <pre class="code-window__code"><span class="code-window__keyword">throw new</span> <span class="code-window__plain">NotFoundHttpException</span>(
    <span class="code-window__string">'No route matches this URL.'</span>
);</pre>
            </div>
        </div>
    </div>
</x-layouts.site>

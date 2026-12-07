@props(['minimal' => false])

<footer class="site-footer">
    <div class="site-footer__inner">
        <span>© {{ now()->year }} Ing. Jan Svoboda · {{ __('common.location_full') }}</span>
        <nav class="site-footer__nav" aria-label="{{ __('nav.footer') }}">
            @unless ($minimal)
                <a href="{{ route('services') }}" class="site-footer__link">{{ __('nav.services') }}</a>
            @endunless
            <a href="{{ route('impressum') }}" class="site-footer__link" hreflang="de">Impressum</a>
            <a href="{{ route('datenschutz') }}" class="site-footer__link" hreflang="de">Datenschutz</a>
            @unless ($minimal)
                <a href="{{ route('contact') }}" class="site-footer__link site-footer__link--accent">{{ __('nav.contact') }}</a>
            @endunless
        </nav>
    </div>
</footer>

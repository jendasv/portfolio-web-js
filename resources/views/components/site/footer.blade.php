<footer class="site-footer">
    <div class="site-footer__inner">
        <span>© {{ now()->year }} Ing. Jan Svoboda · {{ __('common.location_full') }}</span>
        <nav class="site-footer__nav" aria-label="{{ __('nav.footer') }}">
            <a href="{{ route('services') }}" class="site-footer__link">{{ __('nav.services') }}</a>
            <a href="{{ route('impressum') }}" class="site-footer__link" hreflang="de">Impressum</a>
            <a href="{{ route('datenschutz') }}" class="site-footer__link" hreflang="de">Datenschutz</a>
            <a href="{{ route('contact') }}" class="site-footer__link site-footer__link--accent">{{ __('nav.contact') }}</a>
        </nav>
    </div>
</footer>

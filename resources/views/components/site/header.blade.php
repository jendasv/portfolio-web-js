<header class="site-header" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false">
    <nav class="site-header__bar" aria-label="{{ __('nav.main') }}">
        <a href="{{ route('home') }}" class="site-header__logo" @if (request()->routeIs('home')) aria-current="page" @endif>
            jan<span class="site-header__dot">.</span>svoboda
        </a>

        <button
            type="button"
            class="site-header__toggle"
            aria-controls="site-menu"
            :aria-expanded="menuOpen.toString()"
            aria-expanded="false"
            @click="menuOpen = ! menuOpen"
        >
            <span class="visually-hidden" x-text="menuOpen ? @js(__('nav.close_menu')) : @js(__('nav.open_menu'))">{{ __('nav.open_menu') }}</span>
            <x-icon name="menu" class="icon--lg" x-show="! menuOpen" />
            <x-icon name="close" class="icon--lg" x-show="menuOpen" x-cloak />
        </button>

        <div id="site-menu" class="site-header__menu" :class="{ 'is-open': menuOpen }">
            @if ($items !== [])
                <ul class="site-header__nav" role="list">
                    @foreach ($items as $item)
                        <li>
                            <a href="{{ $item['url'] }}" class="site-header__link" @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            @endif

            <x-site.lang-switch :languages="$languages" :current="$current" />
        </div>
    </nav>
</header>

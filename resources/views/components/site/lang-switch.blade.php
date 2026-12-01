@props(['languages', 'current'])

<div
    class="lang-switch"
    x-data="{ open: false }"
    :class="{ 'is-open': open }"
    @keydown.escape.stop="open = false; $refs.button.focus()"
    @click.outside="open = false"
    @focusout="if (! $el.contains($event.relatedTarget)) open = false"
>
    <button
        type="button"
        class="lang-switch__button"
        x-ref="button"
        aria-controls="lang-menu"
        aria-expanded="false"
        :aria-expanded="open.toString()"
        @click="open = ! open"
        @keydown.arrow-down.prevent="open = true; $nextTick(() => $refs.menu.querySelector('a').focus())"
    >
        <x-icon name="globe" class="icon--md" />
        <span><span class="visually-hidden">{{ __('nav.language') }}: </span>{{ $current->code() }}</span>
        <x-icon name="chevron-down" class="icon--sm lang-switch__chevron" />
    </button>

    {{-- Without JS the list is hidden; links work as plain anchors when Alpine runs. --}}
    <ul id="lang-menu" class="lang-switch__menu" role="list" x-ref="menu" x-show="open" x-cloak
        @keydown.arrow-down.prevent="$focus.wrap().next()"
        @keydown.arrow-up.prevent="$focus.wrap().previous()"
    >
        @foreach ($languages as $language)
            <li>
                <a
                    href="{{ $language['url'] }}"
                    class="lang-switch__option"
                    hreflang="{{ $language['locale']->value }}"
                    lang="{{ $language['locale']->value }}"
                    @if ($language['active']) aria-current="true" @endif
                >
                    <span>{{ $language['locale']->nativeName() }}</span>
                    <span class="lang-switch__code">{{ $language['locale']->code() }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</div>

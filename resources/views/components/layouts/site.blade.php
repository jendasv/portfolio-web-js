@props([
    'title',
    'description' => null,
    'noindex' => false,
    'bodyClass' => null,
    'minimal' => false,
])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0E1014">
    <x-seo :title="$title" :description="$description" :noindex="$noindex" />
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    {{ $head ?? '' }}
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    @livewireStyles
</head>
<body @class([$bodyClass])>
    <a href="#content" class="skip-link">{{ __('nav.skip') }}</a>

    @if ($maintenancePreview ?? false)
        <x-site.maintenance-bar />
    @endif

    <x-site.header :minimal="$minimal" />

    <main id="content" tabindex="-1">
        {{ $slot }}
    </main>

    <x-site.footer :minimal="$minimal" />

    @livewireScripts
</body>
</html>

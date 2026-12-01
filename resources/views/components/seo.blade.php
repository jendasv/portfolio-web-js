@props([
    'title',
    'description' => null,
    'image' => null,
    'type' => 'website',
    'noindex' => false,
])

@php
    $locale = \App\Enums\Locale::current();
    $alternates = \App\Support\LocalizedUrl::alternates();
    $canonical = $alternates[$locale->value];
    $fullTitle = $title === config('app.name') ? $title : $title.' · '.config('app.name');
    $image ??= asset('images/og-image.png');
@endphp

<title>{{ $fullTitle }}</title>
@if ($description)
    <meta name="description" content="{{ $description }}">
@endif
@if ($noindex)
    <meta name="robots" content="noindex">
@endif
<link rel="canonical" href="{{ $canonical }}">
@foreach ($alternates as $hreflang => $url)
    <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $url }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $alternates[\App\Enums\Locale::DEFAULT->value] }}">

<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="{{ config('app.name') }}">
<meta property="og:title" content="{{ $fullTitle }}">
@if ($description)
    <meta property="og:description" content="{{ $description }}">
@endif
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ $locale->ogLocale() }}">
@foreach (\App\Enums\Locale::cases() as $other)
    @if ($other !== $locale)
        <meta property="og:locale:alternate" content="{{ $other->ogLocale() }}">
    @endif
@endforeach
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
@if ($description)
    <meta name="twitter:description" content="{{ $description }}">
@endif
<meta name="twitter:image" content="{{ $image }}">

<script type="application/ld+json">{!! app(\App\Support\StructuredData::class)->toJson() !!}</script>

@props(['title', 'description', 'type' => 'website', 'schema' => null])
@php
    $fullTitle = $title === config('agency.name') ? $title : $title.' — '.config('agency.name');
    $locales = array_keys(config('agency.locales'));
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ Str::limit(strip_tags($description), 160) }}">
<link rel="canonical" href="{{ url()->current() }}">
@foreach ($locales as $locale)
    <link rel="alternate" hreflang="{{ $locale }}" href="{{ localized_url($locale) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ localized_url(config('agency.default_locale')) }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:site_name" content="{{ config('agency.name') }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ Str::limit(strip_tags($description), 200) }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('images/ledeal-logo.jpg') }}">
<meta property="og:locale" content="{{ app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US' }}">
<meta name="twitter:card" content="summary_large_image">
<script type="application/ld+json">{!! json_encode($schema ?? [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => config('agency.name'),
    'description' => __('site.positioning'),
    'url' => route('home'),
    'logo' => asset('images/ledeal-logo.jpg'),
    'email' => config('agency.email'),
    'telephone' => config('agency.phone'),
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => config('agency.city'), 'addressCountry' => config('agency.country_code')],
    'areaServed' => ['Africa', 'Europe', 'North America'],
    'knowsLanguage' => ['fr', 'en'],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

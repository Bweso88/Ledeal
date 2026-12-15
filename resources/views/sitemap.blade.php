{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($entries as [$name, $params, $lastmod])
@foreach ($locales as $locale)
    <url>
        <loc>{{ route($name, $params + ['locale' => $locale]) }}</loc>
@foreach ($locales as $alt)
        <xhtml:link rel="alternate" hreflang="{{ $alt }}" href="{{ route($name, $params + ['locale' => $alt]) }}"/>
@endforeach
@if ($lastmod)
        <lastmod>{{ $lastmod->toAtomString() }}</lastmod>
@endif
    </url>
@endforeach
@endforeach
</urlset>

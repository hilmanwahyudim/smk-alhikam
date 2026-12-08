{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($staticUrls as $item)
    <url>
        <loc>{{ $item['loc'] }}</loc>
        <changefreq>{{ $item['changefreq'] }}</changefreq>
        <priority>{{ $item['priority'] }}</priority>
    </url>
@endforeach
@foreach ($posts as $post)
    @php
        $lastmod = $post->updated_at ?? $post->published_at;
    @endphp
    <url>
        <loc>{{ route('news.show', $post->slug) }}</loc>
@if ($lastmod)
        <lastmod>{{ $lastmod->toAtomString() }}</lastmod>
@endif
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
@endforeach
</urlset>

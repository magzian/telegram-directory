<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
    </url>
    @foreach ($countries as $country)
        <url>
            <loc>{{ route('countries.show', $country) }}</loc>
            <lastmod>{{ $country->updated_at->toAtomString() }}</lastmod>
        </url>
    @endforeach
    @foreach ($channels as $channel)
        <url>
            <loc>{{ route('channels.show', $channel) }}</loc>
            <lastmod>{{ $channel->updated_at->toAtomString() }}</lastmod>
        </url>
    @endforeach
</urlset>

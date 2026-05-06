<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title ?? config('app.name', 'Holicindo') }}</title>
<meta name="description" content="{{ $description ?? 'Holicindo premium manufacturing solutions for the Indonesian industry.' }}">
<meta property="og:title" content="{{ $og_title ?? ($title ?? config('app.name', 'Holicindo')) }}">
<meta property="og:description" content="{{ $og_description ?? ($description ?? 'Holicindo premium manufacturing solutions for the Indonesian industry.') }}">
<meta property="og:type" content="{{ $og_type ?? 'website' }}">
<meta property="og:url" content="{{ $url ?? url()->current() }}">
<meta name="twitter:card" content="{{ $twitter_card ?? 'summary_large_image' }}">
<meta name="twitter:title" content="{{ $twitter_title ?? ($og_title ?? ($title ?? config('app.name', 'Holicindo'))) }}">
<meta name="twitter:description" content="{{ $twitter_description ?? ($og_description ?? ($description ?? 'Holicindo premium manufacturing solutions for the Indonesian industry.')) }}">
<link rel="canonical" href="{{ $canonical ?? ($url ?? url()->current()) }}">
@if (!empty($schema))
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
@endif

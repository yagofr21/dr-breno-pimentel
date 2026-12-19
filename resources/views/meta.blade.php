<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
@if($page==='home')
<link rel="preload" as="image" imagesrcset="/images/9364-480.webp 480w, /images/9364-880.webp 880w, /images/9364-1365.webp 1365w" imagesizes="(max-width: 700px) 100vw, 60vw" fetchpriority="high">
@endif
<title>{{ $title }} | {{ $clinic['name'] }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $index ? 'index,follow' : 'noindex,nofollow' }}">
<link rel="icon" href="/mark.svg">
<meta property="og:title" content="{{ $title }} | {{ $clinic['name'] }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
@if($canonical)
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $base }}/images/{{ $image }}-880.webp">
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) !!}</script>
@endif
@vite(['resources/css/app.css','resources/css/editorial.css','resources/js/app.js'])

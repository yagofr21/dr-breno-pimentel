<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>{{ $title }} | {{ $clinic['name'] }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $index ? 'index,follow' : 'noindex,nofollow' }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="icon" href="/mark.svg">
<meta property="og:title" content="{{ $title }} | {{ $clinic['name'] }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $base }}/images/{{ $image }}-880.webp">
@php
$graph=[
 ['@type'=>'Person','@id'=>$base.'/#breno','name'=>$clinic['name'],'identifier'=>$clinic['cro'],'jobTitle'=>'Cirurgião-dentista','sameAs'=>$clinic['instagram'],'worksFor'=>['@id'=>$base.'/#value']],
 ['@type'=>'Dentist','@id'=>$base.'/#value','name'=>$clinic['office'],'address'=>$clinic['address'],'sameAs'=>$clinic['office_social']]
];
@endphp
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_HEX_TAG|JSON_UNESCAPED_UNICODE) !!}</script>
@vite(['resources/css/app.css','resources/css/editorial.css','resources/js/app.js'])

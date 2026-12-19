<!doctype html>
<html lang="pt-BR">
<head>@include('meta')</head>
<body>
<a href="#main" class="skip">Ir para o conteúdo</a>
@include('navigation')
<main id="main">
@if($page==='home')
@include('cover')
@include('optics')
@include('profile')
@include('faq')
@elseif($page!=='contact')
<section class="wrap split space article">
<div>
@include('breadcrumb')
@include($page==='canal'?'consultation':'microscopy')
</div>
<div class="plate">
<img src="/media/breno-v2/{{ $page==='canal'?'molar':'prisma' }}.webp" width="{{ $page==='canal'?1600:1536 }}" height="{{ $page==='canal'?900:1024 }}" alt="{{ $page==='canal'?'Escultura de porcelana inspirada em um molar':'Luz atravessando um prisma de vidro' }}">
<a href="/#tratamento">O que a lente revela ↗</a>
</div>
</section>
@endif
<section class="contact split">
<div><p class="kicker">Teófilo Otoni · MG</p>
@if($page==='contact')
@include('breadcrumb')
<h1>Como <em>chegar</em></h1>
<p>O Dr. Breno Pimentel atende na Clínica Value, no Centro de Teófilo Otoni. Aguarde a confirmação da equipe antes de se deslocar.</p>
@else
<h2>Vamos <em>conversar?</em></h2>
@endif
<address><strong>{{ $clinic['office'] }}</strong><br><span id="address">{{ $address }}</span></address>
<div class="actions"><a class="more" href="{{ $directions }}">Abrir rota no Maps ↗</a><button id="copy" hidden aria-live="polite">Copiar endereço</button></div>
<div class="actions"><x-cta :demo="$demo"/>@if($booking)<a class="more" href="{{ $booking }}">Abrir agenda ↗</a>@endif</div>
@if($page==='contact')<div class="actions"><x-cta :demo="$demo" label="Consultar disponibilidade hoje" today/></div>@endif
</div>
<div class="portrait"><x-photo id="9540" :first="$page==='contact'"/></div>
</section>
</main>
<footer><div class="wrap flex flex-wrap justify-between gap-5">{{ $clinic['name'] }} · Cirurgião-dentista · {{ $clinic['cro'] }} <a href="{{ $clinic['office_social'] }}">@clinicavalue ↗</a></div></footer>
<x-cta :demo="$demo" class="fixed-contact" :aria-label="$demo ? 'Simular contato pelo WhatsApp' : 'Falar pelo WhatsApp'" />
@if($demo)
@include('demo')
@endif
</body>
</html>

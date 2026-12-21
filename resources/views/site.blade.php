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
@if($page==='canal')
<img src="/media/breno-v2/molar.webp" width="1600" height="900" alt="Escultura de porcelana inspirada em um molar">
@else
<img src="/media/breno-v2/prisma.webp"
     srcset="/media/breno-v2/prisma-480.webp 480w, /media/breno-v2/prisma-880.webp 880w, /media/breno-v2/prisma.webp 1536w"
     sizes="(max-width: 700px) 88vw, (max-width: 920px) 43vw, 40vw"
     width="1536" height="1024" fetchpriority="high" alt="Luz atravessando um prisma de vidro">
@endif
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
@if($channels->whatsapp || $channels->booking || $channels->demo)
<div class="actions"><x-cta :channels="$channels"/>@if($channels->whatsapp && $channels->booking)<a class="more" data-contact="booking" href="{{ $channels->booking }}">Abrir agenda ↗</a>@endif</div>
@if($page==='contact' && ($channels->whatsapp || $channels->demo))<div class="actions"><x-cta :channels="$channels" label="Consultar disponibilidade hoje" today/></div>@endif
@else
<p>Agendamento online indisponível no momento.</p>
@endif
</div>
<div class="portrait"><x-photo id="9540" :first="$page==='contact'"/></div>
</section>
</main>
<footer><div class="wrap flex flex-wrap justify-between gap-5">{{ $clinic['name'] }} · Cirurgião-dentista · {{ $clinic['cro'] }} <a href="{{ $clinic['office_social'] }}">@clinicavalue ↗</a></div></footer>
<x-cta :channels="$channels" class="fixed-contact" />
@if($channels->demo)
@include('demo')
@endif
</body>
</html>

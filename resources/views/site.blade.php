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
<div><p class="kicker">Dr. Breno Pimentel</p>
@if($page==='canal')
<h1>Tratamento <em>de canal</em></h1>
<p>O tratamento pode ser indicado quando a polpa, o tecido no interior do dente, está inflamada ou infectada.</p>
<h2>A primeira avaliação</h2>
<p>O Dr. Breno conversa com você, examina o dente e avalia se precisa de outros exames. Se tiver radiografias ou encaminhamento, leve à consulta.</p>
<h2>Como é feito?</h2>
<p>Após a anestesia e o isolamento do dente, o dentista remove a polpa comprometida, limpa e preenche os canais. Depois, orienta você sobre a restauração do dente.</p>
<a class="more" href="/endodontia-microscopica">O papel da microscopia ↗</a>
@else
<h1>Endodontia <em>microscópica</em></h1>
<p>O microscópio fica acima do dente. Pelas lentes, o dentista vê uma imagem ampliada da área em que está trabalhando.</p>
<h2>Luz e ampliação</h2>
<p>A luz acompanha o campo de visão. Isso ajuda a observar a entrada dos canais e a procurar ramificações que podem ser difíceis de ver a olho nu.</p>
<h2>Na sua consulta</h2>
<p>O Dr. Breno avalia o dente e explica em quais etapas do seu tratamento a ampliação pode ajudar.</p>
<a class="more" href="/tratamento-de-canal">Entenda o tratamento de canal ↗</a>
@endif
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
<h1>Como <em>chegar</em></h1>
<p>Solicite um horário com o Dr. Breno e aguarde a confirmação da equipe antes de ir à clínica.</p>
@else
<h2>Vamos <em>conversar?</em></h2>
@endif
<address><strong>{{ $clinic['office'] }}</strong><br><span id="address">{{ $clinic['address'] }}</span></address>
<div class="actions"><a class="more" href="{{ $directions }}">Abrir rota no Maps ↗</a><button id="copy" hidden aria-live="polite">Copiar endereço</button></div>
<div class="actions"><x-cta/>@if($booking)<a class="more" href="{{ $booking }}">Abrir agenda ↗</a>@endif</div>
@if($page==='contact')<div class="actions"><x-cta label="Consultar disponibilidade hoje" today/></div>@endif
</div>
<div class="portrait"><x-photo id="9540" :first="$page==='contact'"/></div>
</section>
</main>
<footer><div class="wrap flex flex-wrap justify-between gap-5">{{ $clinic['name'] }} · Cirurgião-dentista · {{ $clinic['cro'] }} <a href="{{ $clinic['office_social'] }}">@clinicavalue ↗</a></div></footer>
<x-cta class="fixed-contact" aria-label="Falar pelo WhatsApp"/>
@if(!config('clinic.valid'))
@include('demo')
@endif
</body>
</html>

<!doctype html>
<html lang="pt-BR">
<head>@include('meta')</head>
<body>
<a href="#main" class="skip">Ir para o conteúdo</a>
@include('navigation')
<main id="main">
@if($page==='home')
<section class="hero">
 <div class="copy">
  <p class="kicker">Endodontia microscópica</p>
  <h1>Tratamento <br>de canal em <br><em>Teófilo Otoni</em></h1>
  <p>Está com dor de dente ou recebeu indicação de canal? Solicite uma avaliação com o Dr. Breno Pimentel na Clínica Value, no Centro.</p>
  <div class="actions"><x-cta/><a class="pin" href="/contato"><svg width="20" height="21" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.6" aria-hidden="true"><path d="M20 10q0 5-8 12Q4 15 4 10a8 8 0 1 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>Como chegar</a></div>
  <a class="scroll" href="#tratamento"><span>↓</span>Conheça o tratamento</a>
 </div>
 <figure><x-photo id="9364" first/></figure>
</section>
<section id="tratamento" class="dark">
 <div class="wrap split">
 <div class="technical">
 <p class="kicker">Microscopia</p>
 <h2>Um olhar <em>de perto</em></h2>
 <p>Dentro do dente, há canais muito finos. A luz e a ampliação do microscópio ajudam o Dr. Breno a enxergar detalhes durante a limpeza desses canais.</p>
 <a class="more" href="/endodontia-microscopica">Conheça a microscopia ↗</a>
 </div>
 <div class="scope"><x-photo id="9355"/>@include('lens')</div>
 </div>
</section>
<section id="breno" class="wrap split space">
 <div class="portrait"><x-photo id="9373"/></div>
 <div><p class="kicker">Seu dentista</p><h2>Dr. Breno <em>Pimentel</em></h2>
 <p>Cirurgião-dentista · {{ $clinic['cro'] }}</p>
 <p>Atendo na Clínica Value, em Teófilo Otoni, com foco em Endodontia. Na primeira consulta, quero ouvir o que trouxe você até aqui, examinar o dente e explicar as opções de tratamento.</p>
 <a class="more" href="{{ $clinic['instagram'] }}">@drbrenopimentel ↗</a></div>
</section>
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
<div class="portrait"><x-photo :id="$image" first/></div>
</section>
@endif
<section class="wrap split space contact">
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
<x-cta class="fixed-contact"/>
@if(!config('clinic.valid'))
@include('demo')
@endif
</body>
</html>

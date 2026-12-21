<header class="wrap flex items-center justify-between">
<a class="brand flex items-center" href="/"><img src="/mark.svg" width="48" height="50" alt=""><span>{{ $clinic['name'] }}<small>Endodontia microscópica</small></span></a>
<button id="toggle" aria-expanded="false" aria-controls="links" hidden>Menu <span></span></button>
<nav id="links" aria-label="Principal" class="flex items-center">
<a href="/tratamento-de-canal">Tratamento</a><a href="/#breno">Dr. Breno</a><a href="/#duvidas">Dúvidas</a><a href="/contato">Como chegar</a>
<x-cta :channels="$channels" label="Solicitar avaliação" />
</nav></header>

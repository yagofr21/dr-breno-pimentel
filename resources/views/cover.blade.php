<section class="hero">
 <figure>
  <x-photo id="9364" first/>
  <figcaption><span>{{ $clinic['name'] }}</span>Cirurgião-dentista &nbsp; · &nbsp; {{ $clinic['cro'] }}</figcaption>
 </figure>
 <div class="copy">
  <h1>Tratamento <br>de canal <span>em <em>Teófilo Otoni</em></span></h1>
  <p>Está com dor de dente ou recebeu indicação de canal? Solicite uma avaliação com o Dr. Breno Pimentel na Clínica Value, no Centro.</p>
  <div class="actions">
   <x-cta :channels="$channels"/>
   <a class="pin" href="/contato"><svg width="20" height="21" viewBox="0 0 24 24" stroke="currentColor" fill="none" stroke-width="1.6" aria-hidden="true"><path d="M20 10q0 5-8 12Q4 15 4 10a8 8 0 1 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>Como chegar</a>
  </div>
 </div>
 <a class="scroll" href="#tratamento"><span>↓</span>Conheça o tratamento</a>
</section>

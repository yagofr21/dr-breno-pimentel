<section id="demo" aria-labelledby="demoTitle">
<button class="close" aria-label="Fechar" hidden>×</button>
<h2 id="demoTitle">Simulação de contato</h2>
<p>Nenhuma mensagem foi enviada e nenhum horário foi reservado.</p>
@foreach($clinic['messages'] as $choice=>$message)
<details name="choice" @if($loop->first) open @endif><summary>{{ $choice }}</summary><p>{{ $message }}</p></details>
@endforeach
</section>

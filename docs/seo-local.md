# SEO local · Dr. Breno Pimentel

**Primeira decisão** — confirmar o domínio HTTPS definitivo e o canal profissional antes de habilitar a indexação. O [diagnóstico por URL](seo-diagnostico.md) registra os seis GETs públicos e as versões locais antes e depois. O ambiente público de 19/12/2026 respondeu com dois bloqueios simultâneos, meta robots e X-Robots-Tag. Mesmo que a página mude, o cabeçalho pode continuar impedindo a indexação. O Google explica como [noindex funciona no HTML e no HTTP](https://developers.google.com/search/docs/crawling-indexing/block-indexing?hl=pt-br).

## Comparação

| Verificação | Antes | Depois local |
|---|---|---|
| HTTP e HTML sem JS | Quatro páginas 200 com um H1 | Preservados, com trilha visível nas três internas |
| Indexação | Prévia bloqueada, sitemap com quatro URLs anunciado | Prévia bloqueada, sitemap sem URLs e sem anúncio. Quatro URLs apenas na origem aprovada |
| Origem | APP_URL capturada no registro das rotas | Resolvida a cada requisição, sem usar o Host para construir destinos |
| Cabeçalhos | X-Robots-Tag noindex, nofollow nas seis URLs públicas, ausente localmente | Ausente na simulação interna. A resposta pública precisa ser conferida após publicação autorizada |
| Estrutura | Person e Dentist, endereço textual | Entidades distintas ligadas por worksFor, PostalAddress, WebSite, WebPage e BreadcrumbList nas internas |
| Site e contato | A simulação ficava clara após o clique | Ação identificada antes do clique, inclusive no botão flutuante |
| Conteúdo | Poucos detalhes sobre consulta e retornos | Perguntas de encaminhamento e duração, foto legendada da microscopia, perfil e links contextuais |
| Testes Laravel | 5 testes e 82 verificações | 12 testes e 256 verificações |

A origem técnica observada coincide com canonical e og:url públicos. Isso não confirma o domínio comercial. O código anterior não enviava o cabeçalho observado. A origem dele pode ser uma camada de hospedagem, proxy ou outra regra da versão em execução. Não se deduziu o valor das variáveis remotas. Não havia robots.txt ou sitemap.xml estático em public/, workflow de deploy versionado ou analytics aprovado identificado. O .htaccess já trata barras finais no Apache. Em outros servidores a aplicação também normaliza as rotas aprovadas.

A amostra de concorrentes fornecida motivou a identificação do profissional e endereço, a explicação da consulta e o acesso direto ao mapa. Não foram importadas alegações de terceiros. A home responde à busca local de tratamento de canal. A interna de canal explica a decisão e a preparação da primeira consulta. A de microscopia explica o equipamento. O perfil em /#breno identifica o profissional e /contato orienta a chegada. O fragmento do perfil não é uma URL adicional no sitemap.

## Repetir os testes

Na raiz Laravel, com dependências instaladas e build atualizado

```bash
npm run build
php artisan test
php artisan seo:audit
php artisan seo:audit --expect-indexable
```

O comando executa GETs internos pelo kernel apenas para os quatro caminhos conhecidos, robots.txt e sitemap.xml. Não segue destinos externos, não dispara mensagens e não lê o Search Console. Ele testa status, bloqueios, idioma, títulos, H1, descrições, canonical, Open Graph, JSON-LD, mídia, navegação entre páginas e fragmentos, anúncios do sitemap e URLs no XML. O resultado é 0 com política coerente, 1 em erro. Uma prévia íntegra passa no modo normal e falha de propósito no modo estrito. A aprovação do endereço é uma decisão humana. O código valida formato e consistência, sem verificar propriedade de domínio ou titularidade de contatos.

O teste isolado usou caminhos temporários APP_ROUTES_CACHE e APP_CONFIG_CACHE. O cache de rotas foi gerado em ambiente local. Depois foram usados config:cache e seo:audit --expect-indexable em produção simulada, com origem HTTPS fictícia e número de teste. A saída foi 0. Após reconstruir somente o cache de configuração com SITE_INDEXABLE=false, a saída normal foi 0 e a estrita foi 1. Os testes de regressão também injetam cabeçalho noindex, canonical divergente, grafo inválido, âncora ausente e sitemap incorreto.

Em outro terminal, com a aplicação em http://127.0.0.1:8000 e o modo de demonstração ativo, use o Chromium do Playwright. Se necessário, defina CHROME_PATH conforme o [guia visual](direcao-v2.md).

```bash
export CAPTURE_DIR=docs/capturas/seo
node tests/browser.mjs
node tests/story.mjs
node tests/audit.mjs
```

Foram testados 390×844, 768×1024, 1440×900 e 1920×1080. Capturas locais em docs/capturas/seo, incluindo os estados da cena em depois/. Verificações de navegação, teclado, modal, menu, links, ausência de transbordamento e erros, modo estático sem JS, movimento reduzido, economia de dados, pausa, salto e abertura direta de #tratamento e #microscopia. Sem envio de mensagens. Chromium emulado não cobre navegador móvel físico ou leitor de tela.

### Lighthouse móvel da home

Três processos novos de Chromium 156 por versão, Lighthouse 13.9.1, mesmo servidor local, build Vite e perfil móvel padrão. Valores por execução e mediana. O retrato 9364 foi o LCP em todas. O preload usa os mesmos candidatos responsivos do elemento. Os pôsteres passam a carregar junto de cada clipe quando necessário. Os arquivos originais de imagem e vídeo foram preservados.

| Indicador | Antes, três execuções | Mediana antes | Versão final, três execuções | Mediana final |
|---|---|---:|---|---:|
| LCP em ms | 2103,65 / 2177,25 / 2026,84 | 2103,65 | 2101,32 / 1803,77 / 2101,24 | 2101,24 |
| CLS | 0,00420 / 0,00420 / 0,00451 | 0,00420 | 0,00364 / 0,00391 / 0,00364 | 0,00364 |
| TBT em ms | 128,5 / 2 / 40 | 40 | 70 / 50 / 0 | 50 |
| Bytes transferidos | 687915 / 687915 / 445150 | 687915 | 506829 / 264064 / 506829 | 506829 |

A transferência mediana inicial caiu 26,3%. O LCP ficou praticamente estável e o TBT mediano aumentou 10 ms com dispersão grande. Notas medianas antes e depois de 99 em desempenho, 100 em acessibilidade, 100 em boas práticas e 69 em SEO na prévia protegida. O teste de indexabilidade falhou como esperado. Uma rodada intermediária anterior ao último ajuste móvel teve TBT de 46 ms e 506699 bytes. Use a tabela final para comparação. Resultados locais não medem INP de campo, conversão, posição ou presença real no índice.

## Validações pendentes do responsável

- Confirmar cadastro e grafia do nome, CRO-MG 70047, formação e registro da especialidade. Até lá, manter “cirurgião-dentista” e foco em Endodontia. Avaliar a busca “endodontista em Teófilo Otoni” sem atribuir título não comprovado.
- Confirmar com a Clínica Value a grafia “Av. Dr. Luís Boali Pôrto Salman, 730, Centro, Teófilo Otoni, MG” e o ponto de chegada no Maps. Corrigir em config/clinic.php, que alimenta endereço, rota e PostalAddress. Não acrescentar CEP, sala ou horários por inferência.
- Conferir telefone profissional, titularidade dos dois perfis, autorização das fotos e link oficial da agenda. Confirmar se a equipe aceita solicitações sem encaminhamento, como recebe exames, como confirma horários e retornos. Revisar o texto em primeira pessoa com o Dr. Breno.
- **Rascunho de pauta clínica fora das páginas** — quando é preciso complementar os exames? Como o profissional decide usar o microscópio em cada etapa? Que situações levam a dividir o procedimento em mais consultas? Manter respostas clínicas novas fora da publicação até o dentista aprová-las. Não atribuir revisão, autoria, duração garantida ou resultado sem confirmação.

## 1. Laravel Cloud

1. Confirmar a origem oficial com HTTPS e certificado válidos. Verificar a configuração que emite X-Robots-Tag no host técnico e na origem escolhida. Se o provedor proteger o endereço temporário, manter a proteção e conferir o domínio próprio. Não tentar anular um noindex enviando um segundo cabeçalho index.
2. Manter SITE_INDEXABLE=false nas prévias e até a aprovação. No ambiente final, configurar APP_ENV=production, APP_DEBUG=false e APP_URL com a origem HTTPS exata, sem caminho, parâmetros, fragmento, credenciais, IP, localhost ou porta extra. A barra final simples é aceita. Validar WHATSAPP_NUMBER profissional internacional ou CLINICORP_BOOKING_URL oficial HTTPS conforme [integrações](integracoes.md). Não colocar o telefone pessoal na organização. Testar o destino sem enviar mensagens.
3. Somente após aprovação e contato funcional, definir SITE_INDEXABLE=true. A combinação da flag com APP_URL declara a origem aprovada. Hosts desconhecidos ficam em noindex e não anunciam sitemap. SITE_REDIRECT_HOSTS é opcional e recebe apenas hosts antigos controlados, separados por vírgulas e sem protocolo. Deixar vazio até confirmar cada alias. Redirecionamentos 301 mantêm caminho e parâmetros. Canonical e sitemap ignoram parâmetros. Conferir se o proxy confiável informa corretamente HTTPS e host. Não confiar em cabeçalhos enviados por clientes arbitrários.
4. Conferir o fluxo de build e deploy existente no painel. Quando houver autorização para publicar, usar os comandos abaixo nas respectivas fases. Não duplicar cache se o fluxo já executa optimize. Rodar a auditoria em ambiente com as variáveis finais disponíveis e assets compilados. O projeto exige PHP com DOM, SimpleXML e libxml.

```bash
# Build de frontend
npm ci
npm run build
# Ambiente final, após disponibilizar a configuração
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan seo:audit
php artisan seo:audit --expect-indexable
```

5. Conferir com GET externo após a publicação. No WSL, informe a origem HTTPS aprovada sem barra final. Não colar segredos. O filtro mostra apenas os cabeçalhos de diagnóstico e os metadados de interesse.

```bash
read -r -p 'Origem HTTPS aprovada sem barra final: ' ORIGEM
for rota in / /tratamento-de-canal /endodontia-microscopica /contato /robots.txt /sitemap.xml; do
  printf '\n%s\n' "$rota"
  curl --proto '=https' -fsSL --max-redirs 4 -D - "$ORIGEM$rota" -w '\nDestino %{url_effective} HTTP %{response_code}\n' |
    grep -Ei '^(HTTP/|location:|x-robots-tag:|Destino |User-agent:|Allow:|Disallow:|Sitemap:)|<(title|h1|urlset|loc)|name="(robots|googlebot|description)"|rel="canonical"|property="og:url"'
done
```

Esperar 200 direto em cada URL oficial, canonical e og:url próprios, HTML sem bloqueio, nenhuma diretiva HTTP impeditiva e sitemap com quatro endereços HTTPS. Verificar CSS, JS, imagens e vídeos acessíveis. O robots deve permitir a leitura. Corrigir respostas diferentes do Laravel na camada que as introduziu. Uma publicação bem-sucedida não comprova indexação.

**Reversão** — se precisar suspender indexação, voltar SITE_INDEXABLE=false, reconstruir caches e conferir a ausência de loc e do anúncio no robots. Manter o acesso do robô à diretiva noindex. Se houver defeito de aplicação, reverter o artefato pelo processo autorizado, conferir configuração e repetir os GETs. Em migração, associar cada uma das quatro URLs antigas à mesma rota nova, testar 301 único, evitar cadeias e preservar domínio e certificado antigos durante a transição.

## 2. Google Search Console

- Verificar propriedade da origem final e, em migração, da antiga também. Inspecionar as quatro URLs individualmente, fazer teste ao vivo, verificar acesso, resposta, HTML processado, canônica declarada e selecionada pelo Google.
- Enviar somente o sitemap oficial após a confirmação dos quatro loc publicáveis. Solicitar indexação das páginas aprovadas e acompanhar exclusões e redirecionamentos. Conferir os dados estruturados pelo [teste de resultados avançados](https://search.google.com/test/rich-results) e pelo [validador Schema.org](https://validator.schema.org/). Não presumir destaque para FAQ ou outra marcação.
- Seguir a documentação de [empresa local](https://developers.google.com/search/docs/appearance/structured-data/local-business?hl=pt-br) e [conteúdo útil](https://developers.google.com/search/docs/fundamentals/creating-helpful-content?hl=pt-br). Usar dados reais e visíveis.

## 3. Perfil da Empresa no Google e Maps

- Confirmar propriedade, acesso e elegibilidade do perfil individual do profissional, distinguindo-o da clínica conforme as [diretrizes do Google](https://support.google.com/business/answer/3038177?hl=pt-BR). Evitar duplicatas, palavras-chave extras no nome e endereço residencial.
- Comparar nome, endereço e telefone nas fontes confirmadas. Corrigir o erro na origem adequada antes de replicar. Validar horários, telefone, categoria permitida, destino da rota e fotos reais. Verificar homônimos antes de alterar qualquer diretório.
- Vincular a página oficial com a marcação fixa `/?utm_source=google&utm_medium=organic&utm_campaign=perfil_breno`. Não incluir dados do paciente. Solicitar à Clínica Value um link editorial genuíno para o perfil /#breno. Não comprar links ou avaliações. Consultar a [orientação sobre resultados locais](https://support.google.com/business/answer/7091?hl=pt-BR).

## Plano de mensuração

Nenhum rastreador foi ativado. Distinguir dados por fonte e usar totais agregados. Se houver aprovação futura, separar clique real para wa.me, abertura do mapa e abertura da agenda. Nunca registrar simulação como contato. Não enviar identificadores, sintomas, URL completa ou texto da mensagem. Um clique não confirma um agendamento.

| Período | Conferência |
|---|---|
| Base antes da publicação | Guardar janela comparável por URL e dispositivo, consultas de marca e genéricas, impressões, cliques, CTR, posição média, páginas indexadas, rotas e contatos do perfil e agendamentos confirmados em agregado. Registrar ausências como indisponíveis. |
| 7 dias | Verificar sitemap, status das URLs, canônicas escolhidas, falhas e bloqueios. Separar orgânico do site, Maps e contatos. |
| 28 dias | Comparar períodos equivalentes. Segmentar “Dr. Breno Pimentel”, canal na cidade, endodontia microscópica e buscas por endodontista. Separar celular e computador. |
| 90 dias | Revisar tendências e agendamentos agregados. Se a home e a página de consulta alternarem para a mesma intenção, revisar conteúdo e links internos antes de mudar URLs. Acompanhar métricas de campo quando houver amostra. |

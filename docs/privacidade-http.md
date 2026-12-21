# Privacidade HTTP das páginas públicas

Inventário de 21/12/2026. A prévia rodou em localhost com build do Vite. A hospedagem consultada foi [a origem temporária do Laravel Cloud](https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/). Cada GET abriu um contexto limpo de Chromium, sem clicar nos links. A contagem inclui cookies observados após o carregamento dos recursos da página. Foram omitidos os valores e os nomes dinâmicos.

| Rota | Cookies locais antes | Cookies na hospedagem consultada | Origens de rede por visita | Cabeçalhos previstos antes, local e hospedagem |
|---|---:|---:|---|---|
| / | 2 | 4 | Própria | Ambos ausentes |
| /tratamento-de-canal | 2 | 4 | Própria | Ambos ausentes |
| /endodontia-microscopica | 2 | 4 | Própria | Ambos ausentes |
| /contato | 2 | 4 | Própria | Ambos ausentes |
| /robots.txt | 2 | 3 | Própria | Ambos ausentes |
| /sitemap.xml | 2 | 3 | Própria | Ambos ausentes |

As seis respostas retornaram 200 e incluíram Content-Type e Cache-Control. O Laravel Cloud também enviou X-Robots-Tag. X-Content-Type-Options e Referrer-Policy estavam ausentes. Os cookies comuns eram XSRF-TOKEN e dr-breno-pimentel-session. A origem e a necessidade dos cookies adicionais da hospedagem devem ser confirmadas após a implantação. Eles não estão na lista de cookies permitidos para leitura pública.

## Resultado local após a mudança

As seis rotas responderam com zero cookies, apenas a própria origem, `X-Content-Type-Options: nosniff` e `Referrer-Policy: no-referrer`. A política evita enviar a URL de origem ao seguir links externos. A aplicação define os dois cabeçalhos em PublicPageHeaders. Verificar que o provedor não duplica nem substitui essas regras.

A lista de cookies permitidos nessas páginas é vazia. Os links de WhatsApp, Maps, Instagram e agenda são destinos externos acionados pelo visitante. As páginas não usam sessão ou formulários de escrita. As exclusões em routes/web.php valem individualmente para os GET e HEAD listados. Operações de escrita devem usar o grupo web normal. O teste PublicHttpTest verifica a presença dos middlewares e a rejeição de um POST sem token em uma rota temporária.

## Reproduzir e atualizar

Usar o build do Vite, sem servidor de desenvolvimento de assets ou cache de configuração desatualizado. Em um terminal, executar na pasta site

```bash
npm run build
BOOST_BROWSER_LOGS_WATCHER=false php artisan serve --host=127.0.0.1 --port=8000
```

Em outro terminal com Chromium do Playwright instalado, executar

```bash
php artisan test --filter=PublicHttpTest
node tests/privacy.mjs
```

O teste usa um contexto limpo por rota e interrompe requisições externas. Nas páginas HTML, injeta uma CSP somente em modo de relatório no navegador e intercepta os avisos sem guardar o conteúdo. A política candidata permite recursos da própria origem e vídeos blob. Verifica também fontes, JSON-LD, link do Maps e decodificação dos dois vídeos. Com o coletor local do Boost ativo, a verificação detectou script-src-elem pelo script de diagnóstico embutido. Com o coletor desativado só para o teste, não houve violações. A aplicação não entrega CSP obrigatória nem coleta relatórios.

Após implantação autorizada, repetir com `SITE_BASE=https://dr-breno-pimentel-production-8vxgfb.laravel.cloud node tests/privacy.mjs` ou com a origem definitiva aprovada. As medições públicas acima são anteriores à mudança. Confirmar novamente os cabeçalhos e investigar qualquer cookie residual no provedor. Ao mudar integrações, links, scripts ou mídia, repetir o inventário por rota, registrar finalidade e origem de novos recursos e revisar a lista permitida antes da liberação. Não registrar valores de cookies, mensagens, URLs com parâmetros nem conteúdo dos relatórios.

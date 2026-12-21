# Auditoria do site do Dr. Breno Pimentel

21 de dezembro de 2026 · ambiente local WSL · Laravel 13 · OpenSpec 2.4.1

## Decisão recomendada

Manter a prévia protegida. Resolver primeiro os avisos de desenvolvimento e preparar os canais reais antes de liberar a indexação. Corrigir a navegação por teclado antes de investir em novas otimizações visuais. As prioridades consideram exposição, impacto na jornada de contato e confiança na evidência. P1 indica ação imediata ou pré-requisito de lançamento, P2 indica correção ou verificação antes da entrega e P3 indica prevenção de regressões.

| Ordem | Proposta | Critério de conclusão |
|---|---|---|
| 1 · P1 | [Dependências de desenvolvimento](../openspec/changes/archive/2026-12-21-p1-revisar-dependencias/proposal.md) | Eliminar avisos da cadeia afetada e validar a CLI. |
| 2 · P1 | [Contato e publicação](../openspec/changes/archive/2026-12-21-p1-preparar-publicacao/proposal.md) | Oferecer canal confirmado e passar na auditoria estrita em ambiente apto. |
| 3 · P2 | [Foco após pular animação](../openspec/changes/archive/2026-12-21-p2-corrigir-foco-microscopia/proposal.md) | Chegar ao link de microscopia com um Tab após o salto. |
| 4 · P2 | [Cookies e proteção HTTP](../openspec/changes/archive/2026-12-21-p2-revisar-privacidade-http/proposal.md) | Justificar cookies e validar cabeçalhos na origem pública. |
| 5 · P3 | [Verificação automatizada](../openspec/changes/archive/2026-12-21-p3-automatizar-regressoes/proposal.md) | Repetir as verificações nas quatro rotas sem colisão de portas e relatórios. |

## Evidências e limites

### 1. Dependências

`npm audit` classificou três pacotes como altos na mesma cadeia de desenvolvimento, `@fission-ai/openspec@2.4.1 → skills@1.9.1 → tar@7.5.24`. A contagem inclui dependentes e não representa três falhas independentes no site. Ver [aviso do GitHub sobre tar](https://github.com/advisories/GHSA-mhqm-9wj8-w7r4). A sugestão automática de trocar o OpenSpec por 2.0.0 exige avaliação de compatibilidade. Nenhuma atualização foi aplicada. `npm audit --omit=dev` e `composer audit --locked` não apresentaram avisos conhecidos na consulta. Essas verificações não comprovam ausência de vulnerabilidades.

### 2. Publicação, SEO e contato

`php artisan seo:audit` passou. As quatro páginas retornaram 200 com canonical próprio e noindex,nofollow. Links internos, JSON-LD, robots e sitemap estão coerentes com a prévia. `php artisan seo:audit --expect-indexable` falhou como esperado em localhost, com indexação bloqueada e sem contato direto. Não habilitar o domínio local para eliminar esse aviso.

Em app/Http/Controllers/SiteController.php a simulação depende apenas do telefone. Em resources/views/site.blade.php a agenda é um link adicional. Em app/Console/Commands/SeoAudit.php a auditoria aceita a presença do texto “Abrir agenda ↗” mesmo com simulação. A combinação de agenda válida e telefone ausente pode destacar simulações em produção. Evidência por leitura e teste SeoTest, sem contato com serviços externos. Centralizar a decisão reduz a dependência entre auditoria e redação dos botões.

Antes da publicação, confirmar domínio, titularidade dos canais, endereço, textos e imagens com o responsável. Conferir redirects, cache, canonical, sitemap e cabeçalhos na origem externa conforme docs/seo-local.md. Nenhuma ativação foi feita.

### 3. Acessibilidade e responsividade

No Chromium a 320 × 640, abrir a home, ativar Conheça o tratamento, focar #jump, pressionar Enter e depois Tab. O foco chega a #microscopia e em seguida ao link “primeira avaliação”. O link “Como funciona a microscopia” fica antes do marcador em resources/views/optics.blade.php. A especificação vigente aponta o salto para #tratamento, que é a entrada. A proposta corrige o contrato e cobre a sequência por teclado. tests/story.mjs já verifica visibilidade após o salto.

As quatro páginas não apresentaram excesso de largura a 320 px. tests/browser.mjs percorreu 390, 768, 1440 e 1920 px, incluindo menu, diálogo, ausência de JS, economia de dados e redução de movimento nos casos previstos. tests/story.mjs exercitou vídeos, pausa, salto e âncoras nas quatro larguras. A pontuação automática não substitui testes manuais com tecnologias assistivas.

### 4. Privacidade e resposta HTTP

Na visita local às quatro páginas, o Chromium registrou apenas requisições para a origem local antes de interações externas. Na home foram observados cookies de sessão e XSRF. A resposta local não incluiu CSP, Referrer-Policy ou X-Content-Type-Options. A hospedagem pode acrescentá-los. Trata-se de revisão preventiva. Não há evidência nesta coleta que justifique introduzir um banner de consentimento. A análise não é parecer jurídico nem verificação do ambiente público.

### 5. Desempenho, arquitetura e testes

Renderização Blade no servidor, mapa de rotas em SiteSeo e JS progressivo. O escopo de quatro páginas favorece ajustes pontuais. Os vídeos somam cerca de 2,5 MiB em disco e usam carregamento sob demanda em resources/js/optics.js. O tamanho em disco não equivale ao tráfego inicial.

| Evidência local | Resultado |
|---|---|
| php artisan test | 12 testes, 256 asserções |
| npm run build | Passou |
| Lighthouse móvel da home, uma execução | Desempenho 100, acessibilidade 100, boas práticas 100, SEO 69 |
| Métricas da home | LCP 1,9 s, CLS 0,019, TBT 30 ms |
| Pontos indicados pelo Lighthouse | Indexação da prévia, cache, bloqueio de renderização e cache de navegação |

A execução usou porta local 18467 e saídas temporárias, adaptando os caminhos dos scripts em memória. Para repetir com os padrões, usar a prévia de demonstração na porta 8000 e executar `node tests/browser.mjs`, `node tests/story.mjs` e `node tests/audit.mjs` após o build. Não há fluxo de CI identificado no repositório. A pontuação SEO reflete a proteção da prévia. Não há medições de campo de INP, dados do Search Console, testes em dispositivos físicos ou validação de conversão real. Nenhum ganho percentual pode ser estimado com esses dados.

## Acompanhamento

Na pasta site, usar `npx openspec list` para o andamento e `npx openspec validate --all --strict` para verificar os documentos. As cinco mudanças contêm proposta, desenho, critérios e tarefas. Em 2026-12-21, as 19 tarefas foram concluídas, as especificações foram sincronizadas e as cinco propostas foram arquivadas. Os achados acima registram a situação anterior às mudanças. Para reproduzir a verificação atual, execute `npm run verify` conforme o [README](../README.md).

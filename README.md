# Dr. Breno Pimentel

A versão visual atual está documentada em [O que a lente revela](docs/direcao-v2.md). Os vídeos prontos estão em public/media/breno-v2. O build do site usa npm ci e npm run build e dispensa FFmpeg e ffprobe.

Site local em Laravel 13, Blade, Tailwind 4 e Vite. As quatro páginas são renderizadas no servidor. Sessões e cache usam arquivos. Não há cadastro de pacientes.

## OpenSpec

Use Node 22.20.0 ou superior na série 22 e instale com `npm ci`. O override de `skills` para 1.12.1 fica restrito ao OpenSpec e resolve `tar` 8.1.12 pelo lockfile. Ao atualizar a CLI, reavalie o override em instalação limpa com `npm ls tar`, `npm audit`, `npm audit --omit=dev` e validação das mudanças.

Após `npm ci`, use `npx openspec list --specs` para consultar as capacidades em [openspec/specs](openspec/specs). Execute os comandos na pasta que contém o arquivo `artisan`.

No Codex, use `$openspec-propose` com a descrição da mudança em português. Revise a proposta em `openspec/changes/`, implemente com `$openspec-apply-change` e confira com `npx openspec validate --all --strict` e `php artisan test`. Para mudanças de interface, rode também `npm run build`. Conclua com `$openspec-archive-change`.

## Rodar no Ubuntu pelo WSL

Ambiente testado com PHP 8.5.4, Composer 2.9.5 e Node 22.23.4. Na instalação já preparada basta entrar na pasta e executar o último comando se o servidor estiver parado.

```bash
cd ~/projects/persoal/dr-breno/site
# Se o Node foi instalado pelo nvm
source ~/.nvm/nvm.sh && nvm use 22
composer install
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate
fi
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Abra [a página inicial](http://127.0.0.1:8000/). Rotas adicionais em /tratamento-de-canal, /endodontia-microscopica e /contato. Para desenvolver com atualização automática, execute npm run dev em outro terminal. Aponte a raiz HTTP somente para public/.

## Verificar regressões

No Ubuntu ou WSL, use as versões de PHP e Node indicadas acima, Git e Composer. Na primeira execução, instale as dependências e o Chromium do Playwright. Se o navegador já estiver disponível, é possível apontar `CHROME_PATH` para o executável e dispensar a instalação do Chromium.

```bash
composer install
npm ci
npx playwright install --with-deps chromium
```

Com o servidor de desenvolvimento do Vite parado, execute na raiz do site

```bash
npm run verify
```

O comando compila o site, roda o PHPUnit, valida o OpenSpec e executa a auditoria SEO de prévia. Depois abre um servidor PHP em porta local temporária, verifica o noindex e executa as suítes de navegação, apresentação, privacidade e Lighthouse. O ambiente do processo usa contatos simulados, chave efêmera e indexação desabilitada. O arquivo .env permanece intacto. Falhas de teste ou de coleta interrompem o processo com código diferente de zero e o servidor é encerrado. A auditoria de publicação fica separada.

A saída indica a pasta exclusiva em `storage/app/regressions/run-*`. Para escolher outra raiz, use `REPORT_DIR=/tmp/regressoes npm run verify`. As imagens ficam em `captures/`. Dentro de `lighthouse-*/`, cada rota tem três relatórios HTML e o arquivo `summary.json` reúne amostras, medianas, versão do navegador, revisão Git e condições de simulação. A revisão corresponde ao HEAD, que pode ter alterações locais ainda não commitadas.

LCP acima de 2.500 ms, CLS acima de 0,1, TBT acima de 200 ms ou acessibilidade abaixo de 1 geram alertas para revisão. Os escores no JSON vão de 0 a 1. A prévia deve impedir a indexação, o que reduz o escore SEO. São medições móveis de laboratório. Avalie INP e as demais métricas de campo separadamente com dados reais da origem publicada.

Para repetir uma suíte isolada, inicie uma prévia com o build pronto e sem cache de configuração desatualizado

```bash
BOOST_BROWSER_LOGS_WATCHER=false WHATSAPP_NUMBER=false CLINICORP_BOOKING_URL= SITE_INDEXABLE=false php artisan serve --host=127.0.0.1 --port=8000
```

Em outro terminal, selecione o script desejado. Os testes usam `SITE_BASE` para a origem, `CAPTURE_DIR` para imagens e `REPORT_DIR` para os relatórios Lighthouse.

```bash
export SITE_BASE=http://127.0.0.1:8000
node tests/browser.mjs
node tests/story.mjs
node tests/privacy.mjs
node tests/audit.mjs
```

O [fluxo de regressões](.github/workflows/regressoes.yml) executa o mesmo comando no GitHub Actions em pushes, pull requests e disparos manuais. As capturas e relatórios disponíveis ficam nos artefatos por 14 dias, inclusive em caso de falha. O fluxo não faz deploy.

## Privacidade HTTP

Consulte o [inventário e o teste de privacidade](docs/privacidade-http.md) para verificar cookies, cabeçalhos e origens de rede com Playwright.

## SEO local

Rode `php artisan seo:audit` para verificar a configuração atual. Na origem final aprovada, use também `php artisan seo:audit --expect-indexable`. O comando interno não vê os cabeçalhos adicionados pelo provedor. Siga o [diagnóstico e roteiro de SEO](docs/seo-local.md) para conferir a resposta pública e configurar Laravel Cloud, Search Console e Perfil da Empresa.

## Antes da publicação

- [ ] Pedir ao Dr. Breno a revisão dos textos, da apresentação em primeira pessoa e das fotos. Validar CRO-MG 70047, especialidade registrada e formação antes de acrescentar títulos. Referências de redação da AAE sobre [tratamento](https://www.aae.org/patients/root-canal-treatment/what-is-a-root-canal/root-canal-explained/) e [microscopia](https://www.aae.org/specialty/clinical-resources/microscopes-in-endodontics/).
- [ ] Confirmar grafia do endereço comercial e destino no Maps. Conferir nome, endereço e telefone em config/clinic.php, no site, nos perfis e nas fontes originais. Corrigir divergências na origem. Revisar o perfil individual existente no Google sem criar duplicatas.
- [ ] Validar o WhatsApp profissional e o link oficial da agenda conforme [integrações](docs/integracoes.md). Não trocar pelo telefone geral da clínica.
- [ ] Confirmar o domínio HTTPS e configurar APP_URL sem barra final. Conferir canonical, imagens Open Graph, JSON-LD, /robots.txt e /sitemap.xml. Usar APP_DEBUG=false em ambiente público.
- [ ] Somente após aprovação, definir APP_ENV=production e SITE_INDEXABLE=true e renovar o cache com php artisan config:cache. Prévia permanece com SITE_INDEXABLE=false. O robots permite a leitura do noindex. Restringir acesso a prévias privadas separadamente.
- [ ] Verificar propriedade no Search Console, enviar o sitemap, inspecionar as quatro URLs e acompanhar indexação e métricas de campo. Repetir a auditoria de SEO e testar com leitores de tela e dispositivos reais.

Consulte a [direção de arte inicial](docs/direcao-de-arte.md) para fontes, mídias e orçamento.

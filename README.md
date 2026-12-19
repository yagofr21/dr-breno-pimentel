# Dr. Breno Pimentel

A versão visual atual está documentada em [O que a lente revela](docs/direcao-v2.md). Os vídeos prontos estão em public/media/breno-v2. O build do site usa npm ci e npm run build e dispensa FFmpeg e ffprobe.

Site local em Laravel 13, Blade, Tailwind 4 e Vite. As quatro páginas são renderizadas no servidor. Sessões e cache usam arquivos. Não há cadastro de pacientes.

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

## Verificar

Em outro terminal, na mesma pasta e com build pronto, use os comandos abaixo com a configuração de demonstração. Se necessário, instale o Chromium com npx playwright install chromium ou exporte CHROME_PATH com o caminho absoluto de um Chromium local compatível.

```bash
php artisan test
node tests/browser.mjs
node tests/audit.mjs
```

Capturas em docs/capturas. Relatório em storage/app/lighthouse.html. Nesta máquina foi usado o Chromium 1248 do cache Playwright com CHROME_PATH=$HOME/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome. O script de auditoria usa o navegador do Playwright para evitar um erro do chrome-launcher ao identificar o WSL como Windows.

A execução local móvel da primeira versão da home mediu desempenho 99, acessibilidade 100, boas práticas 100 e SEO 69 com noindex ativo. LCP 2,0 s, CLS 0,006 e TBT 30 ms. Os dados são de laboratório. Em produção verificar no percentil 75 LCP até 2,5 s, CLS até 0,1 e INP até 200 ms. TBT não mede INP.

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

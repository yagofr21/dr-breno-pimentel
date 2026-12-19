# O que a lente revela

A [versão pública observada](https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/) repetia pares de texto e foto. No celular, a entrada para o tratamento desaparecia. A nova home abre com contato e retrato, dá a tela à porcelana e ao vidro e só então mostra o equipamento real. O nome do dentista ocupa a largura editorial do perfil. Contato e endereço fecham a leitura sobre verde profundo.

## Referências e decisões

- Na [demonstração de Enzo Barbatto](https://www.youtube.com/watch?v=3MS8rOG_PUg) observei a abertura e a travessia do produto entre planos. Aqui o ponto de transição é um reflexo que coincide com o eixo óptico. A câmera e a peça se movem em sentidos opostos para tornar a rotação legível.
- [Awwwards 3D](https://www.awwwards.com/websites/3d/) e [Godly](https://godly.website/) orientaram a escolha de um objeto isolado, luz lateral e variações grandes de escala. [Siteinspire Editorial](https://www.siteinspire.com/websites/category/editorial) e [Land-book](https://land-book.com/) serviram à pesquisa de ritmo e hierarquia. O acesso direto ao Land-book encontrou verificação de navegador, por isso a consulta ficou limitada aos resultados indexados.
- [Apple](https://www.apple.com/iphone/) e [Leica](https://leica-camera.com/en-US/photography/lenses/summilux) motivaram separar observação do produto e explicação técnica. A luz recorta o metal e muda de tamanho na aproximação. Não há controles de rolagem artificiais.
- [Harley Street Dental Studio](https://www.harleystreetdentalstudio.com/) e [RW Perio](https://rwperio.com/) serviram de referência para especialidade, profissional e caminho de contato. Usei a estrutura pública indexada, sem copiar conteúdo, tratamentos ou promessas.
- A skill local breno-visual orientou as cinco mídias, a lente em tela inteira, a fotografia real e os testes. O ImageGen produziu o prisma. Superpowers orientou testes de contrato antes da troca do HTML e verificação final. Conceito e composição manuais na ausência de site-concept e frontend-design. A CLI do Impeccable avaliou a home local.
- A experiência usa posição sticky, requestAnimationFrame e máscara circular CSS. Three.js e shaders são ferramentas de produção offline. O site entrega vídeo previamente renderizado e controlado pela rolagem. Não carrega Three.js, GSAP, GLB ou WebGL no dispositivo do paciente. Os MP4 pequenos são lidos como blobs por proximidade, pois o servidor local não respeitou Range. A primeira tela nunca inicia ambos. Redução de movimento, economia de dados sinalizada, poucos recursos ou erro de vídeo preservam a foto e o texto. Há pausa e salto para o fim.

## Produção local

Os arquivos de entrega ficam em public/media/breno-v2/. molar.webp e lente.webp são renderizações independentes com câmeras e luzes próprias. prisma.webp é uma fotografia conceitual gerada com ImageGen e codificada por Sharp. O prompt descreve um prisma triangular polido sobre calcário marfim, contraluz verde petróleo, feixe solar diagonal, dispersão discreta e borda champagne. Nenhum retrato foi fornecido ao gerador.

scripts/studio/scene.js constrói a escultura por união suave de volumes e Marching Cubes e a objetiva por perfis de revolução, anéis, marcas e vidro. A escultura é decorativa. Os GLB em storage/app/studio são exportações de geometria e materiais básicos. Os efeitos ópticos personalizados, a luz e a câmera dependem do script. scripts/studio/render.mjs renderiza 120 quadros para cada filme e codifica H.264 a 24 fps. Não há áudio.

O build de produção usa os arquivos de mídia versionados. Execute apenas npm ci e npm run build para compilar os assets. As etapas abaixo são opcionais e destinadas à produção local de mídia e aos testes.

No Ubuntu pelo WSL, instale o pacote ffmpeg da distribuição na arquitetura local para obter ffmpeg e ffprobe. Use um Chromium compatível com o Playwright. Com as dependências do projeto instaladas e o servidor Laravel em execução, rode na raiz do projeto

```bash
export CHROME_PATH="$HOME/.cache/ms-playwright/chromium-1248/chrome-linux64/chrome"
command -v ffmpeg ffprobe
# Recriar apenas as duas imagens tridimensionais, modelos e filmes, se necessário
node scripts/studio/render.mjs preview
node scripts/studio/render.mjs
# Se a skill local estiver disponível
python3 .agents/skills/breno-visual/scripts/verificar.py
npm run build
php artisan test
node tests/browser.mjs
node tests/story.mjs
node tests/story.mjs record
node tests/audit.mjs
node scripts/comparar.mjs
```

O último comando pressupõe as capturas originais locais em docs/capturas/v2/antes. O verificador faz parte da skill local, recebida separadamente. O prisma gerado está pronto em WebP e não é recriado pelo renderizador. Os testes usam o modo de demonstração.

## Revisões e limites

1. Corrigi o sentido da câmera e a convergência da luz. A inspeção por breakpoint revelou corte excessivo no celular e travamento do primeiro quadro no servidor PHP. Reposicionei a imagem, aumentei a resolução selecionada em telas verticais e tratei a busca temporal por blob.
2. Ajustei a máscara no tablet, o contraste das legendas e o botão móvel sobre o texto. Reduzi foco.mp4 de 3.166.053 para 1.880.746 bytes. A gravação termina no perfil, antes dos saltos dos testes.
3. O detector da CLI Impeccable sobre a URL trouxe 11 avisos. Aumentei os dois textos funcionais pequenos, eliminei rótulos repetidos e reduzi itálicos. Restaram três escolhas deliberadas na home analisada, marfim e itálico na cidade e no convite de contato. Os JSON estão em storage/app/critica.json e critica-final.json.

Com a mesma auditoria local móvel, desempenho 99, acessibilidade 100, boas práticas 100 e SEO 69 antes e depois. LCP 2,2 s nas duas execuções, CLS 0,021 para 0,004 e TBT 10 para 0 ms. Noindex permanece ativo. Uma execução por versão não demonstra ganho estatístico. Não foram medidos INP de campo, conversão real ou resposta em Safari e dispositivos físicos. Continuam válidas as pendências profissionais e de contato do README. Sem publicação ou envio de mensagens.

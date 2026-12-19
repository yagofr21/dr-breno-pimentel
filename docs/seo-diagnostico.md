# Diagnóstico por URL

Leitura em 19/12/2026 com GET e JavaScript desativado. O travessão indica campo ausente ou inaplicável. Metadados e H1 extraídos do HTML inicial. O endereço do Laravel Cloud serve apenas para identificar a versão examinada. Nenhum acesso ao painel, à configuração de produção ou ao Search Console.

## Endereço público antes das mudanças locais

| Caminho | HTTP | Destino final | X-Robots-Tag | Robots | Googlebot | Canonical | og:url | H1 | Title | Description | JSON-LD |
|---|---|---|---|---|---|---|---|---|---|---|---|
| / | 200 | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/ | noindex, nofollow | noindex,nofollow | — | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/ | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/ | Tratamento de canal em Teófilo Otoni | Tratamento de canal em Teófilo Otoni &#124; Dr. Breno Pimentel | Solicite uma avaliação com o Dr. Breno Pimentel na Clínica Value, no Centro de Teófilo Otoni. Conheça a endodontia microscópica. | Person, Dentist |
| /tratamento-de-canal | 200 | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/tratamento-de-canal | noindex, nofollow | noindex,nofollow | — | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/tratamento-de-canal | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/tratamento-de-canal | Tratamento de canal | Tratamento de canal e primeira avaliação &#124; Dr. Breno Pimentel | Entenda o que levar à avaliação e conheça as etapas do tratamento de canal em Teófilo Otoni. | Person, Dentist |
| /endodontia-microscopica | 200 | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/endodontia-microscopica | noindex, nofollow | noindex,nofollow | — | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/endodontia-microscopica | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/endodontia-microscopica | Endodontia microscópica | Endodontia microscópica em Teófilo Otoni &#124; Dr. Breno Pimentel | Veja como o Dr. Breno usa iluminação e ampliação para observar o interior do dente durante o tratamento de canal. | Person, Dentist |
| /contato | 200 | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/contato | noindex, nofollow | noindex,nofollow | — | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/contato | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/contato | Como chegar | Contato e localização da Clínica Value &#124; Dr. Breno Pimentel | Como chegar à Clínica Value no Centro de Teófilo Otoni e solicitar um horário com o Dr. Breno Pimentel. | Person, Dentist |
| /robots.txt | 200 | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/robots.txt | noindex, nofollow | — | — | — | — | — | — | — | — |
| /sitemap.xml | 200 | https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/sitemap.xml | noindex, nofollow | — | — | — | — | — | — | — | — |

**robots.txt**

```text
User-agent: *
Allow: /
Sitemap: https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/sitemap.xml
```

**sitemap.xml**

```xml
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/</loc></url>
<url><loc>https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/tratamento-de-canal</loc></url>
<url><loc>https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/endodontia-microscopica</loc></url>
<url><loc>https://dr-breno-pimentel-production-8vxgfb.laravel.cloud/contato</loc></url>
</urlset>
```

Os quatro documentos HTML exibiram o modo de simulação. A home tinha duas tags de vídeo. GET parcial de /images/9364-880.webp, /images/9355-880.webp, /media/breno-v2/porcelana.mp4 e /media/breno-v2/foco.mp4 retornou 206 e tipos WebP e MP4 corretos.

## Aplicação local antes

| Caminho | HTTP | Destino final | X-Robots-Tag | Robots | Googlebot | Canonical | og:url | H1 | Title | Description | JSON-LD |
|---|---|---|---|---|---|---|---|---|---|---|---|
| / | 200 | http://127.0.0.1:8000/ | — | noindex,nofollow | — | http://127.0.0.1:8000/ | http://127.0.0.1:8000/ | Tratamento de canal em Teófilo Otoni | Tratamento de canal em Teófilo Otoni &#124; Dr. Breno Pimentel | Solicite uma avaliação com o Dr. Breno Pimentel na Clínica Value, no Centro de Teófilo Otoni. Conheça a endodontia microscópica. | Person, Dentist |
| /tratamento-de-canal | 200 | http://127.0.0.1:8000/tratamento-de-canal | — | noindex,nofollow | — | http://127.0.0.1:8000/tratamento-de-canal | http://127.0.0.1:8000/tratamento-de-canal | Tratamento de canal | Tratamento de canal e primeira avaliação &#124; Dr. Breno Pimentel | Entenda o que levar à avaliação e conheça as etapas do tratamento de canal em Teófilo Otoni. | Person, Dentist |
| /endodontia-microscopica | 200 | http://127.0.0.1:8000/endodontia-microscopica | — | noindex,nofollow | — | http://127.0.0.1:8000/endodontia-microscopica | http://127.0.0.1:8000/endodontia-microscopica | Endodontia microscópica | Endodontia microscópica em Teófilo Otoni &#124; Dr. Breno Pimentel | Veja como o Dr. Breno usa iluminação e ampliação para observar o interior do dente durante o tratamento de canal. | Person, Dentist |
| /contato | 200 | http://127.0.0.1:8000/contato | — | noindex,nofollow | — | http://127.0.0.1:8000/contato | http://127.0.0.1:8000/contato | Como chegar | Contato e localização da Clínica Value &#124; Dr. Breno Pimentel | Como chegar à Clínica Value no Centro de Teófilo Otoni e solicitar um horário com o Dr. Breno Pimentel. | Person, Dentist |
| /robots.txt | 200 | http://127.0.0.1:8000/robots.txt | — | — | — | — | — | — | — | — | — |
| /sitemap.xml | 200 | http://127.0.0.1:8000/sitemap.xml | — | — | — | — | — | — | — | — | — |

**robots.txt**

```text
User-agent: *
Allow: /
Sitemap: http://127.0.0.1:8000/sitemap.xml
```

**sitemap.xml**

```xml
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>http://127.0.0.1:8000/</loc></url>
<url><loc>http://127.0.0.1:8000/tratamento-de-canal</loc></url>
<url><loc>http://127.0.0.1:8000/endodontia-microscopica</loc></url>
<url><loc>http://127.0.0.1:8000/contato</loc></url>
</urlset>
```

## Aplicação local depois

| Caminho | HTTP | Destino final | X-Robots-Tag | Robots | Googlebot | Canonical | og:url | H1 | Title | Description | JSON-LD |
|---|---|---|---|---|---|---|---|---|---|---|---|
| / | 200 | http://127.0.0.1:8000/ | — | noindex,nofollow | — | http://127.0.0.1:8000/ | http://127.0.0.1:8000/ | Tratamento de canal em Teófilo Otoni | Tratamento de canal em Teófilo Otoni &#124; Dr. Breno Pimentel | Conheça o Dr. Breno Pimentel e saiba como solicitar uma avaliação para tratamento de canal na Clínica Value, no Centro de Teófilo Otoni. | Person, Dentist, WebSite, WebPage |
| /tratamento-de-canal | 200 | http://127.0.0.1:8000/tratamento-de-canal | — | noindex,nofollow | — | http://127.0.0.1:8000/tratamento-de-canal | http://127.0.0.1:8000/tratamento-de-canal | Tratamento de canal | Tratamento de canal e primeira consulta &#124; Dr. Breno Pimentel | Recebeu um encaminhamento? Veja o que levar à primeira consulta, o que perguntar ao dentista e como combinar as etapas e os retornos. | Person, Dentist, WebSite, WebPage, BreadcrumbList |
| /endodontia-microscopica | 200 | http://127.0.0.1:8000/endodontia-microscopica | — | noindex,nofollow | — | http://127.0.0.1:8000/endodontia-microscopica | http://127.0.0.1:8000/endodontia-microscopica | Endodontia microscópica em Teófilo Otoni | Endodontia microscópica em Teófilo Otoni &#124; Dr. Breno Pimentel | Veja o Dr. Breno Pimentel ao microscópio na Clínica Value e entenda como a iluminação e a ampliação ajudam a observar o interior do dente. | Person, Dentist, WebSite, WebPage, BreadcrumbList |
| /contato | 200 | http://127.0.0.1:8000/contato | — | noindex,nofollow | — | http://127.0.0.1:8000/contato | http://127.0.0.1:8000/contato | Como chegar | Contato e localização da Clínica Value &#124; Dr. Breno Pimentel | Encontre o consultório do Dr. Breno Pimentel no Centro de Teófilo Otoni. Copie o endereço, abra a rota no mapa e veja como confirmar uma consulta. | Person, Dentist, WebSite, WebPage, BreadcrumbList |
| /robots.txt | 200 | http://127.0.0.1:8000/robots.txt | — | — | — | — | — | — | — | — | — |
| /sitemap.xml | 200 | http://127.0.0.1:8000/sitemap.xml | — | — | — | — | — | — | — | — | — |

**robots.txt**

```text
User-agent: *
Allow: /
```

**sitemap.xml**

```xml
<?xml version="1.0"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"/>
```

## Produção simulada

A validação interna usou https://clinica.example.org como endereço de teste, sem tráfego de rede, flags de produção e contato fictício. As quatro rotas retornaram 200 com index,follow, sem X-Robots-Tag, canonical e og:url da origem simulada. A lista de quatro loc foi verificada em teste XML. A troca da flag para false manteve o cache das rotas e suprimiu URLs e anúncio do sitemap. Não houve nova publicação.

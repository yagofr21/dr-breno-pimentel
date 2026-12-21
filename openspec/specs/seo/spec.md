# Indexação e SEO

## Purpose

Controlar a publicação das páginas canônicas e verificar a prontidão do site.

## Requirements

### Requirement: Proteção de prévias
O site SHALL permitir indexação apenas em produção com SITE_INDEXABLE ativo, origem pública HTTPS válida e domínio canônico.

#### Scenario: Prévia ou origem inválida
- **WHEN** o ambiente é de teste, a publicação está desativada ou a origem configurada é local
- **THEN** as páginas incluem noindex,nofollow, o sitemap fica sem URLs e robots.txt omite a referência ao sitemap

#### Scenario: Publicação autorizada
- **WHEN** o site está habilitado para indexação no domínio canônico
- **THEN** robots.txt anuncia o sitemap e sitemap.xml lista somente as quatro páginas públicas canônicas

### Requirement: Identidade das páginas
O site SHALL manter URLs canônicas sem parâmetros de campanha e dados estruturados vinculados.

#### Scenario: Visita por campanha
- **WHEN** uma página pública recebe um parâmetro utm_source
- **THEN** a URL canônica e a entidade WebPage omitem o parâmetro e o JSON-LD inclui Person, Dentist e WebSite
- **AND** apenas as páginas internas incluem BreadcrumbList

### Requirement: Auditoria de publicação
O comando `php artisan seo:audit --expect-indexable` SHALL verificar a indexação e a disponibilidade de contato real.

#### Scenario: Publicação sem contato
- **WHEN** não há WhatsApp válido nem agenda válida
- **THEN** a auditoria estrita termina com erro

#### Scenario: Site pronto com agenda
- **WHEN** o site está indexável, os documentos estão consistentes e há uma agenda HTTPS válida mesmo sem telefone
- **THEN** a auditoria estrita termina com sucesso

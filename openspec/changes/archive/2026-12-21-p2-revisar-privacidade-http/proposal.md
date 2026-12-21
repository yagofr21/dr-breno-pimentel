## Why

A resposta local da home gera cookies de sessão e XSRF em navegação de leitura. Os cabeçalhos de proteção da hospedagem permanecem desconhecidos.

## What Changes

- Revisar a necessidade de estado e estabelecer verificações de cabeçalhos e tráfego nas páginas públicas.

## Capabilities

### New Capabilities
- `privacidade-http` — Revisar a necessidade de estado e estabelecer verificações de cabeçalhos e tráfego nas páginas públicas.

### Modified Capabilities
Nenhuma.

## Impact

Middleware das rotas públicas, configuração do provedor e testes HTTP. Consulte docs/auditoria-openspec.md, item 4.

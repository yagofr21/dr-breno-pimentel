# Design

## Context

A resposta local da home gera cookies de sessão e XSRF em navegação de leitura. Os cabeçalhos de proteção da hospedagem permanecem desconhecidos.

## Goals / Non-Goals

Revisar a necessidade de estado e estabelecer verificações de cabeçalhos e tráfego nas páginas públicas. Fora do escopo desta mudança ficam a inclusão de analytics e decisões jurídicas sobre consentimento.

## Decisions

Inventariar cookies e escolher uma única camada por cabeçalho. Verificar nosniff e política de referência. Testar CSP em modo de relatório antes de impor restrições, incluindo os filmes blob e o JSON-LD.

## Risks / Trade-offs

Remover sessão indiscriminadamente pode afetar outras rotas. Restringir o escopo às páginas de leitura e preservar proteções de operações com escrita.

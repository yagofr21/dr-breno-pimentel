## Why

A prévia não tem canal real. Mesmo quando só a agenda é válida, o controlador ativa o modo de demonstração do WhatsApp e a auditoria estrita aceita a agenda.

## What Changes

- Priorizar o canal real em produção, separar simulação de agendamento e incluir verificações de publicação.

## Capabilities

### New Capabilities
Nenhuma.

### Modified Capabilities
- `contato` — Priorizar o canal real em produção, separar simulação de agendamento e incluir verificações de publicação.

## Impact

SiteController, componentes Blade, SeoAudit, testes de contato e guia de implantação. Consulte docs/auditoria-openspec.md, item 2.

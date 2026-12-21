# Design

## Context

Os testes dependem de portas fixas, a auditoria Lighthouse cobre a home e o README cita métricas antigas. Não há fluxo de CI versionado identificado.

## Goals / Non-Goals

Unificar os testes e manter métricas reproduzíveis por rota e por versão. Fora do escopo desta mudança ficam o deploy e a ativação da indexação.

## Decisions

Parametrizar a origem e os destinos de artefatos. Executar suites em prévia local isolada. Incluir story.mjs e distinguir o noindex esperado da verificação de publicação.

## Risks / Trade-offs

Lighthouse varia com a máquina. Registrar medianas de três execuções por rota e separar alertas de desempenho de falhas funcionais.

# Design

## Context

A prévia não tem canal real. Mesmo quando só a agenda é válida, o controlador ativa o modo de demonstração do WhatsApp e a auditoria estrita aceita a agenda.

## Goals / Non-Goals

Priorizar o canal real em produção, separar simulação de agendamento e incluir verificações de publicação. Fora do escopo desta mudança ficam a publicação automática e a reserva direta de horários.

## Decisions

Centralizar os estados dos canais. Usar marcador semântico nos links em vez de comparar o texto “Abrir agenda ↗”. Preservar a mensagem neutra sobre disponibilidade e o modo de demonstração na prévia.

## Risks / Trade-offs

Publicar dados incorretos desvia visitantes. Manter a prévia protegida e exigir confirmação dos destinos pelo responsável antes da ativação.

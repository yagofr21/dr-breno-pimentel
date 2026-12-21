# Spec Delta

## ADDED Requirements

### Requirement: Contato na publicação

O site em produção indexável SHALL destacar um canal real e omitir ações de simulação.

#### Scenario: Somente agenda confirmada
- **WHEN** há agenda HTTPS válida e nenhum WhatsApp válido em produção indexável
- **THEN** cabeçalho, destaques e contato oferecem a agenda sem abrir demonstrações e a auditoria reconhece o canal.

#### Scenario: Publicação sem canal real
- **WHEN** nenhum canal é válido
- **THEN** a auditoria estrita falha e a prévia permanece com simulação identificada.

#### Scenario: WhatsApp disponível
- **WHEN** o telefone é válido
- **THEN** o CTA abre a mensagem apropriada no WhatsApp e a agenda permanece acessível se configurada.

# Contato

## Purpose

Encaminhar visitantes aos canais configurados da clínica e identificar simulações.

## Requirements

### Requirement: Canais externos
O site SHALL disponibilizar links de WhatsApp e agendamento conforme a validade de cada configuração.

#### Scenario: Canais configurados
- **WHEN** há um número de WhatsApp válido e uma URL HTTPS válida de agendamento
- **THEN** a página de contato oferece a agenda e links wa.me com o número em dígitos e mensagens codificadas por intenção

#### Scenario: Telefone ausente ou inválido
- **WHEN** o número está ausente ou é inválido e a agenda usa HTTP sem TLS
- **THEN** a página identifica a simulação, omite os dois links externos inválidos e mantém o link de rota para a clínica

#### Scenario: Pedido de atendimento por dor
- **WHEN** o visitante escolhe “Estou com dor” com WhatsApp válido
- **THEN** a mensagem pergunta sobre disponibilidade para hoje sem mencionar dor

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

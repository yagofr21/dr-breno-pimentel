# privacidade-http Specification

## Purpose

Revisar a necessidade de estado e estabelecer verificações de cabeçalhos e tráfego nas páginas públicas.

## Requirements

### Requirement: Navegação pública mínima

As páginas públicas SHALL limitar cookies aos necessários documentados e evitar requisições de terceiros antes de interação.

#### Scenario: Primeira visita
- **WHEN** um navegador limpo carrega cada página sem acionar links externos
- **THEN** as origens são locais e os cookies correspondem ao inventário aprovado.

#### Scenario: Resposta na origem pública
- **WHEN** a equipe valida a hospedagem aprovada
- **THEN** os cabeçalhos incluem X-Content-Type-Options com nosniff e uma política de referência documentada.

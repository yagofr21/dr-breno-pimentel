# verificacao-continua Specification

## Purpose

Unificar os testes e manter métricas reproduzíveis por rota e por versão.

## Requirements

### Requirement: Verificação reproduzível

O projeto SHALL oferecer um comando documentado que verifique o site e preserve relatórios separados por rota.

#### Scenario: Execução em uma instalação limpa
- **WHEN** a equipe executa a verificação com os pré-requisitos instalados
- **THEN** as quatro rotas são avaliadas, falhas funcionais retornam código diferente de zero e o servidor temporário é encerrado.

#### Scenario: Prévia protegida
- **WHEN** o relatório identifica noindex no ambiente de prévia
- **THEN** a verificação considera a proteção esperada e mantém a auditoria de publicação separada.

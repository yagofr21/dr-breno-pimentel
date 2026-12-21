# Páginas públicas

## Purpose

Apresentar o profissional e os tratamentos e permitir acesso direto ao contato.

## Requirements

### Requirement: Navegação entre páginas
O site SHALL renderizar no servidor as quatro páginas públicas com identificação profissional e links de navegação.

#### Scenario: Acesso direto
- **WHEN** o visitante abre `/`, `/tratamento-de-canal`, `/endodontia-microscopica` ou `/contato`
- **THEN** a resposta HTTP 200 contém um único H1, título próprio, CRO-MG 70047 e links para tratamento de canal e contato

### Requirement: Apresentação opcional

A página inicial SHALL permitir acesso à explicação e ao link de microscopia pelo teclado sem assistir aos vídeos.

#### Scenario: Visitante pula a apresentação
- **WHEN** o visitante ativa Pular animação com Enter
- **THEN** a URL termina em #microscopia, a explicação fica visível e o próximo Tab alcança Como funciona a microscopia.

#### Scenario: Entrada na apresentação
- **WHEN** o visitante ativa Conheça o tratamento
- **THEN** o destino é #tratamento.

#### Scenario: Carregamento da página inicial
- **WHEN** o navegador recebe o HTML inicial
- **THEN** os dois vídeos têm `preload="none"` e Pausar está disponível quando a animação é ativada.

#### Scenario: Movimento reduzido
- **WHEN** há preferência por movimento reduzido
- **THEN** a explicação e o link estão acessíveis sem baixar os filmes.

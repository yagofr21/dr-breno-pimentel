# Design

## Context

No Chromium a 320 px, Enter em Pular animação direciona ao marcador final. O Tab seguinte leva a “primeira avaliação”, pulando o link de microscopia. A especificação confunde entrada e saída da apresentação.

## Goals / Non-Goals

Alinhar a especificação às duas âncoras e corrigir a ordem de foco ao pular. Fora do escopo desta mudança ficam a troca de vídeos e o redesenho do site.

## Decisions

Preservar os fragmentos públicos. Ao concluir o salto, focar o título ou a explicação antes do link, sem nova rolagem. Manter o conteúdo disponível com movimento reduzido e sem scripts.

## Risks / Trade-offs

Mover o alvo pode mudar a posição do palco. Verificar a âncora de entrada, a chegada direta e o salto com a animação pausada.

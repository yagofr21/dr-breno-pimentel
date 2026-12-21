# Design

## Context

O npm sinalizou três pacotes em uma cadeia de desenvolvimento. A versão instalada do tar chega por @fission-ai/openspec 2.4.1 e skills 1.9.1.

## Goals / Non-Goals

Remover a cadeia afetada do ambiente de ferramentas e verificar a compatibilidade do OpenSpec. Fora do escopo desta mudança ficam atualizações gerais do Laravel e mudanças no site público.

## Decisions

Preferir uma atualização compatível da cadeia. Se indisponível, testar distribuição isolada e verificada sem a dependência afetada. Não aceitar automaticamente o downgrade para 2.0.0 sugerido pelo npm.

## Risks / Trade-offs

Uma regressão da CLI pode invalidar as skills. Testar em instalação limpa e manter o lockfile anterior disponível para reversão.

## Verification

Em 21/12/2026, com Node 22.23.4 e npm 10.9.9, `npm ls tar` mostrou @fission-ai/openspec@2.4.1 → skills@1.9.1 → tar@7.5.24. Antes da correção, `npm audit` apontou três pacotes de severidade alta nessa cadeia e `npm audit --omit=dev` indicou zero.

Após a instalação limpa, o override limitado ao OpenSpec manteve a CLI 2.4.1 com skills 1.12.1 e tar 8.1.12. Os dois perfis do npm audit indicaram zero. O build, a validação dos oito itens e a criação de uma mudança temporária com integração Codex passaram. Reavaliar o override na próxima atualização da CLI.

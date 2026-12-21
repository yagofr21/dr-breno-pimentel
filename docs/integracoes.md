# Contato e agenda

Preencher apenas no ambiente do servidor. Após mudanças locais executar php artisan config:clear. Não versionar .env.

- Quando `WHATSAPP_NUMBER` está ausente ou em branco, o site usa `5533999119098`. Para desativar o canal, use `WHATSAPP_NUMBER=false`.
- WHATSAPP_NUMBER recebe o número profissional do Dr. Breno com código do país e DDD, somente dígitos, com + opcional. A validação é de formato. Confirmar a titularidade e disponibilidade no WhatsApp com o profissional. Sem número válido, a agenda configurada assume os botões principais. A simulação só aparece em prévia sem nenhum canal válido. Com número válido o link wa.me abre uma mensagem codificada que o paciente decide enviar. A opção de dor pergunta por disponibilidade hoje sem citar sintomas.
- CLINICORP_BOOKING_URL deve permanecer vazia até a equipe confirmar a procedência, domínio e destino público da URL oficial da agenda do Dr. Breno. O site aceita URL HTTPS sem credenciais. A verificação técnica da URL não comprova titularidade. Não incluir tokens privados. Sem agenda, a solicitação segue pelo WhatsApp.
- Não há envio automático, coleta de informações clínicas, analytics, consulta de vagas ou reserva. Resposta automática não confirma horário.

## Conferência antes de publicar

| Canais válidos | Botões principais | Área de contato |
|---|---|---|
| WhatsApp e agenda | WhatsApp | WhatsApp e link da agenda |
| Apenas WhatsApp | WhatsApp | Mensagem de avaliação e opção de disponibilidade em /contato |
| Apenas agenda | Agenda | Agenda sem simulação |
| Nenhum | Simulação apenas em prévia | Na publicação, aviso de indisponibilidade e falha da auditoria |

1. Confirmar com o responsável o domínio definitivo, a titularidade do WhatsApp, o destino oficial da agenda quando utilizada e o endereço da Clínica Value. Comparar o endereço visível, a opção de copiar e a rota do Maps. A validação automática verifica formato e destino configurado, sem confirmar titularidade ou disponibilidade.
2. Antes da aprovação, manter SITE_INDEXABLE=false. Rodar `php artisan seo:audit` na prévia e conferir noindex, sitemap sem páginas e links com e sem JavaScript. Para simular, iniciar o servidor com `WHATSAPP_NUMBER=false` e `CLINICORP_BOOKING_URL` vazia e sem cache de configuração.
3. Na origem aprovada para publicação, revisar APP_ENV=production, APP_DEBUG=false, APP_URL com HTTPS sem caminho e SITE_INDEXABLE=true. Após aplicar a configuração autorizada, renovar o cache com `php artisan config:cache` e executar `php artisan seo:audit --expect-indexable`. Interromper a liberação se o código de saída for diferente de zero.
4. Na URL pública, verificar os cabeçalhos do provedor, as quatro páginas canônicas no /sitemap.xml, a referência no /robots.txt e os destinos dos botões no menu móvel e em /contato. Seguir o [roteiro de SEO](seo-local.md) para a conferência externa. A auditoria interna não acessa o provedor nem publica o site.

## Próxima etapa proposta

1. Validar com o dentista e responsáveis pela privacidade a finalidade, base legal LGPD, minimização, retenção e descarte, acesso restrito e revisão de registros. Manter sintomas, medicamentos e áudio fora do MVP. Não usar IA para diagnosticar, prescrever ou classificar urgência.
2. Com autorização, usar a API oficial do WhatsApp no servidor com segredos protegidos. Verificar origem e assinatura dos webhooks antes de aceitar eventos. Deduplicar por identificador estável, enfileirar processamento, limitar tentativas e encaminhar falhas e pedidos de atendimento a um humano. Evitar conteúdo de mensagens em logs.
3. Antes de planejar reserva direta, verificar documentação, contrato e permissões da Clinicorp. Só confirmar após retorno real da agenda. Aplicar idempotência às solicitações, reconciliar respostas incertas e transferir conflitos à equipe sem prometer disponibilidade.

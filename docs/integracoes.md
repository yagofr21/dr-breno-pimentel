# Contato e agenda

Preencher apenas no ambiente do servidor. Após mudanças locais executar php artisan config:clear. Não versionar .env.

- WHATSAPP_NUMBER recebe o número profissional do Dr. Breno com código do país e DDD, somente dígitos, com + opcional. A validação é de formato. Confirmar a titularidade e disponibilidade no WhatsApp com o profissional. Sem número válido há uma simulação local com três prévias e nenhum campo pessoal. Com número válido o link wa.me abre uma mensagem codificada que o paciente decide enviar. A opção de dor pergunta por disponibilidade hoje sem citar sintomas.
- CLINICORP_BOOKING_URL deve permanecer vazia até a equipe confirmar a procedência, domínio e destino público da URL oficial da agenda do Dr. Breno. O site aceita URL HTTPS sem credenciais. A verificação técnica da URL não comprova titularidade. Não incluir tokens privados. Sem agenda, a solicitação segue pelo WhatsApp.
- Não há envio automático, coleta de informações clínicas, analytics, consulta de vagas ou reserva. Resposta automática não confirma horário.

## Próxima etapa proposta

1. Validar com o dentista e responsáveis pela privacidade a finalidade, base legal LGPD, minimização, retenção e descarte, acesso restrito e revisão de registros. Manter sintomas, medicamentos e áudio fora do MVP. Não usar IA para diagnosticar, prescrever ou classificar urgência.
2. Com autorização, usar a API oficial do WhatsApp no servidor com segredos protegidos. Verificar origem e assinatura dos webhooks antes de aceitar eventos. Deduplicar por identificador estável, enfileirar processamento, limitar tentativas e encaminhar falhas e pedidos de atendimento a um humano. Evitar conteúdo de mensagens em logs.
3. Antes de planejar reserva direta, verificar documentação, contrato e permissões da Clinicorp. Só confirmar após retorno real da agenda. Aplicar idempotência às solicitações, reconciliar respostas incertas e transferir conflitos à equipe sem prometer disponibilidade.

<?php

$phone = env('WHATSAPP_NUMBER');

return [
    'name' => 'Dr. Breno Pimentel',
    'cro' => 'CRO-MG 70047',
    'office' => 'Clínica Value',
    'address' => [
        'streetAddress' => 'Av. Dr. Luís Boali Pôrto Salman, 730, Centro',
        'addressLocality' => 'Teófilo Otoni',
        'addressRegion' => 'MG',
        'addressCountry' => 'BR',
    ],
    'redirect_hosts' => array_filter(array_map('trim', explode(',', strtolower((string) env('SITE_REDIRECT_HOSTS', ''))))),
    'instagram' => 'https://www.instagram.com/drbrenopimentel/',
    'office_social' => 'https://www.instagram.com/clinicavalue/',
    'phone' => blank($phone) ? '5533999119098' : $phone,
    'booking' => env('CLINICORP_BOOKING_URL'),
    'indexable' => env('SITE_INDEXABLE', false),
    'messages' => [
        'Quero uma avaliação' => 'Olá! Gostaria de agendar uma avaliação com o Dr. Breno Pimentel. Quais são os horários disponíveis?',
        'Estou com dor' => 'Olá! Há algum horário disponível com o Dr. Breno hoje?',
        'Falar com a equipe' => 'Olá! Gostaria de falar com a equipe do Dr. Breno Pimentel.',
    ],
];

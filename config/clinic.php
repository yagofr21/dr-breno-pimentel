<?php

return [
    'name' => 'Dr. Breno Pimentel',
    'cro' => 'CRO-MG 70047',
    'office' => 'Clínica Value',
    'address' => 'Av. Dr. Luís Boali Pôrto Salman, 730, Centro, Teófilo Otoni, MG',
    'instagram' => 'https://www.instagram.com/drbrenopimentel/',
    'office_social' => 'https://www.instagram.com/clinicavalue/',
    'phone' => env('WHATSAPP_NUMBER'),
    'booking' => env('CLINICORP_BOOKING_URL'),
    'indexable' => env('SITE_INDEXABLE', false),
    'messages' => [
        'Quero uma avaliação' => 'Olá! Gostaria de agendar uma avaliação com o Dr. Breno Pimentel. Quais são os horários disponíveis?',
        'Estou com dor' => 'Olá! Há algum horário disponível com o Dr. Breno hoje?',
        'Falar com a equipe' => 'Olá! Gostaria de falar com a equipe do Dr. Breno Pimentel.',
    ],
];

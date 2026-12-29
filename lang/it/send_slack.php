<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Slack',
        'group' => 'Canali',
        'icon' => 'heroicon-o-hashtag',
    ],
    'label' => 'Prova invio Slack',
    'sections' => [
        'page' => [
            'title' => 'Messaggio di prova',
            'description' => "Manda un solo messaggio a un canale Slack, con un webhook o con l'accesso già configurato.",
        ],
    ],
    'fields' => [
        'webhook_url' => [
            'label' => 'Indirizzo del webhook',
            'helper_text' => 'Webhook in entrata di Slack. Vuoto = accesso già configurato.',
        ],
        'channel' => [
            'label' => 'Canale',
            'helper_text' => 'Serve solo senza webhook, es. #notifiche.',
        ],
        'text' => [
            'label' => 'Testo',
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'showPassword' => [
            'label' => 'showPassword',
        ],
        'hidePassword' => [
            'label' => 'hidePassword',
        ],
    ],
    'title' => 'Prova invio Slack',
    'plural_label' => 'Prova invio Slack',
];

<?php

declare(strict_types=1);

return [
    'fields' => [
        'mailable' => [
            'label' => 'Classe email',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'slug' => [
            'label' => "Codice nell'indirizzo",
        ],
        'subject' => [
            'label' => 'Oggetto',
        ],
        'html_layout_path' => [
            'label' => 'Impaginazione HTML',
        ],
        'html_template' => [
            'label' => 'Modello HTML',
        ],
        'text_template' => [
            'label' => 'Modello di solo testo',
        ],
        'sms_template' => [
            'label' => 'Testo SMS',
        ],
        'whatsapp_template' => [
            'label' => 'Testo WhatsApp',
        ],
        'params' => [
            'label' => 'Parametri',
        ],
        'counter' => [
            'label' => 'Invii',
        ],
    ],
];

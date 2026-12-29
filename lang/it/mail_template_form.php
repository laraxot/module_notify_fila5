<?php

declare(strict_types=1);

return [
    'fields' => [
        'mailable' => [
            'label' => 'Classe email',
        ],
        'slug' => [
            'label' => "Codice nell'indirizzo",
        ],
        'subject' => [
            'label' => 'Oggetto',
        ],
        'html_template' => [
            'label' => 'Modello HTML',
        ],
        'text_template' => [
            'label' => 'Modello di solo testo',
        ],
        'sms_from' => [
            'label' => 'Mittente SMS',
        ],
        'sms_template' => [
            'label' => 'Testo SMS',
        ],
        'name' => [
            'label' => 'Nome',
        ],
        'html_layout_path' => [
            'label' => 'Impaginazione HTML',
        ],
    ],
];

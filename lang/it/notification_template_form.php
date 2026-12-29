<?php

declare(strict_types=1);

return [
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'subject' => [
            'label' => 'Oggetto',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'body_text' => [
            'label' => 'Testo semplice',
        ],
        'body_html' => [
            'label' => 'Testo in HTML',
        ],
        'preview_data' => [
            'label' => 'Dati di anteprima',
        ],
        'attachments' => [
            'label' => 'Allegati',
        ],
        'code' => [
            'label' => 'Codice',
            'helper_text' => 'Il programma cerca il modello con questo codice: non cambiarlo se il modello è già in uso.',
        ],
        'channels' => [
            'label' => 'Canali di invio',
            'helper_text' => 'Canali usati quando chi invia non ne indica altri.',
        ],
    ],
    'options' => [
        'channels' => [
            'mail' => 'Email',
            'database' => 'Notifica nel pannello',
            'sms' => 'SMS',
        ],
    ],
    'sections' => [
        'general' => [
            'heading' => 'Dati del modello',
            'description' => 'Nome, codice, tipo e canali del modello.',
        ],
        'message' => [
            'heading' => 'Messaggio',
            'description' => 'Oggetto e testi nella lingua scelta in alto; le variabili si scrivono tra doppie graffe.',
        ],
        'preview' => [
            'heading' => 'Anteprima',
            'description' => 'Valori di esempio che sostituiscono le variabili nella pagina di anteprima.',
        ],
    ],
];

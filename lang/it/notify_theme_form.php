<?php

declare(strict_types=1);

return [
    'fields' => [
        'lang' => [
            'label' => 'Lingua',
        ],
        'type' => [
            'label' => 'Canale',
        ],
        'post_type' => [
            'label' => 'Tipo di contenuto',
            'helper_text' => 'A cosa si applica il tema. Dopo la creazione non si cambia.',
        ],
        'post_id' => [
            'label' => 'Numero del contenuto',
        ],
        'from' => [
            'label' => 'Nome del mittente',
        ],
        'from_email' => [
            'label' => 'Email del mittente',
        ],
        'subject' => [
            'label' => 'Oggetto',
        ],
        'body' => [
            'label' => 'Testo semplice',
        ],
        'body_html' => [
            'label' => 'Testo formattato',
        ],
        'theme' => [
            'label' => 'Tema grafico',
        ],
        'logo_src' => [
            'label' => 'Logo',
            'helper_text' => 'Immagine PNG, JPEG, GIF o WebP, al massimo 2 MB.',
        ],
        'logo_width' => [
            'label' => 'Larghezza del logo (pixel)',
        ],
        'logo_height' => [
            'label' => 'Altezza del logo (pixel)',
        ],
    ],
    'sections' => [
        'general' => [
            'heading' => 'A cosa si applica',
            'description' => 'Lingua, canale e contenuto a cui è legato il tema.',
        ],
        'message' => [
            'heading' => 'Mittente e messaggio',
            'description' => 'Chi risulta come mittente e i testi del messaggio.',
        ],
        'appearance' => [
            'heading' => 'Aspetto',
            'description' => 'Tema grafico e logo del messaggio.',
        ],
    ],
];

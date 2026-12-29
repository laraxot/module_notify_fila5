<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'WhatsApp',
        'group' => 'Canali',
        'icon' => 'heroicon-o-chat-bubble-oval-left-ellipsis',
        'sort' => 10,
    ],
    'fields' => [
        'phone_number' => [
            'label' => 'Numero telefono',
            'placeholder' => 'Inserisci numero WhatsApp',
            'helper_text' => 'Numero di telefono per l\'invio WhatsApp',
            'tooltip' => '',
            'description' => '',
        ],
        'message' => [
            'label' => 'Messaggio',
            'placeholder' => 'Inserisci messaggio WhatsApp',
            'helper_text' => 'Testo del messaggio da inviare',
            'tooltip' => '',
            'description' => '',
        ],
        'template' => [
            'label' => 'Template',
            'placeholder' => 'Seleziona template',
            'help' => 'Template predefinito per il messaggio',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'recipient' => [
            'label' => 'Destinatario',
        ],
        'driver' => [
            'label' => 'Fornitore',
        ],
        'from' => [
            'label' => 'Mittente',
        ],
        'body' => [
            'label' => 'Testo',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Invia WhatsApp',
            'tooltip' => 'Invia messaggio WhatsApp',
            'success' => 'Messaggio WhatsApp inviato con successo',
            'error' => 'Errore nell\'invio del messaggio WhatsApp',
        ],
        'whatsappFormActions' => [
            'icon' => 'whatsappFormActions',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'add' => [
            'icon' => 'add',
        ],
        'delete' => [
            'icon' => 'delete',
        ],
        'reorder' => [
            'icon' => 'reorder',
        ],
    ],
    'label' => 'Prova invio WhatsApp',
    'plural_label' => 'Prova invio WhatsApp',
    'title' => 'Prova invio WhatsApp',
];

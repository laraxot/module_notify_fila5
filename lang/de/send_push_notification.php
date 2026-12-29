<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Invio Notifica Push',
    ],
    'navigation' => [
        'name' => 'Invio Notifica Push',
        'plural' => 'Invio Notifiche Push',
        'group' => [
            'name' => 'Kanäle',
            'description' => 'Funzionalità per l\'invio di notifiche push tramite Firebase',
        ],
        'label' => 'Push-Benachrichtigungen',
        'icon' => 'notify-push-animated',
        'sort' => '51',
    ],
    'fields' => [
        'device_token' => [
            'label' => 'Token Dispositivo',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'type' => [
            'label' => 'Tipo',
            'options' => [
                'notification' => 'Notifica',
                'data' => 'Dati',
                'both' => 'Entrambi',
            ],
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'title' => [
            'label' => 'Titolo',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'body' => [
            'label' => 'Contenuto',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'data' => [
            'label' => 'Dati Aggiuntivi',
            'description' => 'Dati in formato JSON da inviare con la notifica',
            'tooltip' => '',
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Invia Notifica',
            'success' => 'Notifica push inviata con successo',
            'error' => 'Errore durante l\'invio della notifica push',
        ],
        'preview' => [
            'label' => 'Anteprima',
        ],
        'sendNotification' => [
            'label' => 'Testbenachrichtigung senden',
        ],
    ],
    'label' => 'Push-Benachrichtigungen-Versand testen',
    'plural_label' => 'Push-Benachrichtigungen-Versand testen',
    'sections' => [
        'page' => [
            'title' => 'Testnachricht',
            'description' => 'Verwenden Sie dieses Formular, um den Versand von Push-Benachrichtigungen an Mobilgeräte über verschiedene Dienste zu testen.',
        ],
    ],
    'title' => 'Push-Benachrichtigungen-Versand testen',
    'options' => [
        'notification_type' => [
            'message' => 'Nachricht',
            'alert' => 'Warnung',
            'reminder' => 'Erinnerung',
            'update' => 'Aktualisierung',
        ],
    ],
];

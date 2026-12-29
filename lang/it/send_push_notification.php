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
            'name' => 'Canali',
            'description' => 'Funzionalità per l\'invio di notifiche push tramite Firebase',
        ],
        'label' => 'Notifiche push',
        'icon' => 'heroicon-o-bell-alert',
        'sort' => 51,
    ],
    'fields' => [
        'device_token' => [
            'label' => 'Dispositivo registrato',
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
            'label' => 'Testo',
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
        'value' => [
            'helper_text' => '',
        ],
        'token' => [
            'label' => 'Codice del dispositivo',
        ],
        'notification_type' => [
            'label' => 'Tipo di notifica',
        ],
        'image_url' => [
            'label' => 'Indirizzo dell\'immagine',
        ],
        'high_priority' => [
            'label' => 'Alta priorità',
        ],
        'custom_data' => [
            'label' => 'Dati personalizzati',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Invia notifica',
            'success' => 'Notifica push inviata con successo',
            'error' => 'Errore durante l\'invio della notifica push',
        ],
        'preview' => [
            'label' => 'Anteprima',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'notificationFormActions' => [
            'icon' => 'notificationFormActions',
        ],
        'add' => [
            'icon' => 'add',
            'label' => 'Aggiungi',
        ],
        'addBetween' => [
            'icon' => 'addBetween',
        ],
        'clone' => [
            'icon' => 'clone',
        ],
        'collapse' => [
            'icon' => 'collapse',
        ],
        'collapseAll' => [
            'icon' => 'collapseAll',
        ],
        'delete' => [
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'expand' => [
            'icon' => 'expand',
        ],
        'expandAll' => [
            'icon' => 'expandAll',
        ],
        'moveDown' => [
            'icon' => 'moveDown',
        ],
        'moveUp' => [
            'icon' => 'moveUp',
        ],
        'reorder' => [
            'icon' => 'reorder',
            'label' => 'Riordina',
        ],
        'sendNotification' => [
            'label' => 'Invia notifica di prova',
        ],
    ],
    'label' => 'Prova invio notifica push',
    'plural_label' => 'Prova invio notifica push',
    'sections' => [
        'page' => [
            'title' => 'Messaggio di prova',
            'description' => 'Manda una sola notifica al dispositivo scelto, per controllare che Firebase funzioni.',
        ],
    ],
    'title' => 'Prova invio notifica push',
    'options' => [
        'notification_type' => [
            'message' => 'Messaggio',
            'alert' => 'Avviso',
            'reminder' => 'Promemoria',
            'update' => 'Aggiornamento',
        ],
    ],
];

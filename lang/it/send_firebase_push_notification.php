<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Invio Push Notification',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-bell-alert',
    ],
    'label' => 'Send Firebase Push Notification',
    'plural_label' => 'Send Firebase Push Notification (Plurale)',
    'fields' => [
        'id' => [
            'label' => 'Identificativo',
            'tooltip' => 'Identificativo univoco del record',
            'helper_text' => '',
            'description' => '',
        ],
        'created_at' => [
            'label' => 'Data creazione',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'updated_at' => [
            'label' => 'Ultima modifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'token' => [
            'label' => 'Token',
        ],
        'title' => [
            'label' => 'Titolo',
        ],
        'body' => [
            'label' => 'Testo',
        ],
        'image_url' => [
            'label' => 'URL immagine',
        ],
        'notification_type' => [
            'label' => 'Tipo di notifica',
        ],
        'high_priority' => [
            'label' => 'Priorità alta',
        ],
        'custom_data' => [
            'label' => 'Dati personalizzati',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea send Firebase push notification',
        ],
        'edit' => [
            'label' => 'Modifica send Firebase push notification',
        ],
        'delete' => [
            'label' => 'Elimina send Firebase push notification',
        ],
        'sendPushNotification' => [
            'icon' => 'sendPushNotification',
            'label' => 'Invia notifica push',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'add' => [
            'label' => 'Aggiungi',
        ],
        'reorder' => [
            'label' => 'Riordina',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'title' => 'Prova notifica push (Firebase)',
];

<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Send Push Notification',
    ],
    'navigation' => [
        'name' => 'Send Push Notification',
        'plural' => 'Send Push Notifications',
        'group' => [
            'name' => 'Channels',
            'description' => 'Send push notifications via Firebase',
        ],
        'label' => 'Push notifications',
        'icon' => 'heroicon-o-bell-alert',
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
                'notification' => 'Notification',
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
            'description' => 'JSON data to send with the notification',
            'tooltip' => '',
            'helper_text' => '',
        ],
        'value' => [
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Send Notification',
            'success' => 'Push notification sent successfully',
            'error' => 'Error while sending the push notification',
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
        ],
        'sendNotification' => [
            'label' => 'Send test notification',
        ],
    ],
    'label' => 'Push notifications send test',
    'plural_label' => 'Push notifications send test',
    'sections' => [
        'page' => [
            'title' => 'Test message',
            'description' => 'Use this form to test sending push notifications to mobile devices through different services.',
        ],
    ],
    'title' => 'Push notifications send test',
    'options' => [
        'notification_type' => [
            'message' => 'Message',
            'alert' => 'Alert',
            'reminder' => 'Reminder',
            'update' => 'Update',
        ],
    ],
];

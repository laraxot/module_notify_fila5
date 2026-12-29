<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Benachrichtigungseinstellungen',
        'group' => 'Benachrichtigungen',
        'icon' => 'heroicon-o-document-text',
        'sort' => 99,
    ],
    'title' => 'Benachrichtigungseinstellungen',
    'actions' => [
        'save' => [
            'label' => 'Speichern',
            'icon' => 'heroicon-o-check',
            'tooltip' => 'Speichern',
        ],
        'profile' => [
            'label' => 'Profil',
            'icon' => 'heroicon-o-user-circle',
            'tooltip' => 'Profil',
        ],
        'logout' => [
            'label' => 'Abmelden',
            'icon' => 'heroicon-o-arrow-left-on-rectangle',
            'tooltip' => 'Abmelden',
        ],
    ],
    'fields' => [
        'cleanup_enabled' => [
            'label' => 'Automatische Bereinigung der Protokolle',
        ],
        'cleanup_older_than_days' => [
            'label' => 'Protokolle löschen, die älter sind als (Tage)',
        ],
        'cleanup_batch_size' => [
            'label' => 'Größe des Lösch-Batches',
        ],
        'cleanup_keep_failed' => [
            'label' => 'Protokolle fehlgeschlagener Sendungen behalten',
        ],
        'fcm_url' => [
            'label' => 'FCM-Endpunkt',
        ],
    ],
];

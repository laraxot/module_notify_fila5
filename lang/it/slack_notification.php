<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Slack Notification',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-paper-airplane',
    ],
    'label' => 'Slack Notification',
    'plural_label' => 'Slack Notification (Plurale)',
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
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea Slack notification',
        ],
        'edit' => [
            'label' => 'Modifica Slack notification',
        ],
        'delete' => [
            'label' => 'Elimina Slack notification',
        ],
        'save' => [
            'icon' => 'save',
        ],
    ],
];

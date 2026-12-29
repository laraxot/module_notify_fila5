<?php

declare(strict_types=1);

return [
    'actions' => [
        'submit' => [
            'icon' => 'submit',
            'label' => 'submit',
        ],
        'cancel' => [
            'icon' => 'cancel',
            'label' => 'Annulla',
        ],
    ],
    'label' => 'Send Records Notification Bulk',
    'plural_label' => 'Send Records Notification Bulk (Plurale)',
    'navigation' => [
        'name' => 'Send Records Notification Bulk',
        'plural' => 'Send Records Notification Bulk',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Send Records Notification Bulk',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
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
];

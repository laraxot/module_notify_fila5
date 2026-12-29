<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'created_at' => [
            'label' => 'Created on',
        ],
        'channel' => [
            'label' => 'Channel',
        ],
        'status' => [
            'label' => 'Status',
        ],
        'notifiable_type' => [
            'label' => 'Recipient type',
        ],
        'notifiable_id' => [
            'label' => 'Recipient ID',
        ],
        'status_message' => [
            'label' => 'Status message',
        ],
        'sent_at' => [
            'label' => 'Sent on',
        ],
    ],
    'actions' => [
        'create' => [
            'label' => 'New log',
            'icon' => 'create',
            'tooltip' => 'Create a new notification log',
        ],
    ],
    'table' => [
        'empty_heading' => 'No deliveries logged',
        'empty_description' => 'There are no sent notifications to show: clear the active filters or wait for the first delivery.',
    ],
    'filters' => [
        'channel' => [
            'label' => 'Channel',
        ],
        'status' => [
            'label' => 'Status',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-clipboard-document-list',
    ],
];

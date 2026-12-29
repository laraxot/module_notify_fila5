<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'icon' => 'create',
        ],
        'layout' => [
            'icon' => 'layout',
        ],
        'delete' => [
            'icon' => 'delete',
        ],
    ],
    'table' => [
        'empty_heading' => 'No notifications',
        'empty_description' => 'There are no notifications to show: clear the active filters.',
    ],
    'filters' => [
        'read' => [
            'label' => 'Read',
        ],
        'unread' => [
            'label' => 'Unread',
        ],
        'type' => [
            'label' => 'Type',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-bell',
    ],
    'fields' => [
        'data' => [
            'title' => [
                'label' => 'Title',
            ],
            'label' => 'Data',
        ],
        'notifiable' => [
            'name' => [
                'label' => 'Recipient',
            ],
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'is_read' => [
            'label' => 'Read',
        ],
        'is_unread' => [
            'label' => 'Unread',
        ],
        'notifiable_id' => [
            'label' => 'Recipient ID',
        ],
        'notifiable_type' => [
            'label' => 'Recipient type',
        ],
        'read_at' => [
            'label' => 'Read at',
        ],
        'type' => [
            'label' => 'Type',
        ],
        'updated_at' => [
            'label' => 'Updated at',
        ],
    ],
];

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
        ],
        'notifiable' => [
            'name' => [
                'label' => 'Recipient',
            ],
        ],
    ],
];

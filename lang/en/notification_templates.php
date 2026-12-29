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
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'code' => [
            'label' => 'Code',
        ],
        'type' => [
            'label' => 'Type',
        ],
        'category' => [
            'label' => 'Category',
        ],
        'is_active' => [
            'label' => 'Active',
        ],
        'version' => [
            'label' => 'Version',
        ],
        'created_at' => [
            'label' => 'Created at',
        ],
        'updated_at' => [
            'label' => 'Updated at',
        ],
    ],
    'table' => [
        'empty_heading' => 'No notification templates',
        'empty_description' => 'There are no notification templates to show: create the first template or clear the active filters.',
    ],
    'filters' => [
        'type' => [
            'label' => 'Type',
        ],
        'category' => [
            'label' => 'Category',
        ],
        'is_active' => [
            'label' => 'Active',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-bell-alert',
    ],
];

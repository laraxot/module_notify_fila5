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
        'view' => [
            'icon' => 'view',
        ],
        'edit' => [
            'icon' => 'edit',
        ],
    ],
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'name' => [
            'label' => 'Name',
        ],
        'mailable' => [
            'label' => 'Mail class',
        ],
        'slug' => [
            'label' => 'Slug',
        ],
        'subject' => [
            'label' => 'Subject',
        ],
        'counter' => [
            'label' => 'Sent',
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
        'empty_heading' => 'No mail templates',
        'empty_description' => 'There are no mail templates to show: create the first template or clear the active filters.',
    ],
    'filters' => [
        'mailable' => [
            'label' => 'Mailable',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-envelope-open',
    ],
];

<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Send log',
        'group' => 'Notifications',
        'icon' => 'heroicon-o-bell',
        'sort' => 73,
    ],
    'label' => 'Logged send',
    'plural_label' => 'Send log',
    'actions' => [
        'create' => [
            'label' => 'Create logged send',
        ],
    ],
    'model' => [
        'label' => 'notification log',
        'plural' => 'Notification logs',
        'create' => 'New log',
    ],
];

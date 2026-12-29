<?php

declare(strict_types=1);

return [
    'navigation' => [
        'label' => 'Registro invii',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-bell',
        'sort' => 73,
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea invio registrato',
        ],
        'applyTableColumnManager' => [
            'label' => 'Applica colonne',
        ],
        'openColumnManager' => [
            'label' => 'Colonne',
        ],
        'resetColumnManager' => [
            'label' => 'Ripristina colonne',
        ],
    ],
    'label' => 'Invio registrato',
    'plural_label' => 'Registro invii',
    'model' => [
        'label' => 'log notifica',
        'plural' => 'Log delle notifiche',
        'create' => 'Nuovo log',
    ],
];

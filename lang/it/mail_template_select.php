<?php

declare(strict_types=1);

return [
    'fields' => [
        'mail_template_slug' => [
            'tooltip' => '',
            'label' => 'Modello di email',
        ],
        'x' => [
            'label' => 'x',
        ],
        'template_slug' => [
            'label' => 'Codice del modello',
        ],
    ],
    'label' => 'Mail Template Select',
    'plural_label' => 'Mail Template Select (Plurale)',
    'navigation' => [
        'name' => 'Mail Template Select',
        'plural' => 'Mail Template Select',
        'group' => [
            'name' => 'General',
            'description' => 'General Settings',
        ],
        'label' => 'Mail Template Select',
        'sort' => 1,
        'icon' => 'heroicon-o-collection',
    ],
    'actions' => [
        'create' => [
            'label' => 'Crea mail template select',
        ],
        'edit' => [
            'label' => 'Modifica mail template select',
        ],
        'delete' => [
            'label' => 'Elimina mail template select',
        ],
    ],
];

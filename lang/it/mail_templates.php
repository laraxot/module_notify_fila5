<?php

declare(strict_types=1);

return [
    'actions' => [
        'create' => [
            'icon' => 'create',
            'label' => 'create',
        ],
        'layout' => [
            'icon' => 'layout',
            'label' => 'layout',
        ],
        'delete' => [
            'icon' => 'delete',
            'label' => 'Elimina',
        ],
        'view' => [
            'icon' => 'view',
            'label' => 'Visualizza',
        ],
        'edit' => [
            'icon' => 'edit',
            'label' => 'Modifica',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'mailable' => [
            'label' => 'Classe email',
        ],
        'slug' => [
            'label' => "Codice nell'indirizzo",
        ],
        'counter' => [
            'label' => 'Invii',
        ],
        'version' => [
            'label' => 'Versione',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Modificato il',
        ],
        'id' => [
            'label' => 'ID',
        ],
        'subject' => [
            'label' => 'Oggetto',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessun modello email',
        'empty_description' => 'Non ci sono modelli email da mostrare: crea il primo modello o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'mailable' => [
            'label' => 'Classe email',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-envelope-open',
    ],
];

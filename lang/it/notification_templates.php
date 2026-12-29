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
            'label' => 'Visualizza',
        ],
        'edit' => [
            'label' => 'Modifica',
        ],
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
        ],
        'code' => [
            'label' => 'Codice',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
        'category' => [
            'label' => 'Categoria',
        ],
        'is_active' => [
            'label' => 'Attivo',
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
    ],
    'table' => [
        'empty_heading' => 'Nessun modello di notifica',
        'empty_description' => 'Non ci sono modelli di notifica da mostrare: crea il primo modello o rimuovi i filtri attivi.',
    ],
    'filters' => [
        'type' => [
            'label' => 'Tipo',
        ],
        'category' => [
            'label' => 'Categoria',
        ],
        'is_active' => [
            'label' => 'Attivo',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-bell-alert',
    ],
];

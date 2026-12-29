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
        'type' => [
            'label' => 'Tipo',
        ],
        'notifiable_type' => [
            'label' => 'Tipo di destinatario',
        ],
        'notifiable_id' => [
            'label' => 'ID del destinatario',
        ],
        'notifiable' => [
            'name' => [
                'label' => 'Destinatario',
            ],
        ],
        'data' => [
            'label' => 'Dati',
            'title' => [
                'label' => 'Titolo',
            ],
        ],
        'read_at' => [
            'label' => 'Letta il',
        ],
        'created_at' => [
            'label' => 'Creato il',
        ],
        'updated_at' => [
            'label' => 'Aggiornato il',
        ],
        'is_read' => [
            'label' => 'Letto',
        ],
        'is_unread' => [
            'label' => 'Non letto',
        ],
        'id' => [
            'label' => 'ID',
        ],
    ],
    'table' => [
        'empty_heading' => 'Nessuna notifica',
        'empty_description' => 'Non ci sono notifiche da mostrare: rimuovi i filtri attivi.',
    ],
    'filters' => [
        'read' => [
            'label' => 'Lette',
        ],
        'unread' => [
            'label' => 'Non lette',
        ],
        'type' => [
            'label' => 'Tipo',
        ],
    ],
    'navigation' => [
        'icon' => 'heroicon-o-bell',
    ],
];

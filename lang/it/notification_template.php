<?php

declare(strict_types=1);

return [
    'navigation' => [
        'icon' => 'heroicon-o-document-text',
        'label' => 'Modelli di notifica',
        'group' => 'Notifiche',
        'sort' => 52,
    ],
    'fields' => [
        'name' => [
            'label' => 'Nome',
            'helper' => 'Nome univoco del template',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'subject' => [
            'label' => 'Oggetto',
            'helper' => 'Oggetto della notifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'type' => [
            'label' => 'Tipo',
            'helper' => 'Tipo di notifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'body_text' => [
            'label' => 'Testo semplice',
            'helper' => 'Versione testo semplice della notifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'body_html' => [
            'label' => 'HTML',
            'helper' => 'Versione HTML della notifica',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'preview_data' => [
            'label' => 'Dati di Anteprima',
            'helper' => 'Dati JSON per l\'anteprima',
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'resetFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
        'applyFilters' => [
            'tooltip' => '',
            'helper_text' => '',
            'description' => '',
        ],
    ],
    'columns' => [
        'name' => 'Nome',
        'subject' => 'Oggetto',
        'type' => 'Tipo',
        'created_at' => 'Creato il',
        'updated_at' => 'Aggiornato il',
    ],
    'actions' => [
        'preview' => 'Anteprima',
        'create' => [
            'icon' => 'create',
            'label' => 'Crea modello di notifica',
        ],
        'createAnother' => [
            'icon' => 'createAnother',
            'label' => 'Crea e aggiungi un altro',
        ],
        'delete' => [
            'icon' => 'delete',
        ],
        'save' => [
            'icon' => 'save',
        ],
        'view' => [
            'icon' => 'view',
        ],
        'edit' => [
            'icon' => 'edit',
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
        'cancel' => [
            'label' => 'Annulla',
        ],
    ],
    'enums' => [
        'notification_type' => [
            'email' => 'Email',
            'sms' => 'SMS',
            'push' => 'Notifica Push',
        ],
    ],
    'label' => 'Modello di notifica',
    'plural_label' => 'Modelli di notifica',
    'model' => [
        'label' => 'template notifica',
        'plural' => 'Template delle notifiche',
        'create' => 'Nuovo template notifica',
    ],
];

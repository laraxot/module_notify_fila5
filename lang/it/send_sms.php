<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Invio SMS',
        'plural' => 'Invio SMS',
    ],
    'navigation' => [
        'name' => 'Invio SMS',
        'plural' => 'Invio SMS',
        'group' => [
            'name' => 'Canali',
            'description' => 'Gestione dell\'invio di notifiche SMS',
        ],
        'label' => 'SMS',
        'icon' => 'heroicon-o-device-phone-mobile',
        'sort' => 15,
    ],
    'fields' => [
        'driver' => [
            'description' => 'Driver SMS',
            'helper_text' => 'Fornitore usato per questo invio.',
            'placeholder' => 'Seleziona un fornitore',
            'label' => 'Fornitore',
            'tooltip' => '',
        ],
        'message' => [
            'description' => 'Contenuto del messaggio',
            'helper_text' => 'Testo del messaggio da inviare',
            'placeholder' => 'Scrivi il messaggio',
            'label' => 'Messaggio',
            'tooltip' => '',
        ],
        'phone' => [
            'description' => 'Numero di telefono',
            'helper_text' => 'Numero del destinatario',
            'placeholder' => 'Inserisci il numero',
            'label' => 'Numero telefono',
            'tooltip' => '',
        ],
        'gateway' => [
            'description' => 'Gateway SMS',
            'helper_text' => 'Gateway utilizzato per l\'invio',
            'placeholder' => 'Gateway SMS',
            'label' => 'Gateway',
            'tooltip' => '',
        ],
        'to' => [
            'description' => 'to',
            'helper_text' => 'to',
            'placeholder' => 'to',
            'label' => 'Destinatario',
            'tooltip' => '',
        ],
        'template_slug' => [
            'description' => 'template_slug',
            'helper_text' => 'Usa il testo SMS del modello email; altrimenti scrivi il testo qui sotto.',
            'placeholder' => 'Seleziona un modello',
            'label' => 'Modello (facoltativo)',
            'tooltip' => '',
        ],
        'recipient' => [
            'label' => 'Destinatario',
            'helper_text' => 'Formato internazionale, es. +393401234567.',
        ],
        'from' => [
            'label' => 'Mittente',
            'helper_text' => 'Al massimo 11 caratteri. Vuoto = mittente del modello o quello predefinito.',
        ],
        'body' => [
            'label' => 'Testo',
            'helper_text' => '',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Invia SMS',
            'tooltip' => 'Invia un messaggio SMS al destinatario',
            'success_message' => 'SMS inviato con successo',
            'error_message' => 'Errore nell\'invio dell\'SMS',
            'icon' => 'send',
        ],
        'test' => [
            'label' => 'Test connessione',
            'tooltip' => 'Verifica la connessione con il provider',
            'success_message' => 'Connessione verificata con successo',
            'error_message' => 'Errore nella verifica della connessione',
        ],
        'save' => [
            'label' => 'Salva',
            'icon' => 'save',
            'tooltip' => 'save',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
        'sendSMS' => [
            'label' => 'Invia SMS di prova',
        ],
    ],
    'messages' => [
        'success' => 'SMS inviato con successo',
        'error' => 'Si è verificato un errore durante l\'invio dell\'SMS',
        'confirmation' => 'Sei sicuro di voler inviare questo SMS?',
    ],
    'label' => 'Prova invio SMS',
    'plural_label' => 'Prova invio SMS',
    'sections' => [
        'page' => [
            'title' => 'Messaggio di prova',
            'description' => 'Manda un solo SMS al numero indicato, per controllare che il fornitore funzioni.',
        ],
    ],
    'diagnostics' => [
        'title' => 'Configurazione SMS',
        'default_driver' => 'Driver predefinito: :driver',
        'queue' => 'Coda: :queue',
        'default_driver_missing' => 'ATTENZIONE: il driver predefinito ":driver" non è in SmsDriverEnum.',
        'pending_jobs' => 'ATTENZIONE: :count notifiche ferme in coda (nessun queue worker attivo?). Questa pagina invia senza coda.',
    ],
    'notifications' => [
        'sent' => [
            'title' => 'SMS accettato dal provider',
            'body' => 'Destinatario: :recipient · driver: :driver · risposta: :response',
        ],
        'error' => [
            'title' => 'Invio SMS non riuscito',
        ],
    ],
    'title' => 'Prova invio SMS',
];

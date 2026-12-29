<?php

declare(strict_types=1);

return [
    'fields' => [
        'template_id' => [
            'label' => 'Modello',
            'placeholder' => 'Seleziona un template',
            'helper_text' => "Modello di notifica usato per l'invio, se presente",
        ],
        'notifiable_type' => [
            'label' => 'Tipo destinatario',
            'placeholder' => 'Classe del modello destinatario',
            'helper_text' => 'Classe Eloquent del destinatario (relazione polimorfica)',
        ],
        'notifiable_id' => [
            'label' => 'ID destinatario',
            'placeholder' => 'ID del destinatario',
            'helper_text' => 'Identificativo del destinatario (relazione polimorfica)',
        ],
        'channel' => [
            'label' => 'Canale',
            'placeholder' => 'Seleziona un canale',
            'helper_text' => 'Canale di invio (email, sms, whatsapp)',
        ],
        'status' => [
            'label' => 'Stato',
            'placeholder' => 'Seleziona uno stato',
            'helper_text' => 'Stato di consegna della notifica',
        ],
        'status_message' => [
            'label' => 'Messaggio di stato',
            'placeholder' => 'Dettaglio errore o esito',
            'helper_text' => 'Messaggio diagnostico restituito dal provider di invio',
        ],
        'data' => [
            'label' => 'Dati',
            'helper_text' => 'Dati aggiuntivi (es. link cliccati)',
        ],
        'metadata' => [
            'label' => 'Metadati',
            'helper_text' => 'Metadati tecnici del provider di invio',
        ],
        'tenant_id' => [
            'label' => 'Gestore',
            'placeholder' => 'Identificativo del gestore',
            'helper_text' => "Gestore a cui appartiene l'invio",
        ],
        'sent_at' => [
            'label' => 'Inviata il',
        ],
        'delivered_at' => [
            'label' => 'Consegnata il',
        ],
        'failed_at' => [
            'label' => 'Fallita il',
        ],
        'opened_at' => [
            'label' => 'Aperta il',
        ],
        'clicked_at' => [
            'label' => 'Cliccata il',
        ],
    ],
    'sections' => [
        'recipient' => [
            'heading' => 'Destinatario',
            'description' => 'A chi è stato mandato il messaggio e con quale modello.',
        ],
        'delivery' => [
            'heading' => 'Consegna',
            'description' => "Canale usato, stato dell'invio e risposta del fornitore.",
        ],
        'timeline' => [
            'heading' => 'Date',
            'description' => 'Quando il messaggio è partito, arrivato, fallito, aperto o cliccato.',
        ],
        'technical' => [
            'heading' => 'Dati tecnici',
            'description' => 'Contenuto inviato e metadati, per le verifiche.',
        ],
    ],
];

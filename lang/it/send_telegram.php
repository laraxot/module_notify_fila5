<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Invio Telegram',
        'plural' => 'Invio Telegram',
    ],
    'navigation' => [
        'name' => 'Invio Telegram',
        'plural' => 'Invio Telegram',
        'group' => [
            'name' => 'Canali',
            'description' => 'Funzionalità per l\'invio di messaggi attraverso Telegram',
        ],
        'label' => 'Telegram',
        'icon' => 'heroicon-o-paper-airplane',
        'sort' => 50,
    ],
    'fields' => [
        'chat_id' => [
            'label' => 'Identificativo della chat',
            'placeholder' => "Inserisci l'identificativo della chat",
            'helper_text' => 'ID della chat Telegram di destinazione',
            'description' => 'Identificativo univoco della chat Telegram',
            'tooltip' => '',
        ],
        'message' => [
            'label' => 'Messaggio',
            'placeholder' => 'Inserisci il messaggio da inviare',
            'helper_text' => 'Contenuto del messaggio Telegram',
            'description' => 'Testo del messaggio da inviare tramite Telegram',
            'tooltip' => '',
        ],
        'parse_mode' => [
            'label' => 'Formato',
            'placeholder' => 'Seleziona il formato',
            'helper_text' => 'Formato di interpretazione del messaggio',
            'description' => 'Modalità di formattazione del messaggio',
            'options' => [
                'text' => 'Testo semplice',
                'html' => 'HTML',
                'markdown' => 'Markdown',
            ],
            'tooltip' => '',
        ],
        'text' => [
            'label' => 'Testo',
            'placeholder' => 'Scrivi il messaggio',
            'helper_text' => '',
            'description' => 'text',
        ],
        'driver' => [
            'label' => 'Fornitore',
            'placeholder' => 'Seleziona un fornitore',
            'helper_text' => '',
            'description' => 'driver',
        ],
        'disable_web_page_preview' => [
            'label' => 'Disattiva l\'anteprima dei collegamenti',
            'placeholder' => '',
            'helper_text' => '',
            'description' => 'disable_web_page_preview',
        ],
        'disable_notification' => [
            'label' => 'Invia senza suono di notifica',
            'placeholder' => '',
            'helper_text' => '',
            'description' => 'disable_notification',
        ],
        'reply_to_message_id' => [
            'label' => 'In risposta al messaggio (ID)',
            'placeholder' => 'reply_to_message_id',
            'helper_text' => 'reply_to_message_id',
            'description' => 'reply_to_message_id',
        ],
        'media_url' => [
            'label' => 'Indirizzo del file multimediale',
            'placeholder' => 'media_url',
            'helper_text' => 'media_url',
            'description' => 'media_url',
        ],
        'media_type' => [
            'label' => 'Tipo di file multimediale',
            'placeholder' => 'media_type',
            'helper_text' => 'media_type',
            'description' => 'media_type',
        ],
        'caption' => [
            'label' => 'Didascalia',
            'placeholder' => 'caption',
            'helper_text' => 'caption',
            'description' => 'caption',
        ],
        'recipient' => [
            'label' => 'Destinatario',
            'placeholder' => 'recipient',
            'helper_text' => 'recipient',
            'description' => 'recipient',
        ],
        'body' => [
            'label' => 'Testo',
            'placeholder' => 'body',
            'helper_text' => 'body',
            'description' => 'body',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Invia messaggio',
            'tooltip' => 'Invia un messaggio tramite Telegram',
            'success_message' => 'Messaggio inviato con successo',
            'error_message' => 'Errore nell\'invio del messaggio',
            'success' => 'Messaggio inviato con successo',
            'error' => 'Errore durante l\'invio del messaggio',
        ],
        'preview' => [
            'label' => 'Anteprima',
            'tooltip' => 'Visualizza un\'anteprima del messaggio',
            'success_message' => 'Anteprima generata',
            'error_message' => 'Errore nella generazione dell\'anteprima',
        ],
        'emailFormActions' => [
            'label' => 'emailFormActions',
            'icon' => 'emailFormActions',
            'tooltip' => 'emailFormActions',
        ],
        'save' => [
            'label' => 'Salva',
            'icon' => 'save',
            'tooltip' => 'save',
        ],
        'telegramFormActions' => [
            'label' => 'telegramFormActions',
            'icon' => 'telegramFormActions',
            'tooltip' => 'telegramFormActions',
        ],
        'profile' => [
            'label' => 'Profilo',
        ],
        'logout' => [
            'label' => 'Esci',
        ],
    ],
    'messages' => [
        'success' => 'Messaggio Telegram inviato con successo',
        'error' => 'Si è verificato un errore durante l\'invio del messaggio Telegram',
        'confirmation' => 'Sei sicuro di voler inviare questo messaggio Telegram?',
    ],
    'label' => 'Prova invio Telegram',
    'plural_label' => 'Prova invio Telegram',
    'sections' => [
        'empty' => [
            'label' => 'empty12',
            'heading' => 'empty',
        ],
        'page' => [
            'title' => 'Messaggio di prova',
            'description' => 'Manda un solo messaggio alla chat indicata, per controllare che il collegamento a Telegram funzioni.',
        ],
    ],
    'title' => 'Prova invio Telegram',
];

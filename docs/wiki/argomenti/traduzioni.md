---
title: "Notify · Traduzioni e lingue"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, traduzioni]
qmd: "Notify Traduzioni e lingue"
---

# Notify · Traduzioni e lingue

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [🔧 Fix Traduzioni Pagina Login](#login-page-translation-fix-2-dc9d55e4ac) · `login-page-translation-fix-2.md`
- [Chiarimento sulle Convenzioni di Traduzione nel Modulo Notify](#translation-conventions-clarification-1-cc6b013aad) · `translation-conventions-clarification-1.md`
- [Standard per le Traduzioni](#translation-standards-2-2662956f04) · `translation-standards-2.md`
- [Progresso Standardizzazione Traduzioni](#translation-standards-progress-2-43899c7cea) · `translation-standards-progress-2.md`
- [Progresso Standardizzazione Traduzioni](#translation-standards-progress-1-c561aed9e9) · `translation-standards-progress-1.md`
- [Stato dell'Implementazione delle Traduzioni nel Modulo Notify](#translations-implementation-status-1-409a649a92) · `translations-implementation-status-1.md`
  - variante [`translations-implementation-status-2.md`](#translations-implementation-status-2-ddb159d053)

<a id="login-page-translation-fix-2-dc9d55e4ac"></a>

## 🔧 Fix Traduzioni Pagina Login

Fonte `login-page-translation-fix-2.md`

**Data**: 14 Ottobre 2025  
**Problema**: Chiavi di traduzione non risolte nella vista widget

---

#### 🚨 Problema Identificato

##### Nell'HTML Renderizzato

```html
<p class="text-italia-gray-600 dark:text-gray-400">
    Non hai un account?
    <a href="...">
        user::auth.login.register_now  <!-- ❌ NON TRADOTTO -->
    </a>
</p>

<p class="text-italia-gray-600 dark:text-gray-400">
    user::auth.login.forgot_password_text  <!-- ❌ NON TRADOTTO -->
    <a href="...">
        user::auth.login.reset_it  <!-- ❌ NON TRADOTTO -->
    </a>
</p>
```

##### ✅ Ma Funzionano

```html
<h2>Accedi al tuo account</h2>  <!-- ✅ TRADOTTO -->
<p>Inserisci le tue credenziali per accedere</p>  <!-- ✅ TRADOTTO -->
<button>Accedi</button>  <!-- ✅ TRADOTTO -->
```

---

#### 🔍 Analisi Causa

##### Struttura Traduzioni Trovata

**File**: `laravel/Modules/User/lang/it/auth.php`

```php
return [
    'login' => [
        'title' => 'Accedi al tuo account',  // ✅ Funziona
        'subtitle' => 'Inserisci le tue credenziali per accedere',  // ✅ Funziona
        'register_now' => 'Registrati ora',  // ❌ Non accessibile con user::auth.login.xxx
        'forgot_password_text' => 'Password dimenticata?',
        'reset_it' => 'Reimposta',
    ],
];
```

##### Path Traduzioni

**Vista cerca**: `__('user::auth.login.register_now')`  
**Path reale**: `user::login.register_now` (perché è sotto 'login', non 'auth.login')

---

#### ✅ Soluzione

##### Opzione 1: Correggere Vista (CONSIGLIATO)

**File**: `laravel/Themes/Sixteen/resources/views/filament/widgets/auth/login.blade.php`

**Cambiare**:
```blade
<!-- DA -->
{{ __('user::auth.login.register_now') }}
{{ __('user::auth.login.forgot_password_text') }}
{{ __('user::auth.login.reset_it') }}

<!-- A -->
{{ __('user::login.register_now') }}
{{ __('user::login.forgot_password_text') }}
{{ __('user::login.reset_it') }}
```

##### Opzione 2: Riorganizzare File Traduzione

**File**: `laravel/Modules/User/lang/it/auth.php`

```php
return [
    // ... altre chiavi ...
    
    'auth' => [
        'login' => [
            'register_now' => 'Registrati ora',
            'forgot_password_text' => 'Password dimenticata?',
            'reset_it' => 'Reimposta',
        ],
    ],
];
```

---

#### 🎯 Implementazione

Procedo con Opzione 1 (correzione vista) perché più semplice e mantiene struttura esistente.


<a id="translation-conventions-clarification-1-cc6b013aad"></a>

## Chiarimento sulle Convenzioni di Traduzione nel Modulo Notify

Fonte `translation-conventions-clarification-1.md`

#### Identificazione di Convenzioni Contrastanti

 sono state identificate convenzioni contrastanti per le traduzioni:

##### Convenzioni Generali (Modules/Lang/docs/translation-keys-rules.md)

```php
// Struttura gerarchica espansa
'auth' => [
    'login' => [
        'button' => [
            'label' => 'Login',
        ],
    ],
],

// Formato: modulo::risorsa.fields.campo.label
// Esempio: user::auth.login.button.label
```

##### Convenzioni Specifiche del Modulo Notify (Modules/Notify/docs/translation-conventions-2.md)

```php
// Struttura con chiave 'navigation'
return [
    'navigation' => [
        'label' => 'Invio SMS',
        'group' => 'Notifiche',
    ],
    'fields' => [
        // ...
    ],
];
```

#### Risoluzione della Discrepanza

Dopo un'analisi approfondita, è stato determinato che:

1. **Le convenzioni specifiche del modulo Notify sono valide per questo modulo**
   - I file di traduzione come `send_whats_app.php` seguono correttamente le convenzioni specifiche del modulo
   - L'uso della chiave `navigation` è intenzionale e necessario per il funzionamento del modulo Notify

2. **Eccezioni alle convenzioni generali**
   - Il modulo Notify rappresenta un'eccezione alle convenzioni generali di <nome progetto>
   - Questa eccezione è documentata e intenzionale

#### Convenzioni Corrette per il Modulo Notify

##### Naming dei File

- I nomi dei file devono essere in snake_case
- Gli acronimi (SMS, AWS, ecc.) devono essere trattati come una singola parola
- ✅ CORRETTO: `send_sms.php`, `send_aws_email.php`, `send_whats_app.php`
- ❌ ERRATO: `sendSms.php`, `SendWhatsApp.php`

##### Struttura delle Chiavi

```php
return [
    'navigation' => [
        'label' => 'Nome della Funzionalità',
        'group' => 'Gruppo di Navigazione',
    ],
    'fields' => [
        'campo' => [
            'label' => 'Etichetta Campo',
            'placeholder' => 'Placeholder Campo',
            'helper_text' => 'Testo di aiuto',
        ],
    ],
    'actions' => [
        'azione' => [
            'label' => 'Etichetta Azione',
        ],
    ],
];
```

#### Conclusione

Il file `send_whats_app.php` e altri file simili nel modulo Notify seguono correttamente le convenzioni specifiche del modulo. Non è necessario modificare questi file per conformarsi alle convenzioni generali di <nome progetto>, poiché rappresentano un'eccezione documentata.

#### Riferimenti

- [Convenzioni Generali di Traduzione](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-rules-21528f35cd)
- [Convenzioni Specifiche del Modulo Notify](../../translation-conventions-2.md)
- [Regole per le Chiavi di Traduzione](../../../../Lang/docs/translation-keys-best-practices-2.md)


<a id="translation-standards-2-2662956f04"></a>

## Standard per le Traduzioni

Fonte `translation-standards-2.md`

Questo documento definisce gli standard e le best practices per la gestione delle traduzioni all'interno dei moduli di SaluteOra, con particolare attenzione al modulo Notify.

#### Struttura delle Cartelle

Le traduzioni devono essere organizzate nelle seguenti cartelle:

```
/Modules/[ModuleName]/lang/
  ├── en/                 # Traduzioni inglesi
  │   └── *.php           # File di traduzione inglesi
  └── it/                 # Traduzioni italiane
      └── *.php           # File di traduzione italiani
```

#### Convenzioni di Naming per i File di Traduzione

##### Regole Fondamentali

1. **Nomi in snake_case**: Tutti i file di traduzione devono utilizzare il formato `snake_case.php`
2. **Nomi Semantici**: I nomi devono riflettere il contesto o la risorsa a cui si riferiscono
3. **Nomi Coerenti**: Lo stesso file deve esistere in tutte le lingue supportate
4. **Evitare Acronimi nel Nome del File**: Scrivere per esteso (es. `send_aws_email.php` invece di `send_a_w_s_email.php`)

##### Esempi Corretti

✅ `send_sms.php` (non `send_s_m_s.php`)  
✅ `send_aws_email.php` (non `send_a_w_s_email.php`)  
✅ `send_whatsapp.php` (non `send_whats_app.php`)  

#### Struttura dei File di Traduzione

##### Formato Standard

```php
<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Nome Risorsa',
    ],
    'navigation' => [
        'name' => 'Nome nel Menu',
        'plural' => 'Nome Plurale',
        'group' => [
            'name' => 'Nome Gruppo',
            'description' => 'Descrizione del gruppo',
        ],
        'label' => 'Etichetta Menu',
        'icon' => 'icona-risorsa',
        'sort' => 50, // Ordine nel menu
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Campo',
            'placeholder' => 'Placeholder Campo',
            'helper_text' => 'Testo di aiuto',
        ],
        // Altri campi...
    ],
    'actions' => [
        'send' => 'Invia',
        'cancel' => 'Annulla',
        // Altre azioni...
    ],
    'messages' => [
        'success' => 'Operazione completata con successo',
        'error' => 'Si è verificato un errore',
        // Altri messaggi...
    ],
];
```

##### Regole per le Chiavi di Traduzione

1. **Struttura Gerarchica**: Utilizzare una struttura nidificata per organizzare le traduzioni
2. **Chiavi in snake_case**: Tutte le chiavi devono essere in `snake_case`
3. **Evitare Stringhe Piatte**: Non utilizzare un array piatto di traduzioni
4. **Consistenza tra Lingue**: Le stesse chiavi devono esistere in tutte le lingue

#### Utilizzo delle Traduzioni

##### In Filament

```php
// Corretto
protected static ?string $navigationLabel = null; // Usa il LangServiceProvider

// Errato
protected static ?string $navigationLabel = 'Invio SMS'; // Hardcoded
```

##### In Blade

```php
// Corretto
{{ __('notify::send_sms.fields.to.label') }}

// Errato
{{ __('notify::send_sms.to') }}
```

#### Gestione delle Traduzioni Mancanti

1. **Completezza**: Assicurarsi che tutte le chiavi esistano in tutte le lingue
2. **Fallback**: Configurare correttamente il fallback alla lingua predefinita
3. **Monitoraggio**: Implementare un sistema per identificare le traduzioni mancanti

#### Processo di Aggiornamento

1. **Sincronizzazione**: Mantenere sincronizzate le traduzioni tra le diverse lingue
2. **Revisione**: Rivedere periodicamente le traduzioni per consistenza e qualità
3. **Automazione**: Utilizzare strumenti per facilitare la gestione delle traduzioni

#### Errori Comuni da Evitare

1. **Nomi File Errati**: `send_s_m_s.php` invece di `send_sms.php`
2. **File Senza Nome**: `.php` (file senza nome)
3. **Traduzioni Incomplete**: File con solo alcune chiavi
4. **Inconsistenza tra Lingue**: File che esistono solo in alcune lingue
5. **Stringhe Hardcoded**: Testo hardcoded invece di utilizzare le traduzioni

#### Strumenti Utili

1. **Laravel Translation Manager**: Per gestire e sincronizzare le traduzioni
2. **Laravel Lang**: Per traduzioni comuni di Laravel
3. **Script Personalizzati**: Per verificare la completezza e consistenza delle traduzioni


<a id="translation-standards-progress-2-43899c7cea"></a>

## Progresso Standardizzazione Traduzioni

Fonte `translation-standards-progress-2.md`

#### Stato Attuale - 12/05/2025

##### Problemi Identificati

1. **Convenzioni di Naming Non Rispettate**
   - File `send_whats_app.php` utilizzava naming errato (WhatsApp separato da underscore)
   - La convenzione corretta richiede di trattare "WhatsApp" come un'unica parola in snake_case: `send_whatsapp.php`

2. **Elementi Strutturali Mancanti**
   - Analisi ha rivelato che 20 file di traduzione mancano della dichiarazione `declare(strict_types=1);`
   - Molti file non contengono la sezione `resource` obbligatoria
   - Le strutture gerarchiche sono spesso incomplete (mancano elementi come icon, sort, plural in navigation)

3. **File Problematici Identificati**
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_aws_email.php`
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/setting.php`
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/edit_mail_template.php`
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_netfun_sms.php`
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/notification_template.php`
   - E altri 15 file (elenco completo in appendice)

##### Correzioni Implementate

1. **Documentazione Standard**
   - Creato `/translation-file-naming-rules.md`
   - Creato `/translation-file-structure-guide-2.md`

2. **File Corretti**
   - Creato `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_whatsapp.php` con struttura corretta
   - Aggiornato `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_netfun_sms.php` con struttura completa
   - Rimosso il file con naming errato `send_whats_app.php`

##### Prossime Correzioni da Implementare

1. **File da Correggere Prioritariamente**
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_email.php`
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_sms.php`
   - `/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_telegram.php`

2. **Verifiche da Eseguire**
   - Analisi della cartella `/var/www/html/saluteora/laravel/Modules/Notify/lang/en/` per identificare problemi simili
   - Controllo dei riferimenti nel codice che potrebbero puntare ai vecchi file

#### Documentazione di Riferimento

1. **Standard di Traduzione**
   - [Regole Generali per le Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-rules-21528f35cd)
   - [Best Practices per le Traduzioni](../../../../Lang/docs/translation-keys-best-practices-2.md)

2. **Guide Specifiche per Notify**
   - [Convenzioni di Traduzione nel Modulo Notify](../../translation-conventions-2.md)
   - [Regole di Naming per i File di Traduzione](../reference/raccolta-funzionalita.md#translation-file-naming-rules-58402d1433)
   - [Guida alla Struttura dei File di Traduzione](../../translation-file-structure-guide-2.md)

#### Appendice: Elenco Completo dei File Non Conformi

```
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_aws_email.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/setting.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/edit_mail_template.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_netfun_sms.php (corretto)
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/notification_template.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/notify.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/contacts.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/test_smtp.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/log.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_sms.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/contact.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/slack_notification.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/template.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_push_notification.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/dashboard.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_whats_app.php (rimosso e sostituito)
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_firebase_push_notification.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_email.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/send_spatie_email.php
/var/www/html/saluteora/laravel/Modules/Notify/lang/it/create_mail_template.php
```


<a id="translation-standards-progress-1-c561aed9e9"></a>

## Progresso Standardizzazione Traduzioni

Fonte `translation-standards-progress-1.md`

#### Stato Attuale - 12/05/2025

##### Problemi Identificati

1. **Convenzioni di Naming Non Rispettate**
   - File `send_whats_app.php` utilizzava naming errato (WhatsApp separato da underscore)
   - La convenzione corretta richiede di trattare "WhatsApp" come un'unica parola in snake_case: `send_whatsapp.php`

2. **Elementi Strutturali Mancanti**
   - Analisi ha rivelato che 20 file di traduzione mancano della dichiarazione `declare(strict_types=1);`
   - Molti file non contengono la sezione `resource` obbligatoria
   - Le strutture gerarchiche sono spesso incomplete (mancano elementi come icon, sort, plural in navigation)

3. **File Problematici Identificati**
   - `Modules/Notify/lang/it/send_aws_email.php`
   - `Modules/Notify/lang/it/setting.php`
   - `Modules/Notify/lang/it/edit_mail_template.php`
   - `Modules/Notify/lang/it/send_netfun_sms.php`
   - `Modules/Notify/lang/it/notification_template.php`
   - E altri 15 file (elenco completo in appendice)

##### Correzioni Implementate

1. **Documentazione Standard**
   - Creato `Modules/Notify/docs/translation-file-naming-rules.md`
   - Creato `Modules/Notify/docs/translation-file-structure-guide-2.md`

2. **File Corretti**
   - Creato `Modules/Notify/lang/it/send_whatsapp.php` con struttura corretta
   - Aggiornato `Modules/Notify/lang/it/send_netfun_sms.php` con struttura completa
   - Rimosso il file con naming errato `send_whats_app.php`

##### Prossime Correzioni da Implementare

1. **File da Correggere Prioritariamente**
   - `Modules/Notify/lang/it/send_email.php`
   - `Modules/Notify/lang/it/send_sms.php`
   - `Modules/Notify/lang/it/send_telegram.php`

2. **Verifiche da Eseguire**
   - Analisi della cartella `Modules/Notify/lang/en/` per identificare problemi simili
   - Controllo dei riferimenti nel codice che potrebbero puntare ai vecchi file

#### Documentazione di Riferimento

1. **Standard di Traduzione**
   - [Regole Generali per le Traduzioni](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-rules-21528f35cd)
   - [Best Practices per le Traduzioni](../../../../Lang/docs/translation-keys-best-practices-2.md)

2. **Guide Specifiche per Notify**
   - [Convenzioni di Traduzione nel Modulo Notify](../../translation-conventions-2.md)
   - [Regole di Naming per i File di Traduzione](../reference/raccolta-funzionalita.md#translation-file-naming-rules-58402d1433)
   - [Guida alla Struttura dei File di Traduzione](../../translation-file-structure-guide-2.md)

#### Appendice: Elenco Completo dei File Non Conformi

```
Modules/Notify/lang/it/send_aws_email.php
Modules/Notify/lang/it/setting.php
Modules/Notify/lang/it/edit_mail_template.php
Modules/Notify/lang/it/send_netfun_sms.php (corretto)
Modules/Notify/lang/it/notification_template.php
Modules/Notify/lang/it/notify.php
Modules/Notify/lang/it/contacts.php
Modules/Notify/lang/it/test_smtp.php
Modules/Notify/lang/it/log.php
Modules/Notify/lang/it/send_sms.php
Modules/Notify/lang/it/contact.php
Modules/Notify/lang/it/slack_notification.php
Modules/Notify/lang/it/template.php
Modules/Notify/lang/it/send_push_notification.php
Modules/Notify/lang/it/dashboard.php
Modules/Notify/lang/it/send_whats_app.php (rimosso e sostituito)
Modules/Notify/lang/it/send_firebase_push_notification.php
Modules/Notify/lang/it/send_email.php
Modules/Notify/lang/it/send_spatie_email.php
Modules/Notify/lang/it/create_mail_template.php
```


<a id="translations-implementation-status-1-409a649a92"></a>

## Stato dell'Implementazione delle Traduzioni nel Modulo Notify

Fonte `translations-implementation-status-1.md`

#### Panoramica

Questo documento fornisce una panoramica completa dello stato attuale dell'implementazione delle traduzioni nel modulo Notify, identificando le convenzioni in uso, le discrepanze con le convenzioni generali di <nome progetto> e le azioni necessarie per garantire la coerenza.

#### Convenzioni Attuali nel Modulo Notify

##### Naming dei File

Il modulo Notify utilizza attualmente due pattern principali per i file di traduzione:

1. **File Funzionali**: Utilizzano il prefisso `send_` e descrivono funzionalità specifiche
   - Esempi: `send_whats_app.php`, `send_sms.php`, `send_email.php`

2. **File di Risorse**: Rappresentano risorse o entità del sistema
   - Esempi: `whatsapp.php`, `sms.php`, `email.php`

##### Struttura delle Chiavi

La struttura delle chiavi segue questo pattern:

```php
return [
    'navigation' => [
        'label' => 'Nome della Funzionalità',
        'group' => 'Gruppo di Navigazione',
    ],
    'fields' => [
        'campo' => [
            'label' => 'Etichetta Campo',
            'placeholder' => 'Placeholder Campo',
            'helper_text' => 'Testo di aiuto',
        ],
    ],
    'actions' => [
        'azione' => [
            'label' => 'Etichetta Azione',
        ],
    ],
];
```

#### Discrepanza con le Convenzioni Generali

Esiste una discrepanza tra le convenzioni utilizzate nel modulo Notify e le convenzioni generali di <nome progetto>:

1. **Convenzioni Generali (Modules/Lang/docs/translation-keys-rules.md)**:
   - Struttura gerarchica espansa senza chiavi come `.navigation`
   - Formato: `modulo::risorsa.fields.campo.label`
   - Nessun uso di chiavi in italiano

2. **Convenzioni del Modulo Notify**:
   - Uso esplicito della chiave `navigation`
   - File con prefisso `send_` in snake_case
   - Struttura specifica per le funzionalità di invio notifiche

#### Stato Attuale dei File di Traduzione

##### File con Chiave `.navigation`

Questi file utilizzano la chiave `.navigation` che è specifica del modulo Notify:

1. `send_whats_app.php`
2. `send_sms.php`
3. `send_email.php`
4. `send_telegram.php`
5. `send_push_notification.php`
6. `send_firebase_push_notification.php`
7. `send_aws_email.php`
8. `send_spatie_email.php`
9. `send_netfun_sms.php`
10. `send_email_parameters.php`

##### File con Struttura Standard

Questi file seguono una struttura più standard:

1. `whatsapp.php`
2. `sms.php`
3. `email.php`
4. `telegram.php`
5. `notification.php`
6. `template.php`
7. `channel.php`

#### Decisione di Implementazione

Dopo un'analisi approfondita, è stato determinato che:

1. **Le convenzioni specifiche del modulo Notify sono valide per questo modulo**
   - I file con prefisso `send_` e la struttura con chiave `navigation` sono intenzionali e necessari per il funzionamento del modulo

2. **Questa struttura rappresenta un'eccezione documentata alle convenzioni generali**
   - È importante mantenere questa struttura per garantire la compatibilità con il codice esistente

#### Azioni Intraprese

Per chiarire questa situazione e prevenire confusioni future, sono state intraprese le seguenti azioni:

1. **Documentazione Aggiornata**:
   - Creato il documento `translation-conventions-clarification-2.md` che spiega la discrepanza
   - Aggiornate le regole in `.windsurf/rules/translation-conventions-notify.md` e `.cursor/rules/translation-conventions-notify.md`

2. **Mantenimento della Struttura Esistente**:
   - I file di traduzione esistenti sono stati mantenuti con la loro struttura attuale
   - Non è necessario modificare questi file per conformarsi alle convenzioni generali

#### Prossimi Passi

Per garantire la coerenza futura, si raccomanda di:

1. **Seguire le Convenzioni Specifiche del Modulo**:
   - Quando si creano nuovi file di traduzione nel modulo Notify, seguire le convenzioni specifiche del modulo
   - Mantenere la coerenza con i file esistenti

2. **Documentare Chiaramente le Eccezioni**:
   - Continuare a documentare chiaramente le eccezioni alle convenzioni generali
   - Assicurarsi che tutti gli sviluppatori siano consapevoli di queste eccezioni

#### Collegamenti Correlati

- [Convenzioni di Traduzione nel Modulo Notify](../../translation-conventions-2.md)
- [Chiarimento sulle Convenzioni di Traduzione](../../translation-conventions-clarification-2.md)
- [Regole Generali per le Chiavi di Traduzione](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-rules-21528f35cd)
- [Best Practices per le Chiavi di Traduzione](../../../../Lang/docs/translation-keys-best-practices-2.md)

<a id="translations-implementation-status-2-ddb159d053"></a>

Variante `translations-implementation-status-2.md` di `translations-implementation-status-1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "translations implementation status"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "translations implementation status"
issues: []
discussions: []
~~~

</details>

> Questo documento fornisce una panoramica completa dello stato attuale dell'implementazione delle traduzioni nel modulo Notify, identificando le convenzioni in uso, le discrepanze con le convenzioni generali di SaluteOra e le azioni necessarie per garantire la coerenza.
>
> Esiste una discrepanza tra le convenzioni utilizzate nel modulo Notify e le convenzioni generali di SaluteOra:

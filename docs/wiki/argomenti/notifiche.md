---
title: "Notify · Notifiche"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, notifiche]
qmd: "Notify Notifiche"
---

# Notify · Notifiche

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Risoluzione Conflitti RecordNotification.php](#conflict-resolution-recordnotification-2-9a17d14135) · `conflict-resolution-recordnotification-2.md`
- [ECC audit operativo — Notify](#notify-ecc-audit-25879ec7e7) · `ecc/notify-ecc-audit.md` · stato review
- [Notify Module Documentation](#index-notify-module-documentation-77466d7a55) · `index-notify-module-documentation.md`
- [Analisi Modelli, Factory e Seeder - Modulo Notify](#modelli-factory-seeder-analisi-modulo-notify-61395983fe) · `modelli-factory-seeder-analisi-modulo-notify.md`
- [Implementazione dei Canali di Notifica](#notification-channels-implementation-1-9e92f50fe6) · `notification-channels-implementation-1.md`
- [Guida Completa ai Provider di Notifiche](#notification-providers-guide-1-fbe5519c7a) · `notification-providers-guide-1.md`
- [Implementazione di Notifiche Multi-Canale](#multi-channel-notifications-1-c19a3909fa) · `notifications/multi-channel-notifications-1.md`
- [Guida alle Traduzioni nel Modulo Notify](#notify-translation-guide-1-b296880c4e) · `notify-translation-guide-1.md`
- [Migrazione delle notifiche utente](#notifications-table-2-d2921ae19f) · `wiki/migrations/notifications-table-2.md`
- [notify-conflict-check-2026-04-21.deprecated](#notify-conflict-check-2-baa715b601) · `wiki/notify-conflict-check-2.md` · stato deprecated
- [notify-restore-2026-04-21.deprecated](#notify-restore-2-ff04ede910) · `wiki/notify-restore-2.md` · stato deprecated

<a id="conflict-resolution-recordnotification-2-9a17d14135"></a>

## Risoluzione Conflitti RecordNotification.php

Fonte `conflict-resolution-recordnotification-2.md`

#### Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/Notify/app/Notifications/RecordNotification.php`
**Linee**: 77-91
**Tipo**: Conflitto tra codice pulito e codice di debug

#### Descrizione del Conflitto
Il conflitto riguarda la logica nel metodo `toSms()` della classe RecordNotification:

##### Versione HEAD
```php
$email = new SpatieEmail($this->record, $this->slug);

$email=$email->mergeData($this->data);
```

##### Versione Branch
```php
$email = new SpatieEmail($this->record, $this->slug);
/*
dddx([
    'methods' => get_class_methods($email),
   // 'text' => $email->text(),
   'getHtmlLayout' => $email->getHtmlLayout(),

]);
*/
```

#### Analisi delle Differenze
- **HEAD**: Codice pulito che chiama `mergeData()` per unire i dati aggiuntivi
- **Branch**: Codice di debug commentato con `dddx()` per ispezionare l'oggetto email

#### Strategia di Risoluzione: Mantenere Versione HEAD

##### Motivazione
1. **Codice di produzione**: La versione HEAD contiene codice funzionale, non di debug
2. **Funzionalità completa**: `mergeData()` è necessario per unire i dati della notificazione
3. **Pulizia del codice**: Evitare codice di debug commentato nel codice di produzione
4. **Best practice**: Il codice di debug deve essere rimosso prima del commit
5. **Manutenibilità**: Codice pulito è più facile da mantenere e comprendere

##### Vantaggi della Versione HEAD
- Funzionalità completa con merge dei dati
- Codice pulito senza debug residuo
- Migliore performance (no codice commentato)
- Coerenza con le best practice di sviluppo

##### Implementazione
Rimuovere i marker di conflitto mantenendo la versione HEAD con la chiamata a `mergeData()`.

#### Codice Finale
```php
$email = new SpatieEmail($this->record, $this->slug);

$email=$email->mergeData($this->data);
```

#### Note Tecniche
- Il metodo `mergeData()` è essenziale per unire i dati aggiuntivi della notificazione
- Il codice di debug `dddx()` era probabilmente utilizzato per ispezionare l'oggetto email durante lo sviluppo
- Rimuovere il codice di debug migliora le performance e la leggibilità

#### Pattern Identificato
**Pattern**: Mantenere sempre codice funzionale pulito invece di codice di debug commentato

**Anti-pattern**: Lasciare codice di debug commentato nel codice di produzione

#### Impatto su Altri File
Verificare che:
- Il metodo `mergeData()` sia implementato correttamente nella classe SpatieEmail
- Non ci siano altre istanze di codice di debug `dddx()` nel modulo
- Le notificazioni SMS funzionino correttamente con i dati uniti

#### Collegamenti
- [Notify Module Documentation](../../README.md)
- [RecordNotification Implementation](../../notifications/record_notification.md)
- [SpatieEmail Integration](../reference/raccolta-conoscenza.md#spatie-email-usage-guide-01f7d8d548)
- [Root Conflict Resolution Guidelines](../../../../../project_docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*


<a id="notify-ecc-audit-25879ec7e7"></a>

## ECC audit operativo — Notify

Fonte `ecc/notify-ecc-audit.md` · stato review

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "ECC audit operativo — Notify"
type: ecc-audit
status: review
updated: 2026-11-16
module: Notify
qmd: "ECC audit Notify security-review laravel-verification verification-loop webhook policy NotificationLog"
~~~

</details>

#### Contratto PTVX

ECC non sostituisce AGENTS.md/BMAD. Ogni finding → story BMAD → lock → fix alla
causa → PHPStan + Pest (o skip documentato) → docs + `qmd update`.
Finding completi: [audit approfondito](../../bmad/audits/notify-audit.md).

#### Esito per skill ECC

| Skill | Esito | Evidenza |
|---|---|---|
| `security-review` | **2 P1 aperti** | `NotificationLogResource` senza policy (`Gate::getPolicyFor` = NONE); webhook `routes/api.php:17` token nel path, nessuna firma/throttle esplicito |
| `laravel-verification` | ok con riserve | route: 1 API; migration 37 additive; policy 11/11 con `NotifyBasePolicy`; `.up` orfani (10) |
| `clean-code` | ok | 0 Service, 0 `return true`, `strict_types` ovunque; 53 label literal da triage |
| `verification-loop` | PHPStan ok, Pest skip | PHPStan 0 errori (148 s); Pest non eseguibile (MySQL `10.100.200.53` irraggiungibile) |
| `tdd-workflow` | da fare | test regressione per P1-1 (`assertForbidden`) e P1-2 (401 token errato, 429 throttle, provider ignoto) |
| `documentation-sync` | fatto | questo pack + [indice](documentazione-e-agenti-1.md#00-index-f2ea291f2e) |

#### Checklist chiusura P1

- [ ] `NotificationLogPolicy` + test negativo ruolo senza permesso
- [ ] Webhook: firma/header, `throttle`, whitelist `provider`, limite dimensione
- [ ] Matrice capability canali; stub = eccezione esplicita
- [ ] Rimozione `.up` orfani (nuovo commit, forward-only)
- [ ] Pest verde in ambiente con DB testing

#### Anti-pattern vietati

- baseline/`@phpstan-ignore` senza motivazione; test svuotati per silenziare errori
- `migrate:fresh` / `RefreshDatabase` / `--force`
- docs con date o maiuscole nel nome file; UI o comportamenti inventati

#### Riferimenti

- [00-index](documentazione-e-agenti-1.md#00-index-f2ea291f2e) · [BMAD audit](../../bmad/audit.md) · [story](storie-aperte.md#0123-module-bmad-audit-e355ef7222)


<a id="index-notify-module-documentation-77466d7a55"></a>

## Notify Module Documentation

Fonte `index-notify-module-documentation.md`

Testo uguale o quasi a [Notify Module Documentation](documentazione-e-agenti-1.md#index-1-86e5d96613). Originale: `git cat-file -p 2ec8a058ac039bcc7a7a3a54535fde36fe38511e`.


<a id="modelli-factory-seeder-analisi-modulo-notify-61395983fe"></a>

## Analisi Modelli, Factory e Seeder - Modulo Notify

Fonte `modelli-factory-seeder-analisi-modulo-notify.md`

Testo uguale o quasi a [Analisi Modelli, Factory e Seeder - Modulo Notify](dati.md#modelli-factory-seeder-analisi-1-6ed8b681db). Originale: `git cat-file -p 7d6e9c491c4d85693dffb3f4b4c7e6f0d11f7177`.


<a id="notification-channels-implementation-1-9e92f50fe6"></a>

## Implementazione dei Canali di Notifica

Fonte `notification-channels-implementation-1.md`

Questo documento descrive l'architettura e l'implementazione dei canali di notifica nel progetto <nome progetto>, con particolare attenzione al pattern Factory utilizzato.

#### Architettura Generale

L'architettura dei canali di notifica segue un pattern coerente per tutti i tipi di comunicazione (SMS, WhatsApp, Telegram):

1. **Interfaccia comune**: Ogni tipo di comunicazione ha un'interfaccia dedicata
2. **DTO specifico**: Ogni tipo ha un DTO dedicato per i dati del messaggio
3. **Factory dedicata**: Ogni tipo ha una factory per la creazione delle azioni
4. **Canale di notifica**: Ogni tipo ha un canale per l'integrazione con Laravel
5. **Implementazioni per provider**: Ogni provider ha un'implementazione specifica

#### Componenti per Tipo di Comunicazione

##### SMS

- **Interfaccia**: `SmsActionInterface`
- **DTO**: `SmsData`
- **Factory**: `SmsActionFactory`
- **Canale**: `SmsChannel`
- **Azioni**: `SendSmsFactorSMSAction`, `SendTwilioSMSAction`, ecc.

##### WhatsApp

- **Interfaccia**: `WhatsAppProviderActionInterface`
- **DTO**: `WhatsAppData`
- **Factory**: `WhatsAppActionFactory`
- **Canale**: `WhatsAppChannel`
- **Azioni**: `SendTwilioWhatsAppAction`, `SendFacebookWhatsAppAction`, ecc.

##### Telegram

- **Interfaccia**: `TelegramProviderActionInterface`
- **DTO**: `TelegramData`
- **Factory**: `TelegramActionFactory`
- **Canale**: `TelegramChannel`
- **Azioni**: `SendOfficialTelegramAction`, `SendBotmanTelegramAction`, ecc.

#### Pattern Factory

Il pattern Factory è stato implementato per centralizzare la logica di selezione del driver e la creazione delle azioni:

```php
// SmsActionFactory.php
public function create(?string $driver = null): SmsActionInterface
{
    $driver = $driver ?? Config::get('sms.default', 'smsfactor');

    return match ($driver) {
        'smsfactor' => app(SendSmsFactorSMSAction::class),
        'twilio' => app(SendTwilioSMSAction::class),
        // altri driver...
    };
}
```

Questo pattern offre diversi vantaggi:
- **Separazione delle responsabilità**: Ogni componente ha una responsabilità chiara
- **Riutilizzabilità**: La factory può essere utilizzata in qualsiasi punto dell'applicazione
- **Testabilità**: I componenti possono essere testati isolatamente
- **Flessibilità**: È possibile selezionare dinamicamente il driver
- **Estensibilità**: Nuovi driver possono essere aggiunti facilmente

#### Utilizzo dei Canali di Notifica

##### Definizione della Notifica

```php
use Illuminate\Notifications\Notification;
use Modules\Notify\Channels\SmsChannel;
use Modules\Notify\Datas\SmsData;

class AppointmentReminder extends Notification
{
    public function via($notifiable)
    {
        return [SmsChannel::class];
    }

    public function toSms($notifiable)
    {
        return new SmsData(
            from: config('sms.from'),
            to: $notifiable->phone_number,
            body: "Promemoria: hai un appuntamento domani alle 15:00"
        );
    }
}
```

##### Invio della Notifica

```php
$user->notify(new AppointmentReminder());
```

##### Utilizzo Diretto delle Factory

```php
// In un controller
public function sendManualSms(SmsData $smsData, SmsActionFactory $factory)
{
    $action = $factory->create();
    return $action->execute($smsData);
}

// Con override del driver
public function sendEmergencySms(SmsData $smsData, SmsActionFactory $factory)
{
    $action = $factory->create('twilio'); // Usa sempre Twilio per messaggi urgenti
    return $action->execute($smsData);
}
```

#### Principi di Design

L'implementazione segue i principi SOLID:

1. **Single Responsibility Principle**: Ogni classe ha una sola responsabilità
2. **Open/Closed Principle**: Il sistema è aperto all'estensione ma chiuso alla modifica
3. **Liskov Substitution Principle**: Le implementazioni sono intercambiabili
4. **Interface Segregation Principle**: Le interfacce sono specifiche per ogni tipo
5. **Dependency Inversion Principle**: Le dipendenze sono verso astrazioni, non implementazioni

#### Considerazioni sulla Manutenibilità

L'architettura implementata facilita la manutenibilità:

1. **Coerenza**: Tutti i tipi di comunicazione seguono lo stesso pattern
2. **Modularità**: I componenti possono essere modificati indipendentemente
3. **Estensibilità**: Nuovi provider possono essere aggiunti facilmente
4. **Testabilità**: I componenti possono essere testati isolatamente

#### Regole per Future Implementazioni

1. **Interfacce**: Posizionare le interfacce in `Modules/Notify/app/Contracts/`
2. **DTO**: Posizionare i DTO in `Modules/Notify/app/Datas/`
3. **Factory**: Posizionare le factory in `Modules/Notify/app/Factories/`
4. **Canali**: Posizionare i canali in `Modules/Notify/app/Channels/`
5. **Azioni**: Posizionare le azioni in `Modules/Notify/app/Actions/{Tipo}/`
6. **Configurazioni**: Posizionare le configurazioni in `Modules/Notify/config/`

#### Conclusione

L'implementazione dei canali di notifica  segue un'architettura coerente e ben strutturata, basata sul pattern Factory. Questo approccio garantisce separazione delle responsabilità, riutilizzabilità, testabilità e manutenibilità, facilitando l'estensione del sistema con nuovi provider e tipi di comunicazione.

#### Collegamenti a Documentazione Correlata
- [Modulo di Notifica](../../index.md)
- [Panoramica dell'Architettura](architettura.md#architecture-b82bfe7e81)
- [Modelli di Email](email.md#email-templates-2-6097cf1611)
- [Implementazione SMS](sms.md#sms-implementation-2-6d46114bc3)
- [Risoluzione dei Problemi](../reference/raccolta-interfaccia.md#troubleshooting-4fdfa57f3f)


<a id="notification-providers-guide-1-fbe5519c7a"></a>

## Guida Completa ai Provider di Notifiche

Fonte `notification-providers-guide-1.md`

Questo documento fornisce una panoramica completa dell'architettura standardizzata per tutti i provider di notifiche supportati nel modulo Notify di <nome progetto>.

#### Principi Architetturali per Tutti i Provider

I seguenti principi si applicano a **tutti** i provider di notifiche (SMS, Email, WhatsApp):

1. **Struttura Directory Standardizzata**:
   - Interfacce: `/app/Contracts/`
   - Implementazioni: `/app/Actions/{Type}/`
   - Data Transfer Objects: `/app/Datas/`
   - Configurazioni: `/config/{type}.php`

2. **Nomenclatura Coerente**:
   - Interfacce: `{Type}ProviderActionInterface`
   - Azioni: `Send{Provider}{Type}Action`
   - DTO: `{Type}Data`

3. **Implementazione Interfacce**:
   - Ogni provider DEVE implementare l'interfaccia specifica
   - Ogni provider DEVE accettare il DTO appropriato nel metodo `execute()`

#### Panoramica dei Provider Supportati

| Tipo di Provider | Interfaccia | Directory Azioni | DTO |
|------------------|-------------|-----------------|-----|
| SMS | `SmsProviderActionInterface` | `/app/Actions/SMS/` | `SmsData` |
| Email | `EmailProviderActionInterface` | `/app/Actions/Email/` | `EmailData` |
| WhatsApp | `WhatsAppProviderActionInterface` | `/app/Actions/WhatsApp/` | `WhatsAppData` |

#### Implementazione Standardizzata

##### 1. Definizione dell'Interfaccia Provider

```php
// app/Contracts/{Type}ProviderActionInterface.php
namespace Modules\Notify\Contracts;

use Modules\Notify\Datas\{Type}Data;

interface {Type}ProviderActionInterface
{
    public function execute({Type}Data $data): array;
}
```

##### 2. Implementazione Provider

```php
// app/Actions/{Type}/Send{Provider}{Type}Action.php
namespace Modules\Notify\Actions\{Type};

use Modules\Notify\Contracts\{Type}ProviderActionInterface;
use Modules\Notify\Datas\{Type}Data;
use Spatie\QueueableAction\QueueableAction;

final class Send{Provider}{Type}Action implements {Type}ProviderActionInterface
{
    use QueueableAction;

    // Costruttore con configurazione

    // Metodo execute standardizzato
    public function execute({Type}Data $data): array
    {
        // Implementazione specifica del provider
    }
}
```

##### 3. Configurazione Provider

```php
// config/{type}.php
return [
    'default' => env('{TYPE}_PROVIDER', 'default_provider'),

    'providers' => [
        'provider1' => [
            // Configurazione specifica
        ],
        'provider2' => [
            // Configurazione specifica
        ],
    ],

    // Parametri globali
    'from' => env('{TYPE}_FROM'),
    'debug' => (bool) env('{TYPE}_DEBUG', false),
    'timeout' => (int) env('{TYPE}_TIMEOUT', 30),
];
```

##### 4. Canale di Notifica Laravel

```php
// app/Channels/{Type}Channel.php
namespace Modules\Notify\Channels;

use Illuminate\Notifications\Notification;
use Modules\Notify\Datas\{Type}Data;

class {Type}Channel
{
    public function send($notifiable, Notification $notification): ?array
    {
        // Recupero provider dalla configurazione
        // Esecuzione azione appropriata
    }
}
```

#### Flusso di Implementazione per Nuovi Provider

Quando si implementa un nuovo provider (es. WhatsApp, Push, ecc.):

1. **Creare l'Interfaccia** in `/app/Contracts/`
2. **Creare il DTO** in `/app/Datas/`
3. **Creare le Azioni Provider** in `/app/Actions/{Type}/`
4. **Creare la Configurazione** in `/config/{type}.php`
5. **Creare il Canale** in `/app/Channels/`
6. **Documentare** in `/docs/`

#### Conclusioni e Migliori Pratiche

1. **Consistenza Architetturale**: Mantenere la stessa struttura per tutti i provider
2. **Single Responsibility**: Ogni classe ha una responsabilità specifica
3. **Dependency Injection**: Utilizzare DI per configurazioni e dipendenze
4. **Testing**: Creare test per ogni provider e canale
5. **Documentazione**: Mantenere aggiornata la documentazione con nuovi provider

Per implementazioni specifiche, vedere i documenti:
- [provider-actions-architecture-2.md](../../provider-actions-architecture-2.md)
- [sms-actions-pattern-2.md](sms.md#sms-actions-pattern-2-0364996ec5)
- [whatsapp-provider-architecture-2.md](whatsapp-telegram-push.md#whatsapp-provider-architecture-2-a983ff1654)


<a id="multi-channel-notifications-1-c19a3909fa"></a>

## Implementazione di Notifiche Multi-Canale

Fonte `notifications/multi-channel-notifications-1.md`

Questa documentazione descrive come implementare correttamente notifiche multi-canale (email, SMS, Telegram) nel modulo Notify di <nome progetto>.
Questa documentazione descrive come implementare correttamente notifiche multi-canale (email, SMS, Telegram) nel modulo Notify di <nome progetto>.

#### Indice

- [Introduzione](#multi-channel-notifications-1-c19a3909fa-introduzione)
- [Architettura delle Notifiche](#multi-channel-notifications-1-c19a3909fa-architettura-delle-notifiche)
- [Implementazione Email](#multi-channel-notifications-1-c19a3909fa-implementazione-email)
- [Implementazione SMS](#multi-channel-notifications-1-c19a3909fa-implementazione-sms)
- [Implementazione Telegram](#multi-channel-notifications-1-c19a3909fa-implementazione-telegram)
- [Notifiche Multi-Canale](#multi-channel-notifications-1-c19a3909fa-notifiche-multi-canale)
- [Errori Comuni e Soluzioni](#multi-channel-notifications-1-c19a3909fa-errori-comuni-e-soluzioni)
- [Best Practices](#multi-channel-notifications-1-c19a3909fa-best-practices)

<a id="multi-channel-notifications-1-c19a3909fa-introduzione"></a>

#### Introduzione

<nome progetto> utilizza il sistema di notifiche di Laravel per inviare comunicazioni attraverso diversi canali. Ogni canale richiede un'implementazione specifica per garantire la corretta consegna dei messaggi.
<nome progetto> utilizza il sistema di notifiche di Laravel per inviare comunicazioni attraverso diversi canali. Ogni canale richiede un'implementazione specifica per garantire la corretta consegna dei messaggi.

<a id="multi-channel-notifications-1-c19a3909fa-architettura-delle-notifiche"></a>

#### Architettura delle Notifiche

##### Struttura Base

Tutte le classi di notifica devono:

1. Estendere `Illuminate\Notifications\Notification`
2. Implementare almeno un metodo `toXXX()` per ogni canale
3. Definire correttamente il metodo `via()`

```php
namespace Modules\Notify\Notifications;

use Illuminate\Notifications\Notification;

class RecordNotification extends Notification
{
    // Proprietà e costruttore

    public function via(object $notifiable): array
    {
        // Ritorna i canali di notifica
        return ['mail', 'sms', 'telegram'];
    }

    // Metodi per i vari canali
    public function toMail(object $notifiable) { /* ... */ }
    public function toSms(object $notifiable) { /* ... */ }
    public function toTelegram(object $notifiable) { /* ... */ }
}
```

<a id="multi-channel-notifications-1-c19a3909fa-implementazione-email"></a>

#### Implementazione Email

##### Utilizzo di Spatie TemplateMailable

Quando si utilizza `SpatieEmail` con le notifiche, è **fondamentale** impostare esplicitamente il destinatario:

```php
public function toMail($notifiable): SpatieEmail
{
    $email = new SpatieEmail($this->record, $this->slug);

    // IMPORTANTE: garantisci che ci sia sempre un destinatario
    if (method_exists($notifiable, 'routeNotificationFor')) {
        $email->to($notifiable->routeNotificationFor('mail'));
    }

    return $email;
}
```

##### Differenza tra MailMessage e TemplateMailable

**Laravel MailMessage**:
- Imposta automaticamente i destinatari basandosi sul `$notifiable`
- Utilizza una fluent API per costruire l'email

**Spatie TemplateMailable**:
- **Non imposta automaticamente i destinatari** dal `$notifiable`
- Utilizza template dal database per il contenuto
- Richiede impostazione esplicita del destinatario

<a id="multi-channel-notifications-1-c19a3909fa-implementazione-sms"></a>

#### Implementazione SMS

##### Configurazione Provider SMS

<nome progetto> supporta diversi provider SMS. La configurazione di base prevede:
<nome progetto> supporta diversi provider SMS. La configurazione di base prevede:

1. Installazione del provider scelto:
   ```bash
   composer require laravel-notification-channels/twilio
   ```

2. Configurazione in `config/services.php`:
   ```php
   'twilio' => [
       'account_sid' => env('TWILIO_ACCOUNT_SID'),
       'auth_token' => env('TWILIO_AUTH_TOKEN'),
       'from' => env('TWILIO_FROM_NUMBER'),
   ],
   ```

##### Implementazione Notifica SMS

```php
use NotificationChannels\Twilio\TwilioChannel;
use NotificationChannels\Twilio\TwilioSmsMessage;

// Nel metodo via()
public function via($notifiable)
{
    return ['mail', TwilioChannel::class];
}

// Metodo per SMS
public function toTwilio($notifiable)
{
    return (new TwilioSmsMessage())
        ->content("Il tuo appuntamento è confermato per il {$this->appointment->date}");
}
```

##### Configurazione Notifiable

Nelle classi Notifiable (es. User):

```php
public function routeNotificationForTwilio()
{
    return $this->phone_number; // Deve essere in formato E.164 (+39XXXXXXXXXX)
}
```

<a id="multi-channel-notifications-1-c19a3909fa-implementazione-telegram"></a>

#### Implementazione Telegram

##### Configurazione

1. Installazione:
   ```bash
   composer require laravel-notification-channels/telegram
   ```

2. Configurazione:
   ```php
   // config/services.php
   'telegram-bot-api' => [
       'token' => env('TELEGRAM_BOT_TOKEN'),
   ],
   ```

##### Implementazione

```php
use NotificationChannels\Telegram\TelegramChannel;
use NotificationChannels\Telegram\TelegramMessage;

// Nel metodo via()
public function via($notifiable)
{
    return ['mail', TelegramChannel::class];
}

// Metodo per Telegram
public function toTelegram($notifiable)
{
    return TelegramMessage::create()
        ->content("**Notifica Importante**\nIl tuo appuntamento è confermato.")
        ->button('Visualizza Dettagli', url('/appointments'));
}
```

<a id="multi-channel-notifications-1-c19a3909fa-notifiche-multi-canale"></a>

#### Notifiche Multi-Canale

##### Implementazione Completa

Una notifica multi-canale completa include:

```php
namespace Modules\Notify\Notifications;

use Illuminate\Notifications\Notification;
use NotificationChannels\Twilio\TwilioChannel;
use NotificationChannels\Twilio\TwilioSmsMessage;
use NotificationChannels\Telegram\TelegramChannel;
use NotificationChannels\Telegram\TelegramMessage;
use Modules\Notify\Emails\SpatieEmail;

class AppointmentNotification extends Notification
{
    protected $record;
    protected $slug;

    public function __construct($record, $slug)
    {
        $this->record = $record;
        $this->slug = $slug;
    }

    public function via($notifiable)
    {
        // Determina dinamicamente i canali basandosi sulle preferenze dell'utente
        $channels = ['mail'];

        if ($notifiable->sms_notifications_enabled) {
            $channels[] = TwilioChannel::class;
        }

        if ($notifiable->telegram_notifications_enabled) {
            $channels[] = TelegramChannel::class;
        }

        return $channels;
    }

    public function toMail($notifiable)
    {
        $email = new SpatieEmail($this->record, $this->slug);

        // IMPORTANTE: imposta esplicitamente il destinatario
        if (method_exists($notifiable, 'routeNotificationFor')) {
            $email->to($notifiable->routeNotificationFor('mail'));
        }

        return $email;
    }

    public function toTwilio($notifiable)
    {
        return (new TwilioSmsMessage())
            ->content("Notifica: {$this->record->title}");
    }

    public function toTelegram($notifiable)
    {
        return TelegramMessage::create()
            ->content("Il tuo appuntamento è confermato per il {$this->appointment->date}");
    }
}
```

#### Implementazione Netfun SMS

Netfun è un provider di SMS italiano che offre API per l'invio di messaggi SMS. Seguendo l'architettura di <nome progetto>, implementeremo l'integrazione con Netfun utilizzando Spatie Queueable Actions.
Netfun è un provider di SMS italiano che offre API per l'invio di messaggi SMS. Seguendo l'architettura di <nome progetto>, implementeremo l'integrazione con Netfun utilizzando Spatie Queueable Actions.

##### 1. Configurazione

Per prima cosa, aggiungiamo la configurazione nel file `config/sms.php`:

```php
// config/sms.php
return [
    // Altre configurazioni...

    'netfun' => [
        'username' => env('NETFUN_USERNAME'),
        'password' => env('NETFUN_PASSWORD'),
        'sender' => env('NETFUN_SENDER', '<nome progetto>'),
        'sender' => env('NETFUN_SENDER', '<nome progetto>'),
        'api_url' => env('NETFUN_API_URL', 'https://api.netfun.it/sms/v1/'),
    ],
];
```

Assicurati di aggiungere le corrispondenti variabili al tuo file `.env`:

```
NETFUN_USERNAME=your_username
NETFUN_PASSWORD=your_password
NETFUN_SENDER=<nome progetto>
NETFUN_SENDER=<nome progetto>
```

##### 2. Creazione della Queueable Action

Implementiamo una Queueable Action per l'invio SMS tramite Netfun:

```php
<?php

namespace Modules\Notify\Actions\SMS;

use Spatie\QueueableAction\QueueableAction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SendNetfunSMSAction
{
    use QueueableAction;

    protected string $username;
    protected string $password;
    protected string $sender;
    protected string $apiUrl;

    public function __construct()
    {
        $this->username = config('sms.netfun.username');
        $this->password = config('sms.netfun.password');
        $this->sender = config('sms.netfun.sender');
        $this->apiUrl = config('sms.netfun.api_url');
    }

    public function execute(string $to, string $message, array $options = [])
    {
        // Normalizza il numero di telefono (formato E.164)
        $to = $this->normalizePhoneNumber($to);

        // Genera un ID di riferimento univoco per il messaggio
        $reference = $options['reference'] ?? (string) Str::uuid();

        try {
            $response = Http::post($this->apiUrl, [
                'username' => $this->username,
                'password' => $this->password,
                'sender' => $options['sender'] ?? $this->sender,
                'recipient' => $to,
                'message' => $message,
                'reference' => $reference,
                // Altri parametri opzionali
                'date' => $options['scheduled_date'] ?? null, // Data pianificata di invio
            ]);

            if ($response->successful()) {
                $responseData = $response->json();

                Log::info('SMS Netfun inviato con successo', [
                    'to' => $to,
                    'reference' => $reference,
                    'message_id' => $responseData['message_id'] ?? null,
                ]);

                return [
                    'success' => true,
                    'message_id' => $responseData['message_id'] ?? null,
                    'reference' => $reference,
                ];
            } else {
                Log::warning('Errore invio SMS Netfun', [
                    'to' => $to,
                    'reference' => $reference,
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);

                return [
                    'success' => false,
                    'error' => $response->json()['message'] ?? 'Errore sconosciuto',
                    'reference' => $reference,
                ];
            }
        } catch (\Exception $e) {
            Log::error('Eccezione durante invio SMS Netfun', [
                'to' => $to,
                'reference' => $reference,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Normalizza il numero di telefono nel formato E.164
     *
     * @param string $phoneNumber
     * @return string
     */
    protected function normalizePhoneNumber(string $phoneNumber): string
    {
        // Rimuovi tutti i caratteri non numerici
        $digits = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Se il numero non inizia con '+' e non ha un prefisso internazionale,
        // aggiungi il prefisso italiano per default
        if (!Str::startsWith($phoneNumber, '+')) {
            // Se il numero inizia con '00', sostituisci con '+'
            if (Str::startsWith($digits, '00')) {
                $digits = '+' . substr($digits, 2);
            }
            // Se il numero inizia con '3' (cellulare italiano), aggiungi prefisso italiano
            elseif (Str::startsWith($digits, '3')) {
                $digits = '+39' . $digits;
            }
        }

        return $digits;
    }
}
```

##### 3. Creazione di un Message DTO

Creiamo un Data Transfer Object (DTO) per rappresentare un messaggio SMS Netfun:

```php
<?php

namespace Modules\Notify\Datas;

class NetfunSMSMessage
{
    public string $content;
    public ?string $sender = null;
    public ?string $reference = null;
    public ?string $scheduledDate = null;

    /**
     * Imposta il contenuto del messaggio
     *
     * @param string $content
     * @return $this
     */
    public function content(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    /**
     * Imposta il mittente del messaggio
     *
     * @param string $sender
     * @return $this
     */
    public function from(string $sender): self
    {
        $this->sender = $sender;
        return $this;
    }

    /**
     * Imposta un riferimento personalizzato
     *
     * @param string $reference
     * @return $this
     */
    public function reference(string $reference): self
    {
        $this->reference = $reference;
        return $this;
    }

    /**
     * Pianifica l'invio del messaggio
     *
     * @param string $date Formato: 'Y-m-d H:i:s'
     * @return $this
     */
    public function scheduleFor(string $date): self
    {
        $this->scheduledDate = $date;
        return $this;
    }

    /**
     * Converte l'oggetto in array di opzioni
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'sender' => $this->sender,
            'reference' => $this->reference,
            'scheduled_date' => $this->scheduledDate,
        ];
    }
}
```

##### 4. Creazione del Channel Netfun

Implementiamo un Channel personalizzato per Netfun che utilizza la nostra Queueable Action:

```php
<?php

namespace Modules\Notify\Channels;

use Illuminate\Notifications\Notification;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;
use Modules\Notify\Datas\NetfunSMSMessage;

class NetfunChannel
{
    protected SendNetfunSMSAction $sendSMSAction;

    public function __construct(SendNetfunSMSAction $sendSMSAction)
    {
        $this->sendSMSAction = $sendSMSAction;
    }

    /**
     * Invia la notifica tramite Netfun SMS
     *
     * @param mixed $notifiable
     * @param \Illuminate\Notifications\Notification $notification
     * @return array|null
     */
    public function send($notifiable, Notification $notification)
    {
        // Ottieni il numero di telefono dal Notifiable
        if (!$to = $notifiable->routeNotificationForNetfun($notification)) {
            return null;
        }

        // Ottieni il messaggio dalla notifica
        $message = $notification->toNetfun($notifiable);

        if (!$message instanceof NetfunSMSMessage) {
            throw new \Exception('Il metodo toNetfun() deve restituire un\'istanza di NetfunSMSMessage');
        }

        // Esegui l'invio tramite la Queueable Action
        // L'esecuzione avverrà in modo asincrono (in background)
        return $this->sendSMSAction
            ->onQueue('sms') // Esegui sulla coda 'sms'
            ->execute(
                $to,
                $message->content,
                $message->toArray()
            );
    }
}
```

##### 5. Metodo Necessario nel Notifiable (es. User Model)

```php
<?php

namespace Modules\User\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // ... altri metodi e proprietà

    /**
     * Restituisce il numero di telefono per invio notifiche Netfun
     *
     * @param \Illuminate\Notifications\Notification $notification
     * @return string|null
     */
    public function routeNotificationForNetfun($notification)
    {
        return $this->phone_number; // Dovrebbe essere in formato E.164
    }
}
```

##### 6. Utilizzo nella Notification

Ora possiamo utilizzare il canale Netfun nelle nostre notifiche:

```php
<?php

namespace Modules\Notify\Notifications;

use Illuminate\Notifications\Notification;
use Modules\Notify\Channels\NetfunChannel;
use Modules\Notify\Datas\NetfunSMSMessage;

class AppointmentReminder extends Notification
{
    protected $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Definisci i canali su cui inviare la notifica
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', NetfunChannel::class];
    }

    /**
     * Formatta il messaggio per il canale Netfun
     *
     * @param mixed $notifiable
     * @return \Modules\Notify\Datas\NetfunSMSMessage
     */
    public function toNetfun($notifiable)
    {
        $date = $this->appointment->date->format('d/m/Y H:i');

        return (new NetfunSMSMessage())
            ->content("Gentile {$notifiable->first_name}, le ricordiamo il suo appuntamento del {$date}. <nome progetto>.")
            ->content("Gentile {$notifiable->first_name}, le ricordiamo il suo appuntamento del {$date}. <nome progetto>.")
            ->reference('app_' . $this->appointment->id);
    }

    // Altri metodi per altri canali (mail, ecc.)
}
```

##### 7. Test dell'Implementazione

Per testare l'invio di un SMS tramite Netfun con la nostra implementazione:

```php
<?php

namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Modules\User\Models\User;
use Modules\Notify\Datas\NetfunSMSMessage;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;

class NetfunSMSTest extends TestCase
{
    use DatabaseTransactions;

    public function testSendSMS()
    {
        // Mock della risposta HTTP
        Http::fake([
            'api.netfun.it/*' => Http::response([
                'success' => true,
                'message_id' => '123456789',
            ], 200),
        ]);

        $user = User::factory()->create([
            'phone_number' => '+393401234567',
        ]);

        $action = app(SendNetfunSMSAction::class);

        $message = (new NetfunSMSMessage())
            ->content('Test SMS da <nome progetto>')
            ->content('Test SMS da <nome progetto>')
            ->reference('test_123');

        $result = $action->execute(
            $user->phone_number,
            $message->content,
            $message->toArray()
        );

        $this->assertTrue($result['success']);
        $this->assertEquals('123456789', $result['message_id']);
    }
}
```

##### 8. Invio Personalizzato con Queue

Puoi anche utilizzare la Queueable Action direttamente nei tuoi controller o service:

```php
<?php

namespace Modules\Appointment\Controllers;

use Illuminate\Http\Request;
use Modules\Notify\Datas\NetfunSMSMessage;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;
use Modules\Appointment\Models\Appointment;

class AppointmentReminderController extends Controller
{
    public function sendReminder(Request $request, Appointment $appointment)
    {
        $sendSMSAction = app(SendNetfunSMSAction::class);

        $message = (new NetfunSMSMessage())
            ->content("Gentile {$appointment->patient->first_name}, le ricordiamo il suo appuntamento del {$appointment->date->format('d/m/Y H:i')}. <nome progetto>.")
            ->content("Gentile {$appointment->patient->first_name}, le ricordiamo il suo appuntamento del {$appointment->date->format('d/m/Y H:i')}. <nome progetto>.")
            ->reference('app_' . $appointment->id);

        // Esecuzione asincrona
        $sendSMSAction->onQueue('sms')
            ->execute(
                $appointment->patient->phone_number,
                $message->content,
                $message->toArray()
            );

        return response()->json([
            'message' => 'Promemoria inviato con successo',
        ]);
    }
}
```

Utilizzando questa architettura basata su Queueable Actions, otteniamo diversi vantaggi:

1. **Esecuzione asincrona** semplicemente chiamando `->onQueue('sms')`
2. **Migliore testabilità** delle singole componenti
3. **Riutilizzo** del codice in diversi contesti (notifiche, controller, command, ecc.)
4. **Chiarezza architetturale** con componenti a singola responsabilità
            ->content("**{$this->record->title}**\n{$this->record->description}");
    }
}
```

### Invio di Notifiche On-Demand

Per inviare notifiche a destinatari che non sono models Notifiable:

```php
Notification::route('mail', 'esempio@example.com')
    ->route('twilio', '+39XXXXXXXXXX')  // Numero in formato E.164
    ->route('telegram', '123456789')    // Chat ID Telegram
    ->notify(new AppointmentNotification($record, 'appointment-confirm'));
```

<a id="multi-channel-notifications-1-c19a3909fa-errori-comuni-e-soluzioni"></a>

#### Errori Comuni e Soluzioni

##### 1. "An email must have a To, Cc, or Bcc header"

**Causa**: Quando si usa `SpatieEmail` nelle notifiche, non viene impostato automaticamente il destinatario.

**Soluzione**: Impostare esplicitamente il destinatario:
```php
$email = new SpatieEmail($this->record, $this->slug);
$email->to($notifiable->routeNotificationFor('mail'));
return $email;
```

##### 2. Errori di formattazione numeri telefonici

**Causa**: I provider SMS richiedono numeri in formato E.164 (+39XXXXXXXXXX).

**Soluzione**: Formattare correttamente i numeri:
```php
public function routeNotificationForTwilio()
{
    // Aggiungi il prefisso +39 se mancante
    $phone = $this->phone;
    if (!str_starts_with($phone, '+')) {
        $phone = '+39' . ltrim($phone, '0');
    }
    return $phone;
}
```

##### 3. Errori di autenticazione API

**Causa**: Credenziali mancanti o errate per i servizi esterni.

**Soluzione**: Verificare la presenza di tutte le variabili d'ambiente:
```bash

# .env
TWILIO_ACCOUNT_SID=AC123...
TWILIO_AUTH_TOKEN=abc123...
TWILIO_FROM_NUMBER=+39XXXXXXXXXX
TELEGRAM_BOT_TOKEN=12345:ABC...
```

<a id="multi-channel-notifications-1-c19a3909fa-best-practices"></a>

#### Best Practices

1. **Utilizza le Code**: Implementa `ShouldQueue` per non bloccare l'applicazione.

2. **Gestisci Preferenze Utente**: Permetti agli utenti di scegliere quali canali utilizzare.

3. **Fallback Automatico**: Implementa logica di fallback (se l'email fallisce, prova SMS).

4. **Logging**: Registra sempre successi e fallimenti delle notifiche.

5. **Test di Integrazione**: Crea test dedicati per ogni canale di notifica.

6. **Validazione Input**: Valida sempre email e numeri di telefono prima dell'invio.

7. **GDPR Compliance**: Includi link per disattivare le notifiche.

8. **Rate Limiting**: Implementa limiti per evitare spam accidentali.

#### Collegamenti alla Documentazione Correlata

- [notifications-implementation-guide-2.md](../../notifications/notifications-implementation-guide-2.md)
- [sms-provider-configuration-2.md](sms.md#sms-provider-configuration-2-a91cc57481)
- [telegram-notifications-guide-2.md](../../notifications/telegram-notifications-guide-2.md)


<a id="notify-translation-guide-1-b296880c4e"></a>

## Guida alle Traduzioni nel Modulo Notify

Fonte `notify-translation-guide-1.md`

#### Introduzione

Questo documento fornisce una guida completa e dettagliata per la gestione delle traduzioni nel modulo Notify di <nome progetto>. Il modulo Notify segue convenzioni specifiche che rappresentano un'eccezione documentata alle convenzioni generali di <nome progetto>.

#### Struttura dei File di Traduzione

##### Tipi di File

Nel modulo Notify, esistono due tipi principali di file di traduzione:

1. **File Funzionali**: Descrivono funzionalità specifiche e utilizzano il prefisso `send_`
   - Esempi: `send_sms.php`, `send_whatsapp.php`, `send_email.php`
   - Questi file contengono traduzioni relative a funzionalità di invio di notifiche

2. **File di Risorse**: Rappresentano risorse o entità del sistema
   - Esempi: `sms.php`, `whatsapp.php`, `email.php`
   - Questi file contengono traduzioni relative a entità o risorse specifiche

##### Naming dei File

- I nomi dei file devono essere in snake_case
- Gli acronimi (SMS, AWS, ecc.) devono essere trattati come una singola parola
- ✅ CORRETTO: `send_sms.php`, `send_aws_email.php`, `send_whats_app.php`
- ❌ ERRATO: `sendSms.php`, `SendWhatsApp.php`

#### Struttura delle Chiavi

La struttura delle chiavi nei file di traduzione del modulo Notify segue questo pattern:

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
            'description' => 'Descrizione del campo',
        ],
    ],
    'actions' => [
        'azione' => [
            'label' => 'Etichetta Azione',
        ],
    ],
];
```

##### Chiavi Principali

1. **navigation**: Contiene informazioni sulla navigazione
   - `label`: Nome visualizzato nella navigazione
   - `group`: Gruppo di navigazione a cui appartiene

2. **fields**: Contiene informazioni sui campi
   - `campo`: Nome del campo (es. `to`, `message`, `driver`)
     - `label`: Etichetta del campo
     - `placeholder`: Testo di placeholder
     - `helper_text`: Testo di aiuto
     - `description`: Descrizione del campo

3. **actions**: Contiene informazioni sulle azioni
   - `azione`: Nome dell'azione (es. `send`, `cancel`)
     - `label`: Etichetta dell'azione

#### Esempi Pratici

##### Esempio 1: File Funzionale (`send_sms.php`)

```php
<?php

return [
    'navigation' => [
        'label' => 'Invio SMS',
        'group' => 'Notifiche',
    ],
    'fields' => [
        'driver' => [
            'label' => 'Driver',
            'placeholder' => 'Seleziona driver',
            'helper_text' => 'Il driver da utilizzare per l\'invio',
            'description' => 'Driver per l\'invio degli SMS',
        ],
        'message' => [
            'label' => 'Messaggio',
            'placeholder' => 'Inserisci il messaggio',
            'helper_text' => 'Il contenuto del messaggio da inviare',
            'description' => 'Contenuto del messaggio SMS',
        ],
        'to' => [
            'label' => 'Destinatario',
            'placeholder' => 'Inserisci il numero del destinatario',
            'helper_text' => 'Il numero di telefono del destinatario',
            'description' => 'Numero di telefono del destinatario',
        ],
    ],
    'actions' => [
        'send' => [
            'label' => 'Invia SMS',
        ],
        'cancel' => [
            'label' => 'Annulla',
        ],
    ],
];
```

##### Esempio 2: File di Risorsa (`sms.php`)

```php
<?php

return [
    'navigation' => [
        'label' => 'SMS',
        'group' => 'Notifiche',
    ],
    'fields' => [
        'status' => [
            'label' => 'Stato',
            'placeholder' => 'Stato',
            'helper_text' => 'Stato dell\'SMS',
            'description' => 'Stato corrente dell\'SMS',
        ],
        'sent_at' => [
            'label' => 'Data invio',
            'placeholder' => 'Data invio',
            'helper_text' => 'Data e ora di invio dell\'SMS',
            'description' => 'Data e ora di invio dell\'SMS',
        ],
    ],
];
```

#### Eccezione alle Convenzioni Generali

È importante notare che questa struttura rappresenta un'eccezione documentata alle convenzioni generali di <nome progetto>. Mentre le convenzioni generali (descritte in `Modules/Lang/docs/translation-keys-rules.md`) prevedono una struttura gerarchica espansa senza chiavi come `.navigation`, il modulo Notify utilizza intenzionalmente questa struttura specifica.

##### Motivazione dell'Eccezione

Questa eccezione è stata implementata per:

1. **Compatibilità con il codice esistente**: Il modulo Notify è stato sviluppato con questa struttura specifica
2. **Coerenza interna**: Tutti i file di traduzione nel modulo Notify seguono questa struttura
3. **Funzionalità specifiche**: Le funzionalità di invio notifiche richiedono una struttura specifica per le traduzioni

#### Best Practices

1. **Coerenza**: Mantenere la coerenza con i file esistenti nel modulo Notify
2. **Completezza**: Includere tutte le chiavi necessarie per ogni campo o azione
3. **Chiarezza**: Utilizzare nomi descrittivi per le chiavi
4. **Documentazione**: Documentare chiaramente qualsiasi eccezione o caso particolare

#### Verifica delle Traduzioni

Per verificare che le traduzioni siano correttamente implementate, è possibile utilizzare il seguente comando Artisan:

```bash
php artisan lang:check --module=Notify
```

Questo comando verificherà che tutte le chiavi di traduzione necessarie siano presenti in tutti i file di traduzione.

#### Collegamenti Correlati

- [Convenzioni di Traduzione nel Modulo Notify](../../translation-conventions-2.md)
- [Chiarimento sulle Convenzioni di Traduzione](../../translation-conventions-clarification-2.md)
- [Regole Generali per le Chiavi di Traduzione](../../../../Lang/docs/wiki/reference/raccolta-funzionalita-parte-c.md#translation-keys-rules-21528f35cd)
- [Best Practices per le Chiavi di Traduzione](../../../../Lang/docs/translation-keys-best-practices-2.md)
- [Standard per le Traduzioni ](traduzioni.md#translation-standards-2-2662956f04)


<a id="notifications-table-2-d2921ae19f"></a>

## Migrazione delle notifiche utente

Fonte `wiki/migrations/notifications-table-2.md`

La [migrazione utente](../../../database/migrations/2026_06_10_134000_create_notifications_table.php)
usa `XotBaseMigration` e il modello `Modules\User\Models\Notification`.
Il database fisico dipende dalla configurazione della connessione `user`.
Per il pannello e gli aggiornamenti fare riferimento al
[contratto dei destinatari](../concepts/notifications-database-contract.md).


<a id="notify-conflict-check-2-baa715b601"></a>

## notify-conflict-check-2026-04-21.deprecated

Fonte `wiki/notify-conflict-check-2.md` · stato deprecated

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "notify-conflict-check-2026-04-21.deprecated"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-11-23
qmd: "notify-conflict-check-2026-04-21.deprecated deprecated"
status: deprecated
related:
  - "./agents-2.md"
  - "./bmad-method.md"
  - "./index.md"
  - "./log.md"
  - "./notify-conflict-check-1.md"
  - "reference/raccolta-conoscenza.md#notify-conflict-check-ddad6f1993"
  - "./notify-restore-2.md"
  - "./notify-restore-1.md"
~~~

</details>

> Questo file è stato rinominato in [notify-conflict-check-.deprecated.md](../notify-conflict-check-.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.


<a id="notify-restore-2-ff04ede910"></a>

## notify-restore-2026-04-21.deprecated

Fonte `wiki/notify-restore-2.md` · stato deprecated

<details><summary>Metadati della fonte</summary>

~~~yaml
issues: []
discussions: []
title: "notify-restore-2026-04-21.deprecated"
type: concept
tags: [deprecated]
created: 2026-07-14
updated: 2026-11-23
qmd: "notify-restore-2026-04-21.deprecated deprecated"
status: deprecated
related:
  - "./agents-2.md"
  - "./bmad-method.md"
  - "./index.md"
  - "./log.md"
  - "./notify-conflict-check-2.md"
  - "./notify-conflict-check-1.md"
  - "reference/raccolta-conoscenza.md#notify-conflict-check-ddad6f1993"
  - "./notify-restore-1.md"
~~~

</details>

> Questo file è stato rinominato in [notify-restore-.deprecated.md](../notify-restore-.deprecated.md). Non aggiungere date nel filename; usare `created/updated` nel front matter.

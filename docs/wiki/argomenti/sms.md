---
title: "Notify · SMS"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, sms]
qmd: "Notify SMS"
---

# Notify · SMS

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Risoluzione Conflitti SendSmsPage.php](#conflict-resolution-sendsmspage-2-9c141bbc88) · `conflict-resolution-sendsmspage-2.md`
- [Risoluzione Conflitti SmsChannel.php](#conflict-resolution-smschannel-2-9f8ff094be) · `conflict-resolution-smschannel-2.md`
- [Risoluzione Conflitto SmsDriverEnum](#conflict-resolution-smsdriverenum-2-66eec73a78) · `conflict-resolution-smsdriverenum-2.md`
- [Aggiornamenti a SendNetfunSMSAction](#netfun-action-updates-2-ac4435afc0) · `netfun-action-updates-2.md`
- [Requisiti di Configurazione per Netfun SMS](#netfun-config-requirements-2-1351e2622e) · `netfun-config-requirements-2.md`
- [Esempi Pratici Netfun](#netfun-examples-2-12de82a03e) · `netfun-examples-2.md`
- [Implementazione SMS : Guida Dettagliata](#sms-implementation-details-1-3e66c32636) · `notifications/sms-implementation-details-1.md`
- [Configurazione Provider SMS per le Notifiche](#sms-provider-configuration-1-0c31ac420b) · `notifications/sms-provider-configuration-1.md`
- [Risoluzione dinamica vs match esplicito in SmsActionFactory](#sms-action-factory-resolution-2-07b70052b9) · `sms-action-factory-resolution-2.md`
- [Pattern per le Azioni SMS](#sms-actions-pattern-2-0364996ec5) · `sms-actions-pattern-2.md`
- [Struttura della Configurazione SMS](#sms-config-structure-1-a305e3716b) · `sms-config-structure-1.md`
- [Pattern di Accesso alla Configurazione SMS](#sms-configuration-access-pattern-1-2046ce1f61) · `sms-configuration-access-pattern-1.md`
  - variante [`sms-configuration-access-pattern-2.md`](#sms-configuration-access-pattern-2-cd914345a4)
- [SmsFactorData Implementation Summary](#sms-factor-data-implementation-2-acd490a1ab) · `sms-factor-data-implementation-2.md`
- [Parametri a Livello di Root vs Specifici per Provider nella Configurazione SMS](#sms-global-vs-specific-params-2-75530dd7d5) · `sms-global-vs-specific-params-2.md`
- [Implementazione SMS in Laravel](#sms-implementation-2-6d46114bc3) · `sms-implementation-2.md`
- [Integrazione Netfun SMS Channel in Laravel](#sms-netfun-channel-2-db9a65ccaf) · `sms-netfun-channel-2.md`
  - variante [`sms-netfun-channel-1.md`](#sms-netfun-channel-1-74e39da419)
- [Architettura dei Provider SMS](#sms-provider-architecture-2-633be2af2a) · `sms-provider-architecture-2.md`
- [Configurazione Corretta dei Provider SMS](#sms-provider-configuration-2-a91cc57481) · `sms-provider-configuration-2.md`
- [Best Practices per la Configurazione dei Provider SMS](#sms-provider-configuration-best-practices-2-13403d5651) · `sms-provider-configuration-best-practices-2.md`
  - variante [`sms-provider-configuration-best-practices-1.md`](#sms-provider-configuration-best-practices-1-40ec766c66)
- [Troubleshooting SMS](#sms-troubleshooting-2-395b2ba220) · `sms-troubleshooting-2.md`

<a id="conflict-resolution-sendsmspage-2-9c141bbc88"></a>

## Risoluzione Conflitti SendSmsPage.php

Fonte `conflict-resolution-sendsmspage-2.md`

#### Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendSmsPage.php`
**Linee**: 10-13, 20-23
**Tipo**: Conflitto di import delle classi

#### Descrizione del Conflitto
Il conflitto riguarda gli import di due classi nel file SendSmsPage.php:

##### Conflitto 1 - Import Webmozart\Assert\Assert
**Versione HEAD**: Include `use Webmozart\Assert\Assert;`
**Versione Branch**: Non include l'import

##### Conflitto 2 - Import MailTemplate
**Versione HEAD**: Include `use Modules\Notify\Models\MailTemplate;`
**Versione Branch**: Non include l'import

#### Analisi delle Differenze
- **HEAD**: Include import per `Webmozart\Assert\Assert` e `MailTemplate`
- **Branch**: Non include questi import

#### Strategia di Risoluzione: Mantenere Versione HEAD

##### Motivazione
1. **Funzionalità completa**: Gli import sono necessari per il corretto funzionamento della pagina
2. **Validazione robusta**: `Webmozart\Assert\Assert` fornisce validazione runtime robusta
3. **Integrazione MailTemplate**: L'import di `MailTemplate` è necessario per l'integrazione con i template email
4. **Best practice**: Mantenere tutti gli import necessari per evitare errori runtime
5. **Coerenza architetturale**: Gli import riflettono le dipendenze effettive del codice

##### Vantaggi della Versione HEAD
- Validazione runtime con Webmozart Assert
- Accesso completo ai modelli MailTemplate
- Prevenzione di errori "Class not found"
- Codice più robusto e sicuro

##### Implementazione
Rimuovere i marker di conflitto mantenendo entrambi gli import della versione HEAD.

#### Codice Finale
```php
use Webmozart\Assert\Assert;
// Altri import...
use Modules\Notify\Models\MailTemplate;
```

#### Note Tecniche
- `Webmozart\Assert\Assert` è utilizzato per validazione runtime dei parametri
- `MailTemplate` è necessario per l'integrazione con i template di notifica
- Entrambi gli import sono essenziali per il corretto funzionamento della pagina di test SMS

#### Pattern Identificato
**Pattern**: Mantenere sempre tutti gli import necessari per le dipendenze effettive del codice

**Anti-pattern**: Rimuovere import che potrebbero essere utilizzati nel codice, causando errori runtime

#### Impatto su Altri File
Verificare che:
- Le classi importate siano effettivamente utilizzate nel codice
- Non ci siano import duplicati o conflittuali
- Altri file di test SMS abbiano import simili per coerenza

#### Collegamenti
- [Notify Module Documentation](../../README.md)
- [SMS Testing Guide](../../sms/testing.md)
- [MailTemplate Integration](email.md#mail-templates-structure-2-a9dbf1647d)
- [Root Conflict Resolution Guidelines](../../../../../project_docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*


<a id="conflict-resolution-smschannel-2-9f8ff094be"></a>

## Risoluzione Conflitti SmsChannel.php

Fonte `conflict-resolution-smschannel-2.md`

#### Contesto del Conflitto
**File**: `/var/www/html/ptvx/laravel/Modules/Notify/app/Channels/SmsChannel.php`
**Linee**: 55-58
**Tipo**: Conflitto di formattazione (riga vuota aggiuntiva)

#### Descrizione del Conflitto
Il conflitto è molto semplice e riguarda solo la presenza di una riga vuota aggiuntiva:

##### Versione HEAD
```php
$action = $this->factory->create();
        
return $action->execute($smsData);
```

##### Versione Branch
```php
$action = $this->factory->create();

return $action->execute($smsData);
```

#### Analisi delle Differenze
- **HEAD**: Mantiene una riga vuota aggiuntiva dopo `$this->factory->create()`
- **Branch**: Ha solo una riga vuota standard

#### Strategia di Risoluzione: Mantenere Versione HEAD

##### Motivazione
1. **Coerenza con stile esistente**: La versione HEAD mantiene uno stile di spaziatura più consistente
2. **Leggibilità**: La riga vuota aggiuntiva migliora la separazione visiva tra creazione e esecuzione
3. **Minimo impatto**: È solo una questione di formattazione, non di logica
4. **Principio conservativo**: In caso di dubbio su formattazione, mantenere la versione HEAD

##### Implementazione
Rimuovere i marker di conflitto mantenendo la versione HEAD con la riga vuota aggiuntiva.

#### Codice Finale
```php
$action = $this->factory->create();
        
return $action->execute($smsData);
```

#### Note Tecniche
- Nessun impatto sulla funzionalità
- Nessun impatto su PHPStan o analisi statica
- Solo miglioramento della leggibilità del codice

#### Collegamenti
- [Notify Module Documentation](../../README.md)
- [SMS Channel Architecture](../reference/raccolta-architettura.md#sms-channel-action-resolution-274c06228c)
- [Root Conflict Resolution Guidelines](../../../../../project_docs/conflict-resolution-guidelines.md)

*Ultimo aggiornamento: giugno 2025*


<a id="conflict-resolution-smsdriverenum-2-66eec73a78"></a>

## Risoluzione Conflitto SmsDriverEnum

Fonte `conflict-resolution-smsdriverenum-2.md`

#### Problema Identificato

Il file `Modules/Notify/app/Enums/SmsDriverEnum.php` presenta conflitti Git complessi relativi a:

1. **Linea 6**: Import di interfacce Filament vs nessun import
2. **Linea 20**: Implementazione di interfacce vs implementazione base
3. **Linea 30**: Metodi di interfaccia vs metodi statici
4. **Linea 34**: Trait TransTrait vs implementazione manuale

#### Analisi del Conflitto

##### Conflitto 1 (Linea 6) - Import Interfacce
```php
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

```

##### Conflitto 2 (Linea 20) - Implementazione Interfacce
```php
enum SmsDriverEnum: string implements HasLabel, HasIcon, HasColor
{
    use TransTrait;
enum SmsDriverEnum: string
{
```

##### Conflitto 3 (Linea 30) - Metodi vs Metodi Statici
```php
    public function getLabel(): string
    {
        return $this->transClass(self::class,$this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class,$this->value.'.color');

    }

    public function getIcon(): string
    {
        return $this->transClass(self::class,$this->value.'.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class,$this->value.'.description');
    
    /**
     * Restituisce le opzioni per il componente Select di Filament
     * 
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            self::SMSFACTOR->value => 'SMSFactor',
            self::TWILIO->value => 'Twilio',
            self::NEXMO->value => 'Nexmo',
            self::PLIVO->value => 'Plivo',
            self::GAMMU->value => 'Gammu',
            self::NETFUN->value => 'Netfun',
        ];
    }
    
    /**
     * Restituisce le etichette localizzate per il componente Select di Filament
     * 
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::SMSFACTOR->value => __('notify::sms.drivers.smsfactor'),
            self::TWILIO->value => __('notify::sms.drivers.twilio'),
            self::NEXMO->value => __('notify::sms.drivers.nexmo'),
            self::PLIVO->value => __('notify::sms.drivers.plivo'),
            self::GAMMU->value => __('notify::sms.drivers.gammu'),
            self::NETFUN->value => __('notify::sms.drivers.netfun'),
        ];
    }
    
    /**
     * Verifica se un driver è supportato
     * 
     * @param string $driver
     * @return bool
     */
    public static function isSupported(string $driver): bool
    {
```

#### Soluzione Implementata

##### Criteri di Risoluzione

1. **Funzionalità Filament**: Mantenere l'implementazione delle interfacce Filament
2. **Trait TransTrait**: Utilizzare il trait per la gestione delle traduzioni
3. **Metodi di Istanza**: Preferire metodi di istanza per coerenza con Filament
4. **Manutenibilità**: Mantenere la struttura esistente del progetto

##### Risoluzione Applicata

###### Scelta: Versione HEAD (Interfacce Filament + TransTrait)

**Motivazione**:
- Le interfacce Filament sono necessarie per l'integrazione con Filament
- Il trait TransTrait fornisce funzionalità di traduzione centralizzate
- I metodi di istanza sono coerenti con il pattern Filament
- Mantiene la struttura esistente del progetto

###### Risoluzione Dettagliata

```php
// PRIMA (conflitto 1)
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;

// DOPO (risolto)
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Modules\Xot\Filament\Traits\TransTrait;
```

```php
// PRIMA (conflitto 2)
enum SmsDriverEnum: string implements HasLabel, HasIcon, HasColor
{
    use TransTrait;
enum SmsDriverEnum: string
{

// DOPO (risolto)
enum SmsDriverEnum: string implements HasLabel, HasIcon, HasColor
{
    use TransTrait;
```

```php
// PRIMA (conflitto 3)
    public function getLabel(): string
    {
        return $this->transClass(self::class,$this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class,$this->value.'.color');

    }

    public function getIcon(): string
    {
        return $this->transClass(self::class,$this->value.'.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class,$this->value.'.description');
    // Metodi statici...

// DOPO (risolto)
    public function getLabel(): string
    {
        return $this->transClass(self::class,$this->value.'.label');
    }

    public function getColor(): string
    {
        return $this->transClass(self::class,$this->value.'.color');

    }

    public function getIcon(): string
    {
        return $this->transClass(self::class,$this->value.'.icon');
    }

    public function getDescription(): string
    {
        return $this->transClass(self::class,$this->value.'.description');
```

#### Giustificazione Tecnica

##### Perché le interfacce Filament?

1. **Integrazione Filament**: Necessarie per il funzionamento con Filament
2. **Coerenza**: Mantiene la coerenza con altri enum del progetto
3. **Funzionalità**: Fornisce metodi standardizzati per label, color e icon
4. **Estensibilità**: Permette estensioni future

##### Perché il trait TransTrait?

1. **Centralizzazione**: Gestisce le traduzioni in modo centralizzato
2. **Riutilizzabilità**: Evita duplicazione di codice
3. **Consistenza**: Mantiene coerenza con altri componenti
4. **Manutenibilità**: Facilita la manutenzione delle traduzioni

##### Impatto

- ✅ Mantenimento dell'integrazione Filament
- ✅ Utilizzo del sistema di traduzioni centralizzato
- ✅ Coerenza con la struttura del progetto
- ✅ Preservazione della funzionalità esistente

#### Collegamenti Correlati

- [Notify Module](../../../README.md)
- [SMS Configuration](../../../sms-configuration.md)
- [Translation Standards](../../../../Lang/project_docs/translation-standards.md)
- [Filament Integration](../../../../Lang/docs/filament-translations-2.md)

#### Note per Sviluppatori Futuri

1. **Interfacce Filament**: Mantenere sempre le interfacce per enum Filament
2. **TransTrait**: Utilizzare il trait per la gestione delle traduzioni
3. **Metodi di Istanza**: Preferire metodi di istanza per enum Filament
4. **Consistenza**: Seguire sempre la struttura esistente del progetto

#### Data Risoluzione

- **Data**: Gennaio 2025
- **Modulo**: Notify
- **File**: `app/Enums/SmsDriverEnum.php`
- **Tipo Conflitto**: Implementazione interfacce e trait
- **Scelta**: Versione HEAD (interfacce Filament + TransTrait)


<a id="netfun-action-updates-2-ac4435afc0"></a>

## Aggiornamenti a SendNetfunSMSAction

Fonte `netfun-action-updates-2.md`

#### Panoramica delle Modifiche

La classe `SendNetfunSMSAction` è stata completamente rivista per allinearla con le best practice del progetto SaluteOra e con il pattern di configurazione standardizzato per i servizi SMS. Inoltre, è stato creato un nuovo DTO `SmsMessageData` per standardizzare la gestione dei dati SMS.

#### 1. Correzioni alla Configurazione

##### 1.1. Accesso Corretto alla Configurazione

**Prima**:
```php
$token = config('services.netfun.token');
```

**Dopo**:
```php
// Parametri specifici del provider
$token = config('sms.drivers.netfun.token');
if (!is_string($token)) {
    throw new Exception('Token API Netfun non configurato. Aggiungere NETFUN_TOKEN al file .env');
}
$this->token = $token;
$this->endpoint = config('sms.drivers.netfun.api_url', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json');

// Parametri a livello di root
$this->defaultSender = config('sms.from');
$this->debug = (bool) config('sms.debug', false);
$this->timeout = (int) config('sms.timeout', 30);
```

**Miglioramenti**:
- Accesso corretto a `sms.drivers.netfun.*` invece di `services.netfun.*`
- Implementazione della logica di precedenza tra parametri a livello di root e specifici per provider
- Validazione dei parametri di configurazione obbligatori
- Tipizzazione corretta dei parametri di configurazione

#### 2. Autenticazione con Token

##### 2.1. Implementazione dell'Autenticazione con Token

**Prima**:
```php
// Mancava una chiara implementazione dell'autenticazione
```

**Dopo**:
```php
// Prepara il corpo della richiesta secondo le specifiche dell'API Netfun
$body = [
    'api_token' => $this->token,
    'sender' => $sender,
    'text_template' => $message,
    'async' => true,
    'utf8_enabled' => true,
    'destinations' => [
        [
            'number' => $recipient,
        ],
    ],
];
```

**Miglioramenti**:
- Implementazione corretta dell'autenticazione tramite token
- Struttura della richiesta conforme alle specifiche dell'API Netfun
- Parametri aggiuntivi per migliorare la compatibilità con l'API

#### 3. Gestione DTO

##### 3.1. Supporto per Diversi Tipi di DTO

**Prima**:
```php
// Supporto limitato per i diversi tipi di DTO
```

**Dopo**:
```php
// Gestione di diversi tipi di DTO
if ($smsData instanceof SmsData) {
    $recipient = $this->normalizePhoneNumber($smsData->to);
    $message = $smsData->body;
    $sender = $smsData->from ?? $this->defaultSender;
    $reference = (string) Str::uuid();
    $scheduledDate = null;
} elseif ($smsData instanceof NetfunSmsData) {
    $recipient = $this->normalizePhoneNumber($smsData->recipient);
    $message = $smsData->message;
    $sender = $smsData->sender ?? $this->defaultSender;
    $reference = $smsData->reference ?? (string) Str::uuid();
    $scheduledDate = $smsData->scheduledDate;
} else {
    throw new Exception('Tipo di dati SMS non supportato. Utilizzare NetfunSmsData o SmsData.');
}
```

**Miglioramenti**:
- Supporto completo per diversi tipi di DTO (`SmsData`, `NetfunSmsData`)
- Implementazione della logica di fallback per i campi mancanti
- Validazione del tipo di DTO in ingresso
- Generazione automatica di un reference UUID se non fornito

##### 3.2. Nuovo DTO SmsMessageData

È stato creato un nuovo DTO `SmsMessageData` per standardizzare la gestione dei dati SMS:

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Datas;

readonly class SmsMessageData
{
    public function __construct(
        public string $recipient,
        public string $message,
        public ?string $sender = null,
        public ?string $reference = null,
        public ?string $scheduledDate = null,
    ) {}
}
```

**Caratteristiche**:
- Classe `readonly` per garantire l'immutabilità dei dati
- Proprietà tipizzate con tipi nullable dove appropriato
- Namespace corretto `Modules\Notify\Datas` (senza `App`)
- Posizionato direttamente nella directory `Datas/` e non in sottodirectory

#### 4. Gestione Errori

##### 4.1. Gestione Errori Robusta

**Prima**:
```php
try {
    $response = $client->post($endpoint, ['json' => $body]);
} catch (ClientException $clientException) {
    throw new Exception($clientException->getMessage().'['.__LINE__.']['.class_basename($this).']', $clientException->getCode(), $clientException);
}
```

**Dopo**:
```php
try {
    $response = $client->post($this->endpoint, ['json' => $body]);
    $statusCode = $response->getStatusCode();
    $responseContent = $response->getBody()->getContents();
    $responseData = json_decode($responseContent, true);
    
    // Salva i dati della risposta nelle variabili dell'azione
    $this->vars['status_code'] = $statusCode;
    $this->vars['status_txt'] = $responseContent;
    $this->vars['response_data'] = $responseData;
    
    Log::info('SMS Netfun inviato con successo', [
        'to' => $recipient,
        'reference' => $reference,
        'response_code' => $statusCode,
    ]);
    
    return [
        'success' => ($statusCode >= 200 && $statusCode < 300),
        'message_id' => $responseData['id'] ?? null,
        'reference' => $reference,
        'response' => $responseData,
        'vars' => $this->vars,
    ];
} catch (ClientException $e) {
    $response = $e->getResponse();
    $statusCode = $response->getStatusCode();
    $responseBody = json_decode($response->getBody()->getContents(), true);
    
    // Salva i dati dell'errore nelle variabili dell'azione
    $this->vars['error_code'] = $statusCode;
    $this->vars['error_message'] = $e->getMessage();
    $this->vars['error_response'] = $responseBody;
    
    Log::warning('Errore invio SMS Netfun', [
        'to' => $recipient,
        'reference' => $reference,
        'status' => $statusCode,
        'response' => $responseBody,
    ]);
    
    return [
        'success' => false,
        'error' => $responseBody['message'] ?? 'Errore sconosciuto',
        'reference' => $reference,
        'status_code' => $statusCode,
        'vars' => $this->vars,
    ];
}
```

**Miglioramenti**:
- Gestione dettagliata degli errori HTTP
- Logging completo degli errori e delle risposte
- Struttura di risposta standardizzata con campi `success`, `error`, `reference`, ecc.
- Salvataggio dei dati della risposta nelle variabili dell'azione per debugging

##### 4.2. Logging Avanzato

**Prima**:
```php
// Logging limitato
```

**Dopo**:
```php
// Log di debug se abilitato
if ($this->debug) {
    Log::debug('Invio SMS Netfun', [
        'to' => $recipient,
        'from' => $sender,
        'message_length' => strlen($message),
        'reference' => $reference,
    ]);
}

// Log di successo
Log::info('SMS Netfun inviato con successo', [
    'to' => $recipient,
    'reference' => $reference,
    'response_code' => $statusCode,
]);

// Log di errore
Log::warning('Errore invio SMS Netfun', [
    'to' => $recipient,
    'reference' => $reference,
    'status' => $statusCode,
    'response' => $responseBody,
]);

// Log di eccezione
Log::error('Eccezione durante invio SMS Netfun', [
    'to' => $recipient,
    'reference' => $reference,
    'error' => $e->getMessage(),
    'exception' => get_class($e),
    'line' => __LINE__,
    'class' => class_basename($this),
]);
```

**Miglioramenti**:
- Logging differenziato per livello (debug, info, warning, error)
- Inclusione di dettagli rilevanti nei log (recipient, reference, status code, ecc.)
- Logging condizionale basato sul flag di debug
- Tracciamento completo delle eccezioni

#### 5. Normalizzazione dei Numeri di Telefono

##### 5.1. Implementazione della Normalizzazione

```php
/**
 * Normalizza il numero di telefono nel formato E.164
 * 
 * @param string $phoneNumber Numero di telefono da normalizzare
 * @return string Numero di telefono normalizzato in formato E.164
 */
protected function normalizePhoneNumber(string $phoneNumber): string
{
    // Rimuovi tutti i caratteri non numerici tranne il +
    $cleaned = preg_replace('/[^0-9+]/', '', $phoneNumber);
    
    // Se il numero non inizia con '+'
    if (!Str::startsWith($cleaned, '+')) {
        // Se il numero inizia con '00', sostituisci con '+'
        if (Str::startsWith($cleaned, '00')) {
            $cleaned = '+' . substr($cleaned, 2);
        } 
        // Se il numero inizia con '3' (cellulare italiano), aggiungi prefisso italiano
        elseif (Str::startsWith($cleaned, '3')) {
            $cleaned = '+39' . $cleaned;
        }
        // Altri numeri senza prefisso internazionale, assumiamo Italia
        else {
            $cleaned = '+39' . $cleaned;
        }
    }
    
    // Valida il numero secondo il formato E.164
    $pattern = '/^\+[1-9]\d{1,14}$/';
    if (!preg_match($pattern, $cleaned)) {
        Log::warning('Numero di telefono non valido secondo formato E.164', [
            'original' => $phoneNumber,
            'normalized' => $cleaned,
        ]);
    }
    
    return $cleaned;
}
```

**Caratteristiche**:
- Normalizzazione dei numeri di telefono nel formato E.164
- Gestione di diversi formati di input (con/senza prefisso internazionale)
- Validazione del formato E.164
- Logging dei numeri di telefono non validi

#### 6. Conclusioni

Le modifiche apportate a `SendNetfunSMSAction` e l'aggiunta del nuovo DTO `SmsMessageData` hanno migliorato significativamente la qualità e la robustezza del codice, allineandolo con le best practice del progetto SaluteOra e con i pattern di configurazione standardizzati.

Questi miglioramenti garantiscono:
1. Maggiore manutenibilità del codice
2. Migliore gestione degli errori e logging
3. Supporto per diversi tipi di DTO
4. Normalizzazione corretta dei numeri di telefono
5. Configurazione standardizzata e coerente

---

title: "netfun action updates"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "netfun action updates"
issues: []
discussions: []
*Ultimo aggiornamento: 2023-05-12*


<a id="netfun-config-requirements-2-1351e2622e"></a>

## Requisiti di Configurazione per Netfun SMS

Fonte `netfun-config-requirements-2.md`

Questa guida descrive la configurazione necessaria per utilizzare il provider Netfun come driver SMS nel modulo Notify.

#### 1. Parametri Obbligatori

Aggiungi la seguente sezione nel file `config/sms.php`:

```php
'netfun' => [
    //# Requisiti di Configurazione Netfun SMS

## Introduzione

Questo documento descrive i requisiti di configurazione per l'integrazione con il provider SMS Netfun nel modulo Notify, seguendo la [struttura standardizzata della configurazione SMS](./standardized-sms-config-structure-2.md).

## Struttura di Configurazione

La configurazione di Netfun segue la struttura standardizzata con parametri globali e specifici:

### Parametri Globali (a livello di root)

```

```php
// Configurazioni globali applicabili a tutti i provider
'from' => env('SMS_FROM'),
'debug' => env('SMS_DEBUG', false),
'retry' => [
    'attempts' => env('SMS_RETRY_ATTEMPTS', 3),
    'delay' => env('SMS_RETRY_DELAY', 60),
],
'rate_limit' => [
    'enabled' => env('SMS_RATE_LIMIT_ENABLED', true),
    'max_attempts' => env('SMS_RATE_LIMIT_MAX_ATTEMPTS', 60),
    'decay_minutes' => env('SMS_RATE_LIMIT_DECAY_MINUTES', 1),
],
```

##### Parametri Specifici per Netfun (nella sezione drivers)

```php
'drivers' => [
    'netfun' => [
        // SOLO parametri specifici per Netfun
        'token' => env('NETFUN_TOKEN'),  // Token di autenticazione Netfun
        'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),
        'circuit_breaker' => [
            'threshold' => env('NETFUN_CIRCUIT_BREAKER_THRESHOLD', 5),
            'timeout' => env('NETFUN_CIRCUIT_BREAKER_TIMEOUT', 60),
        ],
    ],
],
```

#### Variabili d'Ambiente Richieste

Le seguenti variabili d'ambiente devono essere configurate nel file `.env` dell'applicazione:

```

# Parametri globali
SMS_FROM=YourSender
SMS_DEBUG=false

# Parametri specifici per Netfun
NETFUN_TOKEN=your_token
NETFUN_API_URL=https://v2.smsviainternet.it/api/rest/v1/sms-batch.json
```

#### Note Importanti

1. **Autenticazione**: Netfun richiede un token di autenticazione per accedere alle sue API.
2. **Mittente (from)**: Il mittente è un parametro globale definito come `SMS_FROM` e non deve essere duplicato nella configurazione specifica di Netfun.
3. **Debug**: Il parametro debug è globale e non deve essere duplicato nella configurazione specifica di Netfun.
4. **Nomenclatura**: Utilizzare `token` (non `api_key`) per l'autenticazione Netfun, seguendo la nomenclatura standardizzata.

#### Errori Comuni da Evitare

1. **Duplicazione di parametri globali**: Non duplicare parametri come `from`, `debug`, `retry` o `rate_limit` nella configurazione specifica di Netfun.
2. **Nomenclatura inconsistente**: Non utilizzare nomi alternativi come `api_key` invece di `token` o `sender` invece di `from`.
3. **Valori predefiniti hardcoded**: Non includere valori predefiniti hardcoded per parametri che dovrebbero essere configurati nell'ambiente.

#### Documentazione Correlata

- [Struttura Standardizzata della Configurazione SMS](../../standardized-sms-config-structure-2.md)
- [Canale SMS Netfun](#sms-netfun-channel-2-db9a65ccaf)

#### Supporto

Per problemi di configurazione o domande sull'integrazione con Netfun, consultare la documentazione ufficiale di Netfun o contattare il team di supporto.

---

title: "netfun config requirements"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "netfun config requirements"
issues: []
discussions: []
*Ultimo aggiornamento: 2025-05-12*

#### 2. Esempio di .env

```
NETFUN_TOKEN=la_tua_api_key
NETFUN_SENDER=MittenteSMS
NETFUN_ENDPOINT=https://v2.smsviainternet.it/api/rest/v1/sms-batch.json

# NETFUN_CALLBACK_URL=https://tuodominio.it/sms/callback
```

#### 3. Descrizione Parametri
- **token**: Token di autenticazione Netfun, obbligatoria per autenticazione.
- **sender**: Nome mittente (max 11 caratteri alfanumerici o 15 numerici, secondo policy Netfun).
- **endpoint**: URL endpoint batch Netfun (default consigliato).
- **callback_url**: (Opzionale) URL per ricevere report di consegna (delivery report).
- **options**: (Opzionale) Array per parametri avanzati (es. priorità, report, ecc).

#### 4. Note Importanti
- Verifica che la chiave API sia attiva e abbia i permessi per l'invio.
- Il mittente deve essere registrato e approvato da Netfun.
- L'endpoint batch supporta invio multiplo e singolo.
- Per ricevere i report di consegna, configura il callback e assicurati che sia raggiungibile da Netfun.
- Tutti i parametri sensibili devono essere gestiti tramite variabili d'ambiente.

#### 5. Riferimenti
- [Documentazione Netfun](https://www.netfunitalia.it/)
- [API Reference Netfun](https://v2.smsviainternet.it/api/rest/v1/sms-batch.json)

#### Errori Comuni

1. **Mancata inclusione nel file di configurazione**: Se il provider Netfun non è incluso nella sezione 'drivers' del file `config/sms.php`, si verificheranno errori quando si tenta di utilizzare questo provider.

2. **API Key non valida**: Verificare sempre che l'API Key sia corretta e attiva.

3. **Endpoint errato**: L'endpoint corretto per l'invio di SMS batch è `https://v2.smsviainternet.it/api/rest/v1/sms-batch.json`.

#### Checklist di Verifica

- [ ] Configurazione 'netfun' presente nel file `config/sms.php`
- [ ] Variabili d'ambiente configurate nel file `.env`
- [ ] Netfun incluso nei driver supportati nel commento del file di configurazione
- [ ] Endpoint corretto specificato nella configurazione

#### Collegamenti

- [Documentazione Completa Netfun Channel](#sms-netfun-channel-2-db9a65ccaf)
- [Esempi di Utilizzo Netfun](#netfun-examples-2-12de82a03e)
- [Risoluzione Conflitti Netfun](../../netfunchannel_conflict_resolution.md)

---

#### 2. Esempio di .env
### NETFUN_CALLBACK_URL=https://tuodominio.it/sms/callback
#### 3. Descrizione Parametri
#### 4. Note Importanti
#### 5. Riferimenti
#### Errori Comuni
#### Checklist di Verifica
#### Collegamenti

*Ultimo aggiornamento: 2025-05-12*


<a id="netfun-examples-2-12de82a03e"></a>

## Esempi Pratici Netfun

Fonte `netfun-examples-2.md`

#### 1. Invio SMS OTP

##### 1.1 Notification Class
```php
<?php

namespace Modules\Notify\Notifications;

use Illuminate\Support\Carbon;
use Modules\Notify\App\Data\NetfunSmsRequestData;

class OtpSmsNotification extends NetfunSmsNotification
{
    /**
     * @var string
     */
    protected string $otp;

    /**
     * @var Carbon
     */
    protected Carbon $expiresAt;

    /**
     * @param string $otp
     * @param int $minutes
     */
    public function __construct(string $otp, int $minutes = 5)
    {
        $this->otp = $otp;
        $this->expiresAt = now()->addMinutes($minutes);

        parent::__construct(
            message: "Il tuo codice OTP è: {$otp}. Valido fino alle {$this->expiresAt->format('H:i')}.",
            sender: 'SALUTEORA'
        );
    }

    /**
     * Get the OTP
     *
     * @return string
     */
    public function getOtp(): string
    {
        return $this->otp;
    }

    /**
     * Get the expiration time
     *
     * @return Carbon
     */
    public function getExpiresAt(): Carbon
    {
        return $this->expiresAt;
    }

    /**
     * Get the Netfun representation of the notification.
     *
     * @param mixed $notifiable
     * @return NetfunSmsRequestData
     */
    public function toNetfun($notifiable): NetfunSmsRequestData
    {
        return new NetfunSmsRequestData(
            to: $notifiable->phone_number,
            text: $this->message,
            from: $this->sender
        );
    }
}
```

##### 1.2 Utilizzo
```php
// Nel controller
public function sendOtp(User $user)
{
    try {
        // Genera OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Salva OTP nel database con scadenza
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5)
        ]);
        
        // Invia SMS
        $user->notify(new OtpSmsNotification($otp));

        return response()->json([
            'message' => 'OTP inviato con successo',
            'expires_at' => now()->addMinutes(5)
        ]);

    } catch (\Exception $e) {
        Log::error('Errore invio OTP', [
            'user_id' => $user->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Errore nell\'invio dell\'OTP'
        ], 500);
    }
}

// Verifica OTP
public function verifyOtp(Request $request, User $user)
{
    $request->validate([
        'otp' => 'required|string|size:6'
    ]);

    if ($user->otp !== $request->otp) {
        return response()->json([
            'message' => 'OTP non valido'
        ], 400);
    }

    if ($user->otp_expires_at->isPast()) {
        return response()->json([
            'message' => 'OTP scaduto'
        ], 400);
    }

    // OTP valido, resetta i campi
    $user->update([
        'otp' => null,
        'otp_expires_at' => null
    ]);

    return response()->json([
        'message' => 'OTP verificato con successo'
    ]);
}
```

#### 2. Invio SMS Promemoria

##### 2.1 Notification Class
```php
<?php

namespace Modules\Notify\Notifications;

use Illuminate\Support\Carbon;
use Modules\Notify\App\Data\NetfunSmsRequestData;

class AppointmentReminderNotification extends NetfunSmsNotification
{
    /**
     * @var Carbon
     */
    protected Carbon $appointmentDate;

    /**
     * @var string
     */
    protected string $doctorName;

    /**
     * @var string
     */
    protected string $location;

    /**
     * @var string|null
     */
    protected ?string $notes;

    /**
     * @param Carbon $appointmentDate
     * @param string $doctorName
     * @param string $location
     * @param string|null $notes
     */
    public function __construct(
        Carbon $appointmentDate,
        string $doctorName,
        string $location,
        ?string $notes = null
    ) {
        $this->appointmentDate = $appointmentDate;
        $this->doctorName = $doctorName;
        $this->location = $location;
        $this->notes = $notes;

        $message = "Promemoria: Hai un appuntamento con {$doctorName} il {$appointmentDate->format('d/m/Y H:i')}";
        $message .= " presso {$location}.";
        
        if ($notes) {
            $message .= " Note: {$notes}";
        }

        parent::__construct(
            message: $message,
            sender: 'SALUTEORA'
        );
    }

    /**
     * Get the Netfun representation of the notification.
     *
     * @param mixed $notifiable
     * @return NetfunSmsRequestData
     */
    public function toNetfun($notifiable): NetfunSmsRequestData
    {
        return new NetfunSmsRequestData(
            to: $notifiable->phone_number,
            text: $this->message,
            from: $this->sender
        );
    }
}
```

##### 2.2 Utilizzo
```php
// Nel controller
public function sendReminder(Appointment $appointment)
{
    try {
        // Verifica se l'appuntamento è nel futuro
        if ($appointment->date->isPast()) {
            throw new \Exception('Impossibile inviare promemoria per un appuntamento passato');
        }

        // Verifica se il promemoria è già stato inviato
        if ($appointment->reminder_sent_at) {
            throw new \Exception('Promemoria già inviato');
        }

        // Invia il promemoria
        $appointment->patient->notify(
            new AppointmentReminderNotification(
                appointmentDate: $appointment->date,
                doctorName: $appointment->doctor->name,
                location: $appointment->location,
                notes: $appointment->notes
            )
        );

        // Aggiorna lo stato del promemoria
        $appointment->update([
            'reminder_sent_at' => now()
        ]);

        return response()->json([
            'message' => 'Promemoria inviato con successo'
        ]);

    } catch (\Exception $e) {
        Log::error('Errore invio promemoria', [
            'appointment_id' => $appointment->id,
            'error' => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Errore nell\'invio del promemoria'
        ], 500);
    }
}
```

#### 3. Invio SMS Massivo

##### 3.1 Action
```php
<?php

namespace Modules\Notify\Actions;

use Spatie\QueueableAction\QueueableAction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Modules\Notify\App\Data\NetfunSmsRequestData;
use Modules\Notify\App\Data\NetfunSmsResponseData;

class SendBulkSmsAction
{
    use QueueableAction;

    /**
     * @var Collection
     */
    protected Collection $users;

    /**
     * @var string
     */
    protected string $message;

    /**
     * @var string
     */
    protected string $sender;

    /**
     * @var int
     */
    protected int $batchSize;

    /**
     * @var int
     */
    protected int $delayBetweenBatches;

    /**
     * @param Collection $users
     * @param string $message
     * @param string $sender
     * @param int $batchSize
     * @param int $delayBetweenBatches
     */
    public function __construct(
        Collection $users,
        string $message,
        string $sender,
        int $batchSize = 100,
        int $delayBetweenBatches = 1
    ) {
        $this->users = $users;
        $this->message = $message;
        $this->sender = $sender;
        $this->batchSize = $batchSize;
        $this->delayBetweenBatches = $delayBetweenBatches;
    }

    /**
     * Esegue l'azione di invio SMS massivo
     *
     * @return array
     * @throws \Exception
     */
    public function execute(): array
    {
        $results = [
            'total' => $this->users->count(),
            'success' => 0,
            'failed' => 0,
            'errors' => []
        ];

        try {
            // Prepara il batch di messaggi
            $messages = $this->users->map(function ($user) {
                return new NetfunSmsRequestData(
                    to: $user->phone_number,
                    text: $this->message,
                    from: $this->sender
                );
            })->chunk($this->batchSize);

            // Invia ogni batch
            foreach ($messages as $batch) {
                try {
                    $response = Http::withHeaders([
                        'Authorization' => 'Bearer ' . config('notify.netfun.api_key'),
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json'
                    ])->timeout(30)->post(config('notify.netfun.endpoint'), [
                        'messages' => $batch->map(fn($message) => $message->toArray())->values()->all()
                    ]);

                    if (!$response->successful()) {
                        throw new \Exception('Errore HTTP: ' . $response->status());
                    }

                    $result = NetfunSmsResponseData::fromArray($response->json());
                    
                    if ($result->status !== 'success') {
                        throw new \Exception($result->error ?? 'Errore sconosciuto');
                    }

                    $results['success'] += $batch->count();

                } catch (\Exception $e) {
                    $results['failed'] += $batch->count();
                    $results['errors'][] = [
                        'batch_size' => $batch->count(),
                        'error' => $e->getMessage()
                    ];

                    Log::error('Errore invio batch SMS', [
                        'error' => $e->getMessage(),
                        'batch_size' => $batch->count()
                    ]);
                }

                // Attendi tra i batch
                if ($this->delayBetweenBatches > 0) {
                    sleep($this->delayBetweenBatches);
                }
            }

            return $results;

        } catch (\Exception $e) {
            Log::error('Eccezione invio SMS massivo', [
                'error' => $e->getMessage(),
                'total_users' => $this->users->count()
            ]);

            throw $e;
        }
    }
}
```

##### 3.2 Utilizzo
```php
// Nel controller
public function sendBulkSms(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:160',
        'user_ids' => 'required|array',
        'user_ids.*' => 'exists:users,id'
    ]);

    try {
        $users = User::whereIn('id', $request->user_ids)
            ->where('consent_sms', true)
            ->get();

        if ($users->isEmpty()) {
            return response()->json([
                'message' => 'Nessun utente valido trovato'
            ], 400);
        }

        $results = SendBulkSmsAction::make(
            users: $users,
            message: $request->message,
            sender: 'SALUTEORA',
            batchSize: 100,
            delayBetweenBatches: 1
        )->onQueue('bulk-sms')->execute();

        return response()->json([
            'message' => 'Invio SMS massivo completato',
            'results' => $results
        ]);

    } catch (\Exception $e) {
        Log::error('Errore invio SMS massivo', [
            'error' => $e->getMessage(),
            'user_ids' => $request->user_ids
        ]);

        return response()->json([
            'message' => 'Errore nell\'invio degli SMS'
        ], 500);
    }
}
```

#### 4. Gestione Errori Avanzata

##### 4.1 Action con Retry e Circuit Breaker
```php
<?php

namespace Modules\Notify\Actions;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\App\Data\NetfunSmsResponseData;

class SendNetfunSmsWithRetryAction extends SendNetfunSmsAction
{
    /**
     * @var int
     */
    protected int $maxRetries;

    /**
     * @var int
     */
    protected int $retryDelay;

    /**
     * @var int
     */
    protected int $circuitBreakerThreshold;

    /**
     * @var int
     */
    protected int $circuitBreakerTimeout;

    public function __construct(
        string $to,
        string $message,
        string $sender
    ) {
        parent::__construct($to, $message, $sender);
        
        $this->maxRetries = config('notify.netfun.max_retries', 3);
        $this->retryDelay = config('notify.netfun.retry_delay', 1);
        $this->circuitBreakerThreshold = config('notify.netfun.circuit_breaker.threshold', 5);
        $this->circuitBreakerTimeout = config('notify.netfun.circuit_breaker.timeout', 60);
    }

    /**
     * Esegue l'azione con retry e circuit breaker
     *
     * @return NetfunSmsResponseData
     * @throws \Exception
     */
    public function execute(): NetfunSmsResponseData
    {
        // Verifica circuit breaker
        if ($this->isCircuitBreakerOpen()) {
            throw new \Exception('Circuit breaker is open');
        }

        $attempts = 0;
        $lastException = null;

        while ($attempts < $this->maxRetries) {
            try {
                $result = parent::execute();
                
                // Reset circuit breaker on success
                $this->resetCircuitBreaker();
                
                return $result;

            } catch (\Exception $e) {
                $lastException = $e;
                $attempts++;

                if ($attempts === $this->maxRetries) {
                    // Increment circuit breaker counter
                    $this->incrementCircuitBreaker();
                    
                    Log::error('Tentativi esauriti per invio SMS', [
                        'to' => $this->to,
                        'error' => $e->getMessage(),
                        'attempts' => $attempts
                    ]);
                    
                    throw $e;
                }

                Log::warning('Tentativo fallito, riprovo...', [
                    'attempt' => $attempts,
                    'error' => $e->getMessage()
                ]);

                sleep($this->retryDelay);
            }
        }

        throw $lastException;
    }

    /**
     * Verifica se il circuit breaker è aperto
     *
     * @return bool
     */
    protected function isCircuitBreakerOpen(): bool
    {
        return Cache::get('netfun_circuit_breaker', false);
    }

    /**
     * Incrementa il contatore del circuit breaker
     */
    protected function incrementCircuitBreaker(): void
    {
        $key = 'netfun_circuit_breaker_failures';
        $failures = Cache::get($key, 0) + 1;
        
        Cache::put($key, $failures, $this->circuitBreakerTimeout);

        if ($failures >= $this->circuitBreakerThreshold) {
            Cache::put('netfun_circuit_breaker', true, $this->circuitBreakerTimeout);
        }
    }

    /**
     * Resetta il circuit breaker
     */
    protected function resetCircuitBreaker(): void
    {
        Cache::forget('netfun_circuit_breaker');
        Cache::forget('netfun_circuit_breaker_failures');
    }
}
```

#### 5. Monitoraggio Avanzato

##### 5.1 Action con Metriche e Prometheus
```php
<?php

namespace Modules\Notify\Actions;

use Prometheus\CollectorRegistry;
use Modules\Notify\App\Data\NetfunSmsResponseData;

class SendNetfunSmsWithMetricsAction extends SendNetfunSmsAction
{
    /**
     * @var CollectorRegistry
     */
    protected CollectorRegistry $prometheus;

    public function __construct(
        string $to,
        string $message,
        string $sender
    ) {
        parent::__construct($to, $message, $sender);
        $this->prometheus = app(CollectorRegistry::class);
    }

    /**
     * Esegue l'azione con metriche
     *
     * @return NetfunSmsResponseData
     * @throws \Exception
     */
    public function execute(): NetfunSmsResponseData
    {
        $startTime = microtime(true);
        
        try {
            $result = parent::execute();
            
            // Registra metriche di successo
            $this->recordMetrics(true, microtime(true) - $startTime, [
                'message_id' => $result->message_id,
                'status' => $result->status
            ]);
            
            return $result;

        } catch (\Exception $e) {
            // Registra metriche di errore
            $this->recordMetrics(false, microtime(true) - $startTime, [
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
    
    /**
     * Registra le metriche
     *
     * @param bool $success
     * @param float $duration
     * @param array $context
     */
    protected function recordMetrics(bool $success, float $duration, array $context = []): void
    {
        // Incrementa il contatore totale
        $this->prometheus->getOrRegisterCounter(
            'netfun',
            'sms_total',
            'Total number of SMS sent'
        )->inc();

        // Incrementa il contatore di successo/errore
        $this->prometheus->getOrRegisterCounter(
            'netfun',
            'sms_' . ($success ? 'success' : 'error'),
            'Number of successful/failed SMS'
        )->inc();

        // Registra la durata
        $this->prometheus->getOrRegisterHistogram(
            'netfun',
            'sms_duration_seconds',
            'SMS sending duration in seconds'
        )->observe($duration);

        // Log dettagliato
        Log::info('Metriche SMS', array_merge([
            'success' => $success,
            'duration' => $duration,
            'to' => $this->to,
            'sender' => $this->sender
        ], $context));
    }
}
```

#### 6. Esempi di Test

##### 6.1 Test Unitario
```php
<?php

namespace Modules\Notify\Tests\Unit;

use Tests\TestCase;
use Modules\Notify\Actions\SendNetfunSmsAction;
use Modules\Notify\App\Data\NetfunSmsResponseData;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class NetfunSmsActionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_sms_sent_with_valid_data()
    {
        Http::fake([
            config('notify.netfun.endpoint') => Http::response([
                'status' => 'success',
                'message_id' => '123456'
            ], 200)
        ]);

        $action = SendNetfunSmsAction::make(
            to: '+393331234567',
            message: 'Test message',
            sender: 'TEST'
        );

        $result = $action->execute();

        $this->assertInstanceOf(NetfunSmsResponseData::class, $result);
        $this->assertEquals('success', $result->status);
        $this->assertEquals('123456', $result->message_id);
        
        Http::assertSent(function ($request) {
            return $request->url() == config('notify.netfun.endpoint') &&
                   $request['messages'][0]['to'] == '+393331234567' &&
                   $request['messages'][0]['text'] == 'Test message' &&
                   $request['messages'][0]['from'] == 'TEST';
        });
    }

    public function test_sms_fails_with_invalid_number()
    {
        Http::fake([
            config('notify.netfun.endpoint') => Http::response([
                'status' => 'error',
                'error' => 'Invalid phone number'
            ], 400)
        ]);

        $this->expectException(\Exception::class);

        $action = SendNetfunSmsAction::make(
            to: 'invalid',
            message: 'Test message',
            sender: 'TEST'
        );

        $action->execute();
    }

    public function test_rate_limiting()
    {
        $action = SendNetfunSmsAction::make(
            to: '+393331234567',
            message: 'Test message',
            sender: 'TEST'
        );

        // Simula il raggiungimento del rate limit
        Cache::put('netfun_rate_limit_' . date('YmdHis'), 100, 60);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Rate limit exceeded');

        $action->execute();
    }

    public function test_circuit_breaker()
    {
        $action = new SendNetfunSmsWithRetryAction(
            to: '+393331234567',
            message: 'Test message',
            sender: 'TEST'
        );

        // Simula il circuit breaker aperto
        Cache::put('netfun_circuit_breaker', true, 60);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Circuit breaker is open');

        $action->execute();
    }
}
```

##### 6.2 Test di Integrazione
```php
<?php

namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Modules\Patient\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Cache;

class NetfunNotificationIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        Cache::flush();
    }

    public function test_otp_notification_sent()
    {
        Http::fake([
            config('notify.netfun.endpoint') => Http::response([
                'status' => 'success',
                'message_id' => '123456'
            ], 200)
        ]);

        $user = User::factory()->create([
            'phone_number' => '+393331234567',
            'consent_sms' => true
        ]);

        $otp = '123456';
        
        $user->notify(new OtpSmsNotification($otp));

        Http::assertSent(function ($request) use ($otp) {
            return $request->url() == config('notify.netfun.endpoint') &&
                   $request['messages'][0]['to'] == '+393331234567' &&
                   str_contains($request['messages'][0]['text'], $otp);
        });

        Queue::assertPushed(SendNetfunSmsAction::class);
    }

    public function test_user_cannot_receive_sms_without_consent()
    {
        $user = User::factory()->create([
            'phone_number' => '+393331234567',
            'consent_sms' => false
        ]);

        $user->notify(new NetfunSmsNotification('Test message'));

        Http::assertNothingSent();
        Queue::assertNothingPushed();
    }

    public function test_bulk_sms_sent()
    {
        Http::fake([
            config('notify.netfun.endpoint') => Http::response([
                'status' => 'success',
                'message_id' => '123456'
            ], 200)
        ]);

        $users = User::factory()->count(3)->create([
            'consent_sms' => true
        ]);

        $results = SendBulkSmsAction::make(
            users: $users,
            message: 'Test message',
            sender: 'TEST'
        )->execute();

        $this->assertEquals(3, $results['total']);
        $this->assertEquals(3, $results['success']);
        $this->assertEquals(0, $results['failed']);

        Http::assertSentCount(1);
    }

    public function test_metrics_recorded()
    {
        $action = new SendNetfunSmsWithMetricsAction(
            to: '+393331234567',
            message: 'Test message',
            sender: 'TEST'
        );

        $metrics = $action->recordMetrics(true, 0.5, [
            'message_id' => '123456'
        ]);

        $this->assertTrue($metrics['success']);
        $this->assertEquals(0.5, $metrics['duration']);
        $this->assertEquals('123456', $metrics['message_id']);
    }
}
```

#### 7. Collegamenti Utili

- [Documentazione Netfun](https://www.netfunitalia.it/)
- [API Netfun](https://v2.smsviainternet.it/api/rest/v1/)
- [Spatie Queueable Action](https://github.com/spatie/laravel-queueable-action)
- [Spatie Laravel Data](https://github.com/spatie/laravel-data)
- [Laravel Notifications](https://laravel.com/docs/notifications)
- [Laravel Queues](https://laravel.com/docs/queues)
- [Laravel Testing](https://laravel.com/docs/testing)
- [Laravel Logging](https://laravel.com/docs/logging)
- [Laravel Cache](https://laravel.com/docs/cache)
- [Prometheus PHP Client](https://github.com/promphp/prometheus_client_php)


<a id="sms-implementation-details-1-3e66c32636"></a>

## Implementazione SMS : Guida Dettagliata

Fonte `notifications/sms-implementation-details-1.md`

Questa documentazione fornisce una guida dettagliata all'implementazione delle notifiche SMS , con confronto tra diversi provider e best practices specifiche per il contesto italiano.

#### Indice

- [Confronto Provider SMS](#sms-implementation-details-1-3e66c32636-confronto-provider-sms)
- [Provider Consigliati per l'Italia](#sms-implementation-details-1-3e66c32636-provider-consigliati-per-litalia)
- [Implementazione con Twilio](#sms-implementation-details-1-3e66c32636-implementazione-con-twilio)
- [Implementazione con Provider Italiani](#sms-implementation-details-1-3e66c32636-implementazione-con-provider-italiani)
- [Gestione dei Numeri di Telefono](#sms-implementation-details-1-3e66c32636-gestione-dei-numeri-di-telefono)
- [Testing delle Notifiche SMS](#sms-implementation-details-1-3e66c32636-testing-delle-notifiche-sms)
- [Pattern Avanzati](#sms-implementation-details-1-3e66c32636-pattern-avanzati)
- [Conformità Normativa](#sms-implementation-details-1-3e66c32636)

<a id="sms-implementation-details-1-3e66c32636-confronto-provider-sms"></a>

#### Confronto Provider SMS

| Provider | Copertura Italia | Costi | Affidabilità | Velocità | Supporto Unicode/Emoji | API | Documentazione |
|----------|------------------|-------|--------------|----------|------------------------|-----|---------------|
| Twilio | Eccellente | Medio-Alto | Alta | Alta | Sì | Eccellente | Ottima |
| Vonage (Nexmo) | Buona | Medio | Alta | Buona | Sì | Buona | Buona |
| Plivo | Buona | Medio | Buona | Buona | Sì | Buona | Buona |
| Telcob | Ottima | Basso | Alta | Alta | Parziale | Base | Base (IT) |
| SMSHosting | Ottima | Basso | Alta | Alta | Sì | Buona | Buona (IT) |
| NetFun Italia | Ottima | Basso | Buona | Buona | Parziale | Base | Base (IT) |
| Spring Edge | Limitata | Basso | Media | Media | No | Base | Limitata |

<a id="sms-implementation-details-1-3e66c32636-provider-consigliati-per-litalia"></a>

#### Provider Consigliati per l'Italia

##### Telcob

Telcob è un provider italiano specializzato nel settore sanitario, con tariffe competitive e ottima copertura nazionale.

**Vantaggi**:
- Contratti specifici per studi medici e cliniche
- Supporto in italiano
- Conformità GDPR garantita
- Ottima consegna su rete italiana

**Svantaggi**:
- API meno robusta rispetto a provider internazionali
- Limitata copertura internazionale

##### SMSHosting

SMSHosting offre un buon compromesso tra qualità e prezzo, con un'API ben documentata.

**Vantaggi**:
- Prezzi competitivi
- Buona documentazione in italiano
- Supporta notifiche di consegna
- Integrazione facile con Laravel

**Svantaggi**:
- Supporto clienti non sempre tempestivo

##### NetFun Italia

Provider italiano con tariffe molto competitive per volumi elevati.

**Vantaggi**:
- Prezzi molto competitivi per grandi volumi
- Ottimizzato per rete italiana
- Supporto telefonico

**Svantaggi**:
- API meno moderna
- Documentazione limitata

<a id="sms-implementation-details-1-3e66c32636-implementazione-con-twilio"></a>

#### Implementazione con Twilio

Sebbene più costoso, Twilio offre l'API più robusta e la migliore documentazione.

##### Installazione

```bash
composer require laravel-notification-channels/twilio
```

##### Configurazione

```php
// config/services.php
'twilio' => [
    'account_sid' => env('TWILIO_ACCOUNT_SID'),
    'auth_token' => env('TWILIO_AUTH_TOKEN'),
    'from' => env('TWILIO_FROM_NUMBER'),
],
```

```dotenv

# .env
TWILIO_ACCOUNT_SID=AC123...
TWILIO_AUTH_TOKEN=abc123...
TWILIO_FROM_NUMBER=+39XXXXXXXXXX
```

##### Creazione Notification Class

```php
namespace Modules\Notify\Notifications;

use Illuminate\Notifications\Notification;
use NotificationChannels\Twilio\TwilioChannel;
use NotificationChannels\Twilio\TwilioSmsMessage;

class AppointmentReminder extends Notification
{
    protected $appointment;

    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return [TwilioChannel::class];
    }

    public function toTwilio($notifiable)
    {
        $formattedDate = $this->appointment->formatted_date;
        $formattedTime = $this->appointment->formatted_time;
        $doctor = $this->appointment->doctor->name;

        return (new TwilioSmsMessage())
            ->content("Promemoria: hai un appuntamento il {$formattedDate} alle {$formattedTime} con il Dr. {$doctor}. Conferma rispondendo SI o annulla con NO.");
    }
}
```

##### Aggiunta del metodo `routeNotificationForTwilio` al Model

```php
namespace Modules\Patient\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    // ...

    public function routeNotificationForTwilio()
    {
        // Garantisci che il numero sia in formato E.164 (es. +393331234567)
        $phoneNumber = $this->phone_number;

        // Rimuovi eventuali spazi o caratteri non numerici
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Se inizia con 0, sostituisci con +39
        if (strpos($phoneNumber, '0') === 0) {
            $phoneNumber = '+39' . substr($phoneNumber, 1);
        }

        // Se non ha prefisso, aggiungi +39
        if (strpos($phoneNumber, '+') !== 0) {
            $phoneNumber = '+39' . $phoneNumber;
        }

        return $phoneNumber;
    }
}
```

##### Invio della notifica

```php
$user->notify(new AppointmentReminder($appointment));
```

<a id="sms-implementation-details-1-3e66c32636-implementazione-con-provider-italiani"></a>

#### Implementazione con Provider Italiani

##### SMSHosting

###### Installazione

SMSHosting non ha un canale di notifica Laravel ufficiale, quindi creiamo un canale personalizzato con Queueable Actions.

```bash
composer require smshosting/smshosting-api-php-client
composer require spatie/laravel-queueable-action
```

###### Creazione Queueable Action

```php
namespace Modules\Notify\Actions\SMS;

use Spatie\QueueableAction\QueueableAction;
use SMSHosting\Rest\Client;
use Illuminate\Support\Facades\Log;

class SendSMSHostingAction
{
    use QueueableAction;

    protected $client;

    public function __construct()
    {
        $this->client = new Client(
            config('sms.smshosting.username'),
            config('sms.smshosting.password')
        );
    }

    public function execute(string $to, string $content, array $options = [])
    {
        try {
            $response = $this->client->messages->send([
                'to' => $to,
                'text' => $content,
                'from' => config('sms.smshosting.sender'),
                'options' => $options,
            ]);

            Log::info('SMS inviato con successo', [
                'to' => $to,
                'provider' => 'SMSHosting',
                'message_id' => $response->getId() ?? null,
            ]);

            return $response;
        } catch (\Exception $e) {
            Log::error('Errore invio SMS', [
                'to' => $to,
                'provider' => 'SMSHosting',
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
```

###### Creazione Channel usando Queueable Action

```php
namespace Modules\Notify\Channels;

use Illuminate\Notifications\Notification;
use Modules\Notify\Actions\SMS\SendSMSHostingAction;

class SMSHostingChannel
{
    protected $sendSMSAction;

    public function __construct(SendSMSHostingAction $sendSMSAction)
    {
        $this->sendSMSAction = $sendSMSAction;
    }

    public function send($notifiable, Notification $notification)
    {
        if (! $to = $notifiable->routeNotificationForSMSHosting()) {
            return;
        }

        $message = $notification->toSMSHosting($notifiable);

        // Esecuzione asincrona dell'azione
        return $this->sendSMSAction->onQueue('sms')
            ->execute($to, $message->content, $message->options);
    }
}
```

###### Configurazione

```php
// config/sms.php
return [
    'smshosting' => [
        'username' => env('SMSHOSTING_USERNAME'),
        'password' => env('SMSHOSTING_PASSWORD'),
        'sender' => env('SMSHOSTING_SENDER', '<nome progetto>'),
        'sender' => env('SMSHOSTING_SENDER', '<nome progetto>'),
    ],
];
```

###### Creazione Message Class

```php
namespace Modules\Notify\Messages;

class SMSHostingMessage
{
    public $content;
    public $options = [];

    public function __construct($content = '')
    {
        $this->content = $content;
    }

    public function content($content)
    {
        $this->content = $content;

        return $this;
    }

    public function unicode()
    {
        $this->options['unicode'] = true;

        return $this;
    }

    public function flash()
    {
        $this->options['flash'] = true;

        return $this;
    }
}
```

##### Telcob

Telcob offre un servizio SMS con API REST. Implementiamo l'invio usando le Queueable Actions di Spatie.

###### Creazione Queueable Action

```php
namespace Modules\Notify\Actions\SMS;

use Spatie\QueueableAction\QueueableAction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendTelcobSMSAction
{
    use QueueableAction;

    protected $apiKey;
    protected $sender;
    protected $baseUrl = 'https://api.telcob.com/sms/v1';

    public function __construct()
    {
        $this->apiKey = config('sms.telcob.api_key');
        $this->sender = config('sms.telcob.sender');
    }

    public function execute(string $to, string $message, array $options = [])
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/send", [
                'to' => $to,
                'text' => $message,
                'from' => $this->sender,
                'options' => $options,
            ]);

            if ($response->successful()) {
                Log::info('SMS Telcob inviato con successo', [
                    'to' => $to,
                    'message_id' => $response->json('id') ?? null,
                ]);
            } else {
                Log::warning('Risposta negativa da Telcob', [
                    'to' => $to,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);
            }

            return $response;
        } catch (\Exception $e) {
            Log::error('Errore invio SMS Telcob', [
                'to' => $to,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
```

###### Creazione Channel per Telcob

```php
namespace Modules\Notify\Channels;

use Illuminate\Notifications\Notification;
use Modules\Notify\Actions\SMS\SendTelcobSMSAction;

class TelcobChannel
{
    protected $sendSMSAction;

    public function __construct(SendTelcobSMSAction $sendSMSAction)
    {
        $this->sendSMSAction = $sendSMSAction;
    }

    public function send($notifiable, Notification $notification)
    {
        if (! $to = $notifiable->routeNotificationForTelcob()) {
            return;
        }

        $message = $notification->toTelcob($notifiable);

        // Esecuzione asincrona dell'azione
        return $this->sendSMSAction->onQueue('sms')
            ->execute($to, $message->content, $message->options ?? []);
    }
}
```

<a id="sms-implementation-details-1-3e66c32636-gestione-dei-numeri-di-telefono"></a>

#### Gestione dei Numeri di Telefono

La gestione corretta dei numeri di telefono è cruciale per l'invio di SMS.

##### Formato E.164

Il formato E.164 è lo standard internazionale per i numeri di telefono:
- Inizia con il simbolo `+`
- Seguito dal prefisso internazionale (39 per l'Italia)
- Seguito dal numero senza lo zero iniziale
- Senza spazi o simboli

**Esempi**:
- `+393331234567` (corretto)
- `00393331234567` (non standard)
- `3331234567` (incompleto)
- `0331234567` (formato italiano locale)

##### Classe Helper per Formattazione

```php
namespace Modules\Notify\Helpers;

class PhoneNumberFormatter
{
    public static function formatToE164($phoneNumber, $defaultCountryCode = '39')
    {
        // Rimuovi tutti i caratteri non numerici
        $phoneNumber = preg_replace('/[^0-9+]/', '', $phoneNumber);

        // Se il numero inizia con + è già in formato internazionale
        if (strpos($phoneNumber, '+') === 0) {
            return $phoneNumber;
        }

        // Se inizia con 00, sostituisci con +
        if (strpos($phoneNumber, '00') === 0) {
            return '+' . substr($phoneNumber, 2);
        }

        // Se inizia con 0, assumi che sia un numero italiano e rimuovi lo 0
        if (strpos($phoneNumber, '0') === 0) {
            return '+' . $defaultCountryCode . substr($phoneNumber, 1);
        }

        // Altrimenti aggiungi solo il prefisso
        return '+' . $defaultCountryCode . $phoneNumber;
    }

    public static function isValidItalianMobile($phoneNumber)
    {
        $e164 = self::formatToE164($phoneNumber);

        // I numeri di cellulare italiani iniziano con +393
        return preg_match('/^\+393\d{8,9}$/', $e164) === 1;
    }
}
```

<a id="sms-implementation-details-1-3e66c32636-testing-delle-notifiche-sms"></a>

#### Testing delle Notifiche SMS

##### Mock Channel per Testing

```php
namespace Modules\Notify\Testing;

use Illuminate\Notifications\Notification;
use Modules\Notify\Channels\SMSHostingChannel;

class MockSMSChannel extends SMSHostingChannel
{
    public $messages = [];

    public function send($notifiable, Notification $notification)
    {
        $to = $notifiable->routeNotificationForSMSHosting();
        $message = $notification->toSMSHosting($notifiable);

        $this->messages[] = [
            'to' => $to,
            'content' => $message->content,
        ];

        return true;
    }
}
```

##### Feature Test

```php
namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Modules\Patient\Models\User;
use Modules\Appointment\Models\Appointment;
use Modules\Notify\Notifications\AppointmentReminder;
use Modules\Notify\Testing\MockSMSChannel;
use Illuminate\Support\Facades\Notification;

class SMSNotificationTest extends TestCase
{
    public function testAppointmentReminderSMS()
    {
        // Arrange
        $user = User::factory()->create(['phone_number' => '+393331234567']);
        $appointment = Appointment::factory()->create(['user_id' => $user->id]);

        $mockChannel = new MockSMSChannel();
        $this->app->instance(SMSHostingChannel::class, $mockChannel);

        // Act
        $user->notify(new AppointmentReminder($appointment));

        // Assert
        $this->assertCount(1, $mockChannel->messages);
        $this->assertEquals('+393331234567', $mockChannel->messages[0]['to']);
        $this->assertStringContainsString($appointment->formatted_date, $mockChannel->messages[0]['content']);
    }

    public function testSMSNotSentWhenPhoneInvalid()
    {
        // Arrange
        Notification::fake();
        $user = User::factory()->create(['phone_number' => 'invalid-number']);
        $appointment = Appointment::factory()->create(['user_id' => $user->id]);

        // Act
        $user->notify(new AppointmentReminder($appointment));

        // Assert
        Notification::assertNothingSent();
    }
}
```

<a id="sms-implementation-details-1-3e66c32636-pattern-avanzati"></a>

#### Pattern Avanzati

##### Notifiche Multi-canale con Fallback

```php
namespace Modules\Notify\Notifications;

use Illuminate\Notifications\Notification;
use NotificationChannels\Twilio\TwilioChannel;
use NotificationChannels\Twilio\TwilioSmsMessage;
use Modules\Notify\Emails\SpatieEmail;

class ImportantNotification extends Notification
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
        $channels = ['mail'];

        // Aggiungi SMS solo se l'utente ha un numero di telefono valido
        if ($notifiable->phone_number && $notifiable->sms_notifications_enabled) {
            $channels[] = TwilioChannel::class;
        }

        return $channels;
    }

    public function toMail($notifiable)
    {
        $email = new SpatieEmail($this->record, $this->slug);

        // IMPORTANTE: garantisci che ci sia sempre un destinatario
        if (method_exists($notifiable, 'routeNotificationFor')) {
            $email->to($notifiable->routeNotificationFor('mail'));
        }

        return $email;
    }

    public function toTwilio($notifiable)
    {
        return (new TwilioSmsMessage())
            ->content("Notifica importante: {$this->record->title}");
    }
}
```

##### Gestione Tentativi Falliti con Queueable Actions

Utilizzando le Queueable Actions di Spatie, è possibile gestire i tentativi falliti in modo elegante:

```php
namespace Modules\Notify\Actions\SMS;

use Spatie\QueueableAction\QueueableAction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Modules\Notify\Notifications\SMSFailureNotification;

class SendNotificationWithRetryAction
{
    use QueueableAction;

    // Configurazione della coda
    public $tries = 3;
    public $backoff = 60; // 1 minuto tra i tentativi
    public $queue = 'notifications';

    public function execute($notifiable, $notification, array $options = [])
    {
        try {
            // Invio della notifica
            $notifiable->notify($notification);

            // Registrazione del successo
            Log::info('Notifica inviata con successo', [
                'notifiable_type' => get_class($notifiable),
                'notifiable_id' => $notifiable->id,
                'notification_class' => get_class($notification),
            ]);

            return true;
        } catch (\Exception $e) {
            // Registrazione dell'errore
            Log::error('Errore invio notifica', [
                'error' => $e->getMessage(),
                'notifiable_id' => $notifiable->id,
                'notification_class' => get_class($notification),
                'attempt' => $options['attempt'] ?? 1,
            ]);

            // Incrementa il contatore di tentativi
            $attempt = ($options['attempt'] ?? 1) + 1;

            // Se non abbiamo superato il numero massimo di tentativi, ritenta
            if ($attempt <= $this->tries) {
                // Pianifica un nuovo tentativo dopo il backoff
                $this->onQueue($this->queue)
                     ->execute($notifiable, $notification, ['attempt' => $attempt]);
            } else {
                // Invia notifica di fallimento via email se abbiamo esaurito i tentativi
                $this->sendFailureNotification($notifiable, $notification);
            }

            // Propaga l'eccezione per gestione esterna
            throw $e;
        }
    }

    protected function sendFailureNotification($notifiable, $notification)
    {
        // Controlla se il notifiable ha un indirizzo email
        if (method_exists($notifiable, 'routeNotificationFor') && $notifiable->routeNotificationFor('mail')) {
            // Invia email di notifica del fallimento
            Notification::send(
                $notifiable,
                new SMSFailureNotification($notification)
            );
        }
    }
}
```

##### Utilizzo dell'Action

```php
namespace Modules\Notify\Services;

use Modules\Notify\Actions\SMS\SendNotificationWithRetryAction;
use Modules\Notify\Notifications\AppointmentReminder;

class AppointmentService
{
    public function sendReminders($appointments)
    {
        $sendNotificationAction = app(SendNotificationWithRetryAction::class);

        foreach ($appointments as $appointment) {
            // Crea la notifica
            $notification = new AppointmentReminder($appointment);

            // Invia la notifica con gestione tentativi via Queueable Action
            // L'esecuzione sarà asincrona sulla coda 'notifications'
            $sendNotificationAction->onQueue('notifications')
                                   ->execute($appointment->patient, $notification);
        }
    }
}
```
```

## Conformità Normativa

### GDPR e Privacy

Quando si inviano SMS, è necessario rispettare le normative GDPR:

1. **Consenso Esplicito**: Ottenere e documentare il consenso dell'utente
2. **Opt-Out**: Fornire istruzioni per disiscriversi dalle comunicazioni
3. **Minimizzazione Dati**: Inviare solo le informazioni necessarie
4. **Conservazione**: Definire politiche di conservazione dei log SMS
5. **Sicurezza**: Utilizzare canali sicuri per l'invio

### Template SMS GDPR-Compliant

```php
public function toTwilio($notifiable)
{
    return (new TwilioSmsMessage())
        ->content("<nome progetto>: Promemoria appuntamento {$this->appointment->formatted_date}.
        Per annullare rispondere NO. Per info: <nome progetto>.it/privacy");
        ->content("<nome progetto>: Promemoria appuntamento {$this->appointment->formatted_date}.
        Per annullare rispondere NO. Per info: <nome progetto>.it/privacy");
}
```

##### Registro dei Consensi

Implementare un sistema di registro dei consensi:

```php
namespace Modules\Notify\Models;

use Illuminate\Database\Eloquent\Model;

class ConsentLog extends Model
{
    protected $fillable = [
        'user_id',
        'channel',
        'consented_at',
        'ip_address',
        'user_agent',
        'consent_text',
        'revoked_at',
    ];

    protected $casts = [
        'consented_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->whereNotNull('consented_at')
            ->whereNull('revoked_at');
    }

    public function scopeForChannel($query, $channel)
    {
        return $query->where('channel', $channel);
    }
}
```

#### Collegamenti alla Documentazione Correlata

- [multi-channel-notifications-2.md](../../notifications/multi-channel-notifications-2.md)
- [sms-provider-configuration-2.md](#sms-provider-configuration-2-a91cc57481)
- [notifications-implementation-guide-2.md](../../notifications/notifications-implementation-guide-2.md)
- [telegram-notifications-guide-2.md](../../notifications/telegram-notifications-guide-2.md)


<a id="sms-provider-configuration-1-0c31ac420b"></a>

## Configurazione Provider SMS per le Notifiche

Fonte `notifications/sms-provider-configuration-1.md`

Questa documentazione descrive le opzioni disponibili per l'integrazione di servizi SMS nei sistemi di notifica di <nome progetto>, con focus sui diversi provider e sulla loro configurazione.
Questa documentazione descrive le opzioni disponibili per l'integrazione di servizi SMS nei sistemi di notifica di <nome progetto>, con focus sui diversi provider e sulla loro configurazione.

#### Indice

- [Panoramica Provider SMS](#sms-provider-configuration-1-0c31ac420b-panoramica-provider-sms)
- [Twilio](#sms-provider-configuration-1-0c31ac420b-twilio)
- [Vonage (ex Nexmo)](#sms-provider-configuration-1-0c31ac420b-vonage-ex-nexmo)
- [Plivo](#sms-provider-configuration-1-0c31ac420b-plivo)
- [Provider Italiani](#sms-provider-configuration-1-0c31ac420b-provider-italiani)
- [Implementazione Custom Channel](#sms-provider-configuration-1-0c31ac420b-implementazione-custom-channel)
- [Testing e Simulazione](#sms-provider-configuration-1-0c31ac420b-testing-e-simulazione)
- [Best Practices](#sms-provider-configuration-1-0c31ac420b-best-practices)

<a id="sms-provider-configuration-1-0c31ac420b-panoramica-provider-sms"></a>

#### Panoramica Provider SMS

| Provider | Pro | Contro | Best per |
|----------|-----|--------|----------|
| Twilio | API robusta, supporto globale, documentazione eccellente | Costo più elevato | Progetti enterprise, copertura globale |
| Vonage | Buona copertura in Europa, API semplice | Documentazione meno dettagliata | Progetti medi, focus europeo |
| Plivo | Tariffe competitive, buona qualità | Copertura minore in alcuni paesi | Progetti con budget limitato |
| SMShosting | Provider italiano, supporto locale | Copertura principalmente italiana | Progetti locali italiani |
| Telcob | Ottimizzato per il mercato italiano | API meno estesa | Cliniche e strutture sanitarie in Italia |

<a id="sms-provider-configuration-1-0c31ac420b-twilio"></a>

#### Twilio

##### Installazione

```bash
composer require laravel-notification-channels/twilio
```

##### Configurazione

```php
// config/services.php
'twilio' => [
    'account_sid' => env('TWILIO_ACCOUNT_SID'),
    'auth_token' => env('TWILIO_AUTH_TOKEN'),
    'from' => env('TWILIO_FROM_NUMBER'),
],
```

```dotenv

# .env
TWILIO_ACCOUNT_SID=AC123...
TWILIO_AUTH_TOKEN=abc123...
TWILIO_FROM_NUMBER=+39XXXXXXXXXX
```

##### Implementazione Notifica

```php
use NotificationChannels\Twilio\TwilioChannel;
use NotificationChannels\Twilio\TwilioSmsMessage;

class AppointmentNotification extends Notification
{
    public function via($notifiable)
    {
        return ['mail', TwilioChannel::class];
    }

    public function toTwilio($notifiable)
    {
        return (new TwilioSmsMessage())
            ->content("Il tuo appuntamento è stato confermato per il {$this->appointment->date}.");
    }
}
```

##### Configurazione Notifiable

```php
// App/Models/User.php
public function routeNotificationForTwilio()
{
    // Assicurati che il numero sia in formato E.164
    return '+39' . ltrim($this->phone_number, '0');
}
```

<a id="sms-provider-configuration-1-0c31ac420b-vonage-ex-nexmo"></a>

#### Vonage (ex Nexmo)

##### Installazione

```bash
composer require laravel-notification-channels/vonage
```

##### Configurazione

```php
// config/services.php
'vonage' => [
    'key' => env('VONAGE_KEY'),
    'secret' => env('VONAGE_SECRET'),
    'sms_from' => env('VONAGE_SMS_FROM'),
],
```

```dotenv

# .env
VONAGE_KEY=abcd1234
VONAGE_SECRET=xyz789...
VONAGE_SMS_FROM=<nome progetto>
VONAGE_SMS_FROM=<nome progetto>
```

##### Implementazione Notifica

```php
use NotificationChannels\Vonage\VonageChannel;
use NotificationChannels\Vonage\VonageMessage;

class AppointmentNotification extends Notification
{
    public function via($notifiable)
    {
        return ['mail', VonageChannel::class];
    }

    public function toVonage($notifiable)
    {
        return (new VonageMessage())
            ->content("Il tuo appuntamento è stato confermato per il {$this->appointment->date}.");
    }
}
```

##### Configurazione Notifiable

```php
public function routeNotificationForVonage()
{
    return $this->phone_number;
}
```

<a id="sms-provider-configuration-1-0c31ac420b-plivo"></a>

#### Plivo

##### Installazione

Plivo non ha un pacchetto Laravel ufficiale, ma può essere implementato come canale custom.

```bash
composer require plivo/plivo-php
```

##### Creazione Channel Custom

```php
namespace Modules\Notify\Channels;

use Illuminate\Notifications\Notification;
use Plivo\RestClient;

class PlivoChannel
{
    protected $client;

    public function __construct(RestClient $client)
    {
        $this->client = $client;
    }

    public function send($notifiable, Notification $notification)
    {
        if (! $to = $notifiable->routeNotificationFor('plivo')) {
            return;
        }

        $message = $notification->toPlivo($notifiable);

        $this->client->messages->create(
            config('services.plivo.from'),
            [$to],
            $message->content
        );
    }
}
```

##### Configurazione

```php
// config/services.php
'plivo' => [
    'auth_id' => env('PLIVO_AUTH_ID'),
    'auth_token' => env('PLIVO_AUTH_TOKEN'),
    'from' => env('PLIVO_FROM_NUMBER'),
],
```

```dotenv

# .env
PLIVO_AUTH_ID=MAXXXXXXXXXXXXXXXXXX
PLIVO_AUTH_TOKEN=ZmIwZTcyZWVkY2UXXXXXXXXXXXXXXXXX
PLIVO_FROM_NUMBER=+39XXXXXXXXXX
```

##### Implementazione ServiceProvider

```php
namespace Modules\Notify\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Notify\Channels\PlivoChannel;
use Plivo\RestClient;

class PlivoServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(PlivoChannel::class, function ($app) {
            return new PlivoChannel(
                new RestClient(
                    config('services.plivo.auth_id'),
                    config('services.plivo.auth_token')
                )
            );
        });
    }
}
```

<a id="sms-provider-configuration-1-0c31ac420b-provider-italiani"></a>

#### Provider Italiani

##### SMShosting

Un provider italiano con API ben documentata e supporto per Laravel.

###### Installazione

```bash
composer require smshosting/smshosting-php-sdk
```

###### Implementazione

```php
namespace Modules\Notify\Channels;

use Illuminate\Notifications\Notification;
use SMSHosting\Rest\Client as SMSHostingClient;

class SMSHostingChannel
{
    protected $client;

    public function __construct(SMSHostingClient $client)
    {
        $this->client = $client;
    }

    public function send($notifiable, Notification $notification)
    {
        if (! $to = $notifiable->routeNotificationFor('smshosting')) {
            return;
        }

        $message = $notification->toSMSHosting($notifiable);

        $this->client->messages->send([
            'to' => $to,
            'text' => $message->content,
            'from' => config('services.smshosting.sender'),
        ]);
    }
}
```

##### Telcob

Telcob è un provider SMS italiano specifico per il settore sanitario.

###### Configurazione API

```php
// config/services.php
'telcob' => [
    'key' => env('TELCOB_API_KEY'),
    'sender' => env('TELCOB_SENDER'),
],
```

<a id="sms-provider-configuration-1-0c31ac420b-implementazione-custom-channel"></a>

#### Implementazione Custom Channel

Se nessuno dei provider esistenti soddisfa le esigenze, è possibile implementare un canale personalizzato.

##### Creazione Messaggio

```php
namespace Modules\Notify\Messages;

class SMSMessage
{
    protected $content;
    protected $options = [];

    public function __construct(string $content = '')
    {
        $this->content = $content;
    }

    public function content(string $content): self
    {
        $this->content = $content;

        return $this;
    }

    public function option(string $key, $value): self
    {
        $this->options[$key] = $value;

        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function getOptions(): array
    {
        return $this->options;
    }
}
```

##### Creazione Channel

```php
namespace Modules\Notify\Channels;

use Illuminate\Notifications\Notification;
use GuzzleHttp\Client as HttpClient;

class CustomSMSChannel
{
    protected $client;
    protected $baseUrl;
    protected $apiKey;

    public function __construct(HttpClient $client, string $baseUrl, string $apiKey)
    {
        $this->client = $client;
        $this->baseUrl = $baseUrl;
        $this->apiKey = $apiKey;
    }

    public function send($notifiable, Notification $notification)
    {
        if (! $to = $notifiable->routeNotificationFor('sms')) {
            return;
        }

        $message = $notification->toSMS($notifiable);

        return $this->client->post("{$this->baseUrl}/send", [
            'headers' => [
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'to' => $to,
                'message' => $message->getContent(),
                'from' => config('services.sms.sender'),
                'options' => $message->getOptions(),
            ],
        ]);
    }
}
```

<a id="sms-provider-configuration-1-0c31ac420b-testing-e-simulazione"></a>

#### Testing e Simulazione

Per testare l'invio di SMS senza utilizzare un servizio reale:

##### Creazione Driver di Test

```php
namespace Modules\Notify\Testing;

use Modules\Notify\Channels\CustomSMSChannel;

class TestSMSChannel extends CustomSMSChannel
{
    public $messages = [];

    public function send($notifiable, $notification)
    {
        if (! $to = $notifiable->routeNotificationFor('sms')) {
            return;
        }

        $message = $notification->toSMS($notifiable);

        $this->messages[] = [
            'to' => $to,
            'content' => $message->getContent(),
            'options' => $message->getOptions(),
        ];
    }
}
```

##### Configurazione per Test

```php
// In un service provider
$this->app->bind(CustomSMSChannel::class, function ($app) {
    if ($app->environment('testing')) {
        return new TestSMSChannel();
    }

    return new CustomSMSChannel(
        new HttpClient(),
        config('services.sms.base_url'),
        config('services.sms.api_key')
    );
});
```

<a id="sms-provider-configuration-1-0c31ac420b-best-practices"></a>

#### Best Practices

1. **Formattazione Numeri**: Standardizza sempre i numeri in formato E.164 (+39XXXXXXXXXX).

2. **Gestione Fallimenti**: Implementa logica per gestire fallimenti nell'invio.

3. **Controllo Lunghezza**: Gli SMS hanno un limite di caratteri, verifica la lunghezza.

4. **Contenuto Appropriato**: Evita caratteri speciali o emoji che potrebbero causare problemi.

5. **Rate Limiting**: Implementa limiti di invio per evitare abusi o costi eccessivi.

6. **Conformità GDPR**: Includi sempre un modo per disiscriversi dalle comunicazioni SMS.

7. **Monitoraggio Costi**: Implementa un sistema di tracking per monitorare i costi degli SMS.

8. **Validazione Numeri**: Valida i numeri di telefono prima dell'invio.

9. **Queueing**: Utilizza le code per invii massivi.

```php
class AppointmentNotification extends Notification implements ShouldQueue
{
    // Implementazione...
}
```

10. **Logging**: Registra tutti i tentativi di invio, successi e fallimenti.

```php
Log::info('SMS sent', [
    'to' => $to,
    'message' => $message->getContent(),
    'status' => $response->getStatusCode(),
]);
```

#### Collegamenti alla Documentazione Correlata

- [multi-channel-notifications-2.md](../../notifications/multi-channel-notifications-2.md)
- [notifications-implementation-guide-2.md](../../notifications/notifications-implementation-guide-2.md)
- [telegram-notifications-guide-2.md](../../notifications/telegram-notifications-guide-2.md)


<a id="sms-action-factory-resolution-2-07b70052b9"></a>

## Risoluzione dinamica vs match esplicito in SmsActionFactory

Fonte `sms-action-factory-resolution-2.md`

#### Contesto

Nel factory `SmsActionFactory`, invece di usare un `match` esplicito per risolvere la classe action in base al driver, si può calcolare dinamicamente il nome della classe action tramite una formula.

---

title: "sms action factory resolution"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sms action factory resolution"
issues: []
discussions: []
#### 1. Esempio di match esplicito

```php
$action = match ($driver) {
    'smsfactor' => app(SendSmsFactorSMSAction::class),
    'twilio' => app(SendTwilioSMSAction::class),
    'nexmo' => app(SendNexmoSMSAction::class),
    'plivo' => app(SendPlivoSMSAction::class),
    'gammu' => app(SendGammuSMSAction::class),
    'netfun' => app(SendNetfunSMSAction::class),
    default => throw new Exception("Unsupported SMS driver: {$driver}"),
};
```

---

#### 2. Esempio di risoluzione dinamica tramite formula

```php
$driverStudly = Str::studly($driver); // es: smsfactor -> Smsfactor
$class = "Modules\\Notify\\Actions\\SMS\\Send{$driverStudly}SMSAction";
if (!class_exists($class)) {
    throw new Exception("Action class non trovata per driver: {$driver}");
}
$action = app($class);
```

---

#### 3. Vantaggi della risoluzione dinamica
- **Scalabilità**: aggiungere un nuovo driver non richiede modifiche al factory, basta rispettare la convenzione di naming.
- **DRY**: elimina la duplicazione di codice e la necessità di aggiornare il match ad ogni nuovo driver.
- **Manutenzione**: meno punti di rottura, meno rischio di dimenticare un driver.
- **Coerenza**: forza l'adozione di una naming convention chiara e uniforme.

**Percentuale vantaggi:** 80%

---

#### 4. Svantaggi della risoluzione dinamica
- **Errori silenziosi**: se il nome della classe non rispetta la convenzione, l'errore viene fuori solo a runtime.
- **Refactoring rischioso**: rinominare una classe senza aggiornare la formula può rompere il sistema.
- **Meno esplicito**: la lista dei driver supportati non è visibile a colpo d'occhio nel codice.
- **IDE e static analysis**: meno supporto per refactoring automatici e suggerimenti.

**Percentuale svantaggi:** 20%

---

#### 5. Best practice consigliata
- Usare la risoluzione dinamica **solo se** la naming convention è rigorosamente rispettata e documentata.
- Aggiungere test automatici che verifichino la presenza della classe action per ogni driver configurato.
- Documentare chiaramente la formula e la convenzione di naming.
- In caso di driver "speciali" o legacy, prevedere un fallback o una mappa custom.

---

#### 6. Formula consigliata

```php
$driverStudly = Str::studly($driver); // es: smsfactor -> Smsfactor
$class = "Modules\\Notify\\Actions\\SMS\\Send{$driverStudly}SMSAction";
if (!class_exists($class)) {
    throw new Exception("Action class non trovata per driver: {$driver}");
}
return app($class);
```

---

#### 7. Conclusione

La risoluzione dinamica tramite formula è **più scalabile e manutenibile** rispetto al match esplicito, ma richiede disciplina nella naming convention e test automatici di coerenza. In progetti modulari e in crescita è la scelta preferibile, purché ben documentata e sorvegliata.


<a id="sms-actions-pattern-2-0364996ec5"></a>

## Pattern per le Azioni SMS

Fonte `sms-actions-pattern-2.md`

#### Struttura e Convenzioni

, le azioni di invio SMS seguono un pattern ben definito per garantire coerenza, manutenibilità e estensibilità. Questo documento descrive il pattern corretto da seguire per tutte le azioni SMS.

#### Regola Fondamentale: Corrispondenza Driver-Azione

**Per ogni driver configurato in `config/sms.php` deve esistere una corrispondente azione in `app/Actions/SMS/`.**

Esempio:
- Driver `netfun` → Azione `SendNetfunSMSAction`
- Driver `twilio` → Azione `SendTwilioSMSAction`
- Driver `smsfactor` → Azione `SendSmsFactorSMSAction`

Questa corrispondenza è essenziale per garantire che tutti i driver configurati possano essere utilizzati in modo coerente attraverso l'interfaccia comune.

#### 1. Interfaccia Comune

Tutte le azioni di invio SMS devono implementare l'interfaccia `SmsActionInterface`:

```php
<?php

namespace Modules\Notify\Contracts;

use Modules\Notify\Datas\SmsData;

interface SmsActionInterface
{
    /**
     * Invia un SMS utilizzando il provider specifico.
     *
     * @param SmsData $smsData I dati del messaggio SMS
     * @return array Risultato dell'operazione
     */
    public function execute(SmsData $smsData): array;
}
```

Questa interfaccia garantisce che tutte le azioni SMS abbiano un metodo `execute` che accetta un oggetto `SmsData` come parametro.

#### 2. Struttura delle Azioni SMS

Le azioni SMS devono essere posizionate nella directory `/Modules/Notify/app/Actions/SMS/` e seguire questa convenzione di nomenclatura:

```
Send{DriverName}SMSAction.php
```

Dove `{DriverName}` è il nome del driver in PascalCase (es. `Netfun`, `Twilio`, `SmsFactor`).

Ogni azione deve seguire questa struttura:

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\SMS;

use Exception;
use Modules\Notify\Contracts\SmsActionInterface;
use Modules\Notify\Datas\SmsData;
use Spatie\QueueableAction\QueueableAction;

final class Send{Provider}SMSAction implements SmsActionInterface
{
    use QueueableAction;

    // Proprietà specifiche del provider
    
    /**
     * Create a new action instance.
     */
    public function __construct()
    {
        // Inizializzazione delle proprietà dal file di configurazione
    }

    /**
     * Invia un SMS tramite l'API del provider
     *
     * @param SmsData $smsData I dati del messaggio SMS
     * @return array Risultato dell'operazione
     * @throws Exception In caso di errore durante l'invio
     */
    public function execute(SmsData $smsData): array
    {
        // Implementazione specifica per il provider
    }
}
```

#### 3. Configurazione

La configurazione per i provider SMS deve seguire il pattern standardizzato nel file `config/sms.php`:

```php
return [
    'default' => env('SMS_DRIVER', 'netfun'),
    
    'from' => env('SMS_FROM'),
    'debug' => env('SMS_DEBUG', false),
    'timeout' => env('SMS_TIMEOUT', 30),
    
    'drivers' => [
        'netfun' => [
            'token' => env('NETFUN_TOKEN'),
            'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),
        ],
        'esendex' => [
            'username' => env('ESENDEX_USERNAME'),
            'password' => env('ESENDEX_PASSWORD'),
            'sender' => env('ESENDEX_SENDER'),
        ],
        // Altri provider...
    ],
    
    'retry' => [
        'attempts' => env('SMS_RETRY_ATTEMPTS', 3),
        'delay' => env('SMS_RETRY_DELAY', 60),
    ],
    
    'rate_limit' => [
        'enabled' => env('SMS_RATE_LIMIT_ENABLED', true),
        'max_attempts' => env('SMS_RATE_LIMIT_MAX_ATTEMPTS', 60),
        'decay_minutes' => env('SMS_RATE_LIMIT_DECAY_MINUTES', 1),
    ],
];
```

#### 4. Data Transfer Objects (DTO)

Per l'invio di SMS, si deve utilizzare esclusivamente il DTO `SmsData`:

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Datas;

use Spatie\LaravelData\Data;

class SmsData extends Data
{
    public string $from;
    public string $to;
    public string $body;
}
```

Se un provider richiede parametri aggiuntivi, questi devono essere gestiti internamente all'azione specifica, senza modificare l'interfaccia pubblica.

#### 5. Gestione di Provider Specifici

Se un provider richiede parametri aggiuntivi non presenti in `SmsData`, è possibile:

1. Estendere `SmsData` per usi interni all'azione
2. Convertire `SmsData` in un formato specifico per il provider
3. Utilizzare valori predefiniti o configurazioni per i parametri mancanti

Esempio di conversione interna:

```php
public function execute(SmsData $smsData): array
{
    // Conversione interna per adattarsi alle esigenze del provider
    $providerSpecificData = [
        'recipient' => $this->normalizePhoneNumber($smsData->to),
        'message' => $smsData->body,
        'sender' => $smsData->from ?? $this->defaultSender,
        'reference' => (string) Str::uuid(), // Generato internamente
        'scheduledDate' => null, // Non supportato da SmsData, usa valore predefinito
    ];
    
    // Resto dell'implementazione...
}
```

#### 6. Errori Comuni da Evitare

1. **Modificare l'interfaccia pubblica**: Mai modificare la firma del metodo `execute` per accettare tipi diversi da `SmsData`
2. **Duplicare la logica**: Utilizzare metodi privati/protetti per la logica comune tra le azioni
3. **Accesso diretto alla configurazione**: Utilizzare il pattern corretto per accedere alla configurazione
4. **Ignorare la gestione degli errori**: Implementare sempre una gestione robusta degli errori

#### 7. Esempi di Implementazione

##### SendNetfunSMSAction

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\SMS;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Notify\Actions\SMS\SmsActionInterface;
use Modules\Notify\Datas\SmsData;
use Spatie\QueueableAction\QueueableAction;

final class SendNetfunSMSAction implements SmsActionInterface
{
    use QueueableAction;

    public string $token;
    public string $endpoint;
    public array $vars = [];
    protected bool $debug;
    protected int $timeout;
    protected ?string $defaultSender;

    public function __construct()
    {
        // Parametri specifici del provider
        $token = config('sms.drivers.netfun.token');
        if (!is_string($token)) {
            throw new Exception('Token API Netfun non configurato. Aggiungere NETFUN_TOKEN al file .env');
        }
        $this->token = $token;
        $this->endpoint = config('sms.drivers.netfun.api_url', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json');

        // Parametri a livello di root
        $this->defaultSender = config('sms.from');
        $this->debug = (bool) config('sms.debug', false);
        $this->timeout = (int) config('sms.timeout', 30);
    }

    public function execute(SmsData $smsData): array
    {
        // Implementazione...
    }
}
```

#### 8. Conclusioni

Seguire questo pattern garantisce:

1. **Coerenza**: Tutte le azioni SMS hanno la stessa interfaccia
2. **Manutenibilità**: Il codice è più facile da mantenere e aggiornare
3. **Estensibilità**: È facile aggiungere nuovi provider SMS
4. **Testabilità**: Le azioni sono facilmente testabili grazie all'interfaccia comune

---

title: "sms actions pattern"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sms actions pattern"
issues: []
discussions: []
*Ultimo aggiornamento: 2023-05-12*


<a id="sms-config-structure-1-a305e3716b"></a>

## Struttura della Configurazione SMS

Fonte `sms-config-structure-1.md`

#### Introduzione

Questo documento definisce la struttura corretta del file di configurazione SMS (`config/sms.php`) nel modulo Notify, con particolare attenzione alla gestione delle configurazioni generiche vs specifiche per provider.

#### Struttura Generale

Il file `config/sms.php` è organizzato in sezioni distinte:

```php
return [
    // Driver predefinito
    'default' => env('SMS_DRIVER', 'default_provider'),

    // Configurazione dei driver/provider
    'drivers' => [
        // Configurazioni specifiche per provider...
    ],

    // Configurazioni generiche per tutti i provider
    'queue' => env('SMS_QUEUE', 'default'),
    'retry' => [...],
    'rate_limit' => [...],
    'logging' => [...],
    'validation' => [...],
];
```

#### Configurazioni Generiche vs Specifiche

##### 1. Configurazioni Generiche

Le configurazioni generiche si applicano a **tutti** i provider SMS e sono definite a livello di root nel file di configurazione:

```php
'retry' => [
    'attempts' => env('SMS_RETRY_ATTEMPTS', 3),
    'delay' => env('SMS_RETRY_DELAY', 60),
],

'rate_limit' => [
    'enabled' => env('SMS_RATE_LIMIT_ENABLED', true),
    'max_attempts' => env('SMS_RATE_LIMIT_MAX_ATTEMPTS', 60),
    'decay_minutes' => env('SMS_RATE_LIMIT_DECAY_MINUTES', 1),
],
```

##### 2. Configurazioni Specifiche per Provider

Le configurazioni specifiche per provider sono definite all'interno della sezione `drivers` e contengono **solo** i parametri specifici per quel provider:

```php
'drivers' => [
    'netfun' => [
        // Credenziali e parametri di connessione
        'username' => env('NETFUN_USERNAME'),
        'password' => env('NETFUN_PASSWORD'),
        'sender' => env('NETFUN_SENDER', '<nome progetto>'),
        'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),

        // Configurazioni avanzate specifiche per Netfun
        'circuit_breaker' => [
            'threshold' => env('NETFUN_CIRCUIT_BREAKER_THRESHOLD', 5),
            'timeout' => env('NETFUN_CIRCUIT_BREAKER_TIMEOUT', 60),
        ],
    ],

    'twilio' => [
        'account_sid' => env('TWILIO_ACCOUNT_SID'),
        'auth_token' => env('TWILIO_AUTH_TOKEN'),
        'from' => env('TWILIO_FROM'),
    ],

    // Altri provider...
],
```

#### Regola Fondamentale: Evitare Duplicazioni

**IMPORTANTE**: Evitare di duplicare le configurazioni generiche all'interno delle configurazioni specifiche per provider. Ad esempio:

❌ **ERRATO**:
```php
'drivers' => [
    'netfun' => [
        // ...
        'max_retries' => env('NETFUN_MAX_RETRIES', 3),      // Duplica 'retry.attempts'
        'retry_delay' => env('NETFUN_RETRY_DELAY', 1),      // Duplica 'retry.delay'
        'rate_limit' => env('NETFUN_RATE_LIMIT', 100),      // Duplica 'rate_limit.max_attempts'
        'rate_limit_window' => env('NETFUN_RATE_LIMIT_WINDOW', 60), // Duplica 'rate_limit.decay_minutes'
        // ...
    ],
],
```

✅ **CORRETTO**:
```php
// Configurazioni generiche a livello di root
'retry' => [
    'attempts' => env('SMS_RETRY_ATTEMPTS', 3),
    'delay' => env('SMS_RETRY_DELAY', 60),
],

'rate_limit' => [
    'enabled' => env('SMS_RATE_LIMIT_ENABLED', true),
    'max_attempts' => env('SMS_RATE_LIMIT_MAX_ATTEMPTS', 60),
    'decay_minutes' => env('SMS_RATE_LIMIT_DECAY_MINUTES', 1),
],

// Solo configurazioni specifiche per provider nella sezione 'drivers'
'drivers' => [
    'netfun' => [
        'username' => env('NETFUN_USERNAME'),
        'password' => env('NETFUN_PASSWORD'),
        'sender' => env('NETFUN_SENDER', '<nome progetto>'),
        'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),

        // Solo configurazioni veramente specifiche per Netfun
        'circuit_breaker' => [
            'threshold' => env('NETFUN_CIRCUIT_BREAKER_THRESHOLD', 5),
            'timeout' => env('NETFUN_CIRCUIT_BREAKER_TIMEOUT', 60),
        ],
    ],
],
```

#### Gestione Precedenze

Quando sia le configurazioni generiche che quelle specifiche per provider sono presenti:

1. Le configurazioni specifiche per provider hanno **precedenza** sulle configurazioni generiche
2. Il codice che utilizza queste configurazioni deve implementare questa logica di precedenza

Esempio di implementazione della logica di precedenza:

```php
// In una classe che gestisce l'invio SMS
$retryAttempts = $config['drivers'][$driver]['max_retries'] ?? $config['retry']['attempts'];
$retryDelay = $config['drivers'][$driver]['retry_delay'] ?? $config['retry']['delay'];
```

#### Checklist di Verifica

- [ ] Configurazioni generiche (retry, rate_limit, ecc.) definite a livello di root
- [ ] Configurazioni specifiche per provider definite solo nella sezione `drivers`
- [ ] Nessuna duplicazione tra configurazioni generiche e specifiche
- [ ] Logica di precedenza implementata nel codice che utilizza queste configurazioni

#### Collegamenti

- [Configurazione Netfun](../reference/raccolta-strumenti.md#netfun-config-requirements-49bda1cd40)
- [Provider SMS Supportati](../reference/raccolta-strumenti.md#sms-provider-configuration-d799eda7ab)
- [Configurazione Netfun](../reference/raccolta-strumenti.md#netfun-config-requirements-49bda1cd40)
- [Provider SMS Supportati](../reference/raccolta-strumenti.md#sms-provider-configuration-d799eda7ab)

---

title: "sms config structure 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sms config structure 1"
issues: []
discussions: []
*Ultimo aggiornamento: 2025-05-12*


<a id="sms-configuration-access-pattern-1-2046ce1f61"></a>

## Pattern di Accesso alla Configurazione SMS

Fonte `sms-configuration-access-pattern-1.md`

#### Problema Identificato

È stato identificato un errore comune nell'implementazione delle azioni SMS: l'utilizzo di `config('services.*.token')` invece di `config('sms.drivers.*.token')`.

Questo errore viola i principi di modularità e coerenza dell'architettura di <nome progetto>, dove ogni modulo gestisce le proprie configurazioni in file dedicati.

#### Pattern Corretto

##### ❌ Pattern ERRATO

```php
// ERRATO: Accesso alla configurazione tramite services
$token = config('services.netfun.token');
$endpoint = 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json';

// ERRATO: Parametri globali recuperati in modo inconsistente
$defaultSender = config('sms.from');
$debug = (bool) config('sms.debug', false);
$timeout = (int) config('sms.timeout', 30);
```

##### ✅ Pattern CORRETTO

```php
// CORRETTO: Accesso alla configurazione tramite sms.drivers
$token = config('sms.drivers.netfun.token');
$endpoint = config('sms.drivers.netfun.api_url', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json');

// CORRETTO: Parametri globali recuperati in modo coerente
$defaultSender = config('sms.from');
$debug = (bool) config('sms.debug', false);
$timeout = (int) config('sms.timeout', 30);
```

#### Motivazione

1. **Coerenza**: Tutte le configurazioni relative agli SMS devono provenire dal file `config/sms.php`
2. **Modularità**: Ogni modulo gestisce le proprie configurazioni
3. **Manutenibilità**: Facilita la manutenzione avendo un'unica fonte di verità per le configurazioni
4. **Standardizzazione**: Segue la struttura standardizzata documentata in [sms-config-structure-2.md](../../sms-config-structure-2.md)

#### Checklist di Verifica

Per ogni azione SMS, verificare che:

- [ ] La configurazione del provider sia recuperata da `config('sms.drivers.*')`
- [ ] I parametri globali siano recuperati da `config('sms.*')`
- [ ] Non ci siano riferimenti a `config('services.*')`
- [ ] Vengano utilizzati valori predefiniti appropriati
- [ ] Sia implementata la gestione degli errori per configurazioni mancanti

#### Collegamenti

- [Struttura della Configurazione SMS](../../sms-config-structure-2.md)
- [Requisiti di Configurazione Netfun](#netfun-config-requirements-2-1351e2622e)
- [Pattern Factory per SMS](../../sms-action-factory-analysis-2.md)

<a id="sms-configuration-access-pattern-2-cd914345a4"></a>

Variante `sms-configuration-access-pattern-2.md` di `sms-configuration-access-pattern-1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "sms configuration access pattern"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "sms configuration access pattern"
issues: []
discussions: []
~~~

</details>

> Questo errore viola i principi di modularità e coerenza dell'architettura di SaluteOra, dove ogni modulo gestisce le proprie configurazioni in file dedicati.


<a id="sms-factor-data-implementation-2-acd490a1ab"></a>

## SmsFactorData Implementation Summary

Fonte `sms-factor-data-implementation-2.md`

#### Overview

This document summarizes the implementation of the `SmsFactorData` class and the refactoring of `SendSmsFactorSMSAction` to follow the same pattern as `AgiletelecomData`.

#### Changes Made

##### 1. Created SmsFactorData Class

**File**: `/Modules/Notify/app/Datas/SMS/SmsFactorData.php`

- **Purpose**: Centralized configuration management for SMSFactor SMS provider
- **Pattern**: Follows the same structure as `AgiletelecomData`
- **Features**:
  - Singleton pattern implementation
  - Configuration loading from `config('sms.drivers.smsfactor')`
  - Authentication header generation
  - Helper methods for common operations

**Key Properties**:
- `$token`: SMSFactor API token
- `$base_url`: API endpoint URL (default: https://api.smsfactor.com)
- `$auth_type`: Authentication type (default: 'bearer')
- `$timeout`: HTTP request timeout (default: 30 seconds)

**Key Methods**:
- `make()`: Singleton factory method
- `getAuthHeaders()`: Returns Bearer authentication headers
- `getBaseUrl()`: Returns configured base URL
- `getTimeout()`: Returns configured timeout

##### 2. Refactored SendSmsFactorSMSAction

**File**: `/Modules/Notify/app/Actions/SMS/SendSmsFactorSMSAction.php`

**Changes**:
- Replaced manual configuration handling with `SmsFactorData` usage
- Removed redundant properties (`$token`, `$baseUrl`, `$timeout`)
- Simplified constructor logic
- Updated `execute()` method to use data class methods

**Before**:
```php
private string $token;
private string $baseUrl;
private int $timeout;

public function __construct()
{
    $config = config('sms.drivers.smsfactor');
    $this->token = $config['token'] ?? null;
    $this->baseUrl = $config['base_url'] ?? 'https://api.smsfactor.com';
    $this->timeout = (int) config('sms.timeout', 30);
}
```

**After**:
```php
private SmsFactorData $smsFactorData;

public function __construct()
{
    $this->smsFactorData = SmsFactorData::make();
    
    if (!$this->smsFactorData->token) {
        throw new Exception('Token SMSFactor non configurato in sms.php');
    }
}
```

##### 3. Updated Documentation

**Files Created/Updated**:
- `/Modules/Notify/project_docs/sms/drivers/smsfactor/data-class.md`: Comprehensive documentation for `SmsFactorData`
- `/Modules/Notify/project_docs/sms-implementation-2.md`: Updated to include data class information

**Documentation Includes**:
- Complete class structure and properties
- Method descriptions and usage examples
- Configuration requirements
- Environment variable setup
- Usage patterns and best practices
- Migration guide from direct configuration access

#### Benefits of This Implementation

##### 1. Consistency
- Follows the same pattern as `AgiletelecomData`
- Standardized approach across SMS providers
- Consistent method naming and structure

##### 2. Type Safety
- Leverages Spatie Laravel Data for type safety
- Explicit property types and method signatures
- Better IDE support and autocompletion

##### 3. Centralized Configuration
- Single point of configuration management
- Singleton pattern prevents multiple configuration loads
- Easy to extend with additional properties

##### 4. Maintainability
- Cleaner action classes with reduced complexity
- Separation of concerns between configuration and business logic
- Easier testing with mockable data objects

##### 5. Reusability
- Data class can be used by other SMS-related classes
- Helper methods reduce code duplication
- Standardized authentication header generation

#### Configuration Requirements

##### Environment Variables
```env
SMSFACTOR_TOKEN=your_smsfactor_api_token
SMSFACTOR_BASE_URL=https://api.smsfactor.com
```

##### SMS Configuration
```php
// config/sms.php
'drivers' => [
    'smsfactor' => [
        'token' => env('SMSFACTOR_TOKEN'),
        'base_url' => env('SMSFACTOR_BASE_URL', 'https://api.smsfactor.com'),
    ],
],
```

#### Usage Example

```php
use Modules\Notify\Datas\SMS\SmsFactorData;
use Modules\Notify\Actions\SMS\SendSmsFactorSMSAction;

// Get configuration data
$smsFactorData = SmsFactorData::make();

// Use in action
$action = new SendSmsFactorSMSAction();
$result = $action->execute($smsData);

// Direct usage of data class
$headers = $smsFactorData->getAuthHeaders();
$baseUrl = $smsFactorData->getBaseUrl();
```

#### Testing Considerations

The new implementation makes testing easier by allowing mock data objects:

```php
// Create test data
$testData = SmsFactorData::from([
    'token' => 'test_token',
    'base_url' => 'https://test.smsfactor.com',
    'timeout' => 10
]);

// Use in tests
$headers = $testData->getAuthHeaders();
$this->assertEquals('Bearer test_token', $headers['Authorization']);
```

#### Future Enhancements

1. **Additional Providers**: The same pattern can be applied to other SMS providers
2. **Configuration Validation**: Add validation rules to the data class
3. **Caching**: Implement configuration caching for better performance
4. **Monitoring**: Add logging and monitoring capabilities to the data class

#### Related Files

- `/Modules/Notify/app/Datas/SMS/AgiletelecomData.php`: Similar implementation for Agiletelecom
- `/Modules/Notify/app/Actions/SMS/SendSmsFactorSMSAction.php`: Refactored action class
- `/Modules/Notify/config/sms.php`: SMS configuration file
- `/Modules/Notify/project_docs/sms-implementation-2.md`: General SMS implementation documentation

#### Conclusion

The implementation of `SmsFactorData` and the refactoring of `SendSmsFactorSMSAction` successfully follows the established pattern and provides a more maintainable, type-safe, and consistent approach to SMS provider configuration management. This change aligns with the project's architecture principles and makes the codebase more robust and easier to extend.


<a id="sms-global-vs-specific-params-2-75530dd7d5"></a>

## Parametri a Livello di Root vs Specifici per Provider nella Configurazione SMS

Fonte `sms-global-vs-specific-params-2.md`

#### Introduzione

Questo documento chiarisce la distinzione fondamentale tra parametri a livello di root e specifici per provider nella configurazione SMS del modulo Notify. Una corretta comprensione di questa distinzione è essenziale per evitare duplicazioni e inconsistenze nella configurazione.

#### Struttura della Configurazione

La configurazione SMS segue una struttura gerarchica con due livelli principali:

1. **Livello Root**: Parametri comuni che si applicano a tutti i provider SMS
2. **Livello Provider**: Parametri che sono specifici per un determinato provider

```php
return [
    // Parametri a livello di root
    'default' => env('SMS_DRIVER', 'default_provider'),
    'from' => env('SMS_FROM'),
    'debug' => env('SMS_DEBUG', false),
    'queue' => env('SMS_QUEUE', 'default'),
    'retry' => [...],
    'rate_limit' => [...],
    'circuit_breaker' => [...],
    
    // Parametri specifici per provider (nella sezione 'drivers')
    'drivers' => [
        'provider1' => [
            // Solo parametri specifici per questo provider
        ],
        'provider2' => [
            // Solo parametri specifici per questo provider
        ],
    ],
];
```

#### Parametri a Livello di Root

I parametri a livello di root sono definiti direttamente nel file di configurazione e si applicano a tutti i provider SMS. Questi parametri **NON devono essere duplicati** nella configurazione specifica di ciascun provider.

##### Esempi di Parametri a Livello di Root

| Parametro | Descrizione | Variabile d'Ambiente |
|-----------|-------------|----------------------|
| `from` | Mittente predefinito per tutti i messaggi | `SMS_FROM` |
| `debug` | Modalità debug per tutti i provider | `SMS_DEBUG` |
| `queue` | Coda per l'invio asincrono | `SMS_QUEUE` |
| `retry.attempts` | Numero di tentativi di invio | `SMS_RETRY_ATTEMPTS` |
| `retry.delay` | Ritardo tra i tentativi (secondi) | `SMS_RETRY_DELAY` |
| `rate_limit.enabled` | Abilitazione del rate limiting | `SMS_RATE_LIMIT_ENABLED` |
| `rate_limit.max_attempts` | Numero massimo di tentativi | `SMS_RATE_LIMIT_MAX_ATTEMPTS` |
| `rate_limit.decay_minutes` | Finestra temporale per il rate limiting | `SMS_RATE_LIMIT_DECAY_MINUTES` |
| `circuit_breaker.enabled` | Abilitazione del circuit breaker | `SMS_CIRCUIT_BREAKER_ENABLED` |
| `circuit_breaker.threshold` | Soglia di errori per il circuit breaker | `SMS_CIRCUIT_BREAKER_THRESHOLD` |
| `circuit_breaker.timeout` | Timeout del circuit breaker (secondi) | `SMS_CIRCUIT_BREAKER_TIMEOUT` |

#### Parametri Specifici per Provider

I parametri specifici per provider sono definiti all'interno della sezione `drivers` e si applicano solo al provider specifico. Questi parametri **NON devono duplicare** i parametri globali.

##### Esempi di Parametri Specifici per Provider

###### Twilio

```php
'twilio' => [
    'account_sid' => env('TWILIO_ACCOUNT_SID'),
    'auth_token' => env('TWILIO_AUTH_TOKEN'),
],
```

###### Netfun

```php
'netfun' => [
    'token' => env('NETFUN_TOKEN'),
    'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),
    'callback_url' => env('NETFUN_CALLBACK_URL'),
    'circuit_breaker' => [  // Solo se necessario sovrascrivere il comportamento globale
        'threshold' => env('NETFUN_CIRCUIT_BREAKER_THRESHOLD', 5),
        'timeout' => env('NETFUN_CIRCUIT_BREAKER_TIMEOUT', 60),
    ],
],
```

#### Errori Comuni da Evitare

##### 1. Duplicazione di Parametri a Livello di Root

❌ **Errato**:
```php
'netfun' => [
    'token' => env('NETFUN_TOKEN'),
    'from' => env('NETFUN_FROM'),  // ERRORE: duplica il parametro 'from' a livello di root
    'debug' => env('NETFUN_DEBUG', false),  // ERRORE: duplica il parametro 'debug' a livello di root
],
```

✅ **Corretto**:
```php
// A livello di root
'from' => env('SMS_FROM'),
'debug' => env('SMS_DEBUG', false),

// Nella sezione 'drivers'
'netfun' => [
    'token' => env('NETFUN_TOKEN'),
    // Nessuna duplicazione di parametri a livello di root
],
```

##### 2. Nomenclatura Inconsistente

❌ **Errato**:
```php
// Nomi diversi per lo stesso concetto
'twilio' => [
    'from' => env('TWILIO_FROM'),
],
'netfun' => [
    'sender' => env('NETFUN_SENDER'),  // ERRORE: usa 'sender' invece di 'from'
],
```

✅ **Corretto**:
```php
// A livello globale
'from' => env('SMS_FROM'),

// Nessuna duplicazione nella sezione 'drivers'
```

##### 3. Parametri Specifici a Livello Globale

❌ **Errato**:
```php
// A livello globale
'netfun_token' => env('NETFUN_TOKEN'),  // ERRORE: parametro specifico a livello globale
```

✅ **Corretto**:
```php
// Nella sezione 'drivers'
'netfun' => [
    'token' => env('NETFUN_TOKEN'),
],
```

#### Implementazione della Precedenza

Quando sia i parametri a livello di root che quelli specifici per provider sono presenti, i parametri specifici hanno precedenza. Questo comportamento deve essere implementato nel codice che utilizza queste configurazioni:

```php
// In una classe che gestisce l'invio SMS
$config = config('sms');
$driver = $config['default'];

// Implementazione della precedenza
$debug = $config['drivers'][$driver]['debug'] ?? $config['debug'];
```

#### Checklist di Verifica

Prima di modificare la configurazione SMS, verificare che:

- [ ] I parametri comuni siano definiti a livello di root
- [ ] I parametri specifici per provider siano definiti solo nella sezione `drivers`
- [ ] Non ci siano duplicazioni tra parametri a livello di root e parametri specifici per provider
- [ ] La nomenclatura sia coerente tra i diversi provider
- [ ] I nomi dei parametri seguano le convenzioni standard

#### Riferimenti

- [Struttura Standardizzata della Configurazione SMS](../../standardized-sms-config-structure-2.md)
- [Configurazione Netfun](#netfun-config-requirements-2-1351e2622e)
- [Laravel Configuration Best Practices](https://laravel.com/docs/configuration)

---

title: "sms global vs specific params"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sms global vs specific params"
issues: []
discussions: []
*Ultimo aggiornamento: 2025-05-12*


<a id="sms-implementation-2-6d46114bc3"></a>

## Implementazione SMS in Laravel

Fonte `sms-implementation-2.md`

#### Panoramica
Questo documento descrive l'implementazione del sistema di invio SMS nel modulo Notify, utilizzando il pacchetto `gr8shivam/laravel-sms-api` come driver principale **e** il pacchetto [`spatie/laravel-queueable-action`](https://github.com/spatie/laravel-queueable-action) per la gestione delle azioni asincrone e sincrone.

#### Architettura Data-Driven

Il sistema SMS utilizza classi Data di Spatie per gestire la configurazione dei provider in modo centralizzato e tipizzato:

- **SmsFactorData**: Gestisce configurazione e autenticazione per SMSFactor
- **AgiletelecomData**: Gestisce configurazione e autenticazione per Agiletelecom

Queste classi implementano il pattern singleton e forniscono metodi helper per l'autenticazione e la configurazione.

#### Architettura

##### 1. Driver Supportati
- **SMSFactor** (Driver principale)
- **Twilio** (Alternativa)
- **Nexmo/Vonage** (Alternativa)
- **Plivo** (Alternativa)
- **Gammu** (Per server GSM)

##### 2. Configurazione
```php
// config/sms.php
return [
    'default' => env('SMS_DRIVER', 'smsfactor'),
    
    'drivers' => [
        'smsfactor' => [
            'token' => env('SMSFACTOR_TOKEN'),
            'base_url' => env('SMSFACTOR_BASE_URL', 'https://api.smsfactor.com'),
        ],
        'agiletelecom' => [
            'username' => env('AGILETELECOM_USERNAME'),
            'password' => env('AGILETELECOM_PASSWORD'),
            'sender' => env('AGILETELECOM_SENDER'),
            'endpoint' => env('AGILETELECOM_ENDPOINT'),
            'auth_type' => env('AGILETELECOM_AUTH_TYPE', 'basic'),
        ],
        'twilio' => [
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_FROM'),
        ],
        // Altri driver...
    ]
];
```

##### 3. Classi Data per Provider

###### SmsFactorData
```php
use Modules\Notify\Datas\SMS\SmsFactorData;

// Utilizzo singleton
$smsFactorData = SmsFactorData::make();

// Metodi helper
$headers = $smsFactorData->getAuthHeaders();
$baseUrl = $smsFactorData->getBaseUrl();
$timeout = $smsFactorData->getTimeout();
```

###### AgiletelecomData
```php
use Modules\Notify\Datas\SMS\AgiletelecomData;

// Utilizzo singleton
$agiletelecomData = AgiletelecomData::make();

// Metodi helper
$headers = $agiletelecomData->getAuthHeaders();
```

##### 3. Struttura del Database
```sql
CREATE TABLE sms_templates (
    id bigint unsigned NOT NULL AUTO_INCREMENT,
    name varchar(255) NOT NULL,
    content text NOT NULL,
    variables json,
    created_at timestamp NULL DEFAULT NULL,
    updated_at timestamp NULL DEFAULT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE sms_logs (
    id bigint unsigned NOT NULL AUTO_INCREMENT,
    template_id bigint unsigned NOT NULL,
    recipient varchar(255) NOT NULL,
    content text NOT NULL,
    status varchar(50) NOT NULL,
    error_message text,
    created_at timestamp NULL DEFAULT NULL,
    updated_at timestamp NULL DEFAULT NULL,
    PRIMARY KEY (id),
    FOREIGN KEY (template_id) REFERENCES sms_templates(id)
);
```

#### Implementazione

##### 1. Service Provider
```php
namespace Modules\Notify\Providers;

use Illuminate\Support\ServiceProvider;
use Gr8Shivam\SmsApi\SmsApiServiceProvider;

class NotifyServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->register(SmsApiServiceProvider::class);
    }
}
```

##### 2. Notification Channel
```php
namespace Modules\Notify\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Gr8Shivam\SmsApi\SmsApi;

class SmsChannel
{
    protected $sms;

    public function __construct(SmsApi $sms)
    {
        $this->sms = $sms;
    }

    public function send($notifiable, Notification $notification)
    {
        $message = $notification->toSms($notifiable);
        
        return $this->sms->send(
            $notifiable->phone_number,
            $message
        );
    }
}
```

##### 3. Template System

> **Nota:** La logica di rendering dei template può essere gestita tramite una action queueable, non tramite un service custom.

Esempio di Action per invio SMS:

```php
namespace Modules\Notify\Actions;

use Spatie\QueueableAction\QueueableAction;
use Gr8Shivam\SmsApi\SmsApi;

class SendSmsAction
{
    use QueueableAction;

    public function execute(string $to, string $template, array $variables = [])
    {
        // Recupera il template dal database
        $smsTemplate = SmsTemplate::where('name', $template)->firstOrFail();
        $content = $smsTemplate->content;
        foreach ($variables as $key => $value) {
            $content = str_replace("{{$key}}", $value, $content);
        }
        // Invia SMS
        app(SmsApi::class)->send($to, $content);
        // Log, gestione errori, ecc.
    }
}
```

###### Esecuzione Sincrona
```php
app(SendSmsAction::class)->execute('+393331234567', 'welcome', ['name' => 'Mario']);
```

###### Esecuzione Asincrona (in coda)
```php
app(SendSmsAction::class)
    ->onQueue('sms')
    ->execute('+393331234567', 'welcome', ['name' => 'Mario']);
```

##### 4. Queueable Actions

Per la gestione di azioni asincrone e sincrone, utilizziamo il pacchetto [`spatie/laravel-queueable-action`](https://github.com/spatie/laravel-queueable-action):

- Permette di scrivere azioni riutilizzabili, testabili e iniettate via costruttore
- Supporta esecuzione immediata o in coda (`onQueue()`)
- Supporta chaining, middleware, backoff, tagging per Horizon

###### Esempio di Action con Middleware e Tag
```php
class SendSmsAction
{
    use QueueableAction;

    public function middleware()
    {
        return [new RateLimited()];
    }

    public function tags()
    {
        return ['sms', 'notify'];
    }

    public function execute(string $to, string $template, array $variables = [])
    {
        // ... come sopra
    }
}
```

###### Testing
```php
use Spatie\QueueableAction\Testing\QueueableActionFake;
use Illuminate\Support\Facades\Queue;

Queue::fake();
app(SendSmsAction::class)->onQueue()->execute('+393331234567', 'welcome', ['name' => 'Mario']);
QueueableActionFake::assertPushed(SendSmsAction::class);
```

###### Chaining
```php
use Spatie\QueueableAction\ActionJob;

app(SendSmsAction::class)
    ->onQueue()
    ->execute($to, $template, $vars)
    ->chain([
        new ActionJob(AnotherAction::class, [$to, $template, $vars]),
    ]);
```

###### Riferimenti
- [spatie/laravel-queueable-action - GitHub](https://github.com/spatie/laravel-queueable-action)
- [Blog post: Queueable Actions](https://stitcher.io/blog/laravel-queueable-actions)

#### Best Practices

- Utilizzare sempre le Actions per la business logic riutilizzabile
- Usare la coda per invii massivi o lenti
- Testare le Actions con Queue::fake e QueueableActionFake
- Gestire errori e retry tramite le features del pacchetto
- Documentare ogni Action

#### Testing

##### 1. Unit Tests
```php
namespace Modules\Notify\Tests\Unit;

use Tests\TestCase;
use Modules\Notify\Services\SmsService;

class SmsServiceTest extends TestCase
{
    public function test_sms_sending()
    {
        $service = new SmsService();
        $result = $service->send('+1234567890', 'Test message');
        $this->assertTrue($result);
    }
}
```

##### 2. Integration Tests
```php
namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Modules\Notify\Models\SmsTemplate;

class SmsIntegrationTest extends TestCase
{
    public function test_template_rendering()
    {
        $template = SmsTemplate::create([
            'name' => 'Test',
            'content' => 'Hello {{name}}!'
        ]);
        
        $result = $template->render(['name' => 'John']);
        $this->assertEquals('Hello John!', $result);
    }
}
```

#### Monitoraggio e Logging

##### 1. Log Structure
```json
{
    "timestamp": "2024-03-20 10:00:00",
    "template_id": 1,
    "recipient": "+1234567890",
    "content": "Test message",
    "status": "sent",
    "provider": "smsfactor",
    "response": {
        "message_id": "123456",
        "status": "success"
    }
}
```

##### 2. Metrics
- Tasso di consegna
- Tempo di consegna
- Errori per provider
- Costi per provider

#### Deployment

##### 1. Requisiti
- PHP 8.1+
- Laravel 10+
- Estensione cURL
- Configurazione SSL

##### 2. Variabili d'Ambiente
```env
SMS_DRIVER=smsfactor
SMSFACTOR_API_KEY=your_api_key
SMSFACTOR_SENDER=YourApp
```

#### Manutenzione

##### 1. Backup
- Backup giornaliero dei template
- Backup dei log
- Backup delle configurazioni

##### 2. Aggiornamenti
- Monitoraggio delle versioni
- Test di compatibilità
- Piano di rollback

#### Troubleshooting

##### 1. Errori Comuni
- Invalid phone number
- API rate limit
- Network issues
- Template rendering errors

##### 2. Soluzioni
- Validazione numeri
- Implementazione retry
- Timeout handling
- Error logging

#### Riferimenti
- [spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action)
- [Documentazione SMSFactor](https://www.smsfactor.com)
- [Documentazione Twilio](https://www.twilio.com/docs)
- [Documentazione Nexmo](https://developer.nexmo.com)
- [Documentazione Plivo](https://www.plivo.com/docs)


<a id="sms-netfun-channel-2-db9a65ccaf"></a>

## Integrazione Netfun SMS Channel in Laravel

Fonte `sms-netfun-channel-2.md`

#### Introduzione
Questa guida spiega come integrare il provider Netfun come canale custom per l'invio di SMS in Laravel, seguendo le best practice del framework e sfruttando il pacchetto [`spatie/laravel-queueable-action`](https://github.com/spatie/laravel-queueable-action) per la gestione asincrona.

> **IMPORTANTE**: Prima di procedere, assicurati che la [configurazione richiesta per Netfun](#netfun-config-requirements-2-1351e2622e) sia stata completata correttamente nel file `config/sms.php` del modulo Notify.

---

title: "sms netfun channel"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sms netfun channel"
issues: []
discussions: []
#### 1. Creazione del Channel Netfun

##### 1.1. Struttura del Channel
Crea il file `app/Notifications/Channels/NetfunSmsChannel.php`:

```php
namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;

class NetfunSmsChannel
{
    public function send($notifiable, Notification $notification)
    {
        $message = $notification->toNetfunSms($notifiable);
        $to = $notifiable->routeNotificationFor('netfun_sms', $notification);

        // Validazione numero
        if (!self::isValidNumber($to)) {
            \Log::warning('Numero non valido per Netfun SMS', ['to' => $to]);
            return false;
        }

        // Parametri Netfun
        $apiKey = config('sms.drivers.netfun.api_key');
        $sender = config('sms.drivers.netfun.sender');
        $endpoint = 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json';

        $payload = [
            'apiKey' => $apiKey,
            'messages' => [
                [
                    'recipient' => $to,
                    'text' => $message,
                    'sender' => $sender,
                ]
            ]
        ];

        $response = Http::post($endpoint, $payload);

        // Logging e gestione errori avanzata
        if (!$response->successful() || data_get($response->json(), 'status') !== 'OK') {
            \Log::error('Netfun SMS invio fallito', [
                'to' => $to,
                'message' => $message,
                'payload' => $payload,
                'response' => $response->body(),
            ]);
            // Possibile fallback: invio con altro provider
            // dispatch(new FallbackSmsJob(...));
            return false;
        }
        \Log::info('Netfun SMS inviato', [
            'to' => $to,
            'message' => $message,
            'response' => $response->json(),
        ]);
        return $response->json();
    }

    public static function isValidNumber($number): bool
    {
        // Esempio: formato internazionale obbligatorio
        return preg_match('/^\+[1-9]\d{7,15}$/', $number);
    }
}
```

###### Invio Batch Multiplo
Per inviare più SMS in un'unica chiamata:

```php
$recipients = ['+393331234567', '+393331234568'];
$messages = array_map(fn($to) => [
    'recipient' => $to,
    'text' => 'Messaggio di test',
    'sender' => $sender,
], $recipients);

$payload = [
    'apiKey' => $apiKey,
    'messages' => $messages,
];
$response = Http::post($endpoint, $payload);
```

##### 1.2. Configurazione

**IMPORTANTE**: Il modulo Notify attualmente utilizza l'autenticazione username/password per Netfun, non l'autenticazione API key descritta qui. Per dettagli sui metodi di autenticazione supportati, consultare la [documentazione sui metodi di autenticazione Netfun](../../netfun-authentication-methods-2.md).

Configurazione con API key in `config/sms.php` (documentata ma non implementata nel modulo):

```php
'netfun' => [
    'api_key' => env('NETFUN_API_KEY'),
    'sender' => env('NETFUN_SENDER'),
    'endpoint' => env('NETFUN_ENDPOINT', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),
],
```

Configurazione attuale con username/password nel modulo Notify:

```php
'netfun' => [
    'username' => env('NETFUN_USERNAME'),
    'password' => env('NETFUN_PASSWORD'),
    'sender' => env('NETFUN_SENDER', 'SaluteOra'),
    'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),
    // Parametri avanzati...
],
```

Variabili d'ambiente nel `.env` (per la configurazione attuale):
```
NETFUN_USERNAME=your_username
NETFUN_PASSWORD=your_password
NETFUN_SENDER=YourSender
```

---

#### 1. Creazione del Channel Netfun
##### 1.1. Struttura del Channel
###### Invio Batch Multiplo
##### 1.2. Configurazione

#### 2. Creazione della Queueable Action (Spatie)

Crea la action in `app/Actions/SendNetfunSmsAction.php`:

```php
namespace App\Actions;

use Spatie\QueueableAction\QueueableAction;
use Illuminate\Support\Facades\Http;

class SendNetfunSmsAction
{
    use QueueableAction;

    public function execute($to, $message)
    {
        $apiKey = config('sms.drivers.netfun.api_key');
        $sender = config('sms.drivers.netfun.sender');
        $endpoint = config('sms.drivers.netfun.endpoint', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json');

        // Supporto batch: $to può essere stringa o array
        $recipients = is_array($to) ? $to : [$to];
        $messages = array_map(fn($num) => [
            'recipient' => $num,
            'text' => $message,
            'sender' => $sender,
        ], $recipients);

        $payload = [
            'apiKey' => $apiKey,
            'messages' => $messages,
        ];

        $response = Http::post($endpoint, $payload);
        $json = $response->json();

        if (!$response->successful() || data_get($json, 'status') !== 'OK') {
            \Log::error('Netfun SMS invio fallito', [
                'to' => $to,
                'message' => $message,
                'payload' => $payload,
                'response' => $response->body(),
            ]);
            throw new \Exception('Invio SMS Netfun fallito: ' . data_get($json, 'error', 'Errore generico'));
        }
        \Log::info('Netfun SMS inviato', [
            'to' => $to,
            'message' => $message,
            'response' => $json,
        ]);
        return $json;
    }
}
```

###### Esempio invio batch:
```php
app(SendNetfunSmsAction::class)->execute(['+393331234567', '+393331234568'], 'Messaggio multiplo');
```

##### Esecuzione Sincrona
```php
app(SendNetfunSmsAction::class)->execute('+393331234567', 'Messaggio di test');
```

##### Esecuzione Asincrona (in coda)
```php
app(SendNetfunSmsAction::class)
    ->onQueue('sms')
    ->execute('+393331234567', 'Messaggio di test');
```

---

#### 3. Utilizzo nelle Notification Laravel

##### 3.1. Definizione della Notification
Crea la notification in `app/Notifications/OrderShipped.php`:

```php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Actions\SendNetfunSmsAction;

class OrderShipped extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['netfun_sms'];
    }

    public function toNetfunSms($notifiable)
    {
        $message = "Ciao {$notifiable->name}, il tuo ordine è stato spedito!";
        // Esecuzione asincrona
        app(SendNetfunSmsAction::class)
            ->onQueue('sms')
            ->execute($notifiable->phone_number, $message);
        return $message;
    }
}
```

##### 3.2. Invio della Notification
```php
$user->notify(new OrderShipped());
```

---

#### 4. Dettagli Endpoint e Risposta

##### 4.1. Payload di Richiesta (singolo e batch)
```json
{
  "apiKey": "<API_KEY>",
  "messages": [
    {
      "recipient": "+393331234567",
      "text": "Messaggio di test",
      "sender": "YourSender"
    },
    {
      "recipient": "+393331234568",
      "text": "Messaggio di test",
      "sender": "YourSender"
    }
  ]
}
```

##### 4.2. Risposta API
Esempio di risposta positiva:
```json
{
  "status": "OK",
  "batchId": "1234567890",
  "messages": [
    {
      "recipient": "+393331234567",
      "status": "QUEUED",
      "messageId": "abcdef123456"
    },
    {
      "recipient": "+393331234568",
      "status": "QUEUED",
      "messageId": "abcdef123457"
    }
  ]
}
```

In caso di errore:
```json
{
  "status": "ERROR",
  "error": "Invalid API key"
}
```

###### Parsing della risposta
```php
$json = $response->json();
if (data_get($json, 'status') === 'OK') {
    foreach ($json['messages'] as $msg) {
        // $msg['recipient'], $msg['status'], $msg['messageId']
    }
}
```

---

#### 5. Testing

##### 5.1. Testare la Action
```php
use Spatie\QueueableAction\Testing\QueueableActionFake;
use Illuminate\Support\Facades\Queue;

Queue::fake();
app(SendNetfunSmsAction::class)->onQueue()->execute('+393331234567', 'Test SMS');
QueueableActionFake::assertPushed(SendNetfunSmsAction::class);
```

##### 5.2. Testare la Notification
```php
Notification::fake();
$user->notify(new OrderShipped());
Notification::assertSentTo($user, OrderShipped::class);
```

---

#### 6. Best Practices Avanzate
- Validare sempre i numeri (formato internazionale, blacklist, opt-out)
- Loggare sia successi che errori, includendo payload e risposta
- Usare la coda per evitare blocchi e gestire retry automatici
- Implementare fallback su provider secondari in caso di errore
- Gestire rate limiting e throttling
- Documentare payload, risposta e casi d'uso
- Monitorare batchId e messageId per tracciamento
- Gestire la privacy (GDPR): loggare solo dati necessari, anonimizzare dove possibile
- Aggiornare la documentazione ad ogni modifica

---

#### 7. Troubleshooting
- **Invalid API key**: controlla la chiave e i permessi
- **Numero non valido**: verifica il formato e la presenza in blacklist
- **Status diverso da OK**: logga la risposta, valuta retry o fallback
- **Timeout o errori di rete**: implementa retry/backoff, monitora la connettività
- **Messaggi non consegnati**: controlla lo status di ogni messaggio nella risposta

---

#### 8. Compliance e Sicurezza
- Conserva i log in modo sicuro e conforme a GDPR
- Non loggare dati sensibili inutilmente
- Proteggi le API key tramite variabili d'ambiente
- Aggiorna regolarmente le dipendenze
- Implementa audit trail per le operazioni critiche

---

#### 9. Riferimenti
- [Netfun SMS API](https://www.netfunitalia.it/)
- [spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action)
- [Laravel Notifications](https://laravel.com/docs/notifications) 

---

#### 10. Utilizzo di DTOs con Spatie Laravel Data

Per standardizzare e validare i dati degli SMS, utilizziamo i Data Object di [`spatie/laravel-data`](https://github.com/spatie/laravel-data) nella cartella `app/Datas`.

##### 10.1. Esempio di DTO per SMS

Il file `app/Datas/SmsData.php`:

```php
namespace Modules\Notify\Datas;

use Spatie\LaravelData\Data;

class SmsData extends Data
{
    public string $from;
    public string $to;
    public string $body;
}
```

##### 10.2. Utilizzo in Action/Channel

```php
use Modules\Notify\Datas\SmsData;

// Creazione DTO
$smsData = new SmsData(
    from: config('sms.drivers.netfun.sender'),
    to: '+393331234567',
    body: 'Messaggio di test'
);

// Accesso ai dati
$payload = [
    'apiKey' => config('sms.drivers.netfun.api_key'),
    'messages' => [[
        'recipient' => $smsData->to,
        'text' => $smsData->body,
        'sender' => $smsData->from,
    ]],
];
```

##### 10.3. Best Practices
- Usare sempre DTO per validare e tipizzare i dati in ingresso
- Utilizzare metodi statici/factory per conversioni da array/request
- Validare i dati con regole custom (es. formato numero, lunghezza mittente)
- Documentare ogni DTO e aggiornarlo in caso di modifiche API

--- 

### Canale SMS Netfun

Questo documento descrive come utilizzare il canale SMS Netfun nel modulo Notify.

#### Configurazione

##### 1. Configurazione del Provider

Aggiungi la seguente configurazione nel file `config/services.php`:

```php
'netfun' => [
    'token' => env('NETFUN_TOKEN'),
],
```

##### 2. Variabili d'Ambiente

Aggiungi la seguente variabile nel tuo file `.env`:

```env
NETFUN_TOKEN=your_api_token_here
```

#### Utilizzo

##### Invio SMS Base

```php
use Modules\Notify\Datas\SmsData;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;

$smsData = new SmsData(
    to: '+393331234567',
    from: 'YourSender',
    body: 'Il tuo messaggio'
);

$action = new SendNetfunSMSAction();
$result = $action->execute($smsData);
```

##### Invio SMS in Coda

```php
use Modules\Notify\Datas\SmsData;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;

$smsData = new SmsData(
    to: '+393331234567',
    from: 'YourSender',
    body: 'Il tuo messaggio'
);

$action = new SendNetfunSMSAction();
$action->onQueue('sms')->execute($smsData);
```

#### Gestione degli Errori

L'azione gestisce automaticamente gli errori HTTP e lancia un'eccezione con dettagli appropriati. È consigliabile utilizzare un try-catch per gestire questi errori:

```php
try {
    $result = $action->execute($smsData);
} catch (Exception $e) {
    Log::error('Errore invio SMS: ' . $e->getMessage());
    // Gestisci l'errore appropriatamente
}
```

#### Note Importanti

1. L'azione implementa l'interfaccia `SmsActionInterface` per garantire la consistenza con altri provider SMS.
2. I numeri di telefono vengono automaticamente normalizzati per assicurare il formato corretto.
3. L'invio è asincrono per default (`async: true`).
4. Il supporto UTF-8 è abilitato per default per gestire caratteri speciali.

#### Best Practices

1. **Validazione**: Assicurati di validare i numeri di telefono prima dell'invio.
2. **Logging**: Implementa un logging appropriato per tracciare gli invii e gli errori.
3. **Rate Limiting**: Considera l'implementazione di rate limiting per evitare sovraccarichi.
4. **Retry**: Implementa una logica di retry per gestire fallimenti temporanei.

#### Testing

```php
use Modules\Notify\Datas\SmsData;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;

class NetfunSMSTest extends TestCase
{
    public function test_can_send_sms()
    {
        $smsData = new SmsData(
            to: '+393331234567',
            from: 'TestSender',
            body: 'Test message'
        );

        $action = new SendNetfunSMSAction();
        $result = $action->execute($smsData);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('status_code', $result);
        $this->assertArrayHasKey('status_txt', $result);
    }
}
```

<a id="sms-netfun-channel-1-74e39da419"></a>

Variante `sms-netfun-channel-1.md` di `sms-netfun-channel-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "sms netfun channel 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "sms netfun channel 1"
issues: []
discussions: []
~~~

</details>

> title: "sms netfun channel 1"
>
> qmd: "sms netfun channel 1"

~~~~text
    'sender' => env('NETFUN_SENDER', '<nome progetto>'),
~~~~


<a id="sms-provider-architecture-2-633be2af2a"></a>

## Architettura dei Provider SMS

Fonte `sms-provider-architecture-2.md`

#### Convenzioni delle Interfacce

, l'architettura dei provider SMS segue una struttura specifica:

##### 1. Interfaccia Principale: `SmsActionContract`

```php
// Posizione: /Modules/Notify/app/Contracts/SMS/SmsActionContract.php
namespace Modules\Notify\Contracts\SMS;

use Modules\Notify\Datas\SmsData;

interface SmsActionContract
{
    public function execute(SmsData $smsData): array;
}
```

**IMPORTANTE**: Tutte le classi Action in `/Modules/Notify/app/Actions/SMS/` DEVONO implementare questa interfaccia.

##### 2. Implementazioni Provider

Ogni provider SMS deve:

1. Implementare `SmsActionContract`
2. Essere collocato in `/Modules/Notify/app/Actions/SMS/`
3. Seguire la convenzione di naming `Send{Provider}SMSAction`
4. Utilizzare `QueueableAction` per supportare code e job asincroni

Esempio:

```php
final class SendNetfunSMSAction implements SmsActionContract
{
    use QueueableAction;
    
    // Implementazione...
}
```

##### 3. Factory Pattern

Il sistema utilizza un factory pattern per la creazione dinamica di provider SMS:

```php
// /Modules/Notify/app/Factories/SmsActionFactory.php
namespace Modules\Notify\Factories;

use Modules\Notify\Contracts\SMS\SmsActionContract;

final class SmsActionFactory
{
    public function create(?string $driver = null): SmsActionContract
    {
        // Logica di creazione...
    }
}
```

#### Configurazione

Tutti i provider SMS devono essere configurati in `/config/sms.php` e NON in `/config/services.php`:

```php
// /config/sms.php
return [
    'default' => env('SMS_DRIVER', 'netfun'),
    
    'drivers' => [
        'netfun' => [
            'api_key' => env('NETFUN_API_KEY'),
            // Altre configurazioni...
        ],
        // Altri driver...
    ],
];
```

#### Errori Comuni da Evitare

1. **MAI** utilizzare interfacce in namespace errato:
   - ❌ `Modules\Notify\Contracts\SmsProviderContract`
   - ✅ `Modules\Notify\Contracts\SMS\SmsActionContract`

2. **MAI** utilizzare naming inconsistente per le interfacce:
   - ❌ `SmsInterface`, `SmsProviderInterface`
   - ✅ `SmsActionContract`

3. **MAI** implementare interfacce multiple o inconsistenti:
   - ❌ Alcune classi implementano `SmsProviderContract`, altre `SmsActionContract`
   - ✅ Tutte implementano `SmsActionContract`

4. **MAI** configurare provider SMS in `config/services.php`

#### Note di Migrazione

Quando si aggiunge un nuovo provider SMS:

1. Creare una nuova classe in `/Actions/SMS/` che implementa `SmsActionContract`
2. Aggiungere la configurazione in `/config/sms.php`
3. Aggiornare l'enum `SmsDriverEnum` se necessario


<a id="sms-provider-configuration-2-a91cc57481"></a>

## Configurazione Corretta dei Provider SMS

Fonte `sms-provider-configuration-2.md`

#### Regola Fondamentale

, tutte le configurazioni relative ai provider SMS **DEVONO** essere gestite esclusivamente attraverso il file `config/sms.php` e non tramite il file `config/services.php`.

#### Struttura Corretta

```php
// Struttura CORRETTA in config/sms.php
return [
    // Configurazioni di base (applicate a tutti i provider)
    'from' => env('SMS_FROM', '<nome progetto>'),
    'from' => env('SMS_FROM', 'SaluteOra'),
    'retry' => [
        'attempts' => env('SMS_RETRY_ATTEMPTS', 3),
        'delay' => env('SMS_RETRY_DELAY', 60),
    ],
    'rate_limit' => [
        'enabled' => env('SMS_RATE_LIMIT_ENABLED', true),
        'max_attempts' => env('SMS_RATE_LIMIT_MAX_ATTEMPTS', 60),
        'decay_minutes' => env('SMS_RATE_LIMIT_DECAY_MINUTES', 1),
    ],
    
    // Configurazione specifiche dei provider
    'drivers' => [
        'netfun' => [
            'api_key' => env('NETFUN_API_KEY'),
            'sender' => env('NETFUN_SENDER', '<nome progetto>'),
            'sender' => env('NETFUN_SENDER', 'SaluteOra'),
            'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),
        ],
        'twilio' => [
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
        ],
        // Altri provider...
    ],
];
```

#### Implementazione Corretta nelle Action

Ecco come recuperare correttamente le configurazioni nelle classi Action:

```php
// ✅ CORRETTO
public function __construct()
{
    // Recupera configurazione specifica per il provider
    $config = config('sms.drivers.netfun');
    if (!is_array($config)) {
        throw new Exception('Configurazione Netfun non trovata in sms.php');
    }

    $this->token = $config['api_key'] ?? null;
    if (!is_string($this->token)) {
        throw new Exception('API Key Netfun non configurata in sms.php');
    }
    
    // Parametri generici a livello di root
    $this->defaultSender = config('sms.from');
    $this->timeout = config('sms.timeout', 30);
}
```

#### Errori Comuni da Evitare

1. **MAI utilizzare `config('services.{provider}')` per accedere alle configurazioni SMS**:
   - ❌ ERRATO: `$token = config('services.netfun.token');`
   - ✅ CORRETTO: `$token = config('sms.drivers.netfun.api_key');`

2. **MAI duplicare configurazioni generiche nei singoli provider**:
   - ❌ ERRATO: Impostare timeout/retry in ogni provider
   - ✅ CORRETTO: Definire timeout/retry a livello di root in config/sms.php

3. **MAI assumere valori predefiniti hardcoded** che non siano documentati:
   - ❌ ERRATO: Usare URL o valori senza documentarli
   - ✅ CORRETTO: Utilizzare sempre env() con valori predefiniti documentati

#### Motivazione

1. **Separazione delle Responsabilità**:
   - `services.php` è riservato ai servizi di terze parti generali
   - `sms.php` è dedicato specificatamente alle configurazioni SMS

2. **Manutenibilità**:
   - Centralizzare le configurazioni in un unico file facilita la manutenzione
   - Evita confusione su dove cercare le configurazioni

3. **Coerenza e Standardizzazione**:
   - Tutti i provider SMS seguono lo stesso pattern di configurazione
   - Facilita l'aggiunta di nuovi provider mantenendo lo stesso standard

#### Riferimenti nei File di Ambiente

Quando configuri il file `.env`, utilizza questi nomi di variabili:

```

# Configurazione generale SMS
SMS_FROM=<nome progetto>
SMS_FROM=SaluteOra
SMS_RETRY_ATTEMPTS=3
SMS_RETRY_DELAY=60

# Netfun
NETFUN_API_KEY=your_api_key_here
NETFUN_SENDER=<nome progetto>
NETFUN_SENDER=SaluteOra
NETFUN_API_URL=https://v2.smsviainternet.it/api/rest/v1/sms-batch.json

# Twilio
TWILIO_ACCOUNT_SID=your_account_sid_here
TWILIO_AUTH_TOKEN=your_auth_token_here
```


<a id="sms-provider-configuration-best-practices-2-13403d5651"></a>

## Best Practices per la Configurazione dei Provider SMS

Fonte `sms-provider-configuration-best-practices-2.md`

#### Struttura Corretta della Configurazione

, il file di configurazione SMS (`config/sms.php`) deve seguire una struttura precisa che separa chiaramente le configurazioni generiche dalle configurazioni specifiche dei provider.

##### Configurazione Corretta

```php
<?php

return [
    // Driver predefinito
    'default' => env('SMS_DRIVER', 'netfun'),
    
    // Configurazioni generiche applicabili a tutti i driver
    'from' => env('SMS_FROM'),
    'timeout' => (int) env('SMS_TIMEOUT', 30),
    'debug' => (bool) env('SMS_DEBUG', false),
    
    // Configurazione per retry e circuit breaker
    'retry' => [
        'attempts' => (int) env('SMS_RETRY_ATTEMPTS', 3),
        'delay' => (int) env('SMS_RETRY_DELAY', 60),
    ],
    
    // Configurazione per rate limiting
    'rate_limit' => [
        'enabled' => (bool) env('SMS_RATE_LIMIT_ENABLED', true),
        'max_attempts' => (int) env('SMS_RATE_LIMIT_MAX_ATTEMPTS', 60),
        'decay_minutes' => (int) env('SMS_RATE_LIMIT_DECAY_MINUTES', 1),
    ],
    
    // Configurazioni specifiche per driver
    'drivers' => [
        'netfun' => [
            // Solo parametri specifici per Netfun
            'username' => env('NETFUN_USERNAME'),
            'password' => env('NETFUN_PASSWORD'),
            'sender' => env('NETFUN_SENDER'),
            'api_url' => env('NETFUN_API_URL', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json'),
        ],
        
        'twilio' => [
            // Solo parametri specifici per Twilio
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_FROM'),
        ],
        
        // Altri provider...
    ],
];
```

#### Principi Fondamentali

##### 1. Separazione delle Responsabilità

- **Configurazione Provider-Specifica** (sezione `drivers`):
  - SOLO credenziali e parametri di connessione essenziali (username, password, api_key, token, endpoint)
  - MAI includere retry, rate limiting, circuit breaker, timeout, debug flags

- **Configurazione Generica** (sezioni separate):
  - Sezione `retry` per tentativi di ripetizione 
  - Sezione `rate_limit` per limitazione delle richieste
  - Sezione `timeout` per timeout globale
  - Sezione `debug` per flag di debug

##### 2. Nessun Valore Predefinito per Parametri Critici

Per parametri critici come `sender`, non utilizzare valori predefiniti:

```php
// ❌ ERRATO
'sender' => env('NETFUN_SENDER', 'SaluteOra'),

// ✅ CORRETTO
'sender' => env('NETFUN_SENDER'),
```

##### 3. Accesso alla Configurazione

Nel codice, recuperare sempre le configurazioni dal file `config/sms.php` e MAI da `config('services')`:

```php
// ✅ CORRETTO
$token = config('sms.drivers.netfun.username');
$endpoint = config('sms.drivers.netfun.api_url', 'https://v2.smsviainternet.it/api/rest/v1/sms-batch.json');

// ❌ ERRATO
$token = config('services.netfun.token');
```

#### Errori Comuni da Evitare

1. **Duplicazione della Configurazione**: Non duplicare configurazioni generiche nelle sezioni dei provider
2. **Valori Predefiniti Inappropriati**: Non utilizzare valori predefiniti per parametri critici come `sender`
3. **Configurazione in File Errati**: Non inserire configurazioni SMS in `config/services.php`
4. **Endpoint Errati**: Utilizzare sempre gli endpoint corretti e verificati per ogni provider

#### Provider SMS Supportati

| Provider | Endpoint Verificato | Metodo Autenticazione |
|----------|---------------------|------------------------|
| Netfun | `https://v2.smsviainternet.it/api/rest/v1/sms-batch.json` | username/password |
| Twilio | `https://api.twilio.com/2010-04-01/Accounts/{account_sid}/Messages.json` | account_sid/auth_token |
| Vonage | `https://rest.nexmo.com/sms/json` | api_key/api_secret |
| SMSHosting | `https://api.smshosting.it/rest/api/sms/send` | token |
| Telcob | `https://api.telcob.com/sms/v1/send` | api_key |

#### Documentazione Correlata

- [SMS Provider Architecture](#sms-provider-architecture-2-633be2af2a)
- [SMS Implementation](#sms-implementation-2-6d46114bc3)
- [SMS Best Practices](../../sms-best-practices-2.md)
- [Netfun Authentication Methods](../../netfun-authentication-methods-2.md)

<a id="sms-provider-configuration-best-practices-1-40ec766c66"></a>

Variante `sms-provider-configuration-best-practices-1.md` di `sms-provider-configuration-best-practices-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "sms provider configuration best practices 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "sms provider configuration best practices 1"
issues: []
discussions: []
~~~

</details>

~~~~text
'sender' => env('NETFUN_SENDER', '<nome progetto>'),
~~~~


<a id="sms-troubleshooting-2-395b2ba220"></a>

## Troubleshooting SMS

Fonte `sms-troubleshooting-2.md`

#### Errori Comuni e Soluzioni

##### 1. Errore di Autenticazione
**Errore**: `Authentication failed` o `Invalid API key`

**Cause**:
- API key non valida o scaduta
- Credenziali non configurate correttamente
- Problemi di rete

**Soluzione**:
1. Verificare le credenziali nel file `.env`
2. Controllare la validità dell'API key
3. Verificare la connessione di rete
4. Controllare i log per dettagli specifici

##### 2. Errore di Validazione Numero
**Errore**: `Invalid phone number format`

**Cause**:
- Formato numero non valido
- Prefisso internazionale mancante
- Caratteri non numerici

**Soluzione**:
1. Verificare il formato del numero (+39XXXXXXXXXX)
2. Aggiungere il prefisso internazionale
3. Rimuovere caratteri speciali
4. Utilizzare la validazione configurata

##### 3. Errore di Rate Limit
**Errore**: `Rate limit exceeded`

**Cause**:
- Troppe richieste in breve tempo
- Limiti del provider superati
- Configurazione rate limit non corretta

**Soluzione**:
1. Implementare coda per gli invii
2. Aumentare i limiti nel provider
3. Ottimizzare la frequenza di invio
4. Utilizzare il rate limiting configurato

##### 4. Errore di Template
**Errore**: `Template not found` o `Invalid template variables`

**Cause**:
- Template non esistente
- Variabili mancanti
- Sintassi template errata

**Soluzione**:
1. Verificare l'esistenza del template
2. Controllare le variabili richieste
3. Validare la sintassi del template
4. Testare il rendering

##### 5. Errore di Connessione
**Errore**: `Connection failed` o `Timeout`

**Cause**:
- Problemi di rete
- Server non raggiungibile
- Timeout configurazione

**Soluzione**:
1. Verificare la connessione di rete
2. Controllare i firewall
3. Aumentare i timeout
4. Implementare retry mechanism

#### Logging e Monitoraggio

##### 1. Struttura Log
```json
{
    "timestamp": "2024-03-20 10:00:00",
    "level": "error",
    "message": "SMS sending failed",
    "context": {
        "recipient": "+393331234567",
        "template": "welcome",
        "error": "Invalid phone number",
        "provider": "smsfactor"
    }
}
```

##### 2. Monitoraggio
- Tasso di consegna
- Tempi di risposta
- Errori per provider
- Costi per provider

#### Best Practices

##### 1. Validazione
- Verificare numeri prima dell'invio
- Validare template e variabili
- Controllare limiti e quote
- Testare in ambiente di sviluppo

##### 2. Gestione Errori
- Implementare retry mechanism
- Logging dettagliato
- Notifiche di errore
- Monitoraggio continuo

##### 3. Performance
- Utilizzare code per invii massivi
- Ottimizzare template
- Caching quando possibile
- Monitorare risorse

##### 4. Sicurezza
- Proteggere API keys
- Validare input
- Rate limiting
- Logging sicuro

#### Strumenti di Debug

##### 1. Comandi Artisan
```bash

# Test connessione provider
php artisan sms:test-connection

# Verifica template
php artisan sms:validate-template welcome

# Test invio
php artisan sms:test-send +393331234567
```

##### 2. Logging
```php
// Abilitare debug logging
Log::debug('SMS Debug', [
    'recipient' => $number,
    'template' => $template,
    'variables' => $variables
]);
```

##### 3. Monitoraggio
- Dashboard provider
- Log Laravel
- Metriche applicazione
- Alert system

#### Riferimenti

##### 1. Documentazione Provider
- [SMSFactor](https://www.smsfactor.com)
- [Twilio](https://www.twilio.com/docs)
- [Nexmo](https://developer.nexmo.com)
- [Plivo](https://www.plivo.com/docs)

##### 2. Risorse Utili
- [Laravel Notifications](https://laravel.com/docs/notifications)
- [Laravel Queue](https://laravel.com/docs/queues)
- [Laravel Logging](https://laravel.com/docs/logging)
- [Laravel Notifications](https://laravel.com/project_docs/notifications)
- [Laravel Logging](https://laravel.com/docs/logging)- [Laravel Notifications](https://laravel.com/project_docs/notifications)
- [Laravel Queue](https://laravel.com/project_docs/queues)
- [Laravel Logging](https://laravel.com/project_docs/logging)

#### Supporto

##### 1. Canali di Supporto
- Email: support@example.com
- Ticket System: https://support.example.com
- Documentazione: https://docs.example.com

##### 2. SLA
- Risposta entro 24h
- Risoluzione entro 48h
- Supporto 24/7 per criticità

#### Manutenzione

##### 1. Backup
- Backup giornaliero configurazioni
- Backup template
- Backup log

##### 2. Aggiornamenti
- Monitoraggio versioni
- Test compatibilità
- Piano rollback

##### 3. Monitoraggio
- Check periodici
- Alert system
- Report mensili

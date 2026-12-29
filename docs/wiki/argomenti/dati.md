---
title: "Notify · Dati, modelli e migrazioni"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, dati]
qmd: "Notify Dati, modelli e migrazioni"
---

# Notify · Dati, modelli e migrazioni

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Analisi del Pattern Factory per la Selezione dei Provider SMS](#factory-pattern-advantages-2-cfe729f754) · `factory-pattern-advantages-2.md`
- [Analisi del Pattern Factory per le Notifiche](#factory-pattern-analysis-2-049cfd8bff) · `factory-pattern-analysis-2.md`
- [Analisi Modelli, Factory e Seeder - Modulo Notify](#modelli-factory-seeder-analisi-1-6ed8b681db) · `modelli-factory-seeder-analisi-1.md`

<a id="factory-pattern-advantages-2-cfe729f754"></a>

## Analisi del Pattern Factory per la Selezione dei Provider SMS

Fonte `factory-pattern-advantages-2.md`

Questo documento analizza il pattern Factory attualmente implementato  per la selezione dei provider SMS, confrontandolo con l'alternativa di integrare la selezione nel DTO `SmsData`.

#### Soluzione Attuale: Pattern Factory

SaluteOra implementa un pattern Factory ottimale attraverso `SmsActionFactory`:

```php
// SmsActionFactory.php
public function create(?string $driver = null): SmsActionInterface
{
    $driver = $driver ?? Config::get('sms.default', 'smsfactor');
    
    return match ($driver) {
        'smsfactor' => app(SendSmsFactorSMSAction::class),
        'twilio' => app(SendTwilioSMSAction::class),
        'nexmo' => app(SendNexmoSMSAction::class),
        'plivo' => app(SendPlivoSMSAction::class),
        'gammu' => app(SendGammuSMSAction::class),
        'netfun' => app(SendNetfunSMSAction::class),
        default => throw new Exception("Unsupported SMS driver: {$driver}"),
    };
}

// SmsChannel.php
public function send($notifiable, Notification $notification)
{
    $smsData = $notification->toSms($notifiable);
    $action = $this->factory->create();
    return $action->execute($smsData);
}
```

#### Alternativa: Selezione Provider in SmsData

L'alternativa sarebbe integrare questa logica nel DTO:

```php
// In SmsData.php
public function getProviderAction(): SmsActionInterface
{
    $driver = $this->provider ?? Config::get('sms.default', 'smsfactor');
    
    return match ($driver) {
        'smsfactor' => app(SendSmsFactorSMSAction::class),
        // Altri provider...
    };
}
```

#### Confronto: Factory vs DTO

##### Vantaggi del Pattern Factory Attuale

| Vantaggio | Descrizione | Percentuale |
|-----------|-------------|-------------|
| **Separazione delle Responsabilità** | Chiara separazione delle responsabilità: DTO gestisce dati, Factory crea azioni, Channel coordina | 25% |
| **Estendibilità** | Facile aggiungere nuovi provider modificando solo la Factory | 20% |
| **Testabilità** | Factory può essere facilmente mockata nei test del Channel | 15% |
| **Inversione delle Dipendenze** | Il Channel dipende da un'interfaccia (Factory), non da implementazioni concrete | 15% |
| **Coerenza Architetturale** | Segue i pattern di design standard in Laravel e nell'architettura generale | 15% |
| **Centralizzazione delle Modifiche** | Cambiamenti nel meccanismo di selezione devono essere fatti in un solo posto | 10% |
| **Totale Vantaggi** | | **100%** |

##### Svantaggi del Pattern Factory Attuale

| Svantaggio | Descrizione | Percentuale |
|------------|-------------|-------------|
| **Classe Aggiuntiva** | Necessita di una classe Factory dedicata | 40% |
| **Complessità Maggiore** | Aggiunge un livello di indirezione al codice | 25% |
| **Iniezione di Dipendenze** | Richiede l'iniezione della Factory nei canali | 20% |
| **Setup Iniziale** | Inizialmente più complesso da implementare | 15% |
| **Totale Svantaggi** | | **100%** |

#### Perché il Pattern Factory è Superiore

Il pattern Factory offre numerosi vantaggi che superano di gran lunga i suoi svantaggi, soprattutto in progetti complessi come SaluteOra:

1. **Open/Closed Principle**: Permette di estendere il sistema (aggiungendo nuovi provider) senza modificare il codice esistente, soddisfacendo il principio Open/Closed di SOLID.

2. **Coerenza nell'Architettura**: Si allinea con l'architettura modulare di SaluteOra, dove ogni componente ha una responsabilità chiara e specifica.

3. **Flessibilità nella Selezione**: Permette di implementare logiche complesse di selezione del provider (es. fallback, round-robin, basato su regole) senza cambiare il DTO o il Channel.

4. **Testabilità Migliorata**: La Factory può essere facilmente mockata nei test, consentendo di testare ciascun componente in isolamento.

5. **Interfacciamento con Strategie Multiple**: La Factory può selezionare non solo tra provider diversi, ma anche tra strategie diverse di invio, come batch vs singolo, sincrono vs asincrono.

#### Svantaggi di Spostare la Logica nel DTO

| Svantaggio | Descrizione | Percentuale |
|------------|-------------|-------------|
| **Violazione SRP** | Il DTO assumerebbe responsabilità multiple | 30% |
| **Accoppiamento con Implementazioni** | Il DTO sarebbe accoppiato con tutte le implementazioni di provider | 25% |
| **Difficoltà di Testing** | Più difficile testare il DTO in isolamento | 20% |
| **Mancanza di Flessibilità** | Difficile implementare strategie di selezione complesse | 15% |
| **Inconsistenza Architetturale** | Non segue il pattern architetturale del resto del sistema | 10% |
| **Totale Svantaggi** | | **100%** |

#### Conclusione

Il pattern Factory attualmente implementato  per la selezione dei provider SMS è la soluzione ottimale. Offre vantaggi significativi in termini di:

- **Separazione delle Responsabilità**: Ogni componente fa una cosa e la fa bene
- **Testabilità**: Facilita i test unitari e di integrazione
- **Manutenibilità**: Centralizza le modifiche relative alla selezione dei provider
- **Estendibilità**: Facilita l'aggiunta di nuovi provider SMS

Questa scelta architetturale è coerente con i principi SOLID e con l'architettura modulare di SaluteOra, garantendo un sistema flessibile, manutenibile e facilmente estendibile nel tempo.

Rispetto all'alternativa di spostare la logica nel DTO, il pattern Factory offre vantaggi che superano del 30-40% i suoi svantaggi, mentre spostare la logica nel DTO comporterebbe svantaggi che superano del 60-70% i potenziali vantaggi.


<a id="factory-pattern-analysis-2-049cfd8bff"></a>

## Analisi del Pattern Factory per le Notifiche

Fonte `factory-pattern-analysis-2.md`

Questo documento analizza l'implementazione del pattern Factory per la gestione delle notifiche , confrontando l'approccio originale con quello basato su Factory.

#### Confronto tra Pattern Architetturali

##### Pattern Originale: Selezione del Driver nel Canale

```php
// In SmsChannel.php
$driver = Config::get('sms.default', 'smsfactor');

$action = match ($driver) {
    'smsfactor' => app(SendSmsFactorSMSAction::class),
    'twilio' => app(SendTwilioSMSAction::class),
    // altri driver...
};
```

##### Pattern Factory: Selezione del Driver in una Factory Dedicata

```php
// In SmsActionFactory.php
public function create(?string $driver = null): SmsActionInterface
{
    $driver = $driver ?? Config::get('sms.default', 'smsfactor');
    
    return match ($driver) {
        'smsfactor' => app(SendSmsFactorSMSAction::class),
        'twilio' => app(SendTwilioSMSAction::class),
        // altri driver...
    };
}

// In SmsChannel.php
$action = $this->factory->create();
```

##### Pattern Alternativo Scartato: Selezione del Driver nel DTO

```php
// In SmsData.php
public function getAction(): SmsActionInterface
{
    $driver = Config::get('sms.default', 'smsfactor');
    
    return match ($driver) {
        'smsfactor' => app(SendSmsFactorSMSAction::class),
        'twilio' => app(SendTwilioSMSAction::class),
        // altri driver...
    };
}
```

#### Vantaggi del Pattern Factory Implementato

##### 1. Separazione delle Responsabilità (30%)

Il pattern Factory implementato garantisce una chiara separazione delle responsabilità:
- **DTO**: Contiene solo i dati del messaggio
- **Factory**: Gestisce la creazione delle azioni
- **Canale**: Gestisce l'integrazione con il sistema di notifiche
- **Azione**: Implementa la logica di invio specifica per il provider

Questa separazione rende il codice più manutenibile e testabile, poiché ogni componente ha una responsabilità ben definita.

##### 2. Riutilizzabilità (25%)

La factory può essere utilizzata in qualsiasi punto dell'applicazione, non solo nei canali di notifica:

```php
// In un controller
public function sendManualSms(SmsData $smsData, SmsActionFactory $factory)
{
    $action = $factory->create();
    return $action->execute($smsData);
}

// In un job
public function handle(SmsActionFactory $factory)
{
    $action = $factory->create('twilio'); // Override del driver predefinito
    $action->execute($this->smsData);
}
```

##### 3. Testabilità (20%)

Il pattern Factory facilita i test unitari:

```php
// Test del canale
public function testSmsChannelSendsNotification()
{
    $factoryMock = $this->mock(SmsActionFactory::class);
    $actionMock = $this->mock(SmsActionInterface::class);
    
    $factoryMock->shouldReceive('create')->once()->andReturn($actionMock);
    $actionMock->shouldReceive('execute')->once()->andReturn(['success' => true]);
    
    $channel = new SmsChannel($factoryMock);
    // Test del canale...
}
```

##### 4. Flessibilità (15%)

La factory permette di selezionare dinamicamente il driver:

```php
// Utilizzo del driver predefinito
$action = $factory->create();

// Override del driver
$action = $factory->create('twilio');
```

##### 5. Estensibilità (10%)

Aggiungere un nuovo driver richiede modifiche solo alla factory:

```php
public function create(?string $driver = null): SmsActionInterface
{
    $driver = $driver ?? Config::get('sms.default', 'smsfactor');
    
    return match ($driver) {
        // Driver esistenti...
        'nuovo_driver' => app(SendNuovoDriverSMSAction::class),
        default => throw new Exception("Unsupported SMS driver: {$driver}"),
    };
}
```

#### Svantaggi del Pattern Factory Implementato

##### 1. Complessità Aggiuntiva (15%)

L'introduzione di classi factory aumenta la complessità del sistema:
- Più classi da mantenere
- Più dipendenze da gestire
- Curva di apprendimento più ripida per i nuovi sviluppatori

##### 2. Overhead di Dependency Injection (5%)

L'iniezione delle factory nei canali aggiunge un livello di indirezione:
- Più parametri nei costruttori
- Più configurazione nel container di Laravel
- Potenziale impatto sulle performance (minimo)

#### Confronto con l'Alternativa: Selezione nel DTO

L'alternativa di spostare la logica di selezione del driver nel DTO è stata scartata per i seguenti motivi:

##### 1. Violazione di SRP (30%)

Il DTO avrebbe assunto due responsabilità:
- Contenere i dati del messaggio
- Selezionare l'azione appropriata

Questo viola il principio di Responsabilità Singola (SRP).

##### 2. Accoppiamento con la Configurazione (25%)

Il DTO sarebbe diventato dipendente dalla configurazione del sistema:
- Dipendenza da `Config::get()`
- Difficoltà di utilizzo in contesti diversi
- Difficoltà nei test

##### 3. Incoerenza con il Pattern DTO (20%)

I DTO sono generalmente strutture passive:
- Contengono solo dati, non logica di business
- Servono per il trasferimento di dati tra componenti
- Non dovrebbero avere dipendenze esterne

##### 4. Difficoltà di Estensione (15%)

Sarebbe stato più complesso estendere o modificare la logica di selezione:
- Necessità di modificare il DTO per ogni nuovo driver
- Difficoltà di override in contesti specifici
- Accoppiamento stretto con le implementazioni concrete

##### 5. Difficoltà nei Test (10%)

Testare un DTO con logica di business sarebbe stato più complesso:
- Necessità di mockare la configurazione
- Difficoltà di isolare il comportamento
- Difficoltà di testare i casi edge

#### Conclusione

Il pattern Factory implementato offre il miglior equilibrio tra separazione delle responsabilità, riutilizzabilità e testabilità, con un impatto minimo sulla complessità del sistema.

La scelta di non spostare la logica di selezione nel DTO è giustificata dalla necessità di mantenere una chiara separazione delle responsabilità e di evitare l'accoppiamento tra componenti.

L'implementazione attuale segue le best practice di ingegneria del software e i principi SOLID, garantendo un sistema estensibile, manutenibile e testabile.


<a id="modelli-factory-seeder-analisi-1-6ed8b681db"></a>

## Analisi Modelli, Factory e Seeder - Modulo Notify

Fonte `modelli-factory-seeder-analisi-1.md`

#### Panoramica
Questo documento analizza tutti i modelli del modulo Notify verificando la presenza di factory e seeder corrispondenti, identificando modelli non utilizzati nella business logic principale.

#### Modelli Attivi e Business Logic

##### Modelli Core Notification (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Notification** | ✅ NotificationFactory | ❌ | Core - Notifiche sistema |
| **NotificationTemplate** | ✅ NotificationTemplateFactory | ❌ | Core - Template notifiche |
| **NotificationTemplateVersion** | ✅ NotificationTemplateVersionFactory | ❌ | Core - Versioning template |
| **NotificationType** | ✅ NotificationTypeFactory | ❌ | Core - Tipologie notifiche |

##### Modelli Email System (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **MailTemplate** | ✅ MailTemplateFactory | ✅ MailTemplateSeeder | Core - Template email |
| **MailTemplateLog** | ✅ MailTemplateLogFactory | ❌ | Core - Log invii email |
| **MailTemplateVersion** | ✅ MailTemplateVersionFactory | ❌ | Core - Versioning email |

##### Modelli Contact Management (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **Contact** | ✅ ContactFactory | ❌ | Core - Contatti sistema |

##### Modelli Theme System (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **NotifyTheme** | ✅ NotifyThemeFactory | ❌ | UI - Temi notifiche |
| **NotifyThemeable** | ✅ NotifyThemeableFactory | ❌ | UI - Applicazione temi |

##### Modelli Base (Utilizzati)
| Modello | Factory | Seeder | Utilizzo Business Logic |
|---------|---------|---------|------------------------|
| **BaseModel** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BasePivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |
| **BaseMorphPivot** | ❌ | ❌ | Abstract - Non necessita factory/seeder |

#### Modelli Obsoleti/Problematici

##### File .up (Temporanei/Backup)
| File | Stato | Motivazione |
|------|-------|-------------|
| **notificationlog.php.up** | 🗑️ Backup | File backup da rimuovere |
| **NotificationLog.php.up** | 🗑️ Backup | File backup da rimuovere |
| **notificationtemplateversion.php.up** | 🗑️ Backup | File backup da rimuovere |
| **NotificationTemplateVersion.php.up** | 🗑️ Backup | File backup da rimuovere |

#### Analisi Dettagliata Modelli

##### Sistema Notifiche Core

###### Notification - Notifiche Sistema
**Utilizzo**: Gestione notifiche in-app e push
**Caratteristiche**:
- **Multi-channel**: Email, SMS, Push, In-app
- **User Targeting**: Notifiche personalizzate per utente
- **Scheduling**: Programmazione invii
- **Status Tracking**: Monitoraggio stato notifiche
- **Priority System**: Sistema priorità notifiche

###### NotificationTemplate - Template Sistema
**Utilizzo**: Template riutilizzabili per notifiche
**Caratteristiche**:
- **Multi-format**: HTML, Plain Text, Markdown
- **Variable Replacement**: Sostituzione variabili dinamiche
- **Localization**: Supporto multi-lingua
- **Preview System**: Anteprima template
- **Validation**: Validazione sintassi template

###### NotificationTemplateVersion - Versioning
**Utilizzo**: Controllo versioni template notifiche
**Caratteristiche**:
- **Version Control**: Storico modifiche template
- **Rollback**: Ripristino versioni precedenti
- **A/B Testing**: Test versioni alternative
- **Approval Workflow**: Flusso approvazione modifiche

###### NotificationType - Tipologie
**Utilizzo**: Classificazione tipologie notifiche
**Caratteristiche**:
- **Category System**: Categorizzazione notifiche
- **User Preferences**: Preferenze utente per tipo
- **Channel Mapping**: Mapping tipo-canale
- **Frequency Control**: Controllo frequenza per tipo

##### Sistema Email

###### MailTemplate - Template Email
**Utilizzo**: Template email sistema sanitario
**Caratteristiche**:
- **Medical Templates**: Template specifici sanitari
- **Appointment Reminders**: Promemoria appuntamenti
- **Report Notifications**: Notifiche referti
- **Emergency Alerts**: Allerte emergenza
- **Branding**: Template brandizzati per studio

###### MailTemplateLog - Log Invii
**Utilizzo**: Tracking completo invii email
**Caratteristiche**:
- **Delivery Status**: Stato consegna email
- **Open Tracking**: Tracking aperture email
- **Click Tracking**: Tracking click link
- **Bounce Handling**: Gestione email respinte
- **Spam Analysis**: Analisi spam score

###### MailTemplateVersion - Versioning Email
**Utilizzo**: Controllo versioni template email
**Caratteristiche**:
- **Template History**: Storico template email
- **Performance Tracking**: Tracking performance versioni
- **Compliance**: Conformità normative email
- **Backup System**: Backup template critici

##### Sistema Contatti

###### Contact - Gestione Contatti
**Utilizzo**: Database contatti sistema
**Caratteristiche**:
- **Contact Management**: Gestione completa contatti
- **Segmentation**: Segmentazione contatti
- **Import/Export**: Import/export massivo
- **Deduplication**: Rimozione duplicati
- **GDPR Compliance**: Conformità privacy

##### Sistema Temi

###### NotifyTheme - Temi Notifiche
**Utilizzo**: Temi visuali per notifiche
**Caratteristiche**:
- **Visual Themes**: Temi visuali personalizzati
- **Brand Consistency**: Coerenza brand
- **Responsive Design**: Design responsive
- **Dark/Light Mode**: Supporto temi scuri/chiari

###### NotifyThemeable - Applicazione Temi
**Utilizzo**: Relazione polimorfica per applicare temi
**Caratteristiche**:
- **Polymorphic Relations**: Applicazione a qualsiasi modello
- **Theme Inheritance**: Ereditarietà temi
- **Override System**: Sistema override personalizzazioni

#### Seeder Mancanti Necessari

##### Seeder Core da Creare
1. **NotificationSeeder** - Per notifiche di sistema base
2. **NotificationTemplateSeeder** - Per template notifiche standard
3. **NotificationTypeSeeder** - Per tipologie notifiche predefinite
4. **ContactSeeder** - Per contatti di test/demo

##### Seeder Email da Creare
1. **MailTemplateLogSeeder** - Per log email di test (opzionale)
2. **MailTemplateVersionSeeder** - Per versioni template (opzionale)

##### Seeder UI da Creare
1. **NotifyThemeSeeder** - Per temi predefiniti
2. **NotifyThemeableSeeder** - Per applicazioni tema esempio

#### Factory Mancanti (Nessuna)
Tutti i modelli attivi hanno le factory corrispondenti.

#### Raccomandazioni

##### Azioni Immediate
1. **Rimuovere file .up**: Eliminare tutti i file backup .up
2. **Creare seeder core**: NotificationSeeder, NotificationTemplateSeeder, NotificationTypeSeeder
3. **Creare seeder temi**: NotifyThemeSeeder per temi base
4. **Documentare integrazione**: Aggiornare documentazione integrazioni

##### Azioni Future
1. **Performance optimization**: Ottimizzare invio notifiche massive
2. **Analytics**: Implementare analytics notifiche
3. **A/B Testing**: Sistema test template avanzato
4. **Compliance**: Audit conformità normative email

#### Struttura Seeder Esistenti

##### Seeder Principali
- **NotifyDatabaseSeeder** - Seeder principale del modulo
- **MailTemplateSeeder** - Template email predefiniti
- **MailTemplatesSeeder** - Template email aggiuntivi (duplicato?)
- **DatabaseSeeder** - Seeder generale (da verificare)

##### Duplicazioni da Risolvere
- **MailTemplateSeeder** vs **MailTemplatesSeeder**: Consolidare in uno

#### Note Tecniche

##### Pattern Architetturali
- **Observer Pattern**: Eventi notifiche automatiche
- **Strategy Pattern**: Diverse strategie invio (email, SMS, push)
- **Template Method**: Processing template notifiche
- **Chain of Responsibility**: Pipeline processing notifiche

##### Canali di Notifica Supportati
- **Email**: SMTP, API services (Mailgun, SendGrid)
- **SMS**: API services (Twilio, Nexmo)
- **Push Notifications**: FCM, APNs
- **In-App**: Notifiche in-app real-time
- **Webhook**: Notifiche via webhook

##### Sistema Template
- **Blade Templates**: Template Blade per email HTML
- **Markdown Support**: Template Markdown convertiti HTML
- **Variable Injection**: Sostituzione variabili dinamiche
- **Conditional Content**: Contenuto condizionale
- **Localization**: Template multi-lingua

##### Integrazione Business Logic

###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
###### <nome progetto> Integration
- **Appointment Reminders**: Promemoria appuntamenti
- **Report Notifications**: Notifiche nuovi referti
- **Emergency Alerts**: Allerte mediche urgenti
- **Prescription Reminders**: Promemoria farmaci

###### User Integration
- **Welcome Messages**: Messaggi benvenuto
- **Password Reset**: Email reset password
- **Account Verification**: Verifiche account
- **Security Alerts**: Allerte sicurezza

###### System Integration
- **Error Notifications**: Notifiche errori sistema
- **Maintenance Alerts**: Allerte manutenzione
- **Backup Status**: Status backup
- **Performance Alerts**: Allerte performance

##### Validazione PHPStan
Tutti i file factory devono essere validati con PHPStan livello 9:
```bash
./vendor/bin/phpstan analyze Modules/Notify/database/factories --level=9
```

##### Configurazione Email Templates

###### Template Medici Standard
- **appointment_reminder**: Promemoria appuntamento
- **appointment_confirmation**: Conferma appuntamento
- **appointment_cancellation**: Cancellazione appuntamento
- **report_ready**: Referto disponibile
- **prescription_ready**: Ricetta disponibile
- **emergency_alert**: Allerta emergenza

###### Template Sistema
- **welcome_email**: Email benvenuto
- **password_reset**: Reset password
- **account_verification**: Verifica account
- **security_alert**: Allerta sicurezza

#### Collegamenti

##### Documentazione Correlata
- [Notification System](../../notification_system.md)
- [Email Templates](email.md#email-templates-2-6097cf1611)
- [Multi-Channel Delivery](../../multi_channel_delivery.md)
- [Template Versioning](../../template_versioning.md)

##### Moduli Collegati
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../../../../../docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [<nome progetto> Module](../../<nome progetto>/docs/modelli-factory-seeder-analisi-2.md) - Notifiche mediche
- [User Module](../../../../User/docs/modelli-factory-seeder-analisi-3.md) - Notifiche utente
- [Media Module](../../../../Media/docs/modelli-factory-seeder-analisi-2.md) - Allegati notifiche
- [Lang Module](../../../../Lang/docs/modelli-factory-seeder-analisi-2.md) - Localizzazione

##### Servizi Esterni
- [Mailgun](https://www.mailgun.com/) - Email delivery service
- [SendGrid](https://sendgrid.com/) - Email platform
- [Twilio](https://www.twilio.com/) - SMS service
- [Firebase](https://firebase.google.com/) - Push notifications

*Ultimo aggiornamento: Gennaio 2025*
*Analisi completa di 10 modelli attivi, 4 file backup da rimuovere*
*Sistema notifiche multi-canale completo*

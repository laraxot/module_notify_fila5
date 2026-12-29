---
title: "Notify · Email e modelli di messaggio"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, email]
qmd: "Notify Email e modelli di messaggio"
---

# Notify · Email e modelli di messaggio

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Sistema di Code per Email - il progetto](#database-mail-queue-2-f0883b9c86) · `database-mail-queue-2.md`
- [Sistema di Gestione Email Basato su Database - il progetto](#database-mail-system-2-a0f97fecf8) · `database-mail-system-2.md`
- [Test del Sistema di Gestione Email - il progetto](#database-mail-system-tests-2-80fe7e9f0e) · `database-mail-system-tests-2.md`
- [Sistema Cache Email](#email-cache-2-59afc407fb) · `email-cache-2.md`
- [Sistema Log Email](#email-logs-2-6c16b068ca) · `email-logs-2.md`
- [Sistema Migrazione Email](#email-migrations-2-272b04508e) · `email-migrations-2.md`
- [Sistema Monitoraggio Email](#email-monitoring-2-8f21ff8dc5) · `email-monitoring-2.md`
- [Sistema Notifiche Email - il progetto](#email-notifications-2-456b6ddcc5) · `email-notifications-2.md`
- [Analisi Plugin Email per Filament - il progetto](#email-plugins-analysis-2-6a7610c26e) · `email-plugins-analysis-2.md`
- [Sistema Code Email - il progetto](#email-queue-2-069bdc80da) · `email-queue-2.md`
- [Troubleshooting: Sistema di Invio Email in Notify](#email-sending-troubleshooting-2-2d459960f0) · `email-sending-troubleshooting-2.md`
- [Utilizzo Corretto degli Allegati nelle Email Spatie](#attachments-usage-2-1de83313d9) · `email-sending/attachments-usage-2.md` · stato draft
- [Utilizzo Corretto degli Allegati nelle Email Spatie](#attachments-usage-utilizzo-corretto-allegati-nelle-2045103dc0) · `email-sending/attachments-usage-utilizzo-corretto-allegati-nelle.md`
- [Risoluzione dei Problemi nelle Email](#email-troubleshooting-2-6637ec86b9) · `email-sending/email-troubleshooting-2.md` · stato draft
- [Risoluzione dei Problemi nelle Email](#email-troubleshooting-risoluzione-problemi-nelle-c3df56d53c) · `email-sending/email-troubleshooting-risoluzione-problemi-nelle.md`
- [Panoramica e Analisi dei Template Email in Laravel](#email-template-landscape-2-11c19d9fd1) · `email-template-landscape-2.md`
- [Proposta: Aggiunta del Parametro Slug per Email Template](#email-template-slug-proposal-2-2827884fc8) · `email-template-slug-proposal-2.md`
- [Sistema di Email Template](#email-templates-2-6097cf1611) · `email-templates-2.md`
- [Analisi Approfondita: Email Templates in Laravel per ](#email-templates-analysis-2-bad0c710b7) · `email-templates-analysis-2.md`
- [Deep Dive: Soluzioni di Template Email in Laravel](#email-templates-deep-dive-2-138b06d3ad) · `email-templates-deep-dive-2.md`
- [Approfondimento: Editor Visuali ed Esterni (Mailgun, MJML, BeeFree, Stripo, ecc.)](#email-templates-editor-visuali-2-af6580c39c) · `email-templates-editor-visuali-2.md`
- [Approfondimento: Mailables & Notifications Laravel](#email-templates-laravel-mailables-notifications-2-b420906227) · `email-templates-laravel-mailables-notifications-2.md`
- [Approfondimento: simplepleb/laravel-email-templates](#email-templates-simplepleb-2-9de0c0cb7f) · `email-templates-simplepleb-2.md`
- [Approfondimento: spatie/laravel-database-mail-templates](#email-templates-spatie-2-5175004fa5) · `email-templates-spatie-2.md`
- [Analisi delle Pagine di Test Email](#email-testing-analysis-2-d64c994f0b) · `email-testing-analysis-2.md`
- [Regole per il Testing delle Email](#email-testing-rules-2-345f2669b1) · `email-testing-rules-2.md`
- [Test Sistema Email - il progetto](#email-tests-2-c5ba042f2b) · `email-tests-2.md`
- [Integrazione Traduzioni Email - il progetto](#email-translations-2-2a3d7f4911) · `email-translations-2.md`
- [Editor WYSIWYG per Email - il progetto](#email-wysiwyg-editor-2-cbdf1bbfe6) · `email-wysiwyg-editor-2.md`
- [Test Editor WYSIWYG Email - il progetto](#email-wysiwyg-editor-tests-2-c5892a6f5a) · `email-wysiwyg-editor-tests-2.md`
- [Error Mailer System](#error-mailer-2-9395ba3013) · `error-mailer-2.md`
- [Convenzioni per Template Blade di Filament](#filament-template-conventions-2-160d076b2a) · `filament-template-conventions-2.md`
- [Guida ai Layout Email nel Modulo Notify](#mail-layouts-guide-1-c445b28f53) · `mail-layouts-guide-1.md`
- [Guida alla Migrazione di MailTemplate](#mail-template-migration-guide-1-baeb863535) · `mail-template-migration-guide-1.md`
- [Implementazione del Campo Slug in MailTemplate](#mail-template-slug-implementation-2-a2aa890fab) · `mail-template-slug-implementation-2.md`
- [Proposta: Implementazione Campo Slug nei Template Email](#mail-template-slug-proposal-2-cc4602524f) · `mail-template-slug-proposal-2.md`
- [Struttura Template Email](#mail-templates-structure-2-a9dbf1647d) · `mail-templates-structure-2.md`
- [Pattern di Design per Email Moderne](#modern-email-design-patterns-1-ded9ee2d4a) · `modern-email-design-patterns-1.md`
- [Template delle Notifiche](#notification-templates-2-92391427a5) · `notification-templates-2.md`
- [Responsive Email Templates - Guida Completa](#responsive-email-templates-1-988697173b) · `responsive-email-templates-1.md`
- [Seasonal Email Templates Implementation Report](#seasonal-email-templates-report-2-d9e6bbebcd) · `seasonal-email-templates-report-2.md`
- [Fix Traduzioni File send_email.php - Modulo Notify](#send-email-translation-fix-1-9b34bd1061) · `send-email-translation-fix-1.md`
  - variante [`send-email-translation-fix-2.md`](#send-email-translation-fix-2-18954f747a)
- [Miglioramento File Traduzione send_email.php](#send-email-translation-improvement-1-ac8605ab18) · `send-email-translation-improvement-1.md`
  - variante [`send-email-translation-improvement-2.md`](#send-email-translation-improvement-2-d70031567f)
- [Integrazione con Spatie Laravel Database Mail Templates](#spatie-database-mail-templates-2-29cf6f43e5) · `spatie-database-mail-templates-2.md`
- [Guida all'utilizzo di SpatieEmail](#spatie-email-usage-guide-2-966efe26d1) · `spatie-email-usage-guide-2.md`
- [Test smtp](#test-smtp-2-33be716cfa) · `test-smtp-2.md`
- [Test smtp page](#test-smtp-page-2-4525abbc77) · `test-smtp-page-2.md`
- [Template di Struttura per le Traduzioni](#translations-structure-template-2-8ee2e4c672) · `translations-structure-template-2.md`
- [Divergenza: seasonal-email-system-implementation.md](#seasonal-email-system-implementation-2.divergenza-54e0def648) · `wiki/integrations/_da-riconciliare/seasonal-email-system-implementation-2.divergenza.md`
- [Divergenza: seasonal-email-system-recommendations.md](#seasonal-email-system-recommendations-2.divergenza-d5f0fcac0b) · `wiki/integrations/_da-riconciliare/seasonal-email-system-recommendations-2.divergenza.md`

<a id="database-mail-queue-2-f0883b9c86"></a>

## Sistema di Code per Email - il progetto

Fonte `database-mail-queue-2.md`

#### Panoramica

Implementazione del sistema di code per l'invio di email in il progetto, con integrazione completa con il nostro sistema di template basato su database.

#### Componenti

##### 1. Job di Invio Email

```php
namespace Modules\Notify\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Services\MailTemplateManager;

class SendTemplatedEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Numero di tentativi massimi.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * Timeout del job in secondi.
     *
     * @var int
     */
    public $timeout = 60;

    /**
     * Costruttore del job.
     *
     * @param string $to Email destinatario
     * @param string $mailable Classe mailable
     * @param array<string, mixed> $data Dati per il template
     * @param string|null $locale Lingua del template
     */
    public function __construct(
        protected string $to,
        protected string $mailable,
        protected array $data = [],
        protected ?string $locale = null
    ) {}

    /**
     * Esegue il job.
     */
    public function handle(MailTemplateManager $manager): void
    {
        $template = $manager->getTemplate($this->mailable, $this->locale);

        if (!$template) {
            throw new TemplateNotFoundException($this->mailable, $this->locale);
        }

        Mail::to($this->to)
            ->send(new DatabaseTemplateMailable($template, $this->data));

        // Traccia statistiche
        $this->trackMailStats($template);
    }

    /**
     * Gestisce il fallimento del job.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Email sending failed', [
            'to' => $this->to,
            'mailable' => $this->mailable,
            'exception' => $exception->getMessage(),
        ]);

        // Notifica amministratori
        Notification::route('slack', config('notify.error_channel'))
            ->notify(new FailedMailNotification($this->to, $this->mailable));
    }

    /**
     * Traccia le statistiche di invio.
     */
    protected function trackMailStats(MailTemplate $template): void
    {
        $template->stats()->create([
            'email' => $this->to,
            'sent_at' => now(),
            'status' => 'sent',
            'metadata' => [
                'locale' => $this->locale,
                'data_keys' => array_keys($this->data),
            ],
        ]);
    }
}
```

##### 2. Configurazione Code

```php
// config/queue.php

return [
    'default' => env('QUEUE_CONNECTION', 'redis'),

    'connections' => [
        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => 90,
            'block_for' => null,
        ],
    ],

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'mysql'),
        'table' => 'failed_jobs',
    ],
];
```

##### 3. Worker Manager

```php
namespace Modules\Notify\Services;

class QueueWorkerManager
{
    /**
     * Avvia i worker necessari.
     */
    public function startWorkers(): void
    {
        $workerCount = config('notify.queue.workers', 2);
        
        for ($i = 0; $i < $workerCount; $i++) {
            Process::run('php artisan queue:work --queue=emails --tries=3');
        }
    }

    /**
     * Monitora lo stato dei worker.
     */
    public function monitorWorkers(): array
    {
        return [
            'active_workers' => $this->getActiveWorkers(),
            'processed_jobs' => $this->getProcessedJobs(),
            'failed_jobs' => $this->getFailedJobs(),
        ];
    }
}
```

#### Utilizzo

##### 1. Accodamento Email

```php
// Invio singolo
SendTemplatedEmailJob::dispatch(
    'user@example.com',
    WelcomeEmail::class,
    ['user' => $user]
);

// Invio multiplo
$users->each(function ($user) {
    SendTemplatedEmailJob::dispatch(
        $user->email,
        WelcomeEmail::class,
        ['user' => $user]
    )->onQueue('emails');
});
```

##### 2. Gestione Worker

```bash
# Avvia worker dedicato
php artisan queue:work --queue=emails

# Monitora code
php artisan queue:monitor

# Gestione failed jobs
php artisan queue:failed
php artisan queue:retry all
```

#### Best Practices

##### 1. Configurazione Code

```php
// Priorità code
'queues' => [
    'emails-high',    // Email critiche
    'emails-normal',  // Email standard
    'emails-bulk',    // Email massive
],

// Limiti rate
'throttle' => [
    'emails-high' => 100,  // 100/min
    'emails-normal' => 50, // 50/min
    'emails-bulk' => 10,   // 10/min
],
```

##### 2. Monitoraggio

```php
// Prometheus metrics
$counter = Counter::create('emails_sent_total', 'Total emails sent')
    ->inc();

$histogram = Histogram::create('email_sending_duration_seconds', 'Time spent sending emails')
    ->observe($duration);
```

##### 3. Retry Strategy

```php
public function backoff(): array
{
    return [
        10,  // 10 secondi
        30,  // 30 secondi
        60,  // 1 minuto
    ];
}

public function retryUntil(): \DateTime
{
    return now()->addHours(24);
}
```

#### Gestione Errori

##### 1. Logging

```php
Log::channel('mail')->error('Email sending failed', [
    'to' => $this->to,
    'template' => $this->template->id,
    'error' => $e->getMessage(),
    'trace' => $e->getTraceAsString(),
]);
```

##### 2. Notifiche

```php
Notification::route('slack', config('notify.error_channel'))
    ->notify(new FailedMailNotification([
        'to' => $this->to,
        'error' => $e->getMessage(),
    ]));
```

##### 3. Cleanup

```php
// Rimuovi job falliti vecchi
$this->call('queue:prune-failed', [
    '--hours' => 168 // 1 settimana
]);

// Rimuovi job completati
$this->call('queue:prune-batches', [
    '--hours' => 24
]);
```

#### Scaling

##### 1. Orizzontale

```bash
# Supervisor config
[program:<nome progetto>-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/_bases/base_<nome progetto>/laravel/artisan queue:work redis --queue=emails
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
```

##### 2. Rate Limiting

```php
// Rate limiter per dominio
RateLimiter::for('mail-domain', function ($job) {
    return Limit::perMinute(100)->by($job->getDomain());
});

// Rate limiter globale
RateLimiter::for('mail-global', function () {
    return Limit::perMinute(1000);
});
```

##### 3. Sharding

```php
// Distribuzione su multiple code
$queue = 'emails-' . ($user->id % 4); // 4 code

SendTemplatedEmailJob::dispatch($user->email, $template)
    ->onQueue($queue);
```

#### Monitoraggio

##### 1. Metriche

```php
// Prometheus metrics
$metrics = [
    'emails_sent_total' => [
        'type' => 'counter',
        'help' => 'Total emails sent',
    ],
    'email_sending_duration' => [
        'type' => 'histogram',
        'help' => 'Email sending duration',
    ],
    'failed_jobs_total' => [
        'type' => 'counter',
        'help' => 'Total failed jobs',
    ],
];
```

##### 2. Dashboard

```php
// Horizon metrics
Horizon::metrics([
    'emails' => [
        'total' => fn() => MailStats::count(),
        'sent' => fn() => MailStats::sent()->count(),
        'failed' => fn() => MailStats::failed()->count(),
    ],
]);
```

##### 3. Alerting

```php
// Alert su errori
if ($failedJobs > $threshold) {
    Alert::channel('slack')
        ->error("High email failure rate detected")
        ->send();
}
```

#### Manutenzione

##### 1. Pulizia

```bash
# Pulizia job vecchi
php artisan queue:prune-failed --hours=168
php artisan queue:prune-batches --hours=24

# Pulizia statistiche
php artisan notify:prune-mail-stats --days=30
```

##### 2. Backup

```php
// Backup configurazione
php artisan backup:run --only-db --filename=queue_backup

// Backup failed jobs
php artisan queue:failed-table > failed_jobs_backup.sql
```

##### 3. Ripristino

```php
// Ripristino job falliti
php artisan queue:retry all
php artisan queue:restart
```

#### Collegamenti
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Mail Templates](../../database-mail-templates.md)
- [Queue Configuration](../../../../../docs/queue-configuration.md)

#### Vedi Anche
- [Laravel Queues](https://laravel.com/docs/queues)
- [Horizon Documentation](https://laravel.com/docs/horizon)
- [Redis Documentation](https://redis.io/documentation)


<a id="database-mail-system-2-a0f97fecf8"></a>

## Sistema di Gestione Email Basato su Database - il progetto

Fonte `database-mail-system-2.md`

#### Panoramica

Implementazione personalizzata di un sistema di gestione email basato su database per il progetto, ispirato a Spatie/laravel-database-mail-templates ma con funzionalità aggiuntive e integrazione completa con il nostro ecosistema.

#### Caratteristiche Principali

- Template email memorizzati nel database
- Supporto multilingua
- Editor WYSIWYG integrato con Filament
- Sistema di placeholder avanzato
- Versionamento dei template
- Preview in tempo reale
- Test di invio
- Statistiche di apertura/click
- Integrazione con il sistema di code
- Supporto per allegati dinamici
- Gestione layout personalizzati
- Backup automatico dei template

#### Struttura Database

```php
// Template Email
Schema::create('notify_mail_templates', function (Blueprint $table) {
    $table->id();
    $table->string('mailable'); // Classe Mailable associata
    $table->string('name');     // Nome template
    $table->string('locale');   // Lingua (it, en, etc.)
    $table->text('html_template');
    $table->text('text_template')->nullable();
    $table->json('variables')->nullable(); // Variabili disponibili
    $table->json('layout')->nullable();    // Layout personalizzato
    $table->boolean('is_active')->default(true);
    $table->timestamps();
    $table->softDeletes();
});

// Versioni Template
Schema::create('notify_mail_template_versions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('template_id')->constrained('notify_mail_templates');
    $table->text('html_template');
    $table->text('text_template')->nullable();
    $table->string('created_by');
    $table->text('change_notes')->nullable();
    $table->timestamps();
});

// Statistiche Invio
Schema::create('notify_mail_stats', function (Blueprint $table) {
    $table->id();
    $table->foreignId('template_id')->constrained('notify_mail_templates');
    $table->string('email');
    $table->timestamp('sent_at');
    $table->timestamp('opened_at')->nullable();
    $table->json('clicked_links')->nullable();
    $table->string('status'); // sent, delivered, opened, clicked, bounced
    $table->json('metadata')->nullable();
});
```

#### Componenti del Sistema

##### 1. Template Manager

```php
namespace Modules\Notify\Services;

class MailTemplateManager
{
    public function getTemplate(string $mailable, string $locale = null): ?MailTemplate
    {
        $locale = $locale ?? app()->getLocale();
        return MailTemplate::where('mailable', $mailable)
            ->where('locale', $locale)
            ->where('is_active', true)
            ->first();
    }

    public function renderTemplate(MailTemplate $template, array $data): string
    {
        // Rendering con Blade + gestione placeholder
        return view()
            ->make('notify::mail.template', [
                'content' => $template->html_template,
                'layout' => $template->layout,
                'data' => $data
            ])
            ->render();
    }
}
```

##### 2. Trait per Mailables

```php
namespace Modules\Notify\Traits;

trait UseDatabaseTemplate
{
    public function build()
    {
        $template = app(MailTemplateManager::class)
            ->getTemplate(static::class);

        if (!$template) {
            return parent::build();
        }

        return $this->view('notify::mail.template')
            ->with([
                'content' => $template->html_template,
                'layout' => $template->layout,
                'data' => $this->data
            ]);
    }
}
```

##### 3. Filament Resource

```php
namespace Modules\Notify\Filament\Resources;

class MailTemplateResource extends XotBaseResource
{
    protected static ?string $model = MailTemplate::class;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                TextInput::make('name')
                    ->required(),
                Select::make('mailable')
                    ->options(static::getMailableClasses())
                    ->required(),
                Select::make('locale')
                    ->options(static::getAvailableLocales())
                    ->required(),
                RichEditor::make('html_template')
                    ->required()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'link',
                        'orderedList',
                        'unorderedList',
                        'h2',
                        'h3',
                    ]),
                Toggle::make('is_active')
                    ->default(true),
            ])
        ]);
    }
}
```

#### Utilizzo

##### 1. Creazione Template

```php
use Modules\Notify\Models\MailTemplate;

MailTemplate::create([
    'mailable' => WelcomeEmail::class,
    'name' => 'Welcome Email',
    'locale' => 'it',
    'html_template' => '<h1>Benvenuto {{ $user->name }}!</h1>',
    'variables' => ['user' => 'App\Models\User'],
]);
```

##### 2. Utilizzo in Mailable

```php
use Modules\Notify\Traits\UseDatabaseTemplate;

class WelcomeEmail extends Mailable
{
    use UseDatabaseTemplate;

    public function __construct(public User $user)
    {
        //
    }
}
```

##### 3. Invio Email

```php
Mail::to($user)->send(new WelcomeEmail($user));
```

#### Best Practices

1. **Versionamento Template**
   - Mantenere storico modifiche
   - Possibilità di rollback
   - Note di cambiamento

2. **Testing**
   - Test automatici per rendering
   - Validazione variabili
   - Preview multi-device

3. **Performance**
   - Cache dei template
   - Ottimizzazione query
   - Code per invio massivo

4. **Sicurezza**
   - Sanitizzazione input
   - Escape variabili
   - Protezione XSS

#### Integrazione con Altri Moduli

##### 1. Module Patient
```php
// Esempio notifica appuntamento
class AppointmentReminder extends Mailable
{
    use UseDatabaseTemplate;

    public function __construct(public Appointment $appointment)
    {
        //
    }
}
```

##### 2. Module Dental
```php
// Esempio notifica trattamento
class TreatmentComplete extends Mailable
{
    use UseDatabaseTemplate;

    public function __construct(public Treatment $treatment)
    {
        //
    }
}
```

#### Comandi Artisan

```bash
# Gestione template
php artisan notify:mail-template:list
php artisan notify:mail-template:create
php artisan notify:mail-template:update
php artisan notify:mail-template:delete

# Utilità
php artisan notify:mail-template:export
php artisan notify:mail-template:import
php artisan notify:mail-template:test
```

#### Roadmap

1. **Fase 1 - Base**
   - [x] Template database
   - [x] Editor WYSIWYG
   - [x] Supporto multilingua

2. **Fase 2 - Avanzato**
   - [ ] A/B Testing
   - [ ] Analytics avanzate
   - [ ] Template condizionali

3. **Fase 3 - Enterprise**
   - [ ] API REST
   - [ ] Webhook
   - [ ] Integrazioni esterne

#### Troubleshooting

##### Problemi Comuni

1. **Template non trovato**
   - Verificare mailable class
   - Controllare locale
   - Verificare is_active

2. **Variabili non renderizzate**
   - Controllare sintassi
   - Verificare escape
   - Debug dati passati

3. **Performance**
   - Ottimizzare query
   - Implementare cache
   - Monitorare tempi

#### Collegamenti
- [Notify Module](../../../README.md)
- [Email Templates](../reference/raccolta-funzionalita.md#email-templates-a56a7312f2)
- [Mail Queue](../../mail-queue.md)

#### Vedi Anche
- [Laravel Mail](https://laravel.com/docs/mail)
- [Filament Forms](https://filamentphp.com/docs/forms)
- [Spatie Packages](https://spatie.be/open-source)


<a id="database-mail-system-tests-2-80fe7e9f0e"></a>

## Test del Sistema di Gestione Email - il progetto

Fonte `database-mail-system-tests-2.md`

#### Panoramica

Documentazione completa dei test per il sistema di gestione email basato su database di il progetto.

#### Test Unitari

##### 1. MailTemplateTest

```php
namespace Modules\Notify\Tests\Unit;

use Tests\TestCase;
use Modules\Notify\Models\MailTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MailTemplateTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_mail_template()
    {
        $template = MailTemplate::factory()->create([
            'name' => 'Test Template',
            'mailable' => 'TestMail',
            'locale' => 'it',
        ]);

        $this->assertDatabaseHas('notify_mail_templates', [
            'name' => 'Test Template',
            'mailable' => 'TestMail',
        ]);
    }

    /** @test */
    public function it_can_render_a_template_with_variables()
    {
        $template = MailTemplate::factory()->create([
            'html_template' => '<h1>Hello {{ $user->name }}</h1>',
            'variables' => ['user' => 'App\Models\User'],
        ]);

        $user = User::factory()->create(['name' => 'Test User']);
        
        $rendered = app(MailTemplateManager::class)
            ->renderTemplate($template, ['user' => $user]);

        $this->assertStringContainsString('Hello Test User', $rendered);
    }

    /** @test */
    public function it_validates_required_variables()
    {
        $template = MailTemplate::factory()->create([
            'variables' => ['user' => 'required|App\Models\User'],
        ]);

        $this->expectException(InvalidVariableException::class);
        
        app(MailTemplateManager::class)
            ->renderTemplate($template, []);
    }
}
```

##### 2. MailTemplateManagerTest

```php
namespace Modules\Notify\Tests\Unit;

class MailTemplateManagerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_get_template_by_mailable_and_locale()
    {
        $template = MailTemplate::factory()->create([
            'mailable' => 'WelcomeMail',
            'locale' => 'it',
        ]);

        $found = app(MailTemplateManager::class)
            ->getTemplate('WelcomeMail', 'it');

        $this->assertEquals($template->id, $found->id);
    }

    /** @test */
    public function it_falls_back_to_default_locale()
    {
        $template = MailTemplate::factory()->create([
            'mailable' => 'WelcomeMail',
            'locale' => 'en',
        ]);

        app()->setLocale('it');

        $found = app(MailTemplateManager::class)
            ->getTemplate('WelcomeMail');

        $this->assertEquals($template->id, $found->id);
    }
}
```

#### Test di Feature

##### 1. MailTemplateResourceTest

```php
namespace Modules\Notify\Tests\Feature;

class MailTemplateResourceTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_list_templates()
    {
        $templates = MailTemplate::factory()->count(3)->create();

        $response = $this->get(route('filament.resources.mail-templates.index'));

        $response->assertSuccessful();
        $templates->each(function ($template) use ($response) {
            $response->assertSee($template->name);
        });
    }

    /** @test */
    public function it_can_create_template()
    {
        $response = $this->post(route('filament.resources.mail-templates.create'), [
            'name' => 'New Template',
            'mailable' => 'TestMail',
            'locale' => 'it',
            'html_template' => '<h1>Test</h1>',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('notify_mail_templates', [
            'name' => 'New Template',
        ]);
    }
}
```

##### 2. SendMailTemplateTest

```php
namespace Modules\Notify\Tests\Feature;

class SendMailTemplateTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_sends_mail_using_template()
    {
        Mail::fake();

        $template = MailTemplate::factory()->create([
            'mailable' => WelcomeEmail::class,
        ]);

        $user = User::factory()->create();

        Mail::to($user)->send(new WelcomeEmail($user));

        Mail::assertSent(WelcomeEmail::class, function ($mail) use ($user) {
            return $mail->hasTo($user->email);
        });
    }

    /** @test */
    public function it_tracks_mail_statistics()
    {
        $template = MailTemplate::factory()->create();
        $user = User::factory()->create();

        Mail::to($user)->send(new WelcomeEmail($user));

        $this->assertDatabaseHas('notify_mail_stats', [
            'template_id' => $template->id,
            'email' => $user->email,
            'status' => 'sent',
        ]);
    }
}
```

#### Test di Integrazione

##### 1. MailWorkflowTest

```php
namespace Modules\Notify\Tests\Integration;

class MailWorkflowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function complete_mail_workflow()
    {
        // 1. Crea template
        $template = MailTemplate::factory()->create([
            'mailable' => AppointmentReminder::class,
        ]);

        // 2. Crea appuntamento
        $appointment = Appointment::factory()->create();

        // 3. Invia reminder
        Mail::fake();
        
        $this->artisan('notify:send-appointment-reminders');

        // 4. Verifica
        Mail::assertSent(AppointmentReminder::class);
        
        $this->assertDatabaseHas('notify_mail_stats', [
            'template_id' => $template->id,
            'status' => 'sent',
        ]);
    }
}
```

#### Test di Performance

##### 1. MailTemplatePerformanceTest

```php
namespace Modules\Notify\Tests\Performance;

class MailTemplatePerformanceTest extends TestCase
{
    /** @test */
    public function template_rendering_performance()
    {
        $template = MailTemplate::factory()->create([
            'html_template' => $this->getLargeTemplate(),
        ]);

        $start = microtime(true);

        for ($i = 0; $i < 100; $i++) {
            app(MailTemplateManager::class)->renderTemplate($template, [
                'user' => User::factory()->create(),
            ]);
        }

        $time = microtime(true) - $start;
        
        // Dovrebbe renderizzare 100 template in meno di 1 secondo
        $this->assertLessThan(1.0, $time);
    }

    /** @test */
    public function concurrent_mail_sending()
    {
        $template = MailTemplate::factory()->create();
        $users = User::factory()->count(50)->create();

        $start = microtime(true);

        // Invia 50 email concorrentemente
        $users->each(function ($user) {
            Mail::to($user)->queue(new WelcomeEmail($user));
        });

        $time = microtime(true) - $start;
        
        // L'accodamento dovrebbe essere rapido
        $this->assertLessThan(0.5, $time);
    }
}
```

#### Test di Sicurezza

##### 1. MailTemplateSecurity

```php
namespace Modules\Notify\Tests\Security;

class MailTemplateSecurityTest extends TestCase
{
    /** @test */
    public function it_prevents_xss_in_templates()
    {
        $template = MailTemplate::factory()->create([
            'html_template' => '<script>alert("xss")</script>{{ $name }}',
        ]);

        $rendered = app(MailTemplateManager::class)
            ->renderTemplate($template, ['name' => 'Test']);

        $this->assertStringNotContainsString('<script>', $rendered);
    }

    /** @test */
    public function it_validates_template_permissions()
    {
        $user = User::factory()->create();
        $template = MailTemplate::factory()->create();

        $response = $this->actingAs($user)
            ->put(route('filament.resources.mail-templates.edit', $template), [
                'html_template' => 'New content',
            ]);

        $response->assertForbidden();
    }
}
```

#### Best Practices per i Test

1. **Isolamento**
   - Usa `RefreshDatabase` per test puliti
   - Evita dipendenze esterne
   - Usa factory per i dati di test

2. **Organizzazione**
   - Raggruppa test correlati
   - Usa descrizioni chiare
   - Segui convenzioni di naming

3. **Performance**
   - Minimizza query database
   - Usa transazioni quando possibile
   - Monitora tempi di esecuzione

4. **Manutenibilità**
   - DRY nei test helper
   - Documenta casi edge
   - Aggiorna con nuove feature

#### Comandi per i Test

```bash
# Esegui tutti i test
php artisan test --filter=MailTemplate

# Test specifici
php artisan test --filter=MailTemplateTest
php artisan test --filter=MailTemplateManagerTest

# Con coverage
php artisan test --coverage --filter=MailTemplate
```

#### Troubleshooting Test

1. **Test Falliti**
   - Verifica stato database
   - Controlla configurazione mail
   - Log dettagliati con `--verbose`

2. **Performance Lenta**
   - Usa `php artisan test --parallel`
   - Ottimizza factory
   - Riduci setup non necessario

3. **Errori Intermittenti**
   - Verifica race condition
   - Controlla timeout
   - Isola test problematici

#### Collegamenti
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Testing Guide](../../../../../docs/testing-guide.md)
- [CI/CD Pipeline](../../../../../docs/ci-cd.md)

#### Vedi Anche
- [Laravel Testing](https://laravel.com/docs/testing)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [Pest PHP](https://pestphp.com/docs)


<a id="email-cache-2-59afc407fb"></a>

## Sistema Cache Email

Fonte `email-cache-2.md`

#### Panoramica

Sistema di cache per ottimizzare le performance delle email.

#### Cache Template

##### 1. Template Cache

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailTemplate;

class MailTemplateCache
{
    protected const CACHE_TAG = 'mail-templates';
    protected const CACHE_TTL = 3600; // 1 ora

    public function getTemplate(int $id): ?MailTemplate
    {
        return Cache::tags(self::CACHE_TAG)->get($this->getCacheKey($id));
    }

    public function putTemplate(MailTemplate $template): void
    {
        Cache::tags(self::CACHE_TAG)->put(
            $this->getCacheKey($template->id),
            $template,
            self::CACHE_TTL
        );
    }

    public function forgetTemplate(int $id): void
    {
        Cache::tags(self::CACHE_TAG)->forget($this->getCacheKey($id));
    }

    public function getTemplateStats(int $id): array
    {
        return Cache::tags(self::CACHE_TAG)->get($this->getStatsKey($id)) ?? [];
    }

    public function incrementTemplateStats(int $id, string $stat): void
    {
        $stats = $this->getTemplateStats($id);
        $stats[$stat] = ($stats[$stat] ?? 0) + 1;
        Cache::tags(self::CACHE_TAG)->put(
            $this->getStatsKey($id),
            $stats,
            self::CACHE_TTL
        );
    }

    protected function getCacheKey(int $id): string
    {
        return "template:{$id}";
    }

    protected function getStatsKey(int $id): string
    {
        return "template:{$id}:stats";
    }
}
```

##### 2. Template Observer

```php
namespace Modules\Notify\Observers;

use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Services\MailTemplateCache;

class MailTemplateObserver
{
    protected $cache;

    public function __construct(MailTemplateCache $cache)
    {
        $this->cache = $cache;
    }

    public function saved(MailTemplate $template): void
    {
        $this->cache->putTemplate($template);
    }

    public function deleted(MailTemplate $template): void
    {
        $this->cache->forgetTemplate($template->id);
    }
}
```

#### Cache Notifiche

##### 1. Notifiche Cache

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailNotification;

class MailNotificationCache
{
    protected const CACHE_TAG = 'mail-notifications';
    protected const CACHE_TTL = 3600; // 1 ora

    public function getNotification(int $id): ?MailNotification
    {
        return Cache::tags(self::CACHE_TAG)->get($this->getCacheKey($id));
    }

    public function putNotification(MailNotification $notification): void
    {
        Cache::tags(self::CACHE_TAG)->put(
            $this->getCacheKey($notification->id),
            $notification,
            self::CACHE_TTL
        );
    }

    public function forgetNotification(int $id): void
    {
        Cache::tags(self::CACHE_TAG)->forget($this->getCacheKey($id));
    }

    public function getNotificationStats(int $id): array
    {
        return Cache::tags(self::CACHE_TAG)->get($this->getStatsKey($id)) ?? [];
    }

    public function incrementNotificationStats(int $id, string $stat): void
    {
        $stats = $this->getNotificationStats($id);
        $stats[$stat] = ($stats[$stat] ?? 0) + 1;
        Cache::tags(self::CACHE_TAG)->put(
            $this->getStatsKey($id),
            $stats,
            self::CACHE_TTL
        );
    }

    protected function getCacheKey(int $id): string
    {
        return "notification:{$id}";
    }

    protected function getStatsKey(int $id): string
    {
        return "notification:{$id}:stats";
    }
}
```

##### 2. Notifiche Observer

```php
namespace Modules\Notify\Observers;

use Modules\Notify\Models\MailNotification;
use Modules\Notify\Services\MailNotificationCache;

class MailNotificationObserver
{
    protected $cache;

    public function __construct(MailNotificationCache $cache)
    {
        $this->cache = $cache;
    }

    public function saved(MailNotification $notification): void
    {
        $this->cache->putNotification($notification);
    }

    public function deleted(MailNotification $notification): void
    {
        $this->cache->forgetNotification($notification->id);
    }
}
```

#### Cache Queue

##### 1. Queue Cache

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailQueue;

class MailQueueCache
{
    protected const CACHE_TAG = 'mail-queue';
    protected const CACHE_TTL = 3600; // 1 ora

    public function getQueueStats(): array
    {
        return Cache::tags(self::CACHE_TAG)->get('queue:stats') ?? [];
    }

    public function incrementQueueStats(string $stat): void
    {
        $stats = $this->getQueueStats();
        $stats[$stat] = ($stats[$stat] ?? 0) + 1;
        Cache::tags(self::CACHE_TAG)->put(
            'queue:stats',
            $stats,
            self::CACHE_TTL
        );
    }

    public function getQueueJob(int $id): ?MailQueue
    {
        return Cache::tags(self::CACHE_TAG)->get($this->getCacheKey($id));
    }

    public function putQueueJob(MailQueue $job): void
    {
        Cache::tags(self::CACHE_TAG)->put(
            $this->getCacheKey($job->id),
            $job,
            self::CACHE_TTL
        );
    }

    public function forgetQueueJob(int $id): void
    {
        Cache::tags(self::CACHE_TAG)->forget($this->getCacheKey($id));
    }

    protected function getCacheKey(int $id): string
    {
        return "queue:job:{$id}";
    }
}
```

##### 2. Queue Observer

```php
namespace Modules\Notify\Observers;

use Modules\Notify\Models\MailQueue;
use Modules\Notify\Services\MailQueueCache;

class MailQueueObserver
{
    protected $cache;

    public function __construct(MailQueueCache $cache)
    {
        $this->cache = $cache;
    }

    public function saved(MailQueue $job): void
    {
        $this->cache->putQueueJob($job);
    }

    public function deleted(MailQueue $job): void
    {
        $this->cache->forgetQueueJob($job->id);
    }
}
```

#### Best Practices

##### 1. Cache Tags

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;

class MailCacheTags
{
    public const TEMPLATES = 'mail-templates';
    public const NOTIFICATIONS = 'mail-notifications';
    public const QUEUE = 'mail-queue';

    public static function all(): array
    {
        return [
            self::TEMPLATES,
            self::NOTIFICATIONS,
            self::QUEUE,
        ];
    }

    public static function clear(): void
    {
        foreach (self::all() as $tag) {
            Cache::tags($tag)->flush();
        }
    }
}
```

##### 2. Cache Events

```php
namespace Modules\Notify\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Models\MailQueue;

class MailTemplateCached
{
    use SerializesModels;

    public $template;

    public function __construct(MailTemplate $template)
    {
        $this->template = $template;
    }
}

class MailNotificationCached
{
    use SerializesModels;

    public $notification;

    public function __construct(MailNotification $notification)
    {
        $this->notification = $notification;
    }
}

class MailQueueCached
{
    use SerializesModels;

    public $job;

    public function __construct(MailQueue $job)
    {
        $this->job = $job;
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Cache non aggiornata**
   - Verifica TTL
   - Controlla tags
   - Debug cache

2. **Performance**
   - Monitora memoria
   - Ottimizza TTL
   - Usa tags

3. **Debug**
   - Verifica chiavi
   - Controlla valori
   - Monitora hit/miss

##### 2. Debug

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;

class MailCacheDebugger
{
    protected $templateCache;
    protected $notificationCache;
    protected $queueCache;

    public function __construct(
        MailTemplateCache $templateCache,
        MailNotificationCache $notificationCache,
        MailQueueCache $queueCache
    ) {
        $this->templateCache = $templateCache;
        $this->notificationCache = $notificationCache;
        $this->queueCache = $queueCache;
    }

    public function debug(): array
    {
        return [
            'templates' => $this->debugTemplates(),
            'notifications' => $this->debugNotifications(),
            'queue' => $this->debugQueue(),
            'stats' => $this->debugStats(),
        ];
    }

    protected function debugTemplates(): array
    {
        $debug = [];
        $templates = MailTemplate::all();

        foreach ($templates as $template) {
            $debug[$template->id] = [
                'cached' => Cache::tags(MailCacheTags::TEMPLATES)->has($this->templateCache->getCacheKey($template->id)),
                'stats' => $this->templateCache->getTemplateStats($template->id),
            ];
        }

        return $debug;
    }

    protected function debugNotifications(): array
    {
        $debug = [];
        $notifications = MailNotification::all();

        foreach ($notifications as $notification) {
            $debug[$notification->id] = [
                'cached' => Cache::tags(MailCacheTags::NOTIFICATIONS)->has($this->notificationCache->getCacheKey($notification->id)),
                'stats' => $this->notificationCache->getNotificationStats($notification->id),
            ];
        }

        return $debug;
    }

    protected function debugQueue(): array
    {
        $debug = [];
        $jobs = MailQueue::all();

        foreach ($jobs as $job) {
            $debug[$job->id] = [
                'cached' => Cache::tags(MailCacheTags::QUEUE)->has($this->queueCache->getCacheKey($job->id)),
            ];
        }

        return $debug;
    }

    protected function debugStats(): array
    {
        return [
            'templates' => [
                'hit' => Cache::tags(MailCacheTags::TEMPLATES)->get('hit') ?? 0,
                'miss' => Cache::tags(MailCacheTags::TEMPLATES)->get('miss') ?? 0,
            ],
            'notifications' => [
                'hit' => Cache::tags(MailCacheTags::NOTIFICATIONS)->get('hit') ?? 0,
                'miss' => Cache::tags(MailCacheTags::NOTIFICATIONS)->get('miss') ?? 0,
            ],
            'queue' => [
                'hit' => Cache::tags(MailCacheTags::QUEUE)->get('hit') ?? 0,
                'miss' => Cache::tags(MailCacheTags::QUEUE)->get('miss') ?? 0,
            ],
        ];
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Cache](https://laravel.com/project_docs/cache)
- [Laravel Events](https://laravel.com/project_docs/events)
- [Laravel Observers](https://laravel.com/project_docs/eloquent#observers)


<a id="email-logs-2-6c16b068ca"></a>

## Sistema Log Email

Fonte `email-logs-2.md`

#### Panoramica

Sistema di log per tracciare e monitorare le attività del sistema email.

#### Log Template

##### 1. Template Log

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Log;
use Modules\Notify\Models\MailTemplate;

class MailTemplateLog
{
    protected const LOG_CHANNEL = 'mail-templates';

    public function logCreate(MailTemplate $template): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Template creato', [
            'template_id' => $template->id,
            'name' => $template->name,
            'version' => $template->version,
            'created_at' => now(),
        ]);
    }

    public function logUpdate(MailTemplate $template): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Template aggiornato', [
            'template_id' => $template->id,
            'name' => $template->name,
            'version' => $template->version,
            'updated_at' => now(),
        ]);
    }

    public function logDelete(MailTemplate $template): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Template eliminato', [
            'template_id' => $template->id,
            'name' => $template->name,
            'version' => $template->version,
            'deleted_at' => now(),
        ]);
    }

    public function logError(MailTemplate $template, \Throwable $e): void
    {
        Log::channel(self::LOG_CHANNEL)->error('Errore template', [
            'template_id' => $template->id,
            'name' => $template->name,
            'version' => $template->version,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'occurred_at' => now(),
        ]);
    }
}
```

##### 2. Template Observer

```php
namespace Modules\Notify\Observers;

use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Services\MailTemplateLog;

class MailTemplateObserver
{
    protected $log;

    public function __construct(MailTemplateLog $log)
    {
        $this->log = $log;
    }

    public function created(MailTemplate $template): void
    {
        $this->log->logCreate($template);
    }

    public function updated(MailTemplate $template): void
    {
        $this->log->logUpdate($template);
    }

    public function deleted(MailTemplate $template): void
    {
        $this->log->logDelete($template);
    }
}
```

#### Log Notifiche

##### 1. Notifiche Log

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Log;
use Modules\Notify\Models\MailNotification;

class MailNotificationLog
{
    protected const LOG_CHANNEL = 'mail-notifications';

    public function logSend(MailNotification $notification): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Notifica inviata', [
            'notification_id' => $notification->id,
            'template_id' => $notification->template_id,
            'recipients' => $notification->recipients,
            'sent_at' => now(),
        ]);
    }

    public function logOpen(MailNotification $notification): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Notifica aperta', [
            'notification_id' => $notification->id,
            'template_id' => $notification->template_id,
            'opened_at' => now(),
        ]);
    }

    public function logClick(MailNotification $notification): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Notifica cliccata', [
            'notification_id' => $notification->id,
            'template_id' => $notification->template_id,
            'clicked_at' => now(),
        ]);
    }

    public function logError(MailNotification $notification, \Throwable $e): void
    {
        Log::channel(self::LOG_CHANNEL)->error('Errore notifica', [
            'notification_id' => $notification->id,
            'template_id' => $notification->template_id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'occurred_at' => now(),
        ]);
    }
}
```

##### 2. Notifiche Observer

```php
namespace Modules\Notify\Observers;

use Modules\Notify\Models\MailNotification;
use Modules\Notify\Services\MailNotificationLog;

class MailNotificationObserver
{
    protected $log;

    public function __construct(MailNotificationLog $log)
    {
        $this->log = $log;
    }

    public function saved(MailNotification $notification): void
    {
        if ($notification->wasRecentlyCreated) {
            $this->log->logSend($notification);
        }
    }

    public function updated(MailNotification $notification): void
    {
        if ($notification->isDirty('opened_at')) {
            $this->log->logOpen($notification);
        }

        if ($notification->isDirty('clicked_at')) {
            $this->log->logClick($notification);
        }
    }
}
```

#### Log Queue

##### 1. Queue Log

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Log;
use Modules\Notify\Models\MailQueue;

class MailQueueLog
{
    protected const LOG_CHANNEL = 'mail-queue';

    public function logAdd(MailQueue $job): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Job aggiunto', [
            'job_id' => $job->id,
            'template_id' => $job->template_id,
            'status' => $job->status,
            'added_at' => now(),
        ]);
    }

    public function logProcess(MailQueue $job): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Job processato', [
            'job_id' => $job->id,
            'template_id' => $job->template_id,
            'status' => $job->status,
            'processed_at' => now(),
        ]);
    }

    public function logFail(MailQueue $job): void
    {
        Log::channel(self::LOG_CHANNEL)->error('Job fallito', [
            'job_id' => $job->id,
            'template_id' => $job->template_id,
            'status' => $job->status,
            'error' => $job->error,
            'failed_at' => now(),
        ]);
    }

    public function logRetry(MailQueue $job): void
    {
        Log::channel(self::LOG_CHANNEL)->info('Job riprovato', [
            'job_id' => $job->id,
            'template_id' => $job->template_id,
            'status' => $job->status,
            'attempts' => $job->attempts,
            'retried_at' => now(),
        ]);
    }
}
```

##### 2. Queue Observer

```php
namespace Modules\Notify\Observers;

use Modules\Notify\Models\MailQueue;
use Modules\Notify\Services\MailQueueLog;

class MailQueueObserver
{
    protected $log;

    public function __construct(MailQueueLog $log)
    {
        $this->log = $log;
    }

    public function created(MailQueue $job): void
    {
        $this->log->logAdd($job);
    }

    public function updated(MailQueue $job): void
    {
        if ($job->isDirty('status')) {
            switch ($job->status) {
                case 'processing':
                    $this->log->logProcess($job);
                    break;
                case 'failed':
                    $this->log->logFail($job);
                    break;
                case 'retrying':
                    $this->log->logRetry($job);
                    break;
            }
        }
    }
}
```

#### Best Practices

##### 1. Log Channels

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Log;

class MailLogChannels
{
    public const TEMPLATES = 'mail-templates';
    public const NOTIFICATIONS = 'mail-notifications';
    public const QUEUE = 'mail-queue';

    public static function all(): array
    {
        return [
            self::TEMPLATES,
            self::NOTIFICATIONS,
            self::QUEUE,
        ];
    }

    public static function clear(): void
    {
        foreach (self::all() as $channel) {
            Log::channel($channel)->info('Log cleared', [
                'cleared_at' => now(),
            ]);
        }
    }
}
```

##### 2. Log Events

```php
namespace Modules\Notify\Events;

use Illuminate\Queue\SerializesModels;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Models\MailQueue;

class MailTemplateLogged
{
    use SerializesModels;

    public $template;
    public $action;

    public function __construct(MailTemplate $template, string $action)
    {
        $this->template = $template;
        $this->action = $action;
    }
}

class MailNotificationLogged
{
    use SerializesModels;

    public $notification;
    public $action;

    public function __construct(MailNotification $notification, string $action)
    {
        $this->notification = $notification;
        $this->action = $action;
    }
}

class MailQueueLogged
{
    use SerializesModels;

    public $job;
    public $action;

    public function __construct(MailQueue $job, string $action)
    {
        $this->job = $job;
        $this->action = $action;
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Log non scritti**
   - Verifica permessi
   - Controlla canali
   - Debug log

2. **Performance**
   - Monitora spazio
   - Ottimizza rotazione
   - Usa canali

3. **Debug**
   - Verifica livelli
   - Controlla formati
   - Monitora errori

##### 2. Debug

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Log;

class MailLogDebugger
{
    protected $templateLog;
    protected $notificationLog;
    protected $queueLog;

    public function __construct(
        MailTemplateLog $templateLog,
        MailNotificationLog $notificationLog,
        MailQueueLog $queueLog
    ) {
        $this->templateLog = $templateLog;
        $this->notificationLog = $notificationLog;
        $this->queueLog = $queueLog;
    }

    public function debug(): array
    {
        return [
            'templates' => $this->debugTemplates(),
            'notifications' => $this->debugNotifications(),
            'queue' => $this->debugQueue(),
            'channels' => $this->debugChannels(),
        ];
    }

    protected function debugTemplates(): array
    {
        $debug = [];
        $templates = MailTemplate::all();

        foreach ($templates as $template) {
            $debug[$template->id] = [
                'name' => $template->name,
                'version' => $template->version,
                'created_at' => $template->created_at,
                'updated_at' => $template->updated_at,
                'deleted_at' => $template->deleted_at,
            ];
        }

        return $debug;
    }

    protected function debugNotifications(): array
    {
        $debug = [];
        $notifications = MailNotification::all();

        foreach ($notifications as $notification) {
            $debug[$notification->id] = [
                'template_id' => $notification->template_id,
                'recipients' => $notification->recipients,
                'sent_at' => $notification->sent_at,
                'opened_at' => $notification->opened_at,
                'clicked_at' => $notification->clicked_at,
            ];
        }

        return $debug;
    }

    protected function debugQueue(): array
    {
        $debug = [];
        $jobs = MailQueue::all();

        foreach ($jobs as $job) {
            $debug[$job->id] = [
                'template_id' => $job->template_id,
                'status' => $job->status,
                'attempts' => $job->attempts,
                'error' => $job->error,
                'created_at' => $job->created_at,
                'updated_at' => $job->updated_at,
            ];
        }

        return $debug;
    }

    protected function debugChannels(): array
    {
        return [
            'templates' => [
                'enabled' => Log::channel(MailLogChannels::TEMPLATES)->isEnabled(),
                'level' => Log::channel(MailLogChannels::TEMPLATES)->getLevel(),
            ],
            'notifications' => [
                'enabled' => Log::channel(MailLogChannels::NOTIFICATIONS)->isEnabled(),
                'level' => Log::channel(MailLogChannels::NOTIFICATIONS)->getLevel(),
            ],
            'queue' => [
                'enabled' => Log::channel(MailLogChannels::QUEUE)->isEnabled(),
                'level' => Log::channel(MailLogChannels::QUEUE)->getLevel(),
            ],
        ];
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Logging](https://laravel.com/project_docs/logging)
- [Laravel Events](https://laravel.com/project_docs/events)
- [Laravel Observers](https://laravel.com/project_docs/eloquent#observers)


<a id="email-migrations-2-272b04508e"></a>

## Sistema Migrazione Email

Fonte `email-migrations-2.md`

#### Panoramica

Sistema di migrazione per gestire le versioni e gli aggiornamenti dei template email.

#### Migrazione Template

##### 1. Template Migration

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Storage;
use Modules\Notify\Models\MailTemplate;

class MailTemplateMigration
{
    protected const MIGRATION_PATH = 'migrations/templates';
    protected const MIGRATION_EXTENSION = 'json';

    public function createMigration(MailTemplate $template): string
    {
        $data = [
            'id' => $template->id,
            'name' => $template->name,
            'version' => $template->version,
            'content' => $template->content,
            'created_at' => $template->created_at,
            'updated_at' => $template->updated_at,
        ];

        $filename = $this->generateMigrationFilename($template);
        $path = self::MIGRATION_PATH . '/' . $filename;

        Storage::put($path, json_encode($data, JSON_PRETTY_PRINT));

        return $path;
    }

    public function runMigration(string $path): ?MailTemplate
    {
        if (!Storage::exists($path)) {
            return null;
        }

        $data = json_decode(Storage::get($path), true);
        
        return MailTemplate::updateOrCreate(
            ['id' => $data['id']],
            [
                'name' => $data['name'],
                'version' => $data['version'],
                'content' => $data['content'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]
        );
    }

    public function rollbackMigration(string $path): bool
    {
        if (!Storage::exists($path)) {
            return false;
        }

        $data = json_decode(Storage::get($path), true);
        $template = MailTemplate::find($data['id']);

        if (!$template) {
            return false;
        }

        return $template->delete();
    }

    public function listMigrations(): array
    {
        $files = Storage::files(self::MIGRATION_PATH);
        $migrations = [];

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === self::MIGRATION_EXTENSION) {
                $migrations[] = [
                    'path' => $file,
                    'size' => Storage::size($file),
                    'last_modified' => Storage::lastModified($file),
                ];
            }
        }

        return $migrations;
    }

    protected function generateMigrationFilename(MailTemplate $template): string
    {
        return sprintf(
            '%s_%s_%s.%s',
            $template->id,
            $template->name,
            now()->format('Y_m_d_His'),
            self::MIGRATION_EXTENSION
        );
    }
}
```

##### 2. Template Command

```php
namespace Modules\Notify\Console\Commands;

use Illuminate\Console\Command;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Services\MailTemplateMigration;

class MailTemplateMigrationCommand extends Command
{
    protected $signature = 'mail:migrate-templates {--rollback}';
    protected $description = 'Migrazione dei template email';

    protected $migration;

    public function __construct(MailTemplateMigration $migration)
    {
        parent::__construct();
        $this->migration = $migration;
    }

    public function handle(): void
    {
        if ($this->option('rollback')) {
            $this->rollback();
            return;
        }

        $templates = MailTemplate::all();
        $bar = $this->output->createProgressBar(count($templates));

        $this->info('Inizio migrazione template...');
        $bar->start();

        foreach ($templates as $template) {
            $this->migration->createMigration($template);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Migrazione template completata!');
    }

    protected function rollback(): void
    {
        $migrations = $this->migration->listMigrations();
        $bar = $this->output->createProgressBar(count($migrations));

        $this->info('Inizio rollback template...');
        $bar->start();

        foreach ($migrations as $migration) {
            $this->migration->rollbackMigration($migration['path']);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Rollback template completato!');
    }
}
```

#### Migrazione Notifiche

##### 1. Notifiche Migration

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Storage;
use Modules\Notify\Models\MailNotification;

class MailNotificationMigration
{
    protected const MIGRATION_PATH = 'migrations/notifications';
    protected const MIGRATION_EXTENSION = 'json';

    public function createMigration(MailNotification $notification): string
    {
        $data = [
            'id' => $notification->id,
            'template_id' => $notification->template_id,
            'status' => $notification->status,
            'sent_at' => $notification->sent_at,
            'opened_at' => $notification->opened_at,
            'clicked_at' => $notification->clicked_at,
            'created_at' => $notification->created_at,
            'updated_at' => $notification->updated_at,
        ];

        $filename = $this->generateMigrationFilename($notification);
        $path = self::MIGRATION_PATH . '/' . $filename;

        Storage::put($path, json_encode($data, JSON_PRETTY_PRINT));

        return $path;
    }

    public function runMigration(string $path): ?MailNotification
    {
        if (!Storage::exists($path)) {
            return null;
        }

        $data = json_decode(Storage::get($path), true);
        
        return MailNotification::updateOrCreate(
            ['id' => $data['id']],
            [
                'template_id' => $data['template_id'],
                'status' => $data['status'],
                'sent_at' => $data['sent_at'],
                'opened_at' => $data['opened_at'],
                'clicked_at' => $data['clicked_at'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]
        );
    }

    public function rollbackMigration(string $path): bool
    {
        if (!Storage::exists($path)) {
            return false;
        }

        $data = json_decode(Storage::get($path), true);
        $notification = MailNotification::find($data['id']);

        if (!$notification) {
            return false;
        }

        return $notification->delete();
    }

    public function listMigrations(): array
    {
        $files = Storage::files(self::MIGRATION_PATH);
        $migrations = [];

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === self::MIGRATION_EXTENSION) {
                $migrations[] = [
                    'path' => $file,
                    'size' => Storage::size($file),
                    'last_modified' => Storage::lastModified($file),
                ];
            }
        }

        return $migrations;
    }

    protected function generateMigrationFilename(MailNotification $notification): string
    {
        return sprintf(
            '%s_%s_%s.%s',
            $notification->id,
            $notification->template_id,
            now()->format('Y_m_d_His'),
            self::MIGRATION_EXTENSION
        );
    }
}
```

##### 2. Notifiche Command

```php
namespace Modules\Notify\Console\Commands;

use Illuminate\Console\Command;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Services\MailNotificationMigration;

class MailNotificationMigrationCommand extends Command
{
    protected $signature = 'mail:migrate-notifications {--rollback}';
    protected $description = 'Migrazione delle notifiche email';

    protected $migration;

    public function __construct(MailNotificationMigration $migration)
    {
        parent::__construct();
        $this->migration = $migration;
    }

    public function handle(): void
    {
        if ($this->option('rollback')) {
            $this->rollback();
            return;
        }

        $notifications = MailNotification::all();
        $bar = $this->output->createProgressBar(count($notifications));

        $this->info('Inizio migrazione notifiche...');
        $bar->start();

        foreach ($notifications as $notification) {
            $this->migration->createMigration($notification);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Migrazione notifiche completata!');
    }

    protected function rollback(): void
    {
        $migrations = $this->migration->listMigrations();
        $bar = $this->output->createProgressBar(count($migrations));

        $this->info('Inizio rollback notifiche...');
        $bar->start();

        foreach ($migrations as $migration) {
            $this->migration->rollbackMigration($migration['path']);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Rollback notifiche completato!');
    }
}
```

#### Migrazione Queue

##### 1. Queue Migration

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Storage;
use Modules\Notify\Models\MailQueue;

class MailQueueMigration
{
    protected const MIGRATION_PATH = 'migrations/queue';
    protected const MIGRATION_EXTENSION = 'json';

    public function createMigration(MailQueue $job): string
    {
        $data = [
            'id' => $job->id,
            'template_id' => $job->template_id,
            'status' => $job->status,
            'attempts' => $job->attempts,
            'error' => $job->error,
            'created_at' => $job->created_at,
            'updated_at' => $job->updated_at,
        ];

        $filename = $this->generateMigrationFilename($job);
        $path = self::MIGRATION_PATH . '/' . $filename;

        Storage::put($path, json_encode($data, JSON_PRETTY_PRINT));

        return $path;
    }

    public function runMigration(string $path): ?MailQueue
    {
        if (!Storage::exists($path)) {
            return null;
        }

        $data = json_decode(Storage::get($path), true);
        
        return MailQueue::updateOrCreate(
            ['id' => $data['id']],
            [
                'template_id' => $data['template_id'],
                'status' => $data['status'],
                'attempts' => $data['attempts'],
                'error' => $data['error'],
                'created_at' => $data['created_at'],
                'updated_at' => $data['updated_at'],
            ]
        );
    }

    public function rollbackMigration(string $path): bool
    {
        if (!Storage::exists($path)) {
            return false;
        }

        $data = json_decode(Storage::get($path), true);
        $job = MailQueue::find($data['id']);

        if (!$job) {
            return false;
        }

        return $job->delete();
    }

    public function listMigrations(): array
    {
        $files = Storage::files(self::MIGRATION_PATH);
        $migrations = [];

        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === self::MIGRATION_EXTENSION) {
                $migrations[] = [
                    'path' => $file,
                    'size' => Storage::size($file),
                    'last_modified' => Storage::lastModified($file),
                ];
            }
        }

        return $migrations;
    }

    protected function generateMigrationFilename(MailQueue $job): string
    {
        return sprintf(
            '%s_%s_%s.%s',
            $job->id,
            $job->template_id,
            now()->format('Y_m_d_His'),
            self::MIGRATION_EXTENSION
        );
    }
}
```

##### 2. Queue Command

```php
namespace Modules\Notify\Console\Commands;

use Illuminate\Console\Command;
use Modules\Notify\Models\MailQueue;
use Modules\Notify\Services\MailQueueMigration;

class MailQueueMigrationCommand extends Command
{
    protected $signature = 'mail:migrate-queue {--rollback}';
    protected $description = 'Migrazione della coda email';

    protected $migration;

    public function __construct(MailQueueMigration $migration)
    {
        parent::__construct();
        $this->migration = $migration;
    }

    public function handle(): void
    {
        if ($this->option('rollback')) {
            $this->rollback();
            return;
        }

        $jobs = MailQueue::all();
        $bar = $this->output->createProgressBar(count($jobs));

        $this->info('Inizio migrazione coda...');
        $bar->start();

        foreach ($jobs as $job) {
            $this->migration->createMigration($job);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Migrazione coda completata!');
    }

    protected function rollback(): void
    {
        $migrations = $this->migration->listMigrations();
        $bar = $this->output->createProgressBar(count($migrations));

        $this->info('Inizio rollback coda...');
        $bar->start();

        foreach ($migrations as $migration) {
            $this->migration->rollbackMigration($migration['path']);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Rollback coda completato!');
    }
}
```

#### Best Practices

##### 1. Migration Versioning

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class MailMigrationVersioning
{
    protected const VERSION_TABLE = 'mail_migration_versions';

    public function createVersionTable(): void
    {
        if (!Schema::hasTable(self::VERSION_TABLE)) {
            Schema::create(self::VERSION_TABLE, function (Blueprint $table) {
                $table->id();
                $table->string('version');
                $table->string('description');
                $table->timestamp('migrated_at');
                $table->timestamps();
            });
        }
    }

    public function addVersion(string $version, string $description): void
    {
        DB::table(self::VERSION_TABLE)->insert([
            'version' => $version,
            'description' => $description,
            'migrated_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function removeVersion(string $version): void
    {
        DB::table(self::VERSION_TABLE)
            ->where('version', $version)
            ->delete();
    }

    public function getVersions(): array
    {
        return DB::table(self::VERSION_TABLE)
            ->orderBy('migrated_at', 'desc')
            ->get()
            ->toArray();
    }

    public function getCurrentVersion(): ?string
    {
        $version = DB::table(self::VERSION_TABLE)
            ->orderBy('migrated_at', 'desc')
            ->first();

        return $version ? $version->version : null;
    }
}
```

##### 2. Migration Validation

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Validator;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Models\MailQueue;

class MailMigrationValidation
{
    public function validateTemplate(array $data): bool
    {
        $validator = Validator::make($data, [
            'id' => 'required|integer',
            'name' => 'required|string',
            'version' => 'required|string',
            'content' => 'required|string',
            'created_at' => 'required|date',
            'updated_at' => 'required|date',
        ]);

        return !$validator->fails();
    }

    public function validateNotification(array $data): bool
    {
        $validator = Validator::make($data, [
            'id' => 'required|integer',
            'template_id' => 'required|integer',
            'status' => 'required|string',
            'sent_at' => 'nullable|date',
            'opened_at' => 'nullable|date',
            'clicked_at' => 'nullable|date',
            'created_at' => 'required|date',
            'updated_at' => 'required|date',
        ]);

        return !$validator->fails();
    }

    public function validateQueue(array $data): bool
    {
        $validator = Validator::make($data, [
            'id' => 'required|integer',
            'template_id' => 'required|integer',
            'status' => 'required|string',
            'attempts' => 'required|integer',
            'error' => 'nullable|string',
            'created_at' => 'required|date',
            'updated_at' => 'required|date',
        ]);

        return !$validator->fails();
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Migrazione Fallita**
   - Verifica dati
   - Controlla versioni
   - Debug errori

2. **Rollback Fallito**
   - Verifica integrità
   - Controlla dipendenze
   - Debug errori

3. **Performance**
   - Ottimizza query
   - Gestisci versioni
   - Monitora migrazione

##### 2. Debug

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Storage;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Models\MailQueue;

class MailMigrationDebugger
{
    protected $templateMigration;
    protected $notificationMigration;
    protected $queueMigration;
    protected $versioning;
    protected $validation;

    public function __construct(
        MailTemplateMigration $templateMigration,
        MailNotificationMigration $notificationMigration,
        MailQueueMigration $queueMigration,
        MailMigrationVersioning $versioning,
        MailMigrationValidation $validation
    ) {
        $this->templateMigration = $templateMigration;
        $this->notificationMigration = $notificationMigration;
        $this->queueMigration = $queueMigration;
        $this->versioning = $versioning;
        $this->validation = $validation;
    }

    public function debug(): array
    {
        return [
            'templates' => $this->debugTemplates(),
            'notifications' => $this->debugNotifications(),
            'queue' => $this->debugQueue(),
            'versions' => $this->debugVersions(),
        ];
    }

    protected function debugTemplates(): array
    {
        $debug = [];
        $templates = MailTemplate::all();

        foreach ($templates as $template) {
            $debug[$template->id] = [
                'name' => $template->name,
                'version' => $template->version,
                'migrations' => $this->templateMigration->listMigrations(),
            ];
        }

        return $debug;
    }

    protected function debugNotifications(): array
    {
        $debug = [];
        $notifications = MailNotification::all();

        foreach ($notifications as $notification) {
            $debug[$notification->id] = [
                'template_id' => $notification->template_id,
                'status' => $notification->status,
                'migrations' => $this->notificationMigration->listMigrations(),
            ];
        }

        return $debug;
    }

    protected function debugQueue(): array
    {
        $debug = [];
        $jobs = MailQueue::all();

        foreach ($jobs as $job) {
            $debug[$job->id] = [
                'template_id' => $job->template_id,
                'status' => $job->status,
                'migrations' => $this->queueMigration->listMigrations(),
            ];
        }

        return $debug;
    }

    protected function debugVersions(): array
    {
        return [
            'current' => $this->versioning->getCurrentVersion(),
            'all' => $this->versioning->getVersions(),
        ];
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Migrations](https://laravel.com/project_docs/migrations)
- [Laravel Schema](https://laravel.com/project_docs/schema)
- [Laravel Commands](https://laravel.com/project_docs/artisan)


<a id="email-monitoring-2-8f21ff8dc5"></a>

## Sistema Monitoraggio Email

Fonte `email-monitoring-2.md`

#### Panoramica

Sistema di monitoraggio per analizzare e ottimizzare le performance delle email.

#### Monitoraggio Template

##### 1. Template Monitor

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailTemplate;

class MailTemplateMonitor
{
    protected const CACHE_PREFIX = 'mail_template_stats_';
    protected const CACHE_TTL = 3600;

    public function getStats(int $templateId): array
    {
        $key = self::CACHE_PREFIX . $templateId;
        return Cache::remember($key, self::CACHE_TTL, function () use ($templateId) {
            $template = MailTemplate::find($templateId);
            if (!$template) {
                return [];
            }

            return [
                'total_sent' => $template->notifications()->count(),
                'total_opened' => $template->notifications()->whereNotNull('opened_at')->count(),
                'total_clicked' => $template->notifications()->whereNotNull('clicked_at')->count(),
                'avg_send_time' => $this->calculateAvgSendTime($template),
                'avg_open_time' => $this->calculateAvgOpenTime($template),
                'avg_click_time' => $this->calculateAvgClickTime($template),
            ];
        });
    }

    public function incrementStats(int $templateId, string $type): void
    {
        $key = self::CACHE_PREFIX . $templateId;
        $stats = $this->getStats($templateId);

        switch ($type) {
            case 'sent':
                $stats['total_sent']++;
                break;
            case 'opened':
                $stats['total_opened']++;
                break;
            case 'clicked':
                $stats['total_clicked']++;
                break;
        }

        Cache::put($key, $stats, self::CACHE_TTL);
    }

    protected function calculateAvgSendTime(MailTemplate $template): float
    {
        $notifications = $template->notifications()
            ->whereNotNull('sent_at')
            ->get();

        if ($notifications->isEmpty()) {
            return 0;
        }

        $totalTime = $notifications->sum(function ($notification) {
            return $notification->sent_at->diffInSeconds($notification->created_at);
        });

        return $totalTime / $notifications->count();
    }

    protected function calculateAvgOpenTime(MailTemplate $template): float
    {
        $notifications = $template->notifications()
            ->whereNotNull('opened_at')
            ->get();

        if ($notifications->isEmpty()) {
            return 0;
        }

        $totalTime = $notifications->sum(function ($notification) {
            return $notification->opened_at->diffInSeconds($notification->sent_at);
        });

        return $totalTime / $notifications->count();
    }

    protected function calculateAvgClickTime(MailTemplate $template): float
    {
        $notifications = $template->notifications()
            ->whereNotNull('clicked_at')
            ->get();

        if ($notifications->isEmpty()) {
            return 0;
        }

        $totalTime = $notifications->sum(function ($notification) {
            return $notification->clicked_at->diffInSeconds($notification->opened_at);
        });

        return $totalTime / $notifications->count();
    }
}
```

##### 2. Template Dashboard

```php
namespace Modules\Notify\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Notify\Services\MailTemplateMonitor;

class MailTemplateStatsWidget extends BaseWidget
{
    protected $templateId;
    protected $monitor;

    public function __construct(MailTemplateMonitor $monitor)
    {
        parent::__construct();
        $this->monitor = $monitor;
    }

    public function setTemplateId(int $templateId): self
    {
        $this->templateId = $templateId;
        return $this;
    }

    protected function getStats(): array
    {
        $stats = $this->monitor->getStats($this->templateId);

        return [
            Stat::make('Inviate', $stats['total_sent'])
                ->description('Totale email inviate')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success'),

            Stat::make('Aperte', $stats['total_opened'])
                ->description('Totale email aperte')
                ->descriptionIcon('heroicon-m-envelope-open')
                ->color('warning'),

            Stat::make('Cliccate', $stats['total_clicked'])
                ->description('Totale email cliccate')
                ->descriptionIcon('heroicon-m-cursor-arrow-rays')
                ->color('danger'),

            Stat::make('Tempo Medio Invio', round($stats['avg_send_time'], 2) . 's')
                ->description('Tempo medio di invio')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),

            Stat::make('Tempo Medio Apertura', round($stats['avg_open_time'], 2) . 's')
                ->description('Tempo medio di apertura')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Tempo Medio Click', round($stats['avg_click_time'], 2) . 's')
                ->description('Tempo medio di click')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
        ];
    }
}
```

#### Monitoraggio Notifiche

##### 1. Notifiche Monitor

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailNotification;

class MailNotificationMonitor
{
    protected const CACHE_PREFIX = 'mail_notification_stats_';
    protected const CACHE_TTL = 3600;

    public function getStats(): array
    {
        $key = self::CACHE_PREFIX . 'all';
        return Cache::remember($key, self::CACHE_TTL, function () {
            return [
                'total' => MailNotification::count(),
                'pending' => MailNotification::whereNull('sent_at')->count(),
                'sent' => MailNotification::whereNotNull('sent_at')->count(),
                'opened' => MailNotification::whereNotNull('opened_at')->count(),
                'clicked' => MailNotification::whereNotNull('clicked_at')->count(),
                'failed' => MailNotification::whereNotNull('error')->count(),
                'avg_send_time' => $this->calculateAvgSendTime(),
                'avg_open_time' => $this->calculateAvgOpenTime(),
                'avg_click_time' => $this->calculateAvgClickTime(),
            ];
        });
    }

    public function updateStatus(int $notificationId, string $status): void
    {
        $notification = MailNotification::find($notificationId);
        if (!$notification) {
            return;
        }

        switch ($status) {
            case 'sent':
                $notification->update(['sent_at' => now()]);
                break;
            case 'opened':
                $notification->update(['opened_at' => now()]);
                break;
            case 'clicked':
                $notification->update(['clicked_at' => now()]);
                break;
            case 'failed':
                $notification->update(['error' => 'Failed to send']);
                break;
        }

        Cache::forget(self::CACHE_PREFIX . 'all');
    }

    protected function calculateAvgSendTime(): float
    {
        $notifications = MailNotification::whereNotNull('sent_at')->get();

        if ($notifications->isEmpty()) {
            return 0;
        }

        $totalTime = $notifications->sum(function ($notification) {
            return $notification->sent_at->diffInSeconds($notification->created_at);
        });

        return $totalTime / $notifications->count();
    }

    protected function calculateAvgOpenTime(): float
    {
        $notifications = MailNotification::whereNotNull('opened_at')->get();

        if ($notifications->isEmpty()) {
            return 0;
        }

        $totalTime = $notifications->sum(function ($notification) {
            return $notification->opened_at->diffInSeconds($notification->sent_at);
        });

        return $totalTime / $notifications->count();
    }

    protected function calculateAvgClickTime(): float
    {
        $notifications = MailNotification::whereNotNull('clicked_at')->get();

        if ($notifications->isEmpty()) {
            return 0;
        }

        $totalTime = $notifications->sum(function ($notification) {
            return $notification->clicked_at->diffInSeconds($notification->opened_at);
        });

        return $totalTime / $notifications->count();
    }
}
```

##### 2. Notifiche Dashboard

```php
namespace Modules\Notify\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Notify\Services\MailNotificationMonitor;

class MailNotificationStatsWidget extends BaseWidget
{
    protected $monitor;

    public function __construct(MailNotificationMonitor $monitor)
    {
        parent::__construct();
        $this->monitor = $monitor;
    }

    protected function getStats(): array
    {
        $stats = $this->monitor->getStats();

        return [
            Stat::make('Totale', $stats['total'])
                ->description('Totale notifiche')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success'),

            Stat::make('In Attesa', $stats['pending'])
                ->description('Notifiche in attesa')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Inviate', $stats['sent'])
                ->description('Notifiche inviate')
                ->descriptionIcon('heroicon-m-envelope-open')
                ->color('success'),

            Stat::make('Aperte', $stats['opened'])
                ->description('Notifiche aperte')
                ->descriptionIcon('heroicon-m-envelope-open')
                ->color('warning'),

            Stat::make('Cliccate', $stats['clicked'])
                ->description('Notifiche cliccate')
                ->descriptionIcon('heroicon-m-cursor-arrow-rays')
                ->color('danger'),

            Stat::make('Fallite', $stats['failed'])
                ->description('Notifiche fallite')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('Tempo Medio Invio', round($stats['avg_send_time'], 2) . 's')
                ->description('Tempo medio di invio')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),

            Stat::make('Tempo Medio Apertura', round($stats['avg_open_time'], 2) . 's')
                ->description('Tempo medio di apertura')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Tempo Medio Click', round($stats['avg_click_time'], 2) . 's')
                ->description('Tempo medio di click')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
        ];
    }
}
```

#### Monitoraggio Queue

##### 1. Queue Monitor

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailQueue;

class MailQueueMonitor
{
    protected const CACHE_PREFIX = 'mail_queue_stats_';
    protected const CACHE_TTL = 3600;

    public function getStats(): array
    {
        $key = self::CACHE_PREFIX . 'all';
        return Cache::remember($key, self::CACHE_TTL, function () {
            return [
                'total' => MailQueue::count(),
                'pending' => MailQueue::where('status', 'pending')->count(),
                'processing' => MailQueue::where('status', 'processing')->count(),
                'completed' => MailQueue::where('status', 'completed')->count(),
                'failed' => MailQueue::where('status', 'failed')->count(),
                'avg_processing_time' => $this->calculateAvgProcessingTime(),
                'avg_retry_time' => $this->calculateAvgRetryTime(),
            ];
        });
    }

    public function updateStatus(int $jobId, string $status): void
    {
        $job = MailQueue::find($jobId);
        if (!$job) {
            return;
        }

        $job->update(['status' => $status]);
        Cache::forget(self::CACHE_PREFIX . 'all');
    }

    protected function calculateAvgProcessingTime(): float
    {
        $jobs = MailQueue::where('status', 'completed')->get();

        if ($jobs->isEmpty()) {
            return 0;
        }

        $totalTime = $jobs->sum(function ($job) {
            return $job->updated_at->diffInSeconds($job->created_at);
        });

        return $totalTime / $jobs->count();
    }

    protected function calculateAvgRetryTime(): float
    {
        $jobs = MailQueue::where('attempts', '>', 1)->get();

        if ($jobs->isEmpty()) {
            return 0;
        }

        $totalTime = $jobs->sum(function ($job) {
            return $job->updated_at->diffInSeconds($job->created_at);
        });

        return $totalTime / $jobs->count();
    }
}
```

##### 2. Queue Dashboard

```php
namespace Modules\Notify\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Modules\Notify\Services\MailQueueMonitor;

class MailQueueStatsWidget extends BaseWidget
{
    protected $monitor;

    public function __construct(MailQueueMonitor $monitor)
    {
        parent::__construct();
        $this->monitor = $monitor;
    }

    protected function getStats(): array
    {
        $stats = $this->monitor->getStats();

        return [
            Stat::make('Totale', $stats['total'])
                ->description('Totale job')
                ->descriptionIcon('heroicon-m-queue-list')
                ->color('success'),

            Stat::make('In Attesa', $stats['pending'])
                ->description('Job in attesa')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('In Elaborazione', $stats['processing'])
                ->description('Job in elaborazione')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('warning'),

            Stat::make('Completati', $stats['completed'])
                ->description('Job completati')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Falliti', $stats['failed'])
                ->description('Job falliti')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),

            Stat::make('Tempo Medio Elaborazione', round($stats['avg_processing_time'], 2) . 's')
                ->description('Tempo medio di elaborazione')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),

            Stat::make('Tempo Medio Retry', round($stats['avg_retry_time'], 2) . 's')
                ->description('Tempo medio di retry')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
```

#### Best Practices

##### 1. Monitoraggio Alert

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Models\MailQueue;

class MailMonitoringAlert
{
    protected const CACHE_PREFIX = 'mail_alert_';
    protected const CACHE_TTL = 3600;

    public function checkAlerts(): array
    {
        return [
            'templates' => $this->checkTemplateAlerts(),
            'notifications' => $this->checkNotificationAlerts(),
            'queue' => $this->checkQueueAlerts(),
        ];
    }

    protected function checkTemplateAlerts(): array
    {
        $alerts = [];
        $templates = MailTemplate::all();

        foreach ($templates as $template) {
            $stats = app(MailTemplateMonitor::class)->getStats($template->id);

            if ($stats['total_sent'] > 0) {
                $openRate = ($stats['total_opened'] / $stats['total_sent']) * 100;
                $clickRate = ($stats['total_clicked'] / $stats['total_sent']) * 100;

                if ($openRate < 20) {
                    $alerts[] = [
                        'type' => 'low_open_rate',
                        'template_id' => $template->id,
                        'template_name' => $template->name,
                        'rate' => $openRate,
                        'threshold' => 20,
                    ];
                }

                if ($clickRate < 5) {
                    $alerts[] = [
                        'type' => 'low_click_rate',
                        'template_id' => $template->id,
                        'template_name' => $template->name,
                        'rate' => $clickRate,
                        'threshold' => 5,
                    ];
                }
            }
        }

        return $alerts;
    }

    protected function checkNotificationAlerts(): array
    {
        $alerts = [];
        $stats = app(MailNotificationMonitor::class)->getStats();

        if ($stats['total'] > 0) {
            $failureRate = ($stats['failed'] / $stats['total']) * 100;

            if ($failureRate > 5) {
                $alerts[] = [
                    'type' => 'high_failure_rate',
                    'rate' => $failureRate,
                    'threshold' => 5,
                ];
            }
        }

        return $alerts;
    }

    protected function checkQueueAlerts(): array
    {
        $alerts = [];
        $stats = app(MailQueueMonitor::class)->getStats();

        if ($stats['total'] > 0) {
            $failureRate = ($stats['failed'] / $stats['total']) * 100;
            $pendingRate = ($stats['pending'] / $stats['total']) * 100;

            if ($failureRate > 5) {
                $alerts[] = [
                    'type' => 'high_queue_failure_rate',
                    'rate' => $failureRate,
                    'threshold' => 5,
                ];
            }

            if ($pendingRate > 20) {
                $alerts[] = [
                    'type' => 'high_pending_rate',
                    'rate' => $pendingRate,
                    'threshold' => 20,
                ];
            }
        }

        return $alerts;
    }
}
```

##### 2. Monitoraggio Report

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Models\MailQueue;

class MailMonitoringReport
{
    protected const CACHE_PREFIX = 'mail_report_';
    protected const CACHE_TTL = 3600;

    public function generateReport(): array
    {
        return [
            'templates' => $this->generateTemplateReport(),
            'notifications' => $this->generateNotificationReport(),
            'queue' => $this->generateQueueReport(),
            'alerts' => app(MailMonitoringAlert::class)->checkAlerts(),
        ];
    }

    protected function generateTemplateReport(): array
    {
        $report = [];
        $templates = MailTemplate::all();

        foreach ($templates as $template) {
            $stats = app(MailTemplateMonitor::class)->getStats($template->id);
            $report[$template->id] = [
                'name' => $template->name,
                'version' => $template->version,
                'stats' => $stats,
                'performance' => [
                    'open_rate' => $stats['total_sent'] > 0 ? ($stats['total_opened'] / $stats['total_sent']) * 100 : 0,
                    'click_rate' => $stats['total_sent'] > 0 ? ($stats['total_clicked'] / $stats['total_sent']) * 100 : 0,
                ],
            ];
        }

        return $report;
    }

    protected function generateNotificationReport(): array
    {
        $stats = app(MailNotificationMonitor::class)->getStats();

        return [
            'stats' => $stats,
            'performance' => [
                'success_rate' => $stats['total'] > 0 ? (($stats['total'] - $stats['failed']) / $stats['total']) * 100 : 0,
                'open_rate' => $stats['sent'] > 0 ? ($stats['opened'] / $stats['sent']) * 100 : 0,
                'click_rate' => $stats['opened'] > 0 ? ($stats['clicked'] / $stats['opened']) * 100 : 0,
            ],
        ];
    }

    protected function generateQueueReport(): array
    {
        $stats = app(MailQueueMonitor::class)->getStats();

        return [
            'stats' => $stats,
            'performance' => [
                'success_rate' => $stats['total'] > 0 ? (($stats['total'] - $stats['failed']) / $stats['total']) * 100 : 0,
                'processing_rate' => $stats['total'] > 0 ? ($stats['completed'] / $stats['total']) * 100 : 0,
            ],
        ];
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Performance Basse**
   - Verifica cache
   - Controlla query
   - Debug stats

2. **Alert Falsi**
   - Verifica soglie
   - Controlla dati
   - Debug alert

3. **Report Errati**
   - Verifica calcoli
   - Controlla fonti
   - Debug report

##### 2. Debug

```php
namespace Modules\Notify\Services;

use Illuminate\Support\Facades\Cache;
use Modules\Notify\Models\MailTemplate;
use Modules\Notify\Models\MailNotification;
use Modules\Notify\Models\MailQueue;

class MailMonitoringDebugger
{
    protected $templateMonitor;
    protected $notificationMonitor;
    protected $queueMonitor;
    protected $alert;
    protected $report;

    public function __construct(
        MailTemplateMonitor $templateMonitor,
        MailNotificationMonitor $notificationMonitor,
        MailQueueMonitor $queueMonitor,
        MailMonitoringAlert $alert,
        MailMonitoringReport $report
    ) {
        $this->templateMonitor = $templateMonitor;
        $this->notificationMonitor = $notificationMonitor;
        $this->queueMonitor = $queueMonitor;
        $this->alert = $alert;
        $this->report = $report;
    }

    public function debug(): array
    {
        return [
            'templates' => $this->debugTemplates(),
            'notifications' => $this->debugNotifications(),
            'queue' => $this->debugQueue(),
            'alerts' => $this->debugAlerts(),
            'reports' => $this->debugReports(),
        ];
    }

    protected function debugTemplates(): array
    {
        $debug = [];
        $templates = MailTemplate::all();

        foreach ($templates as $template) {
            $debug[$template->id] = [
                'name' => $template->name,
                'version' => $template->version,
                'stats' => $this->templateMonitor->getStats($template->id),
                'cache' => [
                    'key' => 'mail_template_stats_' . $template->id,
                    'exists' => Cache::has('mail_template_stats_' . $template->id),
                ],
            ];
        }

        return $debug;
    }

    protected function debugNotifications(): array
    {
        $stats = $this->notificationMonitor->getStats();

        return [
            'stats' => $stats,
            'cache' => [
                'key' => 'mail_notification_stats_all',
                'exists' => Cache::has('mail_notification_stats_all'),
            ],
        ];
    }

    protected function debugQueue(): array
    {
        $stats = $this->queueMonitor->getStats();

        return [
            'stats' => $stats,
            'cache' => [
                'key' => 'mail_queue_stats_all',
                'exists' => Cache::has('mail_queue_stats_all'),
            ],
        ];
    }

    protected function debugAlerts(): array
    {
        return [
            'templates' => $this->alert->checkTemplateAlerts(),
            'notifications' => $this->alert->checkNotificationAlerts(),
            'queue' => $this->alert->checkQueueAlerts(),
        ];
    }

    protected function debugReports(): array
    {
        return [
            'templates' => $this->report->generateTemplateReport(),
            'notifications' => $this->report->generateNotificationReport(),
            'queue' => $this->report->generateQueueReport(),
        ];
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Cache](https://laravel.com/project_docs/cache)
- [Laravel Events](https://laravel.com/project_docs/events)
- [Laravel Commands](https://laravel.com/project_docs/artisan) 
- [Laravel Events](https://laravel.com/project_docs/events)


<a id="email-notifications-2-456b6ddcc5"></a>

## Sistema Notifiche Email - il progetto

Fonte `email-notifications-2.md`

#### Panoramica

Sistema di notifiche per eventi e azioni in il progetto.

#### Struttura Notifiche

##### 1. Notifiche Base

```php
namespace Modules\Notify\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Notify\Mail\TemplatedMail;

class GenericNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $template;
    protected $data;

    public function __construct(MailTemplate $template, array $data = [])
    {
        $this->template = $template;
        $this->data = $data;
    }

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): TemplatedMail
    {
        return (new TemplatedMail($this->template, $this->data))
            ->to($notifiable->email);
    }

    public function toArray($notifiable): array
    {
        return [
            'template_id' => $this->template->id,
            'data' => $this->data,
        ];
    }
}
```

##### 2. Notifiche Specifiche

```php
namespace Modules\Notify\Notifications;

class AppointmentNotification extends GenericNotification
{
    public function __construct(Appointment $appointment)
    {
        $template = MailTemplate::where('type', 'appointment')->first();
        
        $data = [
            'appointment' => $appointment,
            'patient' => $appointment->patient,
            'doctor' => $appointment->doctor,
            'date' => $appointment->date->format('d/m/Y'),
            'time' => $appointment->time->format('H:i'),
        ];

        parent::__construct($template, $data);
    }
}

class PaymentNotification extends GenericNotification
{
    public function __construct(Payment $payment)
    {
        $template = MailTemplate::where('type', 'payment')->first();
        
        $data = [
            'payment' => $payment,
            'amount' => $payment->amount,
            'date' => $payment->date->format('d/m/Y'),
            'method' => $payment->method,
        ];

        parent::__construct($template, $data);
    }
}
```

#### Eventi

##### 1. Event Listeners

```php
namespace Modules\Notify\Listeners;

class SendAppointmentNotification
{
    public function handle(AppointmentCreated $event): void
    {
        $appointment = $event->appointment;
        
        // Notifica paziente
        $appointment->patient->notify(new AppointmentNotification($appointment));
        
        // Notifica medico
        $appointment->doctor->notify(new AppointmentNotification($appointment));
    }
}

class SendPaymentNotification
{
    public function handle(PaymentReceived $event): void
    {
        $payment = $event->payment;
        
        // Notifica paziente
        $payment->patient->notify(new PaymentNotification($payment));
        
        // Notifica amministrazione
        User::where('role', 'admin')->get()
            ->each->notify(new PaymentNotification($payment));
    }
}
```

##### 2. Event Service Provider

```php
namespace Modules\Notify\Providers;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        AppointmentCreated::class => [
            SendAppointmentNotification::class,
        ],
        PaymentReceived::class => [
            SendPaymentNotification::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();

        // Registra eventi
        Event::listen('appointment.*', function ($event, $payload) {
            // Log evento
            Log::info('Appointment event', [
                'event' => $event,
                'payload' => $payload,
            ]);
        });
    }
}
```

#### Integrazione con Filament

##### 1. Notifications Resource

```php
namespace Modules\Notify\Filament\Resources;

class NotificationResource extends XotBaseResource
{
    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                // Template
                Select::make('template')
                    ->options(MailTemplate::pluck('name', 'id'))
                    ->required()
                    ->label('Template'),
                    
                // Dati
                KeyValue::make('data')
                    ->label('Dati')
                    ->keyLabel('Chiave')
                    ->valueLabel('Valore'),
                    
                // Destinatari
                Select::make('recipients')
                    ->multiple()
                    ->options([
                        'patient' => 'Paziente',
                        'doctor' => 'Medico',
                        'admin' => 'Amministrazione',
                    ])
                    ->required()
                    ->label('Destinatari'),
                    
                // Programma
                DateTimePicker::make('scheduled_at')
                    ->label('Programma')
                    ->nullable(),
            ])
        ]);
    }
}
```

##### 2. Notifications Actions

```php
class NotificationActions
{
    public static function make(): array
    {
        return [
            // Invia ora
            Action::make('send_now')
                ->label('Invia Ora')
                ->icon('heroicon-o-paper-airplane')
                ->action(function (Notification $record) {
                    $record->send();
                }),
                
            // Programma
            Action::make('schedule')
                ->label('Programma')
                ->icon('heroicon-o-clock')
                ->form([
                    DateTimePicker::make('scheduled_at')
                        ->required()
                        ->label('Data e Ora'),
                ])
                ->action(function (array $data, Notification $record) {
                    $record->schedule($data['scheduled_at']);
                }),
                
            // Duplica
            Action::make('duplicate')
                ->label('Duplica')
                ->icon('heroicon-o-document-duplicate')
                ->action(function (Notification $record) {
                    $record->replicate()->save();
                }),
        ];
    }
}
```

#### Best Practices

##### 1. Gestione Template

```php
class NotificationTemplate
{
    public static function make(string $type, array $data = []): MailTemplate
    {
        $template = MailTemplate::where('type', $type)->first();
        
        if (!$template) {
            throw new \Exception("Template {$type} not found");
        }
        
        // Verifica placeholder
        $placeholders = $template->getPlaceholders();
        $missing = array_diff($placeholders, array_keys($data));
        
        if (!empty($missing)) {
            throw new \Exception("Missing placeholders: " . implode(', ', $missing));
        }
        
        return $template;
    }
}
```

##### 2. Validazione Dati

```php
class NotificationValidator
{
    public function validate(array $data): array
    {
        $errors = [];

        // Verifica template
        if (!isset($data['template'])) {
            $errors[] = 'Template is required';
        }

        // Verifica destinatari
        if (empty($data['recipients'])) {
            $errors[] = 'Recipients are required';
        }

        // Verifica dati
        if (!$this->validateData($data['data'])) {
            $errors[] = 'Invalid data';
        }

        return $errors;
    }

    protected function validateData(array $data): bool
    {
        foreach ($data as $key => $value) {
            if (!is_string($key) || !is_string($value)) {
                return false;
            }
        }

        return true;
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Notifiche non inviate**
   - Verifica template
   - Controlla destinatari
   - Debug eventi

2. **Dati mancanti**
   - Verifica placeholder
   - Controlla validazione
   - Debug payload

3. **Errori invio**
   - Verifica configurazione
   - Controlla log
   - Debug queue

##### 2. Debug

```php
class NotificationDebugger
{
    public function debug(Notification $notification): array
    {
        return [
            'template' => [
                'id' => $notification->template->id,
                'type' => $notification->template->type,
                'placeholders' => $notification->template->getPlaceholders(),
            ],
            'data' => $notification->data,
            'recipients' => $notification->recipients,
            'scheduled' => $notification->scheduled_at,
            'status' => $notification->status,
            'error' => $notification->error,
        ];
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Notifications](https://laravel.com/project_docs/notifications)
- [Laravel Events](https://laravel.com/project_docs/events)
- [Laravel Mail](https://laravel.com/project_docs/mail)


<a id="email-plugins-analysis-2-6a7610c26e"></a>

## Analisi Plugin Email per Filament - il progetto

Fonte `email-plugins-analysis-2.md`

#### Panoramica

Analisi comparativa dei principali plugin per la gestione email in Filament, con focus sulle funzionalità che possiamo integrare nel nostro sistema.

#### Plugin Analizzati

##### 1. Filament Error Mailer (hugomyb/filament-error-mailer)
**Punti di Forza:**
- Notifica errori via email
- Integrazione con Filament
- Configurazione semplice

**Limitazioni:**
- Solo per errori
- Funzionalità limitate
- No template personalizzati

##### 2. Filament Mails (vormkracht10/filament-mails)
**Punti di Forza:**
- Gestione template
- Preview email
- Test invio

**Limitazioni:**
- No versionamento
- No multilingua
- No statistiche

##### 3. Email Templates (visualbuilder/email-templates)
**Punti di Forza:**
- Editor WYSIWYG
- Template responsive
- Preview live

**Limitazioni:**
- Dipendenze esterne
- Performance
- Complessità

##### 4. Database Mail (martin-petricko/database-mail)
**Punti di Forza:**
- Template in database
- Multilingua
- Cache

**Limitazioni:**
- Costo
- Limitazioni tecniche
- No versionamento

#### Nostra Implementazione

##### 1. Caratteristiche Uniche

```php
// Esempio di implementazione avanzata
class MailTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'variables' => 'array',
        'layout' => 'array',
        'is_active' => 'boolean',
    ];

    // Versionamento
    public function versions()
    {
        return $this->hasMany(MailTemplateVersion::class);
    }

    // Statistiche
    public function stats()
    {
        return $this->hasMany(MailStats::class);
    }

    // Cache
    public function getCachedTemplate()
    {
        return Cache::remember(
            "mail_template_{$this->id}",
            now()->addDay(),
            fn() => $this->html_template
        );
    }
}
```

##### 2. Miglioramenti Proposti

1. **Sistema di Versionamento**
   - Storico completo modifiche
   - Rollback versioni
   - Confronto versioni
   - Note di cambiamento

2. **Editor Avanzato**
   - WYSIWYG migliorato
   - Supporto componenti
   - Preview multi-device
   - Validazione in tempo reale

3. **Gestione Layout**
   - Layout personalizzabili
   - Componenti riutilizzabili
   - Responsive design
   - Branding dinamico

4. **Analytics**
   - Tracking aperture
   - Click tracking
   - A/B testing
   - Report avanzati

5. **Performance**
   - Cache intelligente
   - Lazy loading
   - Ottimizzazione query
   - Compressione assets

##### 3. Integrazione Filament

```php
class MailTemplateResource extends XotBaseResource
{
    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                // Editor avanzato
                RichEditor::make('html_template')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('preview', $this->renderPreview($state));
                    }),

                // Preview live
                ViewField::make('preview')
                    ->view('notify::mail.preview'),

                // Versionamento
                Repeater::make('versions')
                    ->schema([
                        TextInput::make('version')
                            ->required(),
                        Textarea::make('changes')
                            ->required(),
                    ]),

                // Analytics
                StatsOverview::make([
                    'opens' => fn() => $this->getOpenStats(),
                    'clicks' => fn() => $this->getClickStats(),
                    'conversion' => fn() => $this->getConversionRate(),
                ]),
            ])
        ]);
    }
}
```

##### 4. Sistema di Cache

```php
class MailTemplateCache
{
    public function getTemplate(string $key): ?string
    {
        return Cache::tags(['mail_templates'])
            ->remember(
                "template:{$key}",
                now()->addDay(),
                fn() => $this->loadTemplate($key)
            );
    }

    public function invalidate(string $key): void
    {
        Cache::tags(['mail_templates'])->forget("template:{$key}");
    }
}
```

##### 5. Analytics e Tracking

```php
class MailAnalytics
{
    public function trackOpen(MailTemplate $template, string $email): void
    {
        $template->stats()->create([
            'email' => $email,
            'event' => 'open',
            'metadata' => [
                'user_agent' => request()->userAgent(),
                'ip' => request()->ip(),
            ],
        ]);
    }

    public function trackClick(MailTemplate $template, string $email, string $url): void
    {
        $template->stats()->create([
            'email' => $email,
            'event' => 'click',
            'metadata' => [
                'url' => $url,
                'user_agent' => request()->userAgent(),
                'ip' => request()->ip(),
            ],
        ]);
    }
}
```

#### Vantaggi della Nostra Soluzione

1. **Completezza**
   - Funzionalità complete
   - Integrazione nativa
   - Estensibilità

2. **Performance**
   - Ottimizzazione
   - Cache intelligente
   - Scalabilità

3. **Manutenibilità**
   - Codice pulito
   - Documentazione
   - Test coverage

4. **Sicurezza**
   - Validazione
   - Sanitizzazione
   - Permessi

5. **UX/UI**
   - Interfaccia intuitiva
   - Preview live
   - Feedback immediato

#### Roadmap

1. **Fase 1 - Base**
   - [x] Template database
   - [x] Editor base
   - [x] Preview

2. **Fase 2 - Avanzato**
   - [ ] Versionamento
   - [ ] Analytics
   - [ ] A/B testing

3. **Fase 3 - Enterprise**
   - [ ] API REST
   - [ ] Webhook
   - [ ] Integrazioni

#### Collegamenti
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Mail Queue](../reference/raccolta-architettura.md#database-mail-queue-a1036394ee)
- [Testing](../reference/raccolta-interfaccia.md#database-mail-system-tests-916d6f6322)

#### Vedi Anche
- [Filament Documentation](https://filamentphp.com/docs)
- [Laravel Mail](https://laravel.com/project_docs/mail)
- [Spatie Packages](https://spatie.be/open-source)


<a id="email-queue-2-069bdc80da"></a>

## Sistema Code Email - il progetto

Fonte `email-queue-2.md`

#### Panoramica

Sistema di gestione code per l'invio di email in il progetto.

#### Struttura Code

##### 1. Job

```php
namespace Modules\Notify\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 60;
    public $maxExceptions = 3;

    protected $template;
    protected $recipient;
    protected $data;

    public function __construct(MailTemplate $template, string $recipient, array $data = [])
    {
        $this->template = $template;
        $this->recipient = $recipient;
        $this->data = $data;
    }

    public function handle(): void
    {
        try {
            // Crea stat
            $stat = MailStat::create([
                'mail_template_id' => $this->template->id,
                'recipient_email' => $this->recipient,
                'status' => 'pending',
            ]);

            // Invia email
            Mail::to($this->recipient)
                ->send(new TemplatedMail($this->template, $this->data));

            // Aggiorna stat
            $stat->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

        } catch (\Exception $e) {
            // Log errore
            Log::error('Mail send failed', [
                'template' => $this->template->id,
                'recipient' => $this->recipient,
                'error' => $e->getMessage(),
            ]);

            // Aggiorna stat
            $stat->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        // Notifica amministratore
        Notification::route('mail', config('notify.admin_email'))
            ->notify(new MailFailedNotification(
                $this->template,
                $this->recipient,
                $exception
            ));
    }
}
```

##### 2. Queue Manager

```php
namespace Modules\Notify\Services;

class MailQueueManager
{
    public function dispatch(MailTemplate $template, string $recipient, array $data = []): void
    {
        // Verifica limiti
        $this->checkLimits($template);

        // Crea job
        $job = new SendMailJob($template, $recipient, $data);

        // Imposta priorità
        $job->onQueue($this->getQueueName($template));

        // Dispatch
        dispatch($job);
    }

    protected function checkLimits(MailTemplate $template): void
    {
        $count = MailStat::where('mail_template_id', $template->id)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($count >= $template->hourly_limit) {
            throw new \Exception('Hourly limit exceeded');
        }
    }

    protected function getQueueName(MailTemplate $template): string
    {
        return $template->priority === 'high' ? 'mail-high' : 'mail-default';
    }
}
```

#### Configurazione

##### 1. Queue Config

```php
// config/queue.php
return [
    'connections' => [
        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
            'queue' => 'default',
            'retry_after' => 90,
            'block_for' => null,
        ],
    ],

    'failed' => [
        'driver' => 'database',
        'database' => 'mysql',
        'table' => 'failed_jobs',
    ],
];

// config/notify.php
return [
    'queue' => [
        'high_priority' => 'mail-high',
        'default_priority' => 'mail-default',
        'hourly_limit' => 1000,
        'retry_after' => 60,
        'tries' => 3,
    ],
];
```

##### 2. Supervisor Config

```ini
[program:laravel-mail-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/base_<nome progetto>/laravel/artisan queue:work redis --queue=mail-high,mail-default --tries=3 --timeout=60
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/supervisor/mail-worker.log
```

#### Monitoraggio

##### 1. Queue Monitor

```php
namespace Modules\Notify\Services;

class MailQueueMonitor
{
    public function getStats(): array
    {
        return [
            'pending' => $this->getPendingCount(),
            'processing' => $this->getProcessingCount(),
            'failed' => $this->getFailedCount(),
            'processed' => $this->getProcessedCount(),
            'retry' => $this->getRetryCount(),
        ];
    }

    protected function getPendingCount(): int
    {
        return Redis::connection()->llen('queues:mail-high') +
               Redis::connection()->llen('queues:mail-default');
    }

    protected function getFailedCount(): int
    {
        return DB::table('failed_jobs')
            ->where('queue', 'like', 'mail%')
            ->count();
    }
}
```

##### 2. Queue Dashboard

```php
namespace Modules\Notify\Filament\Resources;

class MailQueueResource extends XotBaseResource
{
    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                // Statistiche
                StatsOverview::make([
                    Stat::make('In Coda', fn () => $this->getPendingCount())
                        ->description('Job in attesa')
                        ->descriptionIcon('heroicon-m-clock'),
                        
                    Stat::make('In Elaborazione', fn () => $this->getProcessingCount())
                        ->description('Job in corso')
                        ->descriptionIcon('heroicon-m-arrow-path'),
                        
                    Stat::make('Falliti', fn () => $this->getFailedCount())
                        ->description('Job falliti')
                        ->descriptionIcon('heroicon-m-x-circle'),
                ]),
                
                // Grafici
                Chart::make('Job per Ora')
                    ->type('line')
                    ->data($this->getJobsByHour()),
                    
                Chart::make('Tempo di Elaborazione')
                    ->type('bar')
                    ->data($this->getProcessingTime()),
                    
                Chart::make('Fallimenti per Causa')
                    ->type('pie')
                    ->data($this->getFailureReasons()),
            ])
        ]);
    }
}
```

#### Best Practices

##### 1. Rate Limiting

```php
class MailQueueManager
{
    public function dispatch(MailTemplate $template, string $recipient, array $data = []): void
    {
        // Rate limiting per template
        $this->rateLimitTemplate($template);

        // Rate limiting per destinatario
        $this->rateLimitRecipient($recipient);

        // Dispatch
        $this->dispatchJob($template, $recipient, $data);
    }

    protected function rateLimitTemplate(MailTemplate $template): void
    {
        $key = "mail:template:{$template->id}";
        
        if (RateLimiter::tooManyAttempts($key, $template->hourly_limit)) {
            throw new \Exception('Template rate limit exceeded');
        }
        
        RateLimiter::hit($key);
    }

    protected function rateLimitRecipient(string $recipient): void
    {
        $key = "mail:recipient:{$recipient}";
        
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw new \Exception('Recipient rate limit exceeded');
        }
        
        RateLimiter::hit($key);
    }
}
```

##### 2. Error Handling

```php
class SendMailJob
{
    public function handle(): void
    {
        try {
            // Verifica template
            if (!$this->template->isValid()) {
                throw new \Exception('Invalid template');
            }

            // Verifica destinatario
            if (!filter_var($this->recipient, FILTER_VALIDATE_EMAIL)) {
                throw new \Exception('Invalid recipient');
            }

            // Invia email
            $this->sendMail();

        } catch (\Exception $e) {
            // Log errore
            $this->logError($e);

            // Notifica fallimento
            $this->notifyFailure($e);

            // Riprova se possibile
            if ($this->attempts() < $this->tries) {
                $this->release(30);
            }

            throw $e;
        }
    }

    protected function logError(\Exception $e): void
    {
        Log::error('Mail send failed', [
            'template' => $this->template->id,
            'recipient' => $this->recipient,
            'attempt' => $this->attempts(),
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Code bloccate**
   - Verifica worker
   - Controlla timeout
   - Debug job

2. **Job falliti**
   - Verifica errori
   - Controlla retry
   - Debug log

3. **Performance lenta**
   - Ottimizza query
   - Aumenta worker
   - Monitora risorse

##### 2. Debug

```php
class MailQueueManager
{
    public function debug(): array
    {
        return [
            'redis' => [
                'pending' => $this->getRedisPending(),
                'processing' => $this->getRedisProcessing(),
                'failed' => $this->getRedisFailed(),
            ],
            'supervisor' => [
                'status' => $this->getSupervisorStatus(),
                'workers' => $this->getSupervisorWorkers(),
            ],
            'database' => [
                'failed_jobs' => $this->getFailedJobs(),
                'mail_stats' => $this->getMailStats(),
            ],
        ];
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Queue](https://laravel.com/project_docs/queues)
- [Laravel Horizon](https://laravel.com/project_docs/horizon)
- [Laravel Supervisor](https://laravel.com/project_docs/queues#supervisor-configuration)


<a id="email-sending-troubleshooting-2-2d459960f0"></a>

## Troubleshooting: Sistema di Invio Email in Notify

Fonte `email-sending-troubleshooting-2.md`

#### Problema: `SendEmail.php` vs `TestSmtpPage.php`

È stato rilevato che nel modulo Notify:
- `Modules/Notify/app/Filament/Clusters/Test/Pages/TestSmtpPage.php` funziona correttamente
- `Modules/Notify/app/Filament/Clusters/Test/Pages/SendEmail.php` non funziona

Questa guida spiega le differenze e come risolvere il problema.

#### Analisi delle Differenze

##### 1. Estensione Base

```php
// TestSmtpPage.php (funzionante)
class TestSmtpPage extends XotBasePage implements HasForms

// SendEmail.php (non funzionante)
class SendEmail extends Page implements HasForms
```

**Problema**: `SendEmail` estende direttamente `Filament\Pages\Page` invece di `Modules\Xot\Filament\Pages\XotBasePage`.

##### 2. Gestione della Configurazione SMTP

```php
// TestSmtpPage.php (funzionante)
public function emailForm(Form $form): Form
{
    Assert::isArray($mail_config = config('mail'));
    $smtpConfig = Arr::get($mail_config, 'mailers.smtp');
    // ...permette di inserire i dati SMTP
}

// SendEmail.php (non funzionante)
public function emailForm(Form $form): Form
{
    // Non gestisce la configurazione SMTP, ma usa solo quella predefinita
}
```

**Problema**: `SendEmail` non permette di configurare le impostazioni SMTP, ma usa direttamente la configurazione di sistema.

##### 3. Metodo di Invio Email

```php
// TestSmtpPage.php (funzionante)
public function sendEmail(): void
{
    try {
        // Crea nuovo mailer con configurazione dinamica
        // Gestisce gli errori
    }

// SendEmail.php (non funzionante)
public function sendEmail(): void
{
    $data = $this->emailForm->getState();
    $email_data = EmailData::from($data);

    Mail::to($data['to'])->send(
        new EmailDataEmail($email_data)
    );
    // Nessuna gestione errori
}
```

**Problema**: `SendEmail` usa il mailer di sistema senza override di configurazione o gestione errori.

#### Soluzioni

##### Approccio 1: Estendere `XotBasePage`

Modifica `SendEmail.php` per estendere `XotBasePage` anziché `Page`:

```php
use Modules\Xot\Filament\Pages\XotBasePage;

class SendEmail extends XotBasePage implements HasForms
```

##### Approccio 2: Implementare la Configurazione SMTP 

Aggiungere campi di configurazione nel form:

```php
public function emailForm(Form $form): Form
{
    Assert::isArray($mail_config = config('mail'));
    $smtpConfig = Arr::get($mail_config, 'mailers.smtp');
    
    return $form
        ->schema(
            [
                Forms\Components\Section::make('SMTP')
                    ->schema(
                        [
                            Forms\Components\TextInput::make('host'),
                            Forms\Components\TextInput::make('port')->numeric(),
                            Forms\Components\TextInput::make('username'),
                            Forms\Components\TextInput::make('password'),
                            Forms\Components\TextInput::make('encryption'),
                        ]
                    )->columns(3),
                // Resto del form
            ]
        );
}
```

##### Approccio 3: Override della Configurazione nel Metodo `sendEmail()`

```php
public function sendEmail(): void
{
    try {
        $data = $this->emailForm->getState();
        $email_data = EmailData::from($data);
        
        // Crea configurazione temporanea
        $config = [
            'transport' => 'smtp',
            'host' => $data['host'] ?? env('MAIL_HOST'),
            'port' => $data['port'] ?? env('MAIL_PORT'),
            'encryption' => $data['encryption'] ?? env('MAIL_ENCRYPTION'),
            'username' => $data['username'] ?? env('MAIL_USERNAME'),
            'password' => $data['password'] ?? env('MAIL_PASSWORD'),
        ];
        
        // Crea mailer temporaneo
        $mailer = app('mail.manager')->createTransport($config);
        $symfony_mailer = new \Symfony\Component\Mailer\Mailer($mailer);
        
        // Invia usando mailer temporaneo
        $symfony_mailer->send(new EmailDataEmail($email_data));
        
        Notification::make()
            ->success()
            ->title(__('Email inviata con successo'))
            ->send();
    } catch (\Exception $e) {
        Notification::make()
            ->danger()
            ->title(__('Errore nell\'invio dell\'email'))
            ->body($e->getMessage())
            ->send();
    }
}
```

##### Approccio 4: Configurazione del file `.env`

Se si desidera utilizzare il mailer di sistema, assicurarsi che il file `.env` contenga le corrette impostazioni:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=from@example.com
MAIL_FROM_NAME="Your Name"
```

> **Nota**: Il mailer di default è configurato come 'log' nel file `config/mail.php`. Modificare `.env` per utilizzare 'smtp' o altro mailer.

#### Soluzione Raccomandata

La soluzione migliore è combinare gli approcci 1 e 3:

1. Estendere `XotBasePage` per sfruttare le funzionalità base
2. Implementare la gestione della configurazione SMTP
3. Utilizzare un blocco try/catch per gestire gli errori

#### Esempi di Implementazione

Un esempio completo di implementazione è disponibile in `TestSmtpPage.php`. Si consiglia di studiare questo file come riferimento per risolvere i problemi in `SendEmail.php`.

#### Best Practices

1. Utilizzare sempre le classi base di Xot quando disponibili
2. Implementare la gestione degli errori per operazioni che potrebbero fallire
3. Offrire opzioni flessibili per la configurazione SMTP
4. Testare l'invio di email in diversi ambienti (sviluppo, test, produzione)

#### Riferimenti

- [Documentazione Laravel Mail](https://laravel.com/docs/10.x/mail)
- [Documentazione Filament](https://filamentphp.com/docs)
- [Modulo Xot - XotBasePage](mdc:../../Xot/docs/pages.md)


<a id="attachments-usage-2-1de83313d9"></a>

## Utilizzo Corretto degli Allegati nelle Email Spatie

Fonte `email-sending/attachments-usage-2.md` · stato draft

Questa documentazione descrive come utilizzare correttamente il metodo `addAttachments()` nella classe `SpatieEmail` del modulo Notify.

#### Formato degli Allegati

Il metodo `addAttachments()` accetta un array di array, dove ogni array interno rappresenta un singolo allegato con le relative proprietà.

##### Formato Corretto

Il metodo `addAttachments()` supporta **due formati** per gli allegati:

###### Formato 1: Allegato da File Esistente (`path`)

```php
// Formato corretto - allegato da file su filesystem
$attachments = [
    [
        'path' => '[project-root]/public_html/images/avatars/default-3.svg',
        'as' => 'logo.svg',  // Opzionale: nome del file da mostrare nell'email
        'mime' => 'image/svg+xml',  // Opzionale: MIME type del file
    ],
    // Eventualmente altri allegati...
    [
        'path' => '[project-root]/public_html/documents/terms.pdf',
        'as' => 'termini.pdf',
        'mime' => 'application/pdf',
    ],
];
```

###### Formato 2: Allegato da Contenuto Binario (`data`)

```php
// Formato corretto - allegato da contenuto binario generato dinamicamente
$pdfContent = app(GetPdfContentByRecordAction::class)->execute($record);

$attachments = [
    [
        'data' => $pdfContent, // Contenuto binario del PDF generato
        'as' => 'scheda_123_Rossi_Mario.pdf', // Nome file dinamico
        'mime' => 'application/pdf', // Tipo MIME obbligatorio per 'data'
    ],
];
```

**Quando usare `data` invece di `path`**:
- ✅ File generati dinamicamente (PDF, immagini, report)
- ✅ Nessun file temporaneo su filesystem
- ✅ Performance migliori per file temporanei
- ✅ Più sicuro (no file residui)
- ❌ Non usare per file molto grandi (> 50MB) - usa `path` con storage dedicato

#### Implementazione nella Classe SpatieEmail

La classe `SpatieEmail` utilizza la classe `Illuminate\Mail\Mailables\Attachment` di Laravel per gestire gli allegati in modo robusto:

```php
/**
 * Add attachments to the email
 *
 * @param array<int, array<string, string>> $attachments Array of attachment data
 * @return self
 */
public function addAttachments(array $attachments): self
{
    $attachmentObjects = [];
    
    foreach ($attachments as $item) {
        $attachment = null;
        
        // Priorità 1: Se esiste 'path' e il file esiste, usa getAttachmentFromPath()
        if (isset($item['path']) && file_exists($item['path'])) {
            $attachment = $this->getAttachmentFromPath($item);
        }
        
        // Priorità 2: Se non c'è path o file non esiste, prova con 'data' (contenuto binario)
        if ($attachment === null && isset($item['data'])) {
            $attachment = $this->getAttachmentFromData($item);
        }
        
        if ($attachment) {
            $attachmentObjects[] = $attachment;
        }
    }
    
    $this->customAttachments = $attachmentObjects;
    
    return $this;
}

/**
 * Get the attachments for the message.
 *
 * @return array<int, \Illuminate\Mail\Mailables\Attachment>
 */
public function attachments(): array
{
    return $this->customAttachments;
}
```

#### Esempio di Utilizzo Completo

##### Esempio 1: Allegato da File Esistente

```php
// Creazione di un array di allegati da file esistenti
$attachments = [
    [
        'path' => 'modules/notify/resources/assets/images/logo.png',
        'as' => 'logo.png',
        'mime' => 'image/png',
    ],
];

// Invio email con allegati
Mail::to($recipient)
    ->locale('it')
    ->send((new SpatieEmail($user, 'email_template_slug'))
    ->addAttachments($attachments));
```

##### Esempio 2: Allegato PDF Generato Dinamicamente

```php
use Modules\Xot\Actions\Pdf\GetPdfContentByRecordAction;

// Genera contenuto PDF binario da un record
$pdfContent = app(GetPdfContentByRecordAction::class)->execute($record);

// Crea array allegati con contenuto binario
$attachments = [
    [
        'data' => $pdfContent, // Contenuto binario del PDF
        'as' => 'scheda_123_Rossi_Mario.pdf', // Nome file dinamico
        'mime' => 'application/pdf', // Tipo MIME obbligatorio
    ],
];

// Invio email con allegato PDF generato dinamicamente
$email = new SpatieEmail($record, 'schede');
$email->addAttachments($attachments);
Mail::to($recipient)->send($email);
```

##### Esempio 3: Allegati Misti (File + Binario)

```php
// Combinazione di allegati da file e da contenuto binario
$attachments = [
    // Allegato da file esistente
    [
        'path' => storage_path('app/public/terms.pdf'),
        'as' => 'termini_condizioni.pdf',
        'mime' => 'application/pdf',
    ],
    // Allegato generato dinamicamente
    [
        'data' => $pdfContent,
        'as' => 'scheda_personale.pdf',
        'mime' => 'application/pdf',
    ],
];

$email = new SpatieEmail($record, 'schede');
$email->addAttachments($attachments);
Mail::to($recipient)->send($email);
```

#### Opzioni Disponibili per gli Allegati

Ogni allegato può utilizzare **due formati** a seconda della fonte:

##### Formato con `path` (File Esistente)

- `path` (**richiesto**): Percorso al file da allegare (può essere percorso relativo o assoluto)
- `as` (opzionale): Nome del file che apparirà nell'email
- `mime` (opzionale): Tipo MIME del file (es. 'image/png', 'application/pdf', ecc.)

##### Formato con `data` (Contenuto Binario)

- `data` (**richiesto**): Contenuto binario del file da allegare (stringa binaria)
- `as` (**richiesto**): Nome del file che apparirà nell'email
- `mime` (**richiesto**): Tipo MIME del file (es. 'application/pdf', 'image/png', ecc.)

**Nota**: Il tipo MIME è obbligatorio quando si usa `data` perché il sistema non può dedurlo automaticamente dal contenuto binario.

#### Note Aggiuntive

##### File Esistenti (`path`)
- Assicurarsi che i file specificati nei percorsi esistano
- Verificare i permessi di lettura sul file
- Per file molto grandi, considerare l'utilizzo di storage dedicato

##### Contenuto Binario (`data`)
- Il tipo MIME è **obbligatorio** quando si usa `data`
- Per file molto grandi (> 50MB), considerare di salvare su filesystem e usare `path`
- Gestire memory limit per PDF molto grandi
- Il contenuto binario viene mantenuto in memoria fino all'invio dell'email

##### Performance
- Per allegati di grandi dimensioni, considerare l'utilizzo di un job in coda
- Verificare che i tipi MIME siano corretti per evitare problemi di visualizzazione nei client email
- Usare `data` per file generati dinamicamente evita operazioni I/O su filesystem

#### Esempi Pratici da Progetti Reali

##### Esempio: Email con PDF di Scheda Valutazione

Vedi [Email PDF Attachments](../../../../Ptv/docs/email-pdf-attachments.md) per un esempio completo di generazione e invio PDF come allegato email.

#### Esempi Completi

##### Esempio 1: PDF Generato Dinamicamente (Pattern Raccomandato)

```php
use Modules\Xot\Actions\Pdf\GetPdfContentByRecordAction;
use Modules\Notify\Notifications\RecordNotification;

// Genera PDF binario
$pdfContent = app(GetPdfContentByRecordAction::class)->execute($record);

// Prepara allegato
$attachments = [
    [
        'data' => $pdfContent,
        'as' => 'documento_'.$record->id.'.pdf',
        'mime' => 'application/pdf',
    ],
];

// Invia email
$notify = new RecordNotification($record, 'template-slug');
$notify = $notify->addAttachments($attachments);

Notification::route('mail', 'destinatario@example.com')->notify($notify);
```

##### Esempio 2: File Esistente + PDF Dinamico

```php
$attachments = [
    // File esistente
    [
        'path' => storage_path('documents/contratto.pdf'),
        'as' => 'contratto.pdf',
        'mime' => 'application/pdf',
    ],
    // PDF generato
    [
        'data' => app(GetPdfContentByRecordAction::class)->execute($record),
        'as' => 'dettaglio.pdf',
        'mime' => 'application/pdf',
    ],
];

$email = new SpatieEmail($record, 'multi-attachment');
$email->addAttachments($attachments);
Mail::to($recipient)->send($email);
```

##### Esempio 3: Bulk Action con PDF Multipli

```php
use Modules\Xot\Actions\Pdf\GetPdfContentByRecordAction;

foreach ($records as $record) {
    $pdfContent = app(GetPdfContentByRecordAction::class)->execute($record);
    
    $attachments = [
        [
            'data' => $pdfContent,
            'as' => "scheda_{$record->id}.pdf",
            'mime' => 'application/pdf',
        ],
    ];
    
    $notify = new RecordNotification($record, 'bulk-template');
    $notify->addAttachments($attachments);
    
    Notification::route('mail', $record->email)->notify($notify);
}
```

#### Collegamenti alla Documentazione Correlata

##### Documentazione Interna
- [Ptv - Complete PDF Email Guide](../../../../Ptv/docs/pdf-email-attachments-complete-guide.md)
- [Xot - PDF Generation Technical](../../../../Xot/docs/actions/pdf-content-generation-technical.md)
- [email-layouts-best-practices-2.md](../../mail-templates/email-layouts-best-practices-2.md)
- [spatie-mail-templates-structure-2.md](../../mail-templates/spatie-mail-templates-structure-2.md)
- [email-troubleshooting-2.md](#email-troubleshooting-2-6637ec86b9)

##### File Correlati
- `Modules/Notify/app/Emails/SpatieEmail.php` - Gestione allegati
- `Modules/Notify/app/Notifications/RecordNotification.php` - Notifiche con allegati
- `Modules/Xot/app/Actions/Pdf/GetPdfContentByRecordAction.php` - Generazione PDF


<a id="attachments-usage-utilizzo-corretto-allegati-nelle-2045103dc0"></a>

## Utilizzo Corretto degli Allegati nelle Email Spatie

Fonte `email-sending/attachments-usage-utilizzo-corretto-allegati-nelle.md`

Testo uguale o quasi a [Utilizzo Corretto degli Allegati nelle Email Spatie](#attachments-usage-2-1de83313d9). Originale: `git cat-file -p 05e4ac43db48dc21344fef1d47e4fa5e3e0c24e6`.

Righe presenti solo qui:


**Formato 1: Allegato da File Esistente (`path`)**

```text
        'path' => 'public_html/images/avatars/default-3.svg',
        'path' => 'public_html/documents/terms.pdf',
```


<a id="email-troubleshooting-2-6637ec86b9"></a>

## Risoluzione dei Problemi nelle Email

Fonte `email-sending/email-troubleshooting-2.md` · stato draft

Questa documentazione fornisce soluzioni per i problemi comuni che possono verificarsi durante l'invio di email nel modulo Notify.

#### Errori Comuni e Soluzioni

##### 1. Gestione corretta degli allegati con la classe `Attachment` di Laravel

La classe `SpatieEmail` ora utilizza l'API moderna di Laravel per gli allegati tramite la classe `Attachment`.

###### Best Practices

```php
// Preparazione degli allegati
$attachments = [
    [
        'path' => '/var/www/html/<nome progetto>/public_html/images/avatars/default.svg',
        'path' => '[project-root]/public_html/images/avatars/default.svg',
        'path' => '/var/www/_bases/base_ptvx_fila5/public_html/images/avatars/default.svg',
        'as' => 'logo.svg',
        'mime' => 'image/svg+xml',
    ],
];

// Opzione 1: Fluent API (concatenazione dei metodi)
Mail::to($recipient)
    ->locale('it')
    ->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));

// Opzione 2: Istanziazione separata (più leggibile)
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);

Mail::to($recipient)
    ->locale('it')
    ->send($email);
```

###### Miglioramenti dell'implementazione

L'implementazione attuale include:

1. **Validazione dei file**: Verifica che il file esista prima di allegarlo
2. **Utilizzo della classe moderna `Attachment`**: Più robusta e manutenibile
3. **Gestione opzionale di nome e MIME type**: Personalizzazione flessibile degli allegati
4. **Documentazione PHPDoc completa**: Miglior supporto IDE e type hints

Per maggiori dettagli, consultare [attachments-usage-2.md](#attachments-usage-2-1de83313d9).

##### 2. Errore: "View [notify::emails.template-name] not found"

###### Problema
Questo errore si verifica quando il template email non è stato trovato nel database o il nome del template è errato.

###### Soluzione
1. Verificare che il template esista nella tabella `mail_templates`
2. Controllare che lo slug del template sia corretto
3. Verificare che il namespace sia corretto

```php
// Esempio di inserimento di un template nel database
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'name' => 'Template Test',
    'slug' => 'test-template',
    'subject' => 'Test Email: {{ name }}',
    'html_template' => '<p>Ciao, {{ name }}.</p>',
    'text_template' => 'Ciao, {{ name }}.'
]);
```

##### 3. Errore: "File not found at path: [percorso]"

###### Problema
Questo errore si verifica quando il percorso di un allegato non è valido o il file non esiste.

###### Soluzione
1. Utilizzare percorsi assoluti o funzioni helper Laravel per i percorsi
2. Verificare che il file esista prima di allegarlo

```php
// Esempio di verifica file e utilizzo di percorso assoluto
$filePath = public_path('assets/images/logo.png');
if (file_exists($filePath)) {
    $attachments = [
        [
            'path' => $filePath,
            'as' => 'logo.png',
            'mime' => 'image/png',
        ],
    ];
    // Invio email con allegati
}
```

##### 4. Errore: "Connection could not be established with host smtp.example.com"

###### Problema
Problemi di connessione al server SMTP.

###### Soluzione
1. Verificare le credenziali SMTP nel file `.env`
2. Controllare la connessione di rete
3. Verificare che il server SMTP sia attivo e accessibile

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=username
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
```

##### 5. Errore: "Call to a member function addAttachments() on null"

###### Problema
Questo errore si verifica quando si tenta di chiamare il metodo `addAttachments()` su un oggetto null.

###### Soluzione
Assicurarsi che l'istanza di `SpatieEmail` sia creata correttamente:

```php
// Corretto
$email = new SpatieEmail($user, 'template-slug');
$email->addAttachments($attachments);
Mail::to($recipient)->send($email);

// Alternativa in una sola linea
Mail::to($recipient)->send((new SpatieEmail($user, 'template-slug'))->addAttachments($attachments));
```

#### Procedure di Debug

##### Logging delle Email

Per il debug delle email, è possibile utilizzare il logger:

```php
try {
    Mail::to($recipient)->send(new SpatieEmail($user, 'template-slug'));
} catch (\Exception $e) {
    \Log::error('Errore invio email: ' . $e->getMessage(), [
        'recipient' => $recipient,
        'template' => 'template-slug',
        'trace' => $e->getTraceAsString()
    ]);
}
```

##### Test in Ambiente Locale

Per testare le email in ambiente locale senza inviarle realmente:

1. Configurare Mailtrap o un servizio simile
2. Utilizzare Laravel Log Driver per salvare le email nel log

```dotenv

# .env per test con Mailtrap
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls

# Oppure per salvare le email nel log
MAIL_MAILER=log
```

#### Test Automatizzati

Esempio di test per verificare il corretto funzionamento dell'invio email:

```php
public function test_can_send_email_with_attachments()
{
    Mail::fake();
    
    $user = User::factory()->create();
    $attachments = [
        [
            'path' => public_path('test-file.txt'),
            'as' => 'test.txt',
            'mime' => 'text/plain',
        ],
    ];
    
    // Crea il file test se non esiste
    if (!file_exists(public_path('test-file.txt'))) {
        file_put_contents(public_path('test-file.txt'), 'Test content');
    }
    
    // Invia email
    Mail::to($user->email)->send((new SpatieEmail($user, 'test-template'))->addAttachments($attachments));
    
    // Verifica che l'email sia stata inviata
    Mail::assertSent(SpatieEmail::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email);
    });
}
```

#### Collegamenti alla Documentazione Correlata

- [attachments-usage-2.md](#attachments-usage-2-1de83313d9)
- [email-layouts-best-practices-2.md](../../mail-templates/email-layouts-best-practices-2.md)
- [spatie-mail-templates-structure-2.md](../../mail-templates/spatie-mail-templates-structure-2.md)


<a id="email-troubleshooting-risoluzione-problemi-nelle-c3df56d53c"></a>

## Risoluzione dei Problemi nelle Email

Fonte `email-sending/email-troubleshooting-risoluzione-problemi-nelle.md`

Testo uguale o quasi a [Risoluzione dei Problemi nelle Email](#email-troubleshooting-2-6637ec86b9). Originale: `git cat-file -p c8c7cb4a5bc3b3857db42048758bfec6bf28e974`.

Righe presenti solo qui:


**Best Practices**

```text
        'path' => 'public_html/images/avatars/default.svg',
        'path' => 'public_html/images/avatars/default.svg',
        'path' => 'public_html/images/avatars/default.svg',
```


<a id="email-template-landscape-2-11c19d9fd1"></a>

## Panoramica e Analisi dei Template Email in Laravel

Fonte `email-template-landscape-2.md`

Questo documento raggruppa e analizza le principali risorse, pacchetti e tutorial per la gestione dei template email in Laravel, con vantaggi e svantaggi di ciascuna soluzione.

---
title: "email template landscape"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "email template landscape"
issues: []
discussions: []
#### 1. Pacchetti GitHub Principali

##### 1.1 laravel-email-templates (simplepleb)
Link: https://github.com/simplepleb/laravel-email-templates
**Vantaggi**:
- Integrazione nativa con Blade e Laravel Mail
- Semplice gestione file in `resources/views`
- Supporto per variabili dinamiche
**Svantaggi**:
- Limitata personalizzazione avanzata
- Nessuna UI per editing visuale
- Community ridotta

##### 1.2 spatie/laravel-database-mail-templates
Link: https://github.com/spatie/laravel-database-mail-templates
**Vantaggi**:
- Template memorizzati in DB
- API fluida e Facades
- Integrazione con Filament per CRUD
- Supporto multilingua
**Svantaggi**:
- Overhead di query e migrazioni
- Setup iniziale più complesso

##### 1.3 mlanin/laravel-email-templates-optimization
Link: https://github.com/mlanin/laravel-email-templates-optimization
**Vantaggi**:
- Ottimizzazione performance
- Minificazione asset
- Caching avanzato
**Svantaggi**:
- Richiede configurazione manuale
- Documentazione limitata

##### 1.4 Qoraiche/laravel-mail-editor
Link: https://github.com/Qoraiche/laravel-mail-editor
**Vantaggi**:
- Editor WYSIWYG in Filament
- Anteprima in tempo reale
- Drag-and-drop dei blocchi
**Svantaggi**:
- Dipendenze aggiuntive (JS/CSS)
- Possibili overhead di performance

##### 1.5 filamentphp Visual Builder Email Templates
Link: https://filamentphp.com/plugins/visual-builder-email-templates
**Vantaggi**:
- Builder visuale integrato in Filament
- Componenti Blade riutilizzabili
**Svantaggi**:
- Plugin a pagamento/opzionale
- Dipendenza da versione Filament core

---
#### 1. Pacchetti GitHub Principali
##### 1.1 laravel-email-templates (simplepleb)
##### 1.2 spatie/laravel-database-mail-templates
##### 1.3 mlanin/laravel-email-templates-optimization
##### 1.4 Qoraiche/laravel-mail-editor
##### 1.5 filamentphp Visual Builder Email Templates
#### 2. Framework e Template Engine

- **Blade + Mailable** (core Laravel): leggero, nativo, ottimo per layout semplici
- **Markdown Mailables** (`->markdown()`): responsive via Tailwind, rapido
- **MJML** (https://mjml.io/): email responsive, dipende da Node.js, build step
- **Mailgun Templates**: template hostati su Mailgun, analytics avanzate, vendor lock-in

##### Vantaggi vs Svantaggi Generali
| Soluzione               | Pro                                     | Contro                                          |
|-------------------------|-----------------------------------------|-------------------------------------------------|
| Blade (local files)     | Nativo, semplice                        | No UI, editing manuale                         |
| DB Templates (Spatie)   | Multilingua, CRUD via UI                | Overhead DB, migrazioni                        |
| Visual Editor (Qoraiche)| UX migliore, anteprima                  | Dipendenze, complessità                        |
| MJML                    | Responsive garantito                   | Node.js, curva apprendimento                   |
| Mailgun                 | API + Analytics                        | Costo, lock-in                                 |

---
#### 3. Tutorial & Articoli Selezionati

- StackOverflow: [Creare nuovo Mail Component/Template](https://stackoverflow.com/questions/63791532/how-to-create-new-laravel-mail-componenttemplate-and-use-it-in-email-blade-fil)
- Medium: [Customizing Mail in Laravel](https://medium.com/@timothy.withers/customizing-mail-and-notification-templates-in-laravel-4f8c37ce51a)
- LaravelDaily: [Mail Notifications & Templates](https://laraveldaily.com/post/mail-notifications-customize-templates)
- Laracasts: [Responsive Email Templates Tips](https://laracasts.com/discuss/channels/tips/responsive-email-templates)
- CleanCommit: [Sending Emails in Laravel](https://cleancommit.io/blog/sending-emails-in-laravel-mailable-classes-templates-laravel-versions/)
- Dev.to: [How to send emails easily](https://dev.to/iankumu/laravel-mail-how-to-send-emails-easily-in-laravel-35jc)
- Mailtrap Blog: [Laravel Send HTML Email](https://mailtrap.io/blog/laravel-send-html-email/)
- Ractoon: [Preview Laravel Email Templates Locally](https://www.ractoon.com/articles/preview-laravel-email-templates-locally)

---
#### 4. Strumenti & Servizi Esterni

- **Stripo**, **Beefree**, **Unlayer**: editor drag-and-drop per template HTML
- **Mailersend**, **Mailjet**: servizi SMTP con template manager
- **Mailtrap**: sandbox per test email
- **LaravelMail.com**, **Mailcarrier**: build-in package per mail performance

---
#### 5. Raccomandazioni per il Modulo Notify

1. **Sistema Ibrido**: spostare template comuni in risorse file + DB per versioning
2. **UI Filament**: usare Spatie DB Templates + Filament Resource per CRUD
3. **Performance**: caching dei template (Redis) + ottimizzazione asset
4. **Testing & Preview**: PreviewController per anteprima in browser, test automatici
5. **Standard**: Blade Components, traduzioni `notify::emails.*`, PSR-12, PHP 8.2

---

**Prossimi Passi**:
- Valutare pacchetti Spatie vs Simplepleb in staging
- Configurare MJML o Markdown se richiesto
- Creare interfaccia Filament per CRUD + Preview
- Integrare pipeline CI/CD per lint e test email

---
*Documento generato il 2025-05-05T21:41:18+02:00*


<a id="email-template-slug-proposal-2-2827884fc8"></a>

## Proposta: Aggiunta del Parametro Slug per Email Template

Fonte `email-template-slug-proposal-2.md`

#### Introduzione

Questa proposta suggerisce l'aggiunta di un parametro `slug` al sistema di template email per migliorare l'identificazione e la gestione dei template.

#### Vantaggi

1. **Identificazione Univoca**
   - Permette di identificare in modo univoco i template tramite uno slug leggibile
   - Facilita il riferimento ai template nel codice
   - Migliora la manutenibilità del codice

2. **Gestione delle Versioni**
   - Lo slug rimane costante tra le versioni del template
   - Facilita il tracciamento delle modifiche
   - Permette di mantenere la compatibilità con il codice esistente

3. **Internazionalizzazione**
   - Lo slug può essere utilizzato come chiave di traduzione
   - Facilita la gestione delle traduzioni
   - Migliora la coerenza tra le diverse lingue

4. **Ricerca e Filtro**
   - Permette di cercare i template per slug
   - Facilita il filtraggio dei template
   - Migliora l'organizzazione dei template

#### Svantaggi

1. **Complessità Aggiuntiva**
   - Richiede la gestione di un campo aggiuntivo
   - Necessita di validazione per l'unicità
   - Aumenta la complessità del database

2. **Migrazione dei Dati**
   - Richiede la migrazione dei template esistenti
   - Necessita di generare slug per i template esistenti
   - Potrebbe richiedere aggiornamenti del codice

3. **Manutenzione**
   - Richiede la gestione della coerenza degli slug
   - Necessita di aggiornamenti quando cambiano i nomi dei template
   - Aumenta la complessità della documentazione

#### Raccomandazione e Alternative

##### Valutazione della Proposta

Basandomi sull'analisi dei vantaggi e svantaggi, la mia raccomandazione è:

**Consiglio l'implementazione con un livello di confidenza del 75%**

Motivazioni:
- I vantaggi in termini di manutenibilità e organizzazione sono significativi (85%)
- L'impatto sulla complessità è gestibile (70%)
- Il costo di migrazione è contenuto (80%)
- I benefici a lungo termine superano gli svantaggi (90%)

##### Alternative Considerate

1. **Utilizzo di Chiavi Composite** (Confidenza: 60%)
   ```php
   // Esempio di implementazione alternativa
   class MailTemplate extends SpatieMailTemplate
   {
       protected $fillable = [
           'mailable',
           'template_key', // es: 'welcome.email'
           'version'
       ];
   }
   ```
   Vantaggi:
   - Meno complessità nel database
   - Struttura gerarchica naturale
   Svantaggi:
   - Meno flessibile per le ricerche
   - Più complesso da mantenere

2. **Sistema di Tag** (Confidenza: 65%)
   ```php
   // Esempio di implementazione alternativa
   class MailTemplate extends SpatieMailTemplate
   {
       protected $fillable = [
           'mailable',
           'tags', // array di tag
           'version'
       ];
   }
   ```
   Vantaggi:
   - Più flessibile per la categorizzazione
   - Migliore per la ricerca
   Svantaggi:
   - Più complesso da gestire
   - Overhead di performance

3. **Namespace-based Identification** (Confidenza: 55%)
   ```php
   // Esempio di implementazione alternativa
   class MailTemplate extends SpatieMailTemplate
   {
       protected $fillable = [
           'mailable',
           'namespace', // es: 'auth.welcome'
           'version'
       ];
   }
   ```
   Vantaggi:
   - Integrazione naturale con il sistema di namespace
   - Facile da comprendere per gli sviluppatori
   Svantaggi:
   - Meno flessibile per cambiamenti futuri
   - Potenziali conflitti con i namespace esistenti

##### Raccomandazione Finale

La proposta originale con lo slug rimane la soluzione più bilanciata perché:
1. Offre il miglior compromesso tra semplicità e flessibilità
2. È facilmente comprensibile e utilizzabile
3. Si integra bene con le best practices esistenti
4. Ha un costo di implementazione ragionevole

Tuttavia, suggerisco di:
1. Implementare una fase di test con un subset di template
2. Valutare l'adozione di un sistema ibrido con tag per casi specifici
3. Mantenere la retrocompatibilità per almeno una versione maggiore

#### Piano di Implementazione

1. **Fase 1: Preparazione** (2 settimane)
   - Creazione della migrazione
   - Implementazione del modello base
   - Test unitari

2. **Fase 2: Migrazione** (1 settimana)
   - Generazione degli slug per i template esistenti
   - Validazione dei dati
   - Backup e rollback plan

3. **Fase 3: Testing** (2 settimane)
   - Test con template reali
   - Performance testing
   - User acceptance testing

4. **Fase 4: Rollout** (1 settimana)
   - Deployment graduale
   - Monitoraggio
   - Documentazione finale

#### Implementazione Proposta

##### 1. Modifica del Model MailTemplate

```php
class MailTemplate extends SpatieMailTemplate
{
    protected $fillable = [
        'mailable',
        'subject',
        'html_template',
        'text_template',
        'slug',
        'version'
    ];

    protected $casts = [
        'subject' => 'array',
        'html_template' => 'array',
        'text_template' => 'array',
    ];
}
```

##### 2. Modifica della Classe SpatieEmail

```php
class SpatieEmail extends TemplateMailable
{
    public function __construct(
        Model $model,
        ?string $slug = null,
        array $additionalData = []
    ) {
        parent::__construct($model);
        
        if ($slug) {
            $this->template = MailTemplate::where('slug', $slug)->first();
        }
        
        $this->additionalData = $additionalData;
    }
}
```

##### 3. Esempio di Utilizzo

```php
// Utilizzo con slug
Mail::to($user->email)->send(new SpatieEmail($user, 'welcome-email'));

// Utilizzo senza slug (compatibilità)
Mail::to($user->email)->send(new SpatieEmail($user));
```

#### Migrazione dei Dati

```php
// Generazione degli slug per i template esistenti
MailTemplate::all()->each(function ($template) {
    $template->slug = Str::slug($template->mailable);
    $template->save();
});
```

#### Best Practices

1. **Nomenclatura degli Slug**
   - Utilizzare kebab-case per gli slug
   - Mantenere gli slug brevi e descrittivi
   - Evitare caratteri speciali

2. **Gestione delle Versioni**
   - Mantenere lo stesso slug tra le versioni
   - Utilizzare il campo version per il versioning
   - Documentare le modifiche significative

3. **Validazione**
   - Verificare l'unicità degli slug
   - Validare il formato degli slug
   - Gestire i conflitti di slug

#### Collegamenti Correlati

- [Documentazione Email Template](#email-templates-2-6097cf1611)
- [Gestione Traduzioni](../../../Lang/docs/translation-keys-best-practices-2.md)
- [Configurazione Email](../../../../../docs/email-configuration.md)


<a id="email-templates-2-6097cf1611"></a>

## Sistema di Email Template

Fonte `email-templates-2.md`

#### Introduzione

Il modulo Notify implementa un sistema avanzato di gestione delle email template basato su [spatie/laravel-database-mail-templates](https://github.com/spatie/laravel-database-mail-templates). Questo sistema permette di gestire e personalizzare facilmente i template delle email direttamente dal database.

#### 🚨 Errore Critico Identificato

**Data**: 26 Giugno 2025  
**Errore**: `MissingMailTemplate` durante registrazione pazienti  
**Status**: CRITICO - Sistema registrazione bloccato  

➡️ **Documentazione completa**: [<nome progetto>: Missing Mail Template Error](../../<nome progetto>/docs/errori/missing-mail-template-spatiemail.md)  
➡️ **Pattern globali**: [Missing Mail Template Patterns](../../../../../docs/errori_gravi/missing-mail-template-patterns.md)
➡️ **Documentazione completa**: [SaluteOra: Missing Mail Template Error](../../../../SaluteOra/docs/errori/missing-mail-template-spatiemail.md)  
➡️ **Pattern globali**: [Missing Mail Template Patterns](../../../../../docs/errori_gravi/missing-mail-template-patterns.md)➡️ **Documentazione completa**: [SaluteOra: Missing Mail Template Error](../../../../SaluteOra/project_docs/errori/missing-mail-template-spatiemail.md)  
➡️ **Pattern globali**: [Missing Mail Template Patterns](../../../../../project_docs/errori_gravi/missing-mail-template-patterns.md)

##### Fix Immediato

Per risolvere immediatamente il problema di registrazione:

```bash

# 1. Creare seeder per template critici
php artisan make:seeder CriticalMailTemplatesSeeder

# 2. Eseguire seeder
php artisan db:seed --class=CriticalMailTemplatesSeeder

# 3. Verificare template
php artisan tinker
>>> \Modules\Notify\Models\MailTemplate::where('slug', 'patient-pending')->exists()
```

#### Struttura del Sistema

##### Componenti Principali

1. **SpatieEmail** (`app/Emails/SpatieEmail.php`)
   - Classe base per l'invio di email template
   - Gestisce il layout HTML e i dati aggiuntivi
   - Supporta la personalizzazione del layout
   - Supporta l'identificazione dei template tramite slug
   - ⚠️ **ATTENZIONE**: Constructor può fallire se template mancante

2. **MailTemplate** (`app/Models/MailTemplate.php`)
   - Model per la gestione dei template nel database
   - Supporta traduzioni multilingua
   - Gestisce versioni dei template
   - Traccia i log delle email inviate
   - Include identificatore slug per i template
   - ⚠️ **ATTENZIONE**: Richiede pre-creazione per template critici

##### Database

La tabella `mail_templates` contiene:
- `mailable`: Classe Mailable associata
- `subject`: Oggetto dell'email (traducibile)
- `html_template`: Template HTML (traducibile)
- `text_template`: Template testo (traducibile)
- `version`: Versione corrente del template
- `slug`: Identificatore univoco del template

#### Utilizzo Pratico

##### 1. Creazione di un Template Email

```php
// Esempio: Template Email di Benvenuto
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'welcome-email',
    'subject' => [
        'it' => 'Benvenuto, {{ first_name }}!',
        'en' => 'Welcome, {{ first_name }}!'
    ],
    'html_template' => [
        'it' => '
            <h1>Benvenuto!</h1>
            <p>Ciao {{ first_name }},</p>
            <p>Grazie per esserti registrato.</p>
            <p>Puoi accedere al tuo account utilizzando le credenziali che hai fornito.</p>
        ',
        'en' => '
            <h1>Welcome!</h1>
            <p>Hello {{ first_name }},</p>
            <p>Thank you for registering.</p>
            <p>You can access your account using the credentials you provided.</p>
        '
    ]
]);

// ✅ TEMPLATE CRITICI - Registrazione Pazienti
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'patient-pending',
    'subject' => ['it' => 'Registrazione in attesa di approvazione'],
    'html_template' => ['it' => '<p>Gentile {{ first_name }} {{ last_name }},</p><p>La tua registrazione è in attesa di approvazione.</p>'],
    'text_template' => ['it' => 'La tua registrazione è in attesa di approvazione.']
]);

MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'patient-active',
    'subject' => ['it' => 'Account attivato con successo'],
    'html_template' => ['it' => '<p>Gentile {{ first_name }},</p><p>Il tuo account è stato attivato.</p>'],
    'text_template' => ['it' => 'Il tuo account è stato attivato.']
]);
```

##### 2. Invio di Email

```php
use Modules\Notify\Emails\SpatieEmail;
use Illuminate\Support\Facades\Mail;

// ✅ CORRETTO - Con validazione slug
try {
    $user = User::find(1);
    
    // Verifica esistenza template prima dell'invio
    if (!\Modules\Notify\Models\MailTemplate::where('slug', 'welcome-email')->exists()) {
        throw new \Exception('Template welcome-email non trovato');
    }
    
    Mail::to($user->email)->send(new SpatieEmail($user, 'welcome-email'));
} catch (\Exception $e) {
    \Log::error('Email sending failed', ['error' => $e->getMessage()]);
}

// ❌ ERRATO - Senza validazione (può causare MissingMailTemplate)
$user = User::find(1);
Mail::to($user->email)->send(new SpatieEmail($user, 'welcome-email'));
```

##### 3. Personalizzazione del Layout

Per personalizzare il layout HTML delle email, modifica il metodo `getHtmlLayout()` in `SpatieEmail`:

```php
public function getHtmlLayout(): string
{
    return view('emails.layouts.main', [
        'siteName' => config('app.name'),
        'year' => date('Y')
    ])->render();
}
```

#### Best Practices

1. **Prevenzione Errori MissingMailTemplate** ⚠️ **CRITICO**
   - **SEMPRE** creare seeder per template critici
   - **SEMPRE** validare esistenza template prima dell'invio
   - **SEMPRE** implementare fallback per template mancanti
   - **MAI** generare slug dinamici senza validazione

2. **Gestione delle Versioni**
   - Utilizzare il sistema di versioning per tracciare le modifiche ai template
   - Documentare le modifiche significative
   - Mantenere lo slug costante tra le versioni

3. **Traduzioni**
   - Mantenere sempre le traduzioni in italiano e inglese
   - Utilizzare chiavi di traduzione coerenti
   - Utilizzare lo slug come chiave di traduzione quando appropriato

4. **Variabili nei Template**
   - Utilizzare nomi descrittivi per le variabili
   - Documentare tutte le variabili disponibili
   - Validare la presenza delle variabili richieste

5. **Testing**
   - Testare i template con dati reali
   - Verificare il rendering in diversi client email
   - Controllare le traduzioni in tutte le lingue supportate

6. **Gestione degli Slug**
   - Utilizzare kebab-case per gli slug
   - Mantenere gli slug brevi e descrittivi
   - Evitare caratteri speciali
   - Verificare l'unicità degli slug
   - **✅ NUOVO**: Implementare validazione slug robusti

#### Template Critici per il Sistema

##### Template di Registrazione (PRIORITÀ URGENTE)

Questi template DEVONO esistere per il funzionamento del sistema:

```php
// Paziente - Stati registrazione
'patient-pending'     // Registrazione in attesa
'patient-active'      // Account attivato
'patient-rejected'    // Registrazione respinta

// Dottore - Stati registrazione  
'doctor-pending'      // Registrazione in verifica
'doctor-active'       // Account dottore attivato
'doctor-rejected'     // Registrazione respinta

// Sistema - Template fallback
'system-notification' // Notifica generica
'default-notification' // Template di emergenza
```

#### Esempi di Template Comuni

##### 1. Conferma Appuntamento

```php
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'appointment-confirmation',
    'subject' => [
        'it' => 'Conferma Appuntamento: {{ appointment_date }}',
        'en' => 'Appointment Confirmation: {{ appointment_date }}'
    ],
    'html_template' => [
        'it' => '
            <h1>Conferma Appuntamento</h1>
            <p>Gentile {{ first_name }},</p>
            <p>Il tuo appuntamento è stato confermato per il {{ appointment_date }} alle {{ appointment_time }}.</p>
            <p>Dottore: {{ doctor_name }}</p>
            <p>Servizio: {{ service_name }}</p>
            <p>Per modificare o cancellare l\'appuntamento, accedi al tuo account.</p>
        '
    ]
]);
```

##### 2. Promemoria Appuntamento

```php
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'appointment-reminder',
    'subject' => [
        'it' => 'Promemoria: Appuntamento domani',
        'en' => 'Reminder: Appointment tomorrow'
    ],
    'html_template' => [
        'it' => '
            <h1>Promemoria Appuntamento</h1>
            <p>Gentile {{ first_name }},</p>
            <p>Ti ricordiamo il tuo appuntamento di domani:</p>
            <p>Data: {{ appointment_date }}</p>
            <p>Ora: {{ appointment_time }}</p>
            <p>Dottore: {{ doctor_name }}</p>
            <p>Servizio: {{ service_name }}</p>
        '
    ]
]);
```

#### Troubleshooting

##### Problemi Comuni

1. **🚨 CRITICO: MissingMailTemplate Exception**
   ```
   Spatie\MailTemplates\Exceptions\MissingMailTemplate
   No mail template exists for mailable `SpatieEmail`.
   ```
   
   **Soluzioni**:
   - Eseguire `CriticalMailTemplatesSeeder`
   - Verificare esistenza template con `php artisan mail:check-templates`
   - Implementare validazione slug nelle Actions
   - ➡️ [Documentazione completa errore](../../<nome progetto>/docs/errori/missing-mail-template-spatiemail.md)
   - ➡️ [Documentazione completa errore](../../../../SaluteOra/docs/errori/missing-mail-template-spatiemail.md)
   - ➡️ [Documentazione completa errore](../../../../SaluteOra/project_docs/errori/missing-mail-template-spatiemail.md)
   - ➡️ [Documentazione completa errore](../../../../SaluteOra/docs/errori/missing-mail-template-spatiemail.md)   - ➡️ [Documentazione completa errore](../../../../SaluteOra/project_docs/errori/missing-mail-template-spatiemail.md)

2. **Template non trovato**
   - Verificare che il template esista nel database
   - Controllare che la classe Mailable sia corretta
   - **NUOVO**: Controllare che lo slug sia corretto e non vuoto

3. **Variabili mancanti**
   - Assicurarsi che tutti i dati necessari siano passati al costruttore
   - Verificare i nomi delle variabili nel template

4. **Problemi di traduzione**
   - Controllare che tutte le traduzioni necessarie siano presenti
   - Verificare la configurazione della lingua corrente

##### Comandi Utili per Debug

```bash

# Verifica template esistenti
php artisan tinker
>>> \Modules\Notify\Models\MailTemplate::where('mailable', 'like', '%SpatieEmail%')->get(['id', 'slug', 'subject'])

# Verifica template specifico
>>> \Modules\Notify\Models\MailTemplate::where('slug', 'patient-pending')->exists()

# Test invio email
>>> Mail::to('test@example.com')->send(new \Modules\Notify\Emails\SpatieEmail(User::first(), 'patient-pending'))
```

#### Collegamenti Correlati

##### **Errori Critici e Soluzioni**
- [<nome progetto>: Missing Mail Template Error](../../<nome progetto>/docs/errori/missing-mail-template-spatiemail.md) - **URGENT**
- [SaluteOra: Missing Mail Template Error](../../../../SaluteOra/docs/errori/missing-mail-template-spatiemail.md) - **URGENT**
- [Missing Mail Template Patterns](../../../../../docs/errori_gravi/missing-mail-template-patterns.md) - Pattern globali
- [Array to String Conversion](../../../../../docs/errori_gravi/array-to-string-conversion-patterns.md) - Errore correlato

##### **Documentazione Tecnica**
- [Documentazione Spatie Mail Templates](https://github.com/spatie/laravel-database-mail-templates)
- [Gestione Traduzioni](../../../Lang/docs/translation-keys-best-practices-2.md)
- [Configurazione Email](../../../../../docs/email-configuration.md)
- [SaluteOra: Missing Mail Template Error](../../../../SaluteOra/project_docs/errori/missing-mail-template-spatiemail.md) - **URGENT**
- [Configurazione Email](../../../../../docs/email-configuration.md)- [SaluteOra: Missing Mail Template Error](../../../../SaluteOra/project_docs/errori/missing-mail-template-spatiemail.md) - **URGENT**
- [Missing Mail Template Patterns](../../../../../project_docs/errori_gravi/missing-mail-template-patterns.md) - Pattern globali
- [Array to String Conversion](../../../../../project_docs/errori_gravi/array-to-string-conversion-patterns.md) - Errore correlato

##### **Documentazione Tecnica**
- [Documentazione Spatie Mail Templates](https://github.com/spatie/laravel-database-mail-templates)
- [Gestione Traduzioni](../../../Lang/project_docs/translation-keys-best-practices-2.md)
- [Configurazione Email](../../../../../project_docs/email-configuration.md)
- [Documentazione Traduzioni](../reference/raccolta-funzionalita.md#translations-103e91a802)
- [Proposta Slug Template](#email-template-slug-proposal-2-2827884fc8)
- [Notify Module Index](../../index.md)
- [Architecture Overview](architettura.md#architecture-b82bfe7e81)
- [Notification Channels Implementation](../../notification-channels-implementation-2.md)
- [SMS Implementation](sms.md#sms-implementation-2-6d46114bc3)
- [Troubleshooting](../reference/raccolta-interfaccia.md#troubleshooting-4fdfa57f3f)

---

title: "email templates"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "email templates"
issues: []
discussions: []
**Ultimo aggiornamento**: 26 Giugno 2025  
**Status**: Aggiornato per errore critico MissingMailTemplate  
**Priorità**: URGENT - Fix sistema registrazione


<a id="email-templates-analysis-2-bad0c710b7"></a>

## Analisi Approfondita: Email Templates in Laravel per <nome progetto>

Fonte `email-templates-analysis-2.md`

#### 1. Panoramica Soluzioni Analizzate

Sono state analizzate le principali soluzioni open source, best practice e pattern per la gestione e la personalizzazione dei template email in Laravel, con particolare attenzione all'integrazione in un contesto modulare e multi-tenant come <nome progetto>.

##### Soluzioni Open Source Rilevanti

###### 1.1 simplepleb/laravel-email-templates
- **Vantaggi:**
  - Integrazione nativa con Laravel (Blade)
  - Facile installazione via composer
  - Template pronti e preview tramite route dedicate
  - Supporto per markdown, immagini, lingue
- **Svantaggi:**
  - Funzionalità limitate rispetto a soluzioni più avanzate
  - Personalizzazione avanzata richiede override manuale
  - Non supporta database template nativamente
- **Pattern utili:**
  - Possibilità di preview locale delle email
  - Configurazione centralizzata in config/pleb.php
  - Uso di variabili dinamiche in invio mail

###### 1.2 spatie/laravel-database-mail-templates
- **Vantaggi:**
  - Gestione template direttamente da database (CRUD)
  - Versioning e override dinamico
  - Utilizzo di mustache template tags per variabili dinamiche
  - Estendibilità tramite TemplateMailable
- **Svantaggi:**
  - Overhead database e necessità di migrazioni
  - Più complesso da integrare in architetture semplici
- **Pattern utili:**
  - Possibilità di seed iniziale dei template
  - Tutte le proprietà pubbliche del Mailable disponibili nel template

###### 1.3 Best Practice Laravel Core (Mailables & Notifications)
- **Vantaggi:**
  - Uso dei componenti <x-mail::message>, <x-mail::layout>, <x-mail::button> per email responsive e personalizzate
  - Supporto markdown e theming (config/mail.php)
  - Possibilità di pubblicare e customizzare i template vendor (php artisan vendor:publish --tag=laravel-mail)
  - Notifiche con MailMessage e metodi chainabili (->line(), ->action(), ->view(), ->markdown())
- **Svantaggi:**
  - Customizzazione profonda richiede conoscenza dei componenti Blade e struttura Laravel
  - Modifiche ai template vendor vanno mantenute in caso di aggiornamenti framework
- **Pattern utili:**
  - Separazione tra template markdown e blade
  - Possibilità di override di singoli componenti (button, panel, table)
  - Theming via cartella resources/views/vendor/mail/html/themes

###### 1.4 Editor Visuali e Soluzioni Esterne (Mailgun, MJML, BeeFree, Stripo, Mailjet, ecc.)
- **Vantaggi:**
  - Editor drag&drop, template responsive, A/B testing, analytics
  - Integrazione API per invio e gestione template
  - Anteprima visuale e compatibilità multi-client
- **Svantaggi:**
  - Dipendenza da servizi esterni e costi
  - Integrazione non sempre nativa con Laravel
  - Gestione localizzazione e variabili più complessa
- **Pattern utili:**
  - Utilizzo di API per sincronizzazione template
  - Possibilità di esportare HTML da builder esterni

#### 2. Pattern Architetturali e Best Practice

- **Gestione Template da Database:**
  - Permette override runtime senza deploy
  - Ideale per multi-tenant e personalizzazione cliente
  - Richiede sistema di fallback su file statici

- **Preview Locale e Test:**
  - Implementare route di preview solo in ambiente dev
  - Usare snapshot/test automatici per validare rendering

- **Theming e Localizzazione:**
  - Separare i temi in cartelle dedicate
  - Utilizzare i file di lang per soggetti e contenuti dinamici
  - Supportare override per lingua e tenant

- **Componentizzazione:**
  - Usare componenti Blade nativi Laravel (<x-mail::...>)
  - Separare layout, header, footer, body

- **Sicurezza:**
  - Validare i dati passati ai template
  - Sanitizzare input dinamico

#### 3. Raccomandazioni Migliorative per <nome progetto>

1. **Aggiungere supporto CRUD template email da backend (Filament):**
   - Integrare pattern di spatie/laravel-database-mail-templates
   - Permettere override e versioning template via UI

2. **Implementare preview email direttamente da Filament/Admin:**
   - Route protette per anteprima rendering

3. **Supportare theming e localizzazione avanzata:**
   - Struttura a cartelle per temi e lingue
   - Fallback su template di default

4. **Valutare integrazione con editor visuale (Mailgun, MJML, BeeFree):**
   - Esportazione/importazione HTML
   - Possibilità di editing drag&drop per utenti avanzati

5. **Documentare chiaramente i pattern di override e fallback:**
   - Diagrammi e README dedicati

6. **Automatizzare test rendering e validazione template:**
   - Test snapshot su rendering delle mail principali

#### 4. Collegamenti Utili

- [simplepleb/laravel-email-templates](https://github.com/simplepleb/laravel-email-templates)
- [spatie/laravel-database-mail-templates](https://github.com/spatie/laravel-database-mail-templates)
- [Customizing Mail and Notification Templates in Laravel (Medium)](https://medium.com/@timothy.withers/customizing-mail-and-notification-templates-in-laravel-4f8c37ce51a)
- [Laravel Mail Notifications: How to Customize the Templates (LaravelDaily)](https://laraveldaily.com/post/mail-notifications-customize-templates)

#### 5. Prossimi Passi
- Sperimentare CRUD template da backend
- Implementare preview e fallback
- Valutare builder visuali per template avanzati
- Automatizzare test rendering

---

title: "email templates analysis"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "email templates analysis"
issues: []
discussions: []
_Analisi aggiornata al 2025-05-05. Per dettagli e approfondimenti, consultare i README specifici delle soluzioni nella cartella email-templates._


<a id="email-templates-deep-dive-2-138b06d3ad"></a>

## Deep Dive: Soluzioni di Template Email in Laravel

Fonte `email-templates-deep-dive-2.md`

Un'analisi dettagliata delle risorse, pacchetti, editor e tecniche per gestire i template email in Laravel.

---
title: "email templates deep dive"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "email templates deep dive"
issues: []
discussions: []
#### 1. Core Laravel Mail System

##### 1.1 Blade Templates
- **Architettura**: un `Mailable` chiama `$this->view('notify::emails.name')` per caricare una view Blade.
- **Personalizzazione**: utilizzare `php artisan vendor:publish --tag=laravel-mail` per pubblicare gli stub e modificarli.

```php
class NotifyMail extends Mailable
{
    public function build()
    {
        return $this->from('noreply@<nome progetto>.it')
                    ->subject(__('notify::mail.subject'))
                    ->view('notify::emails.template', ['data' => $this->data]);
    }
}
```

##### 1.2 Markdown Mailables
- Active via `$this->markdown('notify::emails.markdown')`. Genera HTML responsive con Tailwind CSS.
- **Vantaggi**: struttura semplice, supporto per componenti (`@component('mail::button')`).
- **Svantaggi**: limitazioni di stile inline.

```php
public function build()
{
    return $this->markdown('notify::emails.markdown', ['data' => $this->data]);
}
```

---
#### 1. Core Laravel Mail System
##### 1.1 Blade Templates
##### 1.2 Markdown Mailables
#### 2. Pacchetti GitHub

##### 2.1 simplepleb/laravel-email-templates
Link: https://github.com/simplepleb/laravel-email-templates
- **Struttura**: view in `resources/views/vendor/mail/templates`
- **Provider**: registra un `ViewFinder` custom per caricare file `.blade.php`
- **Use-case**: facili override via filesystem

##### 2.2 spatie/laravel-database-mail-templates
Link: https://github.com/spatie/laravel-database-mail-templates
- **Database**: tabella `mail_templates` con campi `key`, `subject`, `html`, `locale`
- **ServiceProvider**: pubblica migrazioni e configura il renderer
- **Filament**: si integra con un `Filament
esources	emplateResource`

```php
$template = Template::where('key', 'welcome')->first();
$mail = new Mailable;
$mail->html($template->html);
```

##### 2.3 mlanin/laravel-email-templates-optimization
Link: https://github.com/mlanin/laravel-email-templates-optimization
- **Focus**: caching e minificazione delle email
- **Strategia**: `CssInliner` e compressione HTML
- **Limitazioni**: configurazione manuale di folder e cache driver

##### 2.4 Qoraiche/laravel-mail-editor
Link: https://github.com/Qoraiche/laravel-mail-editor
- **Editor WYSIWYG**: usa GrapesJS in Filament
- **Anteprima live**: avvia un iframe con il template
- **Blocchi**: drag-and-drop di componenti email

##### 2.5 Filament Visual Builder Email Templates
Link: https://filamentphp.com/plugins/visual-builder-email-templates
- **Plugin ufficiale**: integrazione diretta con Filament
- **Builder**: componenti Blade riutilizzabili e configurabili
- **Svante**: dipendente da Filament core e licenza plugin

---
#### 3. Editor e Servizi Esterni

| Strumento  | Scopo                                   | Pro                              | Contro                       |
| ---------- | --------------------------------------- | -------------------------------- | ---------------------------- |
| Stripo     | Drag & drop HTML                        | molti template, preview          | piano a pagamento            |
| Beefree    | Editor email WYSIWYG                    | gratuito, integrazione API       | limite feature free          |
| Unlayer    | Builder integrabile                     | API flessibile                   | documentazione frammentaria  |
| Mailersend | SMTP + gestione template               | analytics, A/B testing           | costo                        |
| Mailjet    | SMTP + template manager                | UI ricca                         | lock-in 
| Mailtrap   | sandbox test email                     | zero invii reali, easy setup     | non per produzione          |

---
#### 4. Template Engine & CSS Inlining

- **MJML** (https://mjml.io)
  - Traduce tag MJML in HTML email responsive
  - Integrare con `npm install mjml`
  - Comando: `mjml resources/mjml/template.mjml -o public/mjml.html`
- **CSS To Inline Styles**
  - Package: `tijsverkoyen/css-to-inline-styles`
  - Inline CSS in fase di build, migliora compatibilità client

---
#### 5. Tutorial e Articoli Selezionati

- **StackOverflow**: come creare nuovi componenti email (63791532)
- **Medium / LaravelDaily / Laracasts**: best practice per template personalizzati e responsive
- **CleanCommit**: guida a Mailable classes e versioning
- **Dev.to / Mailtrap Blog**: esempi pratici di invio HTML e configurazione SMTP

Ogni risorsa include snippet di codice, guida alla configurazione `.env` e note sui client email supportati.

---
#### 6. Integrazione via Queueable Actions
Tutte le operazioni asincrone (invio email, anteprima, azioni Filament) utilizzano il package [spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action) anziché ServiceProvider.
Vedi [Queueable Actions con Spatie](../reference/raccolta-architettura.md#queueable-actions-c2ff2aa791) per definizione delle azioni, dispatch sincrono/asincrono e testing.

---
*Documento generato il 2025-05-05T21:45:20+02:00*


<a id="email-templates-editor-visuali-2-af6580c39c"></a>

## Approfondimento: Editor Visuali ed Esterni (Mailgun, MJML, BeeFree, Stripo, ecc.)

Fonte `email-templates-editor-visuali-2.md`

#### Strumenti Analizzati
- [MJML](https://mjml.io/): markup per email responsive
- [BeeFree](https://beefree.io/templates): editor drag&drop, esportazione HTML
- [Stripo](https://stripo.email/templates/): editor drag&drop, AMP, esportazione HTML
- [Mailjet](https://www.mailjet.com/): editor visuale, API, gestione team
- [Mailgun](https://www.mailgun.com/): editor, analytics, A/B test
- [Unlayer](https://unlayer.com/): builder visuale, integrazione API

#### Vantaggi
- Template altamente personalizzabili e responsive
- Anteprima visuale, supporto drag&drop
- Funzionalità avanzate: A/B test, analytics, gestione team
- Esportazione HTML compatibile con Laravel

#### Svantaggi
- Dipendenza da servizi esterni, costi
- Integrazione con Laravel non sempre nativa
- Gestione localizzazione e variabili più complessa

#### Pattern utili per <nome progetto>
- Usare builder visuali per template complessi o per marketing
- Esportare HTML e integrarlo come base per template Laravel
- Sincronizzazione API solo per casi business-critical

#### Raccomandazioni
- Limitare uso a template marketing/DEM
- Documentare processo di esportazione/importazione


<a id="email-templates-laravel-mailables-notifications-2-b420906227"></a>

## Approfondimento: Mailables & Notifications Laravel

Fonte `email-templates-laravel-mailables-notifications-2.md`

#### Funzionalità principali
- Componenti `<x-mail::message>`, `<x-mail::layout>`, `<x-mail::button>` per email responsive
- Supporto markdown, theming, localizzazione
- Mailables per email, Notifications per canali multipli
- Possibilità di override template vendor (`php artisan vendor:publish --tag=laravel-mail`)
- Chaining metodi (`->line()`, `->action()`, `->view()`, `->markdown()`)

#### Vantaggi
- Standard Laravel, documentazione ampia
- Facile override di layout, header, footer
- Supporto nativo a markdown e Blade
- Theming via `config/mail.php` e cartelle dedicate

#### Svantaggi
- Customizzazione profonda richiede conoscenza Blade
- Aggiornamenti framework possono sovrascrivere template vendor
- Complessità per override avanzato

#### Pattern utili per <nome progetto>
- Usare componenti nativi `<x-mail::...>` per compatibilità
- Separare layout, header, footer, body
- Theming via cartelle e config
- Override template solo in `resources/views/vendor/mail`

#### Esempio di utilizzo
```php
return (new MailMessage)
    ->subject('Welcome')
    ->markdown('mail.welcome', ['user' => $user]);
```

#### Raccomandazioni
- Usare sempre componenti nativi per coerenza
- Documentare override e fallback


<a id="email-templates-simplepleb-2-9de0c0cb7f"></a>

## Approfondimento: simplepleb/laravel-email-templates

Fonte `email-templates-simplepleb-2.md`

**Repository:** https://github.com/simplepleb/laravel-email-templates

#### Funzionalità principali
- Template email pronti (Blade, markdown)
- Installazione semplice con composer
- Preview delle email tramite route dedicate (solo dev)
- Configurazione centralizzata (config/pleb.php, lang/pleb.php)
- Supporto immagini, variabili dinamiche, multi-template

#### Vantaggi
- Pronto all’uso, ideale per progetti semplici
- Preview locale utile per sviluppo
- Facile override delle stringhe via lang
- Possibilità di personalizzare header/footer

#### Svantaggi
- Non gestisce template da database (solo file)
- Personalizzazione avanzata richiede override manuale
- Funzionalità limitate rispetto a soluzioni come Spatie

#### Pattern utili per <nome progetto>
- Implementare preview template solo in ambiente dev
- Separare logic di configurazione (config, lang)
- Usare variabili dinamiche per link, nomi, ecc.

#### Esempio di utilizzo
```php
Mail::to($user)->send(new WelcomeMember($user, $options));
```

#### Raccomandazioni
- Utile per template statici, non per override runtime
- Valido come fallback statico in architettura ibrida


<a id="email-templates-spatie-2-5175004fa5"></a>

## Approfondimento: spatie/laravel-database-mail-templates

Fonte `email-templates-spatie-2.md`

**Repository:** https://github.com/spatie/laravel-database-mail-templates

#### Funzionalità principali
- Gestione template email da database (CRUD)
- Versioning, override runtime
- Supporto mustache tag per variabili dinamiche
- TemplateMailable: tutte le proprietà pubbliche disponibili nel template
- Seeder per template base

#### Vantaggi
- Override e personalizzazione senza deploy
- Ideale per multi-tenant e SaaS
- Fallback su file statici
- Possibilità di layout HTML custom

#### Svantaggi
- Richiede migrazioni e gestione DB
- Più complesso da integrare rispetto a soluzioni file-based
- Potenziale overhead performance

#### Pattern utili per <nome progetto>
- CRUD template da backend Filament
- Fallback automatico su file statici se DB non disponibile
- Versioning e audit dei template

#### Esempio di utilizzo
```php
MailTemplate::create([
    'mailable' => \App\Mail\WelcomeMail::class,
    'subject' => 'Welcome, {{ name }}',
    'html_template' => '<h1>Hello, {{ name }}!</h1>',
    'text_template' => 'Hello, {{ name }}!',
]);
Mail::to($user->email)->send(new WelcomeMail($user));
```

#### Raccomandazioni
- Consigliato per <nome progetto> come base per CRUD template
- Integrare UI Filament per gestione template


<a id="email-testing-analysis-2-d64c994f0b"></a>

## Analisi delle Pagine di Test Email

Fonte `email-testing-analysis-2.md`

#### 🎯 Panoramica

Il modulo Notify contiene due pagine per il test delle email:
1. `TestSmtpPage.php` - Test completo della configurazione SMTP
2. `SendEmail.php` - Invio email semplice

#### 🔍 Analisi Dettagliata

##### TestSmtpPage.php

###### Punti di Forza
- ✅ Utilizza `XotBasePage` come base
- ✅ Implementa correttamente `HasForms`
- ✅ Utilizza `EmailData` e `SmtpData` per type safety
- ✅ Validazione con `Assert`
- ✅ Gestione errori appropriata
- ✅ Form strutturato in sezioni logiche

###### Aree di Miglioramento
1. **Configurazione SMTP**
   - ❌ I valori di default sono commentati
   - ❌ Manca validazione dei campi SMTP
   - ❌ Nessun test di connessione SMTP prima dell'invio

2. **Gestione Form**
   - ❌ `fillForms()` non gestisce correttamente i valori di default
   - ❌ Manca validazione dei campi email
   - ❌ Nessun feedback in caso di errore SMTP

3. **Type Safety**
   - ❌ `$emailData` è dichiarato come `?array` invece di usare un DTO
   - ❌ `$error_message` non è tipizzato
   - ❌ Manca PHPDoc per alcuni metodi

##### SendEmail.php

###### Punti di Forza
- ✅ Implementa correttamente `HasForms`
- ✅ Utilizza `EmailData` per type safety
- ✅ Form semplice e diretto
- ✅ Gestione errori appropriata

###### Aree di Miglioramento
1. **Architettura**
   - ❌ Non estende `XotBasePage`
   - ❌ `NavigationLabelTrait` è commentato
   - ❌ Manca validazione dei campi

2. **Gestione Form**
   - ❌ `fillForms()` è vuoto
   - ❌ Manca gestione errori
   - ❌ Nessun feedback dettagliato

3. **Type Safety**
   - ❌ `$emailData` è dichiarato come `?array`
   - ❌ Manca PHPDoc per alcuni metodi
   - ❌ Manca validazione dei tipi

#### 💡 Raccomandazioni

##### 1. Standardizzazione
- Utilizzare `XotBasePage` per entrambe le classi
- Implementare `NavigationLabelTrait` dove necessario
- Standardizzare la gestione degli errori

##### 2. Miglioramento Type Safety
```php
// Prima
public ?array $emailData = [];

// Dopo
public ?EmailData $emailData = null;
```

##### 3. Validazione e Feedback
```php
public function emailForm(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('host')
                ->required()
                ->rules(['string', 'max:255'])
                ->validationMessages([
                    'required' => 'Il campo host è obbligatorio',
                    'max' => 'L\'host non può superare i 255 caratteri',
                ]),
            // ... altri campi
        ]);
}
```

##### 4. Test SMTP
```php
public function testSmtpConnection(): bool
{
    try {
        $smtp = SmtpData::from($this->emailForm->getState());
        return $smtp->testConnection();
    } catch (\Exception $e) {
        $this->error_message = $e->getMessage();
        return false;
    }
}
```

##### 5. Gestione Errori
```php
public function sendEmail(): void
{
    try {
        $data = $this->emailForm->getState();
        $smtp = SmtpData::from($data);
        $emailData = EmailData::from($data);
        
        $smtp->send($emailData);
        
        Notification::make()
            ->success()
            ->title(__('notify::messages.email_sent'))
            ->send();
    } catch (\Exception $e) {
        Notification::make()
            ->danger()
            ->title(__('notify::messages.email_error'))
            ->body($e->getMessage())
            ->send();
    }
}
```

#### 🔄 Piano di Azione

##### Priorità Alta
1. Standardizzare l'uso di `XotBasePage`
2. Migliorare la type safety
3. Implementare validazione completa
4. Aggiungere test SMTP

##### Priorità Media
1. Migliorare il feedback utente
2. Standardizzare la gestione errori
3. Aggiungere logging

##### Priorità Bassa
1. Migliorare la documentazione
2. Aggiungere test unitari
3. Implementare caching

#### 📝 Note Aggiuntive

##### Filosofia
- Il codice deve essere self-documenting
- La type safety è fondamentale
- Il feedback utente deve essere chiaro e immediato

##### Politica
- Standardizzare l'approccio tra i moduli
- Mantenere la coerenza con le convenzioni Laraxot
- Rispettare la separazione delle responsabilità

##### Zen
- Semplificare dove possibile
- Mantenere l'equilibrio tra funzionalità e complessità
- Seguire il principio "meno è più"

#### 🔗 Collegamenti

- [Documentazione Filament](https://filamentphp.com/docs)
- [Best Practices Laravel](https://laravel.com/project_docs/best-practices)
- [Convenzioni Laraxot](../../../Xot/project_docs/laraxot-conventions.md)

#### 📋 Checklist

- [ ] Standardizzare l'uso di `XotBasePage`
- [ ] Migliorare la type safety
- [ ] Implementare validazione completa
- [ ] Aggiungere test SMTP
- [ ] Migliorare il feedback utente
- [ ] Standardizzare la gestione errori
- [ ] Aggiungere logging
- [ ] Migliorare la documentazione
- [ ] Aggiungere test unitari
- [ ] Implementare caching


<a id="email-testing-rules-2-345f2669b1"></a>

## Regole per il Testing delle Email

Fonte `email-testing-rules-2.md`

#### 🎯 Scopo

Questo documento definisce le regole e le best practices per l'implementazione e il testing delle funzionalità email nel modulo Notify.

#### 📋 Regole Fondamentali

##### 1. Type Safety
- Utilizzare sempre DTO per i dati email (`EmailData`, `SmtpData`)
- Evitare array generici (`?array`)
- Definire tipi espliciti per tutte le proprietà
- Utilizzare PHPDoc con generics dove necessario

##### 2. Validazione
- Validare tutti i campi del form
- Implementare regole di validazione specifiche per SMTP
- Fornire messaggi di errore chiari e localizzati
- Testare la connessione SMTP prima dell'invio

##### 3. Gestione Errori
- Utilizzare try-catch per gestire le eccezioni
- Fornire feedback dettagliato all'utente
- Loggare gli errori per il debugging
- Implementare retry logic per errori temporanei

##### 4. Architettura
- Estendere sempre `XotBasePage`
- Implementare `NavigationLabelTrait` dove necessario
- Seguire il pattern Repository per l'accesso ai dati
- Utilizzare Service per la logica di business

##### 5. UI/UX
- Fornire feedback immediato all'utente
- Mostrare lo stato dell'invio in tempo reale
- Implementare preview dell'email
- Supportare template HTML

#### 💡 Best Practices

##### 1. Configurazione SMTP
```php
// ✅ CORRETTO
public function emailForm(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('host')
                ->required()
                ->rules(['string', 'max:255'])
                ->validationMessages([
                    'required' => __('notify::validation.host_required'),
                    'max' => __('notify::validation.host_max'),
                ]),
        ]);
}

// ❌ VIETATO
public function emailForm(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('host'),
        ]);
}
```

##### 2. Gestione Dati
```php
// ✅ CORRETTO
public ?EmailData $emailData = null;

// ❌ VIETATO
public ?array $emailData = [];
```

##### 3. Invio Email
```php
// ✅ CORRETTO
public function sendEmail(): void
{
    try {
        $data = $this->emailForm->getState();
        $smtp = SmtpData::from($data);
        $emailData = EmailData::from($data);
        
        $smtp->send($emailData);
        
        Notification::make()
            ->success()
            ->title(__('notify::messages.email_sent'))
            ->send();
    } catch (\Exception $e) {
        Notification::make()
            ->danger()
            ->title(__('notify::messages.email_error'))
            ->body($e->getMessage())
            ->send();
    }
}

// ❌ VIETATO
public function sendEmail(): void
{
    $data = $this->emailForm->getState();
    Mail::to($data['to'])->send(new EmailDataEmail($data));
}
```

#### 🔄 Processo di Testing

##### 1. Pre-invio
- Validare configurazione SMTP
- Testare connessione
- Verificare template
- Controllare destinatari

##### 2. Durante l'invio
- Monitorare progresso
- Gestire timeout
- Implementare retry
- Loggare eventi

##### 3. Post-invio
- Verificare delivery
- Controllare bounce
- Analizzare feedback
- Aggiornare statistiche

#### 📊 Metriche di Qualità

##### 1. Performance
- Tempo di invio < 5s
- Tasso di successo > 99%
- Zero memory leaks
- Logging efficiente

##### 2. Codice
- PHPStan livello 9+
- 100% type coverage
- Zero duplicazioni
- Documentazione completa

##### 3. UX
- Feedback immediato
- UI responsive
- Errori chiari
- Preview funzionante

#### 🔗 Collegamenti

- [Documentazione Filament](https://filamentphp.com/docs)
- [Best Practices Laravel](https://laravel.com/project_docs/best-practices)
- [Convenzioni Laraxot](../../../Xot/project_docs/laraxot-conventions.md)

#### 📝 Note

##### Filosofia
- Il codice deve essere self-documenting
- La type safety è fondamentale
- Il feedback utente deve essere chiaro e immediato

##### Politica
- Standardizzare l'approccio tra i moduli
- Mantenere la coerenza con le convenzioni Laraxot
- Rispettare la separazione delle responsabilità

##### Zen
- Semplificare dove possibile
- Mantenere l'equilibrio tra funzionalità e complessità
- Seguire il principio "meno è più"


<a id="email-tests-2-c5ba042f2b"></a>

## Test Sistema Email - il progetto

Fonte `email-tests-2.md`

#### Panoramica

Test suite per il sistema di email in il progetto.

#### Test Unitari

##### 1. Test Template

```php
namespace Modules\Notify\Tests\Unit;

use Tests\TestCase;
use Modules\Notify\Models\MailTemplate;

class MailTemplateTest extends TestCase
{
    /** @test */
    public function it_can_create_template()
    {
        $template = MailTemplate::factory()->create([
            'name' => 'Test Template',
            'type' => 'test',
            'content' => 'Hello {{name}}',
        ]);

        $this->assertEquals('Test Template', $template->name);
        $this->assertEquals('test', $template->type);
        $this->assertEquals('Hello {{name}}', $template->content);
    }

    /** @test */
    public function it_can_get_placeholders()
    {
        $template = MailTemplate::factory()->create([
            'content' => 'Hello {{name}}, your appointment is on {{date}}',
        ]);

        $placeholders = $template->getPlaceholders();

        $this->assertCount(2, $placeholders);
        $this->assertContains('name', $placeholders);
        $this->assertContains('date', $placeholders);
    }

    /** @test */
    public function it_can_validate_placeholders()
    {
        $template = MailTemplate::factory()->create([
            'content' => 'Hello {{name}}',
        ]);

        $this->assertTrue($template->validatePlaceholders(['name' => 'John']));
        $this->assertFalse($template->validatePlaceholders([]));
    }
}
```

##### 2. Test Notifiche

```php
namespace Modules\Notify\Tests\Unit;

use Tests\TestCase;
use Modules\Notify\Notifications\GenericNotification;
use Modules\Notify\Models\MailTemplate;

class NotificationTest extends TestCase
{
    /** @test */
    public function it_can_create_notification()
    {
        $template = MailTemplate::factory()->create();
        $data = ['name' => 'John'];

        $notification = new GenericNotification($template, $data);

        $this->assertEquals($template, $notification->getTemplate());
        $this->assertEquals($data, $notification->getData());
    }

    /** @test */
    public function it_can_send_notification()
    {
        $template = MailTemplate::factory()->create();
        $data = ['name' => 'John'];
        $notification = new GenericNotification($template, $data);

        $user = User::factory()->create();

        Notification::fake();
        $user->notify($notification);

        Notification::assertSentTo(
            $user,
            GenericNotification::class,
            function ($notification) use ($template, $data) {
                return $notification->getTemplate()->id === $template->id
                    && $notification->getData() === $data;
            }
        );
    }
}
```

#### Test Feature

##### 1. Test Editor

```php
namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Livewire\Livewire;
use Modules\Notify\Livewire\EmailEditor;

class EmailEditorTest extends TestCase
{
    /** @test */
    public function it_can_render_editor()
    {
        Livewire::test(EmailEditor::class)
            ->assertSee('Editor')
            ->assertSee('Preview');
    }

    /** @test */
    public function it_can_update_content()
    {
        Livewire::test(EmailEditor::class)
            ->set('content', 'Hello {{name}}')
            ->assertSet('content', 'Hello {{name}}')
            ->assertSee('Hello {{name}}');
    }

    /** @test */
    public function it_can_validate_content()
    {
        Livewire::test(EmailEditor::class)
            ->set('content', 'Hello {{name}}')
            ->call('validate')
            ->assertHasNoErrors();

        Livewire::test(EmailEditor::class)
            ->set('content', 'Hello {{invalid}}')
            ->call('validate')
            ->assertHasErrors(['content']);
    }
}
```

##### 2. Test Resource

```php
namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Modules\Notify\Filament\Resources\MailTemplateResource;

class MailTemplateResourceTest extends TestCase
{
    /** @test */
    public function it_can_list_templates()
    {
        $this->get(route('filament.resources.mail-templates.index'))
            ->assertSuccessful()
            ->assertSee('Templates');
    }

    /** @test */
    public function it_can_create_template()
    {
        $this->post(route('filament.resources.mail-templates.create'), [
            'name' => 'Test Template',
            'type' => 'test',
            'content' => 'Hello {{name}}',
        ])->assertSuccessful();

        $this->assertDatabaseHas('mail_templates', [
            'name' => 'Test Template',
            'type' => 'test',
        ]);
    }

    /** @test */
    public function it_can_edit_template()
    {
        $template = MailTemplate::factory()->create();

        $this->put(route('filament.resources.mail-templates.edit', $template), [
            'name' => 'Updated Template',
            'content' => 'Hello {{name}}',
        ])->assertSuccessful();

        $this->assertDatabaseHas('mail_templates', [
            'id' => $template->id,
            'name' => 'Updated Template',
        ]);
    }
}
```

#### Test Browser

##### 1. Test UI

```php
namespace Modules\Notify\Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;

class EmailEditorTest extends DuskTestCase
{
    /** @test */
    public function it_can_use_editor()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/mail-templates/create')
                ->type('name', 'Test Template')
                ->type('content', 'Hello {{name}}')
                ->click('@save-button')
                ->assertSee('Template created');
        });
    }

    /** @test */
    public function it_can_preview_template()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/mail-templates/1')
                ->click('@preview-button')
                ->assertSee('Preview')
                ->assertSee('Hello John');
        });
    }

    /** @test */
    public function it_can_send_test_email()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/mail-templates/1')
                ->click('@test-button')
                ->type('email', 'test@example.com')
                ->click('@send-button')
                ->assertSee('Test email sent');
        });
    }
}
```

#### Test Performance

##### 1. Test Caricamento

```php
namespace Modules\Notify\Tests\Performance;

use Tests\TestCase;
use Modules\Notify\Models\MailTemplate;

class EmailPerformanceTest extends TestCase
{
    /** @test */
    public function it_can_handle_large_templates()
    {
        $template = MailTemplate::factory()->create([
            'content' => str_repeat('Hello {{name}}', 1000),
        ]);

        $start = microtime(true);
        $template->render(['name' => 'John']);
        $end = microtime(true);

        $this->assertLessThan(1, $end - $start);
    }

    /** @test */
    public function it_can_handle_concurrent_requests()
    {
        $template = MailTemplate::factory()->create();

        $start = microtime(true);
        
        $promises = [];
        for ($i = 0; $i < 100; $i++) {
            $promises[] = async(function () use ($template) {
                return $template->render(['name' => 'John']);
            });
        }
        
        await($promises);
        
        $end = microtime(true);

        $this->assertLessThan(5, $end - $start);
    }
}
```

#### Test Security

##### 1. Test XSS

```php
namespace Modules\Notify\Tests\Security;

use Tests\TestCase;
use Modules\Notify\Models\MailTemplate;

class EmailSecurityTest extends TestCase
{
    /** @test */
    public function it_prevents_xss()
    {
        $template = MailTemplate::factory()->create([
            'content' => 'Hello {{name}}',
        ]);

        $content = $template->render([
            'name' => '<script>alert("xss")</script>',
        ]);

        $this->assertStringNotContainsString('<script>', $content);
    }

    /** @test */
    public function it_validates_file_uploads()
    {
        $template = MailTemplate::factory()->create();

        $response = $this->post(route('mail-templates.upload'), [
            'file' => UploadedFile::fake()->image('test.jpg'),
        ]);

        $response->assertSuccessful();

        $response = $this->post(route('mail-templates.upload'), [
            'file' => UploadedFile::fake()->create('test.php'),
        ]);

        $response->assertStatus(422);
    }
}
```

#### Best Practices

##### 1. Test Coverage

```php
namespace Modules\Notify\Tests;

class TestCoverage
{
    public function getCoverage(): array
    {
        return [
            'models' => [
                'MailTemplate' => 100,
                'MailStat' => 100,
                'MailLink' => 100,
            ],
            'notifications' => [
                'GenericNotification' => 100,
                'AppointmentNotification' => 100,
                'PaymentNotification' => 100,
            ],
            'services' => [
                'MailTemplateManager' => 100,
                'MailTrackingService' => 100,
                'MailAnalyticsService' => 100,
            ],
        ];
    }
}
```

##### 2. Test Data

```php
namespace Modules\Notify\Tests;

class TestData
{
    public static function getTemplates(): array
    {
        return [
            'appointment' => [
                'name' => 'Appointment Confirmation',
                'type' => 'appointment',
                'content' => 'Hello {{name}}, your appointment is on {{date}}',
            ],
            'payment' => [
                'name' => 'Payment Confirmation',
                'type' => 'payment',
                'content' => 'Hello {{name}}, payment of {{amount}} received',
            ],
        ];
    }

    public static function getTestData(): array
    {
        return [
            'appointment' => [
                'name' => 'John Doe',
                'date' => '2024-03-20',
            ],
            'payment' => [
                'name' => 'John Doe',
                'amount' => '100.00',
            ],
        ];
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Testing](https://laravel.com/project_docs/testing)
- [PHPUnit](https://phpunit.de/)
- [Laravel Dusk](https://laravel.com/project_docs/dusk)


<a id="email-translations-2-2a3d7f4911"></a>

## Integrazione Traduzioni Email - il progetto

Fonte `email-translations-2.md`

#### Panoramica

Sistema di traduzione multilingua per i template email in il progetto.

#### Struttura Traduzioni

##### 1. File di Traduzione

```php
// resources/lang/it/notify.php
return [
    'mail' => [
        'templates' => [
            'welcome' => [
                'subject' => 'Benvenuto in il progetto',
                'greeting' => 'Ciao {{ $name }}',
                'content' => 'Grazie per esserti registrato...',
                'button' => [
                    'text' => 'Inizia Ora',
                    'tooltip' => 'Clicca per iniziare',
                ],
            ],
            'appointment' => [
                'subject' => 'Appuntamento Confermato',
                'greeting' => 'Gentile {{ $name }}',
                'content' => 'Il tuo appuntamento è stato confermato...',
                'button' => [
                    'text' => 'Vedi Dettagli',
                    'tooltip' => 'Visualizza i dettagli dell\'appuntamento',
                ],
            ],
        ],
        'components' => [
            'button' => [
                'text' => 'Clicca Qui',
                'tooltip' => 'Clicca per procedere',
            ],
            'footer' => [
                'text' => '© {{ $year }} il progetto',
                'privacy' => 'Privacy Policy',
                'terms' => 'Termini e Condizioni',
            ],
        ],
    ],
];
```

##### 2. Gestione Traduzioni

```php
namespace Modules\Notify\Services;

class MailTranslationService
{
    public function translate(string $key, array $replace = [], string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        
        $translation = trans("notify::mail.{$key}", $replace, $locale);
        
        if ($translation === "notify::mail.{$key}") {
            return $this->fallbackTranslation($key, $replace);
        }
        
        return $translation;
    }

    protected function fallbackTranslation(string $key, array $replace): string
    {
        return trans("notify::mail.{$key}", $replace, 'en');
    }
}
```

##### 3. Integrazione con Editor

```php
namespace Modules\Notify\Filament\Forms\Components;

class TranslatableEmailEditor extends EmailEditor
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->afterStateHydrated(function (TranslatableEmailEditor $component, $state) {
            $component->state($this->translateState($state));
        });

        $this->dehydrateStateUsing(function ($state) {
            return $this->untranslateState($state);
        });
    }

    protected function translateState($state): string
    {
        return preg_replace_callback(
            '/\{\{\s*\$([a-zA-Z0-9_]+)\s*\}\}/',
            function ($matches) {
                return $this->translationService->translate($matches[1]);
            },
            $state
        );
    }

    protected function untranslateState($state): string
    {
        return preg_replace_callback(
            '/\{\{\s*\$([a-zA-Z0-9_]+)\s*\}\}/',
            function ($matches) {
                return $this->translationService->untranslate($matches[1]);
            },
            $state
        );
    }
}
```

#### Componenti Traducibili

##### 1. Button Component

```php
namespace Modules\Notify\Filament\Forms\Components\Blocks;

class TranslatableButtonBlock extends ButtonBlock
{
    public static function make(): static
    {
        return parent::make()
            ->schema([
                TextInput::make('text')
                    ->required()
                    ->label(trans('notify::mail.components.button.text'))
                    ->tooltip(trans('notify::mail.components.button.tooltip')),
                TextInput::make('url')
                    ->required()
                    ->url()
                    ->label(trans('notify::mail.components.button.url')),
                ColorPicker::make('color')
                    ->default('#000000')
                    ->label(trans('notify::mail.components.button.color')),
            ]);
    }
}
```

##### 2. Footer Component

```php
namespace Modules\Notify\Filament\Forms\Components\Blocks;

class TranslatableFooterBlock extends Block
{
    public static function make(): static
    {
        return parent::make()
            ->schema([
                TextInput::make('text')
                    ->required()
                    ->label(trans('notify::mail.components.footer.text')),
                TextInput::make('privacy')
                    ->required()
                    ->label(trans('notify::mail.components.footer.privacy')),
                TextInput::make('terms')
                    ->required()
                    ->label(trans('notify::mail.components.footer.terms')),
            ]);
    }
}
```

#### Integrazione con Filament

##### 1. Resource

```php
class MailTemplateResource extends XotBaseResource
{
    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                // Editor traducibile
                TranslatableEmailEditor::make('html_template')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('preview', $this->renderPreview($state));
                    }),

                // Preview
                EmailPreview::make('preview')
                    ->columnSpanFull(),

                // Lingua
                Select::make('locale')
                    ->options([
                        'it' => 'Italiano',
                        'en' => 'English',
                        'de' => 'Deutsch',
                    ])
                    ->default('it')
                    ->required(),

                // Componenti disponibili
                Select::make('components')
                    ->multiple()
                    ->options([
                        'button' => trans('notify::mail.components.button.label'),
                        'footer' => trans('notify::mail.components.footer.label'),
                    ]),
            ])
        ]);
    }
}
```

##### 2. Actions

```php
class MailTemplateActions
{
    public static function make(): array
    {
        return [
            // Traduci
            Action::make('translate')
                ->label(trans('notify::mail.actions.translate'))
                ->icon('heroicon-o-translate')
                ->form([
                    Select::make('target_locale')
                        ->options([
                            'en' => 'English',
                            'de' => 'Deutsch',
                        ])
                        ->required(),
                ])
                ->action(function (array $data, MailTemplate $record) {
                    $record->translate($data['target_locale']);
                }),

            // Esporta traduzioni
            Action::make('export_translations')
                ->label(trans('notify::mail.actions.export_translations'))
                ->icon('heroicon-o-download')
                ->action(function (MailTemplate $record) {
                    return response()->streamDownload(function () use ($record) {
                        echo json_encode($record->getTranslations(), JSON_PRETTY_PRINT);
                    }, "translations-{$record->id}.json");
                }),
        ];
    }
}
```

#### Best Practices

##### 1. Struttura Chiavi

```php
// Struttura consigliata
[
    'module' => [
        'feature' => [
            'element' => [
                'property' => 'value',
                'tooltip' => 'tooltip value',
                'placeholder' => 'placeholder value',
            ],
        ],
    ],
]

// Esempio
[
    'notify' => [
        'mail' => [
            'button' => [
                'text' => 'Clicca Qui',
                'tooltip' => 'Clicca per procedere',
                'placeholder' => 'Inserisci testo...',
            ],
        ],
    ],
]
```

##### 2. Gestione Placeholder

```php
class TranslationPlaceholder
{
    public static function make(string $key, array $attributes = []): array
    {
        return [
            'key' => $key,
            'label' => trans("notify::mail.placeholders.{$key}.label"),
            'tooltip' => trans("notify::mail.placeholders.{$key}.tooltip"),
            'attributes' => $attributes,
        ];
    }
}

// Uso
$placeholders = [
    TranslationPlaceholder::make('name', ['required' => true]),
    TranslationPlaceholder::make('date', ['format' => 'd/m/Y']),
];
```

##### 3. Validazione Traduzioni

```php
class TranslationValidator
{
    public function validate(array $translations): array
    {
        $errors = [];

        foreach ($translations as $locale => $data) {
            // Verifica chiavi mancanti
            if (!$this->hasRequiredKeys($data)) {
                $errors[$locale][] = 'Chiavi richieste mancanti';
            }

            // Verifica placeholder
            if (!$this->hasValidPlaceholders($data)) {
                $errors[$locale][] = 'Placeholder non validi';
            }

            // Verifica lunghezza
            if (!$this->hasValidLength($data)) {
                $errors[$locale][] = 'Lunghezza non valida';
            }
        }

        return $errors;
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Traduzioni mancanti**
   - Verifica file di traduzione
   - Controlla namespace
   - Debug fallback

2. **Placeholder non funzionano**
   - Verifica sintassi
   - Controlla escape
   - Debug replace

3. **Cache traduzioni**
   - Pulisci cache
   - Ricarica traduzioni
   - Verifica locale

##### 2. Performance

1. **Caricamento lento**
   - Cache traduzioni
   - Lazy loading
   - Ottimizza query

2. **Memoria alta**
   - Limita traduzioni
   - Pulisci cache
   - Monitora uso

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Localization](https://laravel.com/project_docs/localization)
- [Laravel Lang](https://github.com/Laravel-Lang/lang)
- [Laravel Translation Manager](https://github.com/barryvdh/laravel-translation-manager)


<a id="email-wysiwyg-editor-2-cbdf1bbfe6"></a>

## Editor WYSIWYG per Email - il progetto

Fonte `email-wysiwyg-editor-2.md`

#### Panoramica

Implementazione di un editor WYSIWYG avanzato per la creazione e modifica dei template email in il progetto.

#### Caratteristiche

##### 1. Editor Base

```php
namespace Modules\Notify\Filament\Forms\Components;

use Filament\Forms\Components\Field;
use Livewire\Component;

class EmailEditor extends Field
{
    protected string $view = 'notify::forms.components.email-editor';

    public function setUp(): void
    {
        parent::setUp();

        $this->afterStateHydrated(function (EmailEditor $component, $state) {
            $component->state($state);
        });

        $this->dehydrateStateUsing(function ($state) {
            return $this->sanitizeHtml($state);
        });
    }

    protected function sanitizeHtml(string $html): string
    {
        return clean($html, [
            'HTML.Allowed' => 'h1,h2,h3,h4,h5,h6,b,strong,i,em,u,a[href],p,br,ul,ol,li,img[src|alt|width|height],table,thead,tbody,tr,td,th',
            'HTML.SafeIframe' => true,
            'URI.SafeIframeRegexp' => '%^(https?:)?//(www\.youtube(?:-nocookie)?\.com/embed/|player\.vimeo\.com/video/)%',
        ]);
    }
}
```

##### 2. Componenti Personalizzati

```php
namespace Modules\Notify\Filament\Forms\Components\Blocks;

class ButtonBlock extends Block
{
    public static function make(): static
    {
        return parent::make()
            ->schema([
                TextInput::make('text')
                    ->required()
                    ->label('Testo'),
                TextInput::make('url')
                    ->required()
                    ->url()
                    ->label('URL'),
                ColorPicker::make('color')
                    ->default('#000000')
                    ->label('Colore'),
            ])
            ->view('notify::forms.components.blocks.button');
    }
}

class ImageBlock extends Block
{
    public static function make(): static
    {
        return parent::make()
            ->schema([
                FileUpload::make('image')
                    ->required()
                    ->image()
                    ->label('Immagine'),
                TextInput::make('alt')
                    ->required()
                    ->label('Testo alternativo'),
            ])
            ->view('notify::forms.components.blocks.image');
    }
}
```

##### 3. Preview Live

```php
namespace Modules\Notify\Filament\Forms\Components;

class EmailPreview extends Field
{
    protected string $view = 'notify::forms.components.email-preview';

    public function setUp(): void
    {
        parent::setUp();

        $this->afterStateUpdated(function ($state) {
            $this->dispatch('preview-updated', [
                'html' => $this->renderPreview($state)
            ]);
        });
    }

    protected function renderPreview($state): string
    {
        return view('notify::mail.preview', [
            'content' => $state,
            'layout' => $this->getLayout(),
        ])->render();
    }
}
```

##### 4. Validazione

```php
namespace Modules\Notify\Rules;

class EmailTemplateRule implements Rule
{
    public function passes($attribute, $value): bool
    {
        // Verifica struttura HTML
        if (!$this->isValidHtml($value)) {
            return false;
        }

        // Verifica placeholder
        if (!$this->hasValidPlaceholders($value)) {
            return false;
        }

        // Verifica responsive
        if (!$this->isResponsive($value)) {
            return false;
        }

        return true;
    }

    protected function isValidHtml(string $html): bool
    {
        $dom = new \DOMDocument();
        return @$dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    }

    protected function hasValidPlaceholders(string $html): bool
    {
        preg_match_all('/\{\{\s*\$([a-zA-Z0-9_]+)\s*\}\}/', $html, $matches);
        
        foreach ($matches[1] as $placeholder) {
            if (!in_array($placeholder, $this->allowedPlaceholders)) {
                return false;
            }
        }

        return true;
    }

    protected function isResponsive(string $html): bool
    {
        return str_contains($html, '<meta name="viewport"') &&
               str_contains($html, '@media');
    }
}
```

##### 5. Gestione Assets

```php
namespace Modules\Notify\Services;

class EmailAssetManager
{
    public function uploadImage($file): string
    {
        $path = $file->store('email-assets', 'public');
        
        // Ottimizza immagine
        $this->optimizeImage($path);
        
        // Genera URL pubblico
        return Storage::url($path);
    }

    public function optimizeImage(string $path): void
    {
        $image = Image::make(storage_path("app/public/{$path}"));
        
        $image->resize(800, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        
        $image->save(null, 80);
    }
}
```

#### Integrazione con Filament

##### 1. Resource

```php
class MailTemplateResource extends XotBaseResource
{
    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                // Editor principale
                EmailEditor::make('html_template')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('preview', $this->renderPreview($state));
                    }),

                // Preview
                EmailPreview::make('preview')
                    ->columnSpanFull(),

                // Componenti disponibili
                Select::make('components')
                    ->multiple()
                    ->options([
                        'button' => 'Pulsante',
                        'image' => 'Immagine',
                        'divider' => 'Divisore',
                        'spacer' => 'Spaziatore',
                    ]),

                // Layout
                Select::make('layout')
                    ->options([
                        'default' => 'Default',
                        'sidebar' => 'Sidebar',
                        'centered' => 'Centrato',
                    ]),
            ])
        ]);
    }
}
```

##### 2. Actions

```php
class MailTemplateActions
{
    public static function make(): array
    {
        return [
            // Test invio
            Action::make('test')
                ->label('Test Email')
                ->icon('heroicon-o-paper-airplane')
                ->form([
                    TextInput::make('email')
                        ->email()
                        ->required(),
                ])
                ->action(function (array $data, MailTemplate $record) {
                    Mail::to($data['email'])
                        ->send(new TestMail($record));
                }),

            // Duplica template
            Action::make('duplicate')
                ->label('Duplica')
                ->icon('heroicon-o-document-duplicate')
                ->action(function (MailTemplate $record) {
                    $record->replicate()->save();
                }),

            // Esporta
            Action::make('export')
                ->label('Esporta')
                ->icon('heroicon-o-download')
                ->action(function (MailTemplate $record) {
                    return response()->streamDownload(function () use ($record) {
                        echo $record->html_template;
                    }, "template-{$record->id}.html");
                }),
        ];
    }
}
```

#### Best Practices

##### 1. Struttura HTML

```html
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <style>
        /* Stili base */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        /* Responsive */
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        {{ $content }}
    </div>
</body>
</html>
```

##### 2. Componenti Riutilizzabili

```php
// Button component
class ButtonComponent
{
    public static function render(string $text, string $url, string $color = '#000000'): string
    {
        return view('notify::mail.components.button', [
            'text' => $text,
            'url' => $url,
            'color' => $color,
        ])->render();
    }
}

// Image component
class ImageComponent
{
    public static function render(string $src, string $alt, int $width = 600): string
    {
        return view('notify::mail.components.image', [
            'src' => $src,
            'alt' => $alt,
            'width' => $width,
        ])->render();
    }
}
```

##### 3. Validazione Template

```php
class TemplateValidator
{
    public function validate(MailTemplate $template): array
    {
        $errors = [];

        // Verifica struttura
        if (!$this->validateStructure($template->html_template)) {
            $errors[] = 'Struttura HTML non valida';
        }

        // Verifica placeholder
        if (!$this->validatePlaceholders($template)) {
            $errors[] = 'Placeholder non validi';
        }

        // Verifica responsive
        if (!$this->validateResponsive($template->html_template)) {
            $errors[] = 'Template non responsive';
        }

        return $errors;
    }
}
```

#### Troubleshooting

##### 1. Problemi Comuni

1. **Editor non carica**
   - Verifica dipendenze JS
   - Controlla console errori
   - Verifica permessi file

2. **Preview non funziona**
   - Verifica stato live
   - Controlla renderizzazione
   - Debug template

3. **Validazione fallisce**
   - Controlla struttura HTML
   - Verifica placeholder
   - Debug regole

##### 2. Performance

1. **Editor lento**
   - Ottimizza JS
   - Riduci dipendenze
   - Usa lazy loading

2. **Preview lenta**
   - Cache preview
   - Ottimizza template
   - Riduci complessità

3. **Upload lento**
   - Compressi immagini
   - Usa CDN
   - Ottimizza storage

#### Collegamenti
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)
- [Mail Queue](../reference/raccolta-architettura.md#database-mail-queue-a1036394ee)

#### Vedi Anche
- [TinyMCE Documentation](https://www.tiny.cloud/docs)
- [CKEditor Documentation](https://ckeditor.com/docs)
- [Quill Documentation](https://quilljs.com/docs)


<a id="email-wysiwyg-editor-tests-2-c5892a6f5a"></a>

## Test Editor WYSIWYG Email - il progetto

Fonte `email-wysiwyg-editor-tests-2.md`

#### Test Unitari

##### 1. EmailEditor Component

```php
namespace Modules\Notify\Tests\Unit;

use Tests\TestCase;
use Modules\Notify\Filament\Forms\Components\EmailEditor;

class EmailEditorTest extends TestCase
{
    /** @test */
    public function it_sanitizes_html_input()
    {
        $editor = new EmailEditor('html_template');
        
        $dirtyHtml = '<script>alert("xss")</script><p>Test</p>';
        $cleanHtml = $editor->sanitizeHtml($dirtyHtml);
        
        $this->assertStringNotContainsString('<script>', $cleanHtml);
        $this->assertStringContainsString('<p>Test</p>', $cleanHtml);
    }

    /** @test */
    public function it_handles_state_hydration()
    {
        $editor = new EmailEditor('html_template');
        $state = '<p>Test</p>';
        
        $editor->state($state);
        
        $this->assertEquals($state, $editor->getState());
    }
}
```

##### 2. Block Components

```php
namespace Modules\Notify\Tests\Unit;

use Tests\TestCase;
use Modules\Notify\Filament\Forms\Components\Blocks\ButtonBlock;
use Modules\Notify\Filament\Forms\Components\Blocks\ImageBlock;

class BlockComponentsTest extends TestCase
{
    /** @test */
    public function button_block_validates_required_fields()
    {
        $block = ButtonBlock::make();
        
        $this->assertTrue($block->getSchema()->get('text')->isRequired());
        $this->assertTrue($block->getSchema()->get('url')->isRequired());
    }

    /** @test */
    public function image_block_validates_file_upload()
    {
        $block = ImageBlock::make();
        
        $this->assertTrue($block->getSchema()->get('image')->isRequired());
        $this->assertTrue($block->getSchema()->get('image')->isImage());
    }
}
```

#### Test Feature

##### 1. Editor Integration

```php
namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Livewire\Livewire;
use Modules\Notify\Filament\Resources\MailTemplateResource;

class EditorIntegrationTest extends TestCase
{
    /** @test */
    public function it_updates_preview_on_content_change()
    {
        Livewire::test(MailTemplateResource::class)
            ->set('html_template', '<p>Test</p>')
            ->assertSet('preview', function ($preview) {
                return str_contains($preview, '<p>Test</p>');
            });
    }

    /** @test */
    public function it_validates_template_structure()
    {
        Livewire::test(MailTemplateResource::class)
            ->set('html_template', '<invalid>')
            ->call('save')
            ->assertHasErrors(['html_template']);
    }
}
```

##### 2. Component Actions

```php
namespace Modules\Notify\Tests\Feature;

use Tests\TestCase;
use Livewire\Livewire;
use Modules\Notify\Models\MailTemplate;

class ComponentActionsTest extends TestCase
{
    /** @test */
    public function it_sends_test_email()
    {
        $template = MailTemplate::factory()->create();
        
        Livewire::test(MailTemplateResource::class)
            ->call('test', [
                'email' => 'test@example.com',
                'template_id' => $template->id
            ])
            ->assertEmitted('test-email-sent');
    }

    /** @test */
    public function it_duplicates_template()
    {
        $template = MailTemplate::factory()->create();
        
        Livewire::test(MailTemplateResource::class)
            ->call('duplicate', $template->id)
            ->assertEmitted('template-duplicated');
            
        $this->assertDatabaseCount('mail_templates', 2);
    }
}
```

#### Test Browser

##### 1. Editor UI

```php
namespace Modules\Notify\Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;

class EditorUITest extends DuskTestCase
{
    /** @test */
    public function it_renders_editor_interface()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/mail-templates/create')
                ->assertSee('Editor')
                ->assertSee('Preview')
                ->assertSee('Components');
        });
    }

    /** @test */
    public function it_handles_drag_and_drop()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/mail-templates/create')
                ->drag('.component-button', '.editor-content')
                ->assertSee('Button Component');
        });
    }
}
```

##### 2. Preview Functionality

```php
namespace Modules\Notify\Tests\Browser;

use Tests\DuskTestCase;
use Laravel\Dusk\Browser;

class PreviewTest extends DuskTestCase
{
    /** @test */
    public function it_updates_preview_in_real_time()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/mail-templates/create')
                ->type('@editor', '<p>Test</p>')
                ->assertSeeIn('@preview', 'Test');
        });
    }

    /** @test */
    public function it_shows_mobile_preview()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/mail-templates/create')
                ->click('@mobile-preview')
                ->assertSee('Mobile Preview');
        });
    }
}
```

#### Test Performance

##### 1. Editor Performance

```php
namespace Modules\Notify\Tests\Performance;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class EditorPerformanceTest extends TestCase
{
    /** @test */
    public function it_handles_large_templates()
    {
        $start = microtime(true);
        
        $editor = new EmailEditor('html_template');
        $editor->state($this->getLargeTemplate());
        
        $time = microtime(true) - $start;
        
        $this->assertLessThan(1.0, $time);
    }

    /** @test */
    public function it_optimizes_image_uploads()
    {
        $start = microtime(true);
        
        $manager = new EmailAssetManager();
        $manager->uploadImage($this->getLargeImage());
        
        $time = microtime(true) - $start;
        
        $this->assertLessThan(2.0, $time);
    }
}
```

##### 2. Preview Performance

```php
namespace Modules\Notify\Tests\Performance;

use Tests\TestCase;
use Illuminate\Support\Facades\Cache;

class PreviewPerformanceTest extends TestCase
{
    /** @test */
    public function it_caches_preview_rendering()
    {
        $start = microtime(true);
        
        $preview = new EmailPreview('preview');
        $preview->renderPreview($this->getTemplate());
        
        $time = microtime(true) - $start;
        
        $this->assertLessThan(0.5, $time);
        $this->assertTrue(Cache::has('preview_' . md5($this->getTemplate())));
    }
}
```

#### Test Security

##### 1. XSS Prevention

```php
namespace Modules\Notify\Tests\Security;

use Tests\TestCase;

class XSSPreventionTest extends TestCase
{
    /** @test */
    public function it_prevents_xss_attacks()
    {
        $editor = new EmailEditor('html_template');
        
        $maliciousInput = [
            '<script>alert("xss")</script>',
            '<img src="x" onerror="alert(\'xss\')">',
            '<a href="javascript:alert(\'xss\')">Click</a>'
        ];
        
        foreach ($maliciousInput as $input) {
            $clean = $editor->sanitizeHtml($input);
            $this->assertStringNotContainsString('script', $clean);
            $this->assertStringNotContainsString('javascript:', $clean);
        }
    }
}
```

##### 2. File Upload Security

```php
namespace Modules\Notify\Tests\Security;

use Tests\TestCase;
use Illuminate\Http\UploadedFile;

class FileUploadSecurityTest extends TestCase
{
    /** @test */
    public function it_validates_uploaded_files()
    {
        $manager = new EmailAssetManager();
        
        $invalidFiles = [
            UploadedFile::fake()->create('test.exe', 100),
            UploadedFile::fake()->create('test.php', 100),
            UploadedFile::fake()->image('test.jpg')->size(10000)
        ];
        
        foreach ($invalidFiles as $file) {
            $this->expectException(\Exception::class);
            $manager->uploadImage($file);
        }
    }
}
```

#### Collegamenti
- [Editor WYSIWYG](../reference/raccolta-funzionalita.md#email-wysiwyg-editor-db0a875f8b)
- [Database Mail System](../reference/raccolta-architettura.md#database-mail-system-3365cd9b5f)
- [Email Plugins Analysis](../reference/raccolta-funzionalita.md#email-plugins-analysis-384773c9e3)

#### Vedi Anche
- [Laravel Testing Documentation](https://laravel.com/project_docs/testing)
- [Dusk Documentation](https://laravel.com/project_docs/dusk)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)


<a id="error-mailer-2-9395ba3013"></a>

## Error Mailer System

Fonte `error-mailer-2.md`

#### Panoramica

Sistema integrato per la gestione e notifica degli errori dell'applicazione che combina:
- Notifiche email immediate
- Notifiche Discord/Slack
- Interfaccia di gestione Filament
- Logging dettagliato
- Dashboard di monitoraggio
- Sistema di rate limiting
- Cleanup automatico

#### Architettura

##### Models

```php
class ErrorLog extends Model
{
    protected $fillable = [
        'message',
        'code',
        'file',
        'line',
        'trace',
        'request_method',
        'request_url',
        'request_data',
        'user_id',
        'user_type',
        'environment',
        'server_data',
        'status',
        'notified_at',
        'resolved_at',
        'resolution_notes'
    ];

    protected $casts = [
        'trace' => 'array',
        'request_data' => 'array',
        'server_data' => 'array',
        'notified_at' => 'datetime',
        'resolved_at' => 'datetime'
    ];

    public function user(): MorphTo
    {
        return $this->morphTo();
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(ErrorNotification::class);
    }
}

class ErrorNotification extends Model
{
    protected $fillable = [
        'error_log_id',
        'type', // email, discord, slack
        'recipient',
        'status',
        'error',
        'sent_at'
    ];

    protected $casts = [
        'sent_at' => 'datetime'
    ];

    public function errorLog(): BelongsTo
    {
        return $this->belongsTo(ErrorLog::class);
    }
}
```

##### Services

```php
class ErrorMailerService
{
    public function __construct(
        private ErrorLogRepository $repository,
        private NotificationService $notifier,
        private RateLimiter $limiter
    ) {}

    public function handle(\Throwable $exception): void
    {
        // Crea il log dell'errore
        $errorLog = $this->repository->create([
            'message' => $exception->getMessage(),
            'code' => $exception->getCode(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'request_method' => request()->method(),
            'request_url' => request()->fullUrl(),
            'request_data' => request()->all(),
            'user_id' => auth()->id(),
            'user_type' => auth()->user()?->getMorphClass(),
            'environment' => app()->environment(),
            'server_data' => request()->server(),
            'status' => 'new'
        ]);

        // Verifica rate limiting
        if ($this->limiter->tooManyAttempts($errorLog->signature, 10)) {
            return;
        }

        // Invia notifiche
        $this->notifier->sendNotifications($errorLog);
    }
}

class NotificationService
{
    public function sendNotifications(ErrorLog $error): void
    {
        // Email
        if ($this->shouldSendEmail($error)) {
            $this->sendEmailNotification($error);
        }

        // Discord
        if ($this->shouldSendDiscord($error)) {
            $this->sendDiscordNotification($error);
        }

        // Slack
        if ($this->shouldSendSlack($error)) {
            $this->sendSlackNotification($error);
        }
    }

    private function shouldSendEmail(ErrorLog $error): bool
    {
        return config('error-mailer.notifications.email.enabled') &&
            !$this->isDuplicate($error, 'email');
    }

    private function sendEmailNotification(ErrorLog $error): void
    {
        $notification = new ErrorEmailNotification($error);
        
        foreach (config('error-mailer.notifications.email.recipients') as $recipient) {
            Mail::to($recipient)->queue($notification);
        }

        $error->notifications()->create([
            'type' => 'email',
            'recipient' => implode(',', config('error-mailer.notifications.email.recipients')),
            'status' => 'sent',
            'sent_at' => now()
        ]);
    }
}
```

##### Filament Resources

```php
class ErrorLogResource extends Resource
{
    protected static ?string $model = ErrorLog::class;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Card::make()->schema([
                TextInput::make('message')
                    ->label('Messaggio Errore')
                    ->disabled(),
                    
                TextInput::make('file')
                    ->label('File')
                    ->disabled(),
                    
                TextInput::make('line')
                    ->label('Linea')
                    ->disabled(),
                    
                CodeEditor::make('trace')
                    ->label('Stack Trace')
                    ->language('json')
                    ->disabled()
                    ->columnSpanFull(),
                    
                TextInput::make('request_url')
                    ->label('URL Richiesta')
                    ->disabled(),
                    
                TextInput::make('request_method')
                    ->label('Metodo Richiesta')
                    ->disabled(),
                    
                CodeEditor::make('request_data')
                    ->label('Dati Richiesta')
                    ->language('json')
                    ->disabled()
                    ->columnSpanFull(),
                    
                Select::make('status')
                    ->label('Stato')
                    ->options([
                        'new' => 'Nuovo',
                        'in_progress' => 'In Lavorazione',
                        'resolved' => 'Risolto',
                        'ignored' => 'Ignorato'
                    ])
                    ->required(),
                    
                Textarea::make('resolution_notes')
                    ->label('Note Risoluzione')
                    ->visible(fn ($record) => $record->status === 'resolved'),
            ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('message')
                    ->label('Messaggio')
                    ->searchable()
                    ->limit(50),
                    
                TextColumn::make('file')
                    ->label('File')
                    ->searchable(),
                    
                TextColumn::make('line')
                    ->label('Linea'),
                    
                TextColumn::make('environment')
                    ->label('Ambiente'),
                    
                BadgeColumn::make('status')
                    ->label('Stato')
                    ->colors([
                        'danger' => 'new',
                        'warning' => 'in_progress',
                        'success' => 'resolved',
                        'secondary' => 'ignored',
                    ]),
                    
                TextColumn::make('created_at')
                    ->label('Data')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'new' => 'Nuovo',
                        'in_progress' => 'In Lavorazione',
                        'resolved' => 'Risolto',
                        'ignored' => 'Ignorato'
                    ]),
                    
                SelectFilter::make('environment')
                    ->options([
                        'local' => 'Local',
                        'staging' => 'Staging',
                        'production' => 'Production'
                    ])
            ])
            ->actions([
                Action::make('resolve')
                    ->label('Risolvi')
                    ->icon('heroicon-o-check')
                    ->action(fn ($record) => $record->update([
                        'status' => 'resolved',
                        'resolved_at' => now()
                    ]))
                    ->requiresConfirmation(),
                    
                Action::make('ignore')
                    ->label('Ignora')
                    ->icon('heroicon-o-x-mark')
                    ->action(fn ($record) => $record->update([
                        'status' => 'ignored'
                    ]))
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                BulkAction::make('resolve')
                    ->label('Risolvi Selezionati')
                    ->action(fn ($records) => $records->each->update([
                        'status' => 'resolved',
                        'resolved_at' => now()
                    ]))
                    ->requiresConfirmation(),
                    
                BulkAction::make('ignore')
                    ->label('Ignora Selezionati')
                    ->action(fn ($records) => $records->each->update([
                        'status' => 'ignored'
                    ]))
                    ->requiresConfirmation(),
            ]);
    }
}
```

##### Widgets

```php
class ErrorStatsWidget extends Widget
{
    protected static string $view = 'notify::widgets.error-stats';
    
    protected int|string|array $columnSpan = 2;

    public function getStats(): array
    {
        return [
            'total' => ErrorLog::count(),
            'unresolved' => ErrorLog::whereNotIn('status', ['resolved', 'ignored'])->count(),
            'today' => ErrorLog::whereDate('created_at', today())->count(),
            'this_week' => ErrorLog::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count(),
        ];
    }
}

class ErrorChartWidget extends Widget
{
    protected static string $view = 'notify::widgets.error-chart';
    
    protected int|string|array $columnSpan = 'full';

    public function getData(): array
    {
        return ErrorLog::query()
            ->whereBetween('created_at', [
                now()->subDays(30),
                now()
            ])
            ->groupBy('date')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->get()
            ->pluck('count', 'date')
            ->toArray();
    }
}
```

#### Configurazione

```php
return [
    'notifications' => [
        'email' => [
            'enabled' => env('ERROR_MAILER_EMAIL_ENABLED', true),
            'recipients' => explode(',', env('ERROR_MAILER_EMAIL_RECIPIENTS')),
            'cooldown' => env('ERROR_MAILER_EMAIL_COOLDOWN', 10), // minuti
        ],
        
        'discord' => [
            'enabled' => env('ERROR_MAILER_DISCORD_ENABLED', false),
            'webhook' => env('ERROR_MAILER_DISCORD_WEBHOOK'),
            'cooldown' => env('ERROR_MAILER_DISCORD_COOLDOWN', 10),
        ],
        
        'slack' => [
            'enabled' => env('ERROR_MAILER_SLACK_ENABLED', false),
            'webhook' => env('ERROR_MAILER_SLACK_WEBHOOK'),
            'cooldown' => env('ERROR_MAILER_SLACK_COOLDOWN', 10),
        ]
    ],
    
    'environments' => [
        'enabled' => explode(',', env('ERROR_MAILER_ENVIRONMENTS', 'production')),
    ],
    
    'cleanup' => [
        'enabled' => env('ERROR_MAILER_CLEANUP_ENABLED', true),
        'older_than_days' => env('ERROR_MAILER_CLEANUP_DAYS', 30),
    ],
    
    'rate_limiting' => [
        'enabled' => env('ERROR_MAILER_RATE_LIMITING_ENABLED', true),
        'max_attempts' => env('ERROR_MAILER_RATE_LIMITING_MAX_ATTEMPTS', 10),
        'decay_minutes' => env('ERROR_MAILER_RATE_LIMITING_DECAY_MINUTES', 1),
    ],
];
```

#### Miglioramenti

1. **Dashboard Avanzata**
   - Widget statistiche errori
   - Grafici trend errori
   - Filtri avanzati
   - Export dati

2. **Notifiche Multiple**
   - Email
   - Discord
   - Slack
   - Webhook personalizzati

3. **Rate Limiting**
   - Cooldown per tipo di errore
   - Raggruppamento errori simili
   - Prevenzione spam

4. **Gestione Errori**
   - Workflow di risoluzione
   - Note e commenti
   - Assegnazione a sviluppatori
   - Tracking tempo risoluzione

5. **Cleanup Automatico**
   - Pulizia errori vecchi
   - Archivio errori risolti
   - Backup automatico

6. **Integrazione IDE**
   - Link diretti al codice
   - Stack trace interattivo
   - Suggerimenti risoluzione

#### Vedi Anche

- [Laravel Exceptions](https://laravel.com/project_docs/errors)
- [Filament Forms](https://filamentphp.com/project_docs/forms)
- [Discord Webhooks](https://discord.com/developers/project_docs/resources/webhook)
- [Slack Webhooks](https://api.slack.com/messaging/webhooks)


<a id="filament-template-conventions-2-160d076b2a"></a>

## Convenzioni per Template Blade di Filament

Fonte `filament-template-conventions-2.md`

#### Struttura Standard dei Template di Pagina

Ogni template di pagina Filament  **DEVE** seguire questa struttura standardizzata per garantire coerenza nell'interfaccia utente e nelle funzionalità.

#### Elementi Obbligatori

Ogni template di pagina Filament deve includere:

1. **Tag radice**: `<x-filament-panels::page>`
2. **Sezione principale**: `<x-filament::section>`
3. **Tre slot** all'interno della sezione:
   - `heading`: Titolo della pagina
   - `description`: Breve descrizione della funzionalità della pagina
   - `footer`: Pulsanti di azione o altre funzionalità di navigazione

#### Esempio Completo e Corretto

```blade
<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Test Invio [Tipo di Messaggio]
        </x-slot>

        <x-slot name="description">
            Utilizza questo form per testare l'invio di [tipo di messaggio] tramite diversi provider.
        </x-slot>

        {{ $this->nomeForm }}

        <x-slot name="footer">
            <div class="flex items-center justify-end gap-x-3">
                <x-filament::button wire:click="methodName" type="submit" color="primary">
                    Invia [Tipo di Messaggio]
                </x-filament::button>
            </div>
        </x-slot>
    </x-filament::section>
</x-filament-panels::page>
```

#### Elementi Opzionali ma Consigliati

1. **Indicatore di caricamento**:
   ```blade
   <x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="methodName"/>
   ```

2. **Gestione degli errori**:
   ```blade
   {{ $error_message ?? '--' }}
   ```

#### Rischi di Non Conformità

Non seguire queste convenzioni può portare a:

1. **Inconsistenza UI**: Esperienza utente incoerente tra le diverse pagine
2. **Funzionalità mancanti**: Elementi obbligatori come i pulsanti di azione potrebbero essere assenti
3. **Accessibilità ridotta**: Mancanza di descrizioni può impattare l'accessibilità
4. **Manutenibilità difficoltosa**: Strutture non standard sono più difficili da mantenere

#### Verifica di Conformità

Per verificare che tutti i template seguano queste convenzioni:

```bash
grep -L "name=\"description\"" /var/www/html/saluteora/laravel/Modules/*/resources/views/filament/pages/*.blade.php
grep -L "name=\"footer\"" /var/www/html/saluteora/laravel/Modules/*/resources/views/filament/pages/*.blade.php
```

#### Riferimenti

- [Filament UI Components](https://filamentphp.com/docs/panels/components)
- [Laravel Blade Templates](https://laravel.com/docs/blade)
- [Accessibilità Web](https://www.w3.org/WAI/fundamentals/accessibility-intro/)


<a id="mail-layouts-guide-1-c445b28f53"></a>

## Guida ai Layout Email nel Modulo Notify

Fonte `mail-layouts-guide-1.md`

#### Introduzione

Questo documento descrive i layout di email disponibili nella directory `resources/mail-layouts` del modulo Notify di <nome progetto>. Questi layout sono progettati per essere compatibili con la maggior parte dei client email e forniscono una base solida per tutte le email transazionali dell'applicazione.

#### Struttura dei Layout

Il modulo Notify contiene quattro layout email principali:

```
resources/mail-layouts/
├── default.html       # Layout base con header, content e footer
├── main.html          # Layout alternativo con design semplificato
├── marketing.html     # Layout ottimizzato per comunicazioni marketing
└── notification.html  # Layout specifico per notifiche di sistema
```

#### Caratteristiche dei Layout

##### Layout Default (`default.html`)

Il layout predefinito include:
- Header con logo dell'applicazione
- Contenitore principale per il contenuto dell'email
- Footer con copyright e disclaimer
- Stili CSS inline per massima compatibilità
- Design responsive con media queries

##### Layout Main (`main.html`)

Versione minimalista del layout default con:
- Design più essenziale
- Meno elementi grafici
- Ottimizzato per messaggi diretti e concisi

##### Layout Marketing (`marketing.html`)

Specializzato per comunicazioni marketing:
- Supporto per immagini di intestazione di grandi dimensioni
- Sezioni per contenuti multipli
- Call-to-action ben evidenziate
- Design accattivante

##### Layout Notification (`notification.html`)

Ottimizzato per notifiche di sistema:
- Design compatto
- Enfasi su messaggi di stato
- Icone per differenziare tipi di notifica
- Visualizzazione ottimizzata anche su dispositivi mobile

#### Utilizzo dei Layout

I layout possono essere utilizzati in due modi principali:

##### 1. Con Blade Templates

```php
// In un Mailable Laravel
public function build()
{
    return $this->view('notify::emails.welcome')
                ->subject('Benvenuto in '.config('app.name'));
}

// Nel template welcome.blade.php
@extends('notify::emails.layouts.default')

@section('content')
    <h2>Benvenuto, {{ $user->name }}!</h2>
    <p>Grazie per esserti registrato.</p>
    <a href="{{ $activationUrl }}" class="button">Attiva il tuo account</a>
@endsection
```

##### 2. Con Spatie Mail Templates

```php
// Nel modello MailTemplate
use Spatie\MailTemplates\MailTemplate as SpatieMailTemplate;

class MailTemplate extends SpatieMailTemplate
{
    // ...

    public function getHtmlLayout(): string
    {
        // Recupera il layout in base al tipo di email
        $layout = 'default';
        if ($this->isMarketing()) {
            $layout = 'marketing';
        } elseif ($this->isNotification()) {
            $layout = 'notification';
        }

        return file_get_contents(module_path('Notify', "resources/mail-layouts/{$layout}.html"));
    }
}
```

#### Personalizzazione

##### Variabili Supportate

I layout supportano le seguenti variabili Blade:

- `$subject` - L'oggetto dell'email
- `$content` - Il contenuto principale dell'email
- `config('app.name')` - Nome dell'applicazione
- `asset('images/logo.png')` - Percorso al logo
- `date('Y')` - Anno corrente per il copyright

##### Modifica dei CSS

I CSS sono definiti inline all'interno di ciascun layout per massimizzare la compatibilità. Per modificare lo stile:

1. Individua la sezione `<style>` nel file di layout
2. Modifica le regole CSS esistenti o aggiungi nuove regole
3. Testa il risultato su diversi client email

#### Best Practices

1. **Test Cross-Client** - Testa sempre su diversi client email (Gmail, Outlook, Apple Mail)
2. **Ottimizzazione Immagini** - Utilizza immagini ottimizzate e specifica dimensioni
3. **Design Responsivo** - Mantieni la struttura responsive per visualizzazione mobile
4. **Lunghezza Email** - Mantieni le email concise e focalizzate
5. **Accessibilità** - Assicurati che colori e contrasto siano accessibili

#### Integrazione con MailPace

I layout attuali sono compatibili con l'approccio utilizzato da [mailpace/templates](https://github.com/mailpace/templates). Vedere [mailpace-templates-integration-2.md](../../mail-templates/mailpace-templates-integration-2.md) per dettagli sull'integrazione.

#### Riferimenti

- [Laravel Mail Documentation](https://laravel.com/docs/mail)
- [Spatie Email Documentation](#spatie-email-usage-guide-2-966efe26d1)
- [Email Best Practices](../../mail-templates/email-best-practices-2.md)
- [HTML Email Compatibility Guide](../../mail-templates/html-email-compatibility-2.md)


<a id="mail-template-migration-guide-1-baeb863535"></a>

## Guida alla Migrazione di MailTemplate

Fonte `mail-template-migration-guide-1.md`

#### Panoramica

Questo documento descrive l'implementazione del campo `slug` nella tabella `mail_templates` e fornisce linee guida per seguire i pattern di migrazione corretti nel modulo Notify.

#### Struttura della Migrazione

Il file di migrazione principale per la tabella `mail_templates` è:
```
Modules/Notify/database/migrations/2018_10_10_000002_create_mail_templates_table.php
```

Questo file è implementato usando `XotBaseMigration`, che utilizza un pattern evolutivo che differisce dalle migrazioni standard di Laravel.

#### Il Pattern XotBaseMigration

Con il pattern `XotBaseMigration`, tutte le modifiche alla struttura di una tabella sono contenute in un **unico file di migrazione** che evolve nel tempo. Questo approccio:

1. Evita la proliferazione di file di migrazione separati
2. Mantiene la coerenza dello schema
3. Semplifica rollback e aggiornamenti
4. Facilita la comprensione della struttura completa di una tabella

##### Struttura Corretta

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class () extends XotBaseMigration {
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                // Definizione completa della tabella per nuove installazioni
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('mailable');
                // Altri campi...
            }
        );

        // -- UPDATE --
        $this->tableUpdate(
            function (Blueprint $table): void {
                // Modifiche per installazioni esistenti, con controlli
                if (!$this->hasColumn('slug')) {
                    $table->string('slug')->unique()->after('mailable');
                }
                // Altri aggiornamenti...
            }
        );
    }
};
```

#### Implementazione del Campo `slug`

##### Migrazione

Il campo `slug` è stato implementato correttamente nella migrazione originale:

```php
// In tableCreate (per nuove installazioni)
$table->string('slug')->unique();

// In tableUpdate (per installazioni esistenti)
if (!$this->hasColumn('slug')) {
    $table->string('slug')->unique()->after('mailable');
}
```

##### Modello

Nel modello `MailTemplate`, il campo `slug` è stato aggiunto ai campi compilabili:

```php
protected $fillable = [
    'name',
    'slug',
    'mailable',
    'subject',
    'html_template',
    'text_template',
    'version',
];
```

#### Motivi dell'Implementazione del Campo `slug`

1. **Identificazione Semplificata**: Fornisce un identificatore leggibile per i template
2. **Ricerca Efficiente**: Permette di recuperare template in modo più intuitivo
3. **Coerenza nei Riferimenti**: Facilita il riferimento ai template nel codice
4. **Stabilità**: I riferimenti basati su slug sono più stabili nel tempo

#### Procedura Corretta per Future Modifiche

Quando è necessario modificare lo schema della tabella `mail_templates`:

1. ✅ **Modificare il file di migrazione esistente** (`2018_10_10_000002_create_mail_templates_table.php`)
2. ✅ **Aggiungere il campo sia in `tableCreate` che in `tableUpdate`**
3. ✅ **Verificare l'esistenza della colonna** prima di aggiungerla in `tableUpdate`
4. ❌ **NON creare un nuovo file di migrazione** per modificare questa tabella

##### Esempio di Aggiunta Corretta

```php
// In tableCreate
$table->string('nuovo_campo')->nullable();

// In tableUpdate
if (!$this->hasColumn('nuovo_campo')) {
    $table->string('nuovo_campo')->nullable()->after('campo_esistente');
}
```

#### Documentazione Correlata

Per una comprensione completa, consultare anche:

- [Struttura della Migrazione](../../mail-templates/migration-structure-2.md) - Dettagli sulla struttura di migrazione
- [Implementazione del Campo Slug](../../mail-templates/slug-field-implementation-2.md) - Guida completa all'implementazione e utilizzo del campo slug
- [Spatie Email Usage Guide](#spatie-email-usage-guide-2-966efe26d1) - Come utilizzare SpatieEmail con i template

#### Vantaggi del Pattern XotBaseMigration

1. **Coesione**: Tutta la struttura di una tabella è definita in un unico file
2. **Tracciabilità**: È più facile vedere l'evoluzione completa di una tabella
3. **Prevenzione di Conflitti**: Evita problemi di ordine di esecuzione delle migrazioni
4. **Manutenibilità**: Semplifica rollback e aggiornamenti

#### Conclusione

Seguire il pattern di migrazione `XotBaseMigration` è essenziale per mantenere la coerenza in tutto il progetto. L'implementazione del campo `slug` nella tabella `mail_templates` dimostra l'applicazione corretta di questo pattern e offre numerosi vantaggi per l'usabilità del sistema di template email.


<a id="mail-template-slug-implementation-2-a2aa890fab"></a>

## Implementazione del Campo Slug in MailTemplate

Fonte `mail-template-slug-implementation-2.md`

#### Collegamenti correlati

- [README del modulo Notify](../../README.md)
- [Guida all'utilizzo di SpatieEmail](#spatie-email-usage-guide-2-966efe26d1)
- [Documentazione Template Email](#email-templates-2-6097cf1611)
- [Documentazione Root](../../../../../../docs/collegamenti-documentazione.md)

#### Approccio Corretto per l'Implementazione

L'implementazione del campo `slug` nel modello `MailTemplate` deve seguire l'architettura delle migrazioni del progetto, utilizzando il pattern `XotBaseMigration` e il metodo `tableUpdate()`.

##### Modificare la Migrazione Esistente

Il modo corretto per aggiungere il campo `slug` è modificare il file di migrazione esistente `/Modules/Notify/database/migrations/2018_10_10_000001_create_mail_templates_table.php`:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
// ----- bases ----
use Modules\Xot\Database\Migrations\XotBaseMigration;

/*
 * Class CreateThemesTable.
 */
return new class () extends XotBaseMigration {
    // use XotBaseMigrationTrait;
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // -- CREATE --
        $this->tableCreate(
            function (Blueprint $table): void {
                $table->increments('id');
                $table->string('mailable');
                $table->string('slug')->nullable()->index(); // Aggiunto il campo slug
                $table->json('subject')->nullable();
                $table->json('html_template')->nullable();
                $table->json('text_template')->nullable();
            }
        );

         // -- UPDATE --
         $this->tableUpdate(
            function (Blueprint $table): void {
                if(in_array($this->getColumnType('subject'),['text'])){
                    $table->json('subject')->nullable()->change();
                }
                if(in_array($this->getColumnType('html_template'),['text'])){
                    $table->json('html_template')->nullable()->change();
                }
                if(in_array($this->getColumnType('text_template'),['text'])){
                    $table->json('text_template')->nullable()->change();
                }
                
                // Aggiungere il campo slug se non esiste già
                if(!$this->hasColumn('slug')){
                    $table->string('slug')->nullable()->after('mailable')->index();
                }
                
                $this->updateTimestamps(table: $table, hasSoftDeletes: true);
            }
        );
    }
};
```

##### Vantaggi di Questo Approccio

1. **Consistenza**: Mantiene la coerenza con l'architettura del progetto
2. **Manutenibilità**: Tutta la struttura della tabella è definita in un unico file
3. **Semplicità**: Meno file di migrazione da gestire
4. **Affidabilità**: Riduce le probabilità di conflitti tra migrazioni

#### Implementazione nel Modello

Il modello `MailTemplate` deve essere aggiornato per supportare completamente il campo `slug`:

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Models;

use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MailTemplates\Interfaces\MailTemplateInterface;
use Spatie\MailTemplates\Models\MailTemplate as SpatieMailTemplate;

/**
 * @property int $id
 * @property string $mailable
 * @property string|null $slug
 * @property string|null $subject
 * @property string $html_template
 * @property string|null $text_template
 * @property int $version
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Modules\Notify\Models\MailTemplateVersion> $versions
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Modules\Notify\Models\MailTemplateLog> $logs
 */
class MailTemplate extends SpatieMailTemplate implements MailTemplateInterface
{
    use HasTranslations;
    
    /** @var string */
    protected $connection = 'notify';

    /** @var list<string> */
    public array $translatable = ['subject', 'html_template', 'text_template'];

    /** @var list<string> */
    protected $fillable = [
        'mailable',
        'slug',
        'subject',
        'html_template',
        'text_template',
        'version',
    ];
    
    /**
     * Boot del modello per garantire l'impostazione dello slug.
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            // Genera automaticamente uno slug se non fornito
            if (empty($model->slug) && !empty($model->mailable)) {
                $mailableClass = class_basename($model->mailable);
                $model->slug = Str::slug($mailableClass);
            }
        });
    }
    
    /**
     * Trova un template per slug.
     *
     * @param string $slug Lo slug del template
     * @return self|null Il template trovato o null
     */
    public static function findBySlug(string $slug): ?self
    {
        return static::where('slug', $slug)->first();
    }
}
```

#### Aggiornamento della Classe SpatieEmail

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Emails;

use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Models\MailTemplate;
use Spatie\MailTemplates\TemplateMailable;

/**
 * @see https://github.com/spatie/laravel-database-mail-templates
 */
class SpatieEmail extends TemplateMailable
{
    // Use our custom mail template model
    protected static $templateModelClass = MailTemplate::class;
    
    // Slug per identificare il template
    protected static ?string $templateSlug = null;

    public function __construct(Model $record, ?string $slug = null)
    {
        $data = $record->toArray();
        $this->setAdditionalData($data);
        
        if ($slug !== null) {
            static::$templateSlug = $slug;
        }
    }
    
    /**
     * Override per recuperare il template tramite slug quando specificato.
     */
    protected function getTemplateModel(): ?Model
    {
        if (static::$templateSlug !== null) {
            $mailTemplate = MailTemplate::findBySlug(static::$templateSlug);
            
            if ($mailTemplate) {
                return $mailTemplate;
            }
        }
        
        return parent::getTemplateModel();
    }
    
    public function getHtmlLayout(): string
    {
        return '<header>Site name!</header>{{{ body }}}<footer>Copyright 2018</footer>';
    }
}
```

#### Raccomandazioni per l'Implementazione

1. **Aggiornare la migrazione esistente** senza creare nuovi file
2. **Aggiungere metodi di supporto** nel modello per lavorare con lo slug
3. **Modificare SpatieEmail** per supportare l'identificazione tramite slug
4. **Mantenere la retrocompatibilità** per assicurare che il codice esistente continui a funzionare

#### Conclusione

L'implementazione del campo `slug` nel sistema di templating delle email offrirà maggiore flessibilità e manutenibilità, mantenendo al contempo la coerenza con l'architettura del progetto. Seguendo l'approccio di `XotBaseMigration`, tutte le modifiche allo schema devono essere applicate modificando il file di migrazione esistente piuttosto che creando nuovi file di migrazione separati.


<a id="mail-template-slug-proposal-2-cc4602524f"></a>

## Proposta: Implementazione Campo Slug nei Template Email

Fonte `mail-template-slug-proposal-2.md`

#### Collegamenti correlati

- [README del modulo Notify](../../README.md)
- [Guida all'utilizzo di SpatieEmail](#spatie-email-usage-guide-2-966efe26d1)
- [Documentazione Template Email](#email-templates-2-6097cf1611)
- [Documentazione Root](../../../../../../docs/collegamenti-documentazione.md)

#### Panoramica

Questa proposta riguarda l'implementazione completa del campo `slug` nei template email del modulo Notify. L'obiettivo è migliorare la flessibilità e la manutenibilità del sistema di template email.

#### Stato attuale

Attualmente, il sistema di template email identifica i template utilizzando la classe Mailable specificata nel campo `mailable`. Questo approccio presenta alcune limitazioni:

1. Le modifiche al namespace delle classi Mailable possono invalidare i riferimenti ai template
2. Non è possibile avere template multipli per la stessa classe Mailable
3. Il campo `mailable` è una stringa che rappresenta un nome di classe, che è difficile da gestire per gli amministratori

Il campo `slug` è già presente nei campi `$fillable` del modello `MailTemplate`, ma:
- Non è definito nella migrazione del database
- Non è utilizzato attivamente nel sistema
- Non è implementato nella classe `SpatieEmail`

#### Implementazione proposta

##### 1. Migrazione per aggiungere il campo slug

Creare una nuova migrazione per aggiungere il campo `slug` alla tabella `mail_templates`:

```php
<?php

declare(strict_types=1);

use Illuminate\Database\Schema\Blueprint;
use Modules\Xot\Database\Migrations\XotBaseMigration;

return new class () extends XotBaseMigration {
    public function up(): void
    {
        $this->tableUpdate(
            function (Blueprint $table): void {
                if (!$this->hasColumn('slug')) {
                    $table->string('slug')->nullable()->after('mailable');
                    $table->index('slug');
                }
            }
        );
    }
};
```

##### 2. Aggiornamento del modello MailTemplate

Il modello `MailTemplate` già include `slug` nei campi `$fillable`, ma dovremmo aggiungere funzionalità per:

1. Garantire l'unicità dello slug
2. Generare automaticamente uno slug se non fornito
3. Fornire metodi per recuperare template tramite slug

```php
/**
 * Trova un template per slug.
 *
 * @param string $slug Lo slug del template
 * @return self|null Il template trovato o null
 */
public static function findBySlug(string $slug): ?self
{
    return static::where('slug', $slug)->first();
}

/**
 * Imposta lo slug quando non esiste.
 *
 * @return void
 */
protected static function bootHasSlug(): void
{
    static::creating(function ($model): void {
        if (empty($model->slug) && !empty($model->mailable)) {
            // Genera uno slug dal nome della classe Mailable
            $mailableClass = class_basename($model->mailable);
            $model->slug = Str::slug($mailableClass);
        }
    });
}
```

##### 3. Aggiornamento della classe SpatieEmail

Modificare la classe `SpatieEmail` per supportare l'identificazione dei template tramite slug:

```php
class SpatieEmail extends TemplateMailable
{
    protected static $templateModelClass = MailTemplate::class;
    protected static ?string $templateSlug = null;

    public function __construct(Model $record, ?string $templateSlug = null)
    {
        $data = $record->toArray();
        $this->setAdditionalData($data);
        
        if ($templateSlug !== null) {
            static::$templateSlug = $templateSlug;
        }
    }
    
    // Override del metodo per recuperare il template dal database
    public function getHtmlTemplate(): string
    {
        if (static::$templateSlug !== null) {
            $mailTemplate = MailTemplate::findBySlug(static::$templateSlug);
            
            if ($mailTemplate) {
                return $mailTemplate->html_template;
            }
        }
        
        return parent::getHtmlTemplate();
    }
    
    // Altri metodi da override per supportare lo slug...
}
```

#### Vantaggi

1. **Maggiore flessibilità**: Possibilità di avere template multipli per la stessa classe Mailable
2. **Identificazione più semplice**: Gli slug sono più leggibili e gestibili rispetto ai nomi di classe completi
3. **Resilienza ai cambiamenti**: Modifiche al namespace delle classi non invalidano i riferimenti ai template
4. **Miglior gestione multilingua**: Possibilità di avere template specifici per una particolare lingua
5. **Maggiore sicurezza**: Meno dipendenza da nomi di classe hardcoded
6. **Migliore UX amministrativa**: Gli slug sono più facili da gestire per gli amministratori
7. **Test facilitati**: Possibilità di creare template di test con slug specifici

#### Svantaggi

1. **Complessità aggiuntiva**: L'implementazione richiede nuovi concetti e codice
2. **Compatibilità con versioni precedenti**: Da gestire attentamente per non rompere le funzionalità esistenti
3. **Rischi di collisione**: Gli slug potrebbero collidere se non gestiti correttamente
4. **Overhead di gestione**: Richiede un livello aggiuntivo di gestione dei template

#### Esempi di utilizzo

##### Utilizzo basato su slug

```php
// Creazione di un template con slug
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'doctor-registration',
    'subject' => [
        'it' => 'Completa la tua registrazione, Dottor {{ last_name }}',
        'en' => 'Complete your registration, Dr. {{ last_name }}'
    ],
    'html_template' => [
        'it' => '<p>Gentile Dottor {{ last_name }},</p><p>La invitiamo a completare la sua registrazione...</p>',
        'en' => '<p>Dear Dr. {{ last_name }},</p><p>We invite you to complete your registration...</p>'
    ]
]);

// Invio email utilizzando lo slug
$doctor = Doctor::find(1);
Mail::to($doctor->email)
    ->locale(LaravelLocalization::getCurrentLocale())
    ->send(new SpatieEmail($doctor, 'doctor-registration'));
```

##### Utilizzo di template multipli per la stessa Mailable

```php
// Template per notifica di appuntamento confermato
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'appointment-confirmed',
    'subject' => ['it' => 'Appuntamento confermato']
    // ...
]);

// Template per notifica di appuntamento cancellato
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'slug' => 'appointment-cancelled',
    'subject' => ['it' => 'Appuntamento cancellato']
    // ...
]);

// Utilizzo dei diversi template con la stessa classe Mailable
Mail::to($user->email)->send(new SpatieEmail($appointment, 'appointment-confirmed'));
Mail::to($user->email)->send(new SpatieEmail($appointment, 'appointment-cancelled'));
```

#### Implementazione raccomandata

Si raccomanda un approccio graduale:

1. Aggiungere il campo `slug` mantenendo la compatibilità con l'identificazione via `mailable`
2. Generare automaticamente uno slug per i template esistenti
3. Aggiornare la documentazione e gli esempi
4. Incoraggiare l'uso degli slug nei nuovi template

#### Conclusione

L'implementazione del campo `slug` nei template email rappresenta un miglioramento significativo in termini di flessibilità e manutenibilità. Nonostante l'aumento di complessità, i vantaggi in termini di resilienza ai cambiamenti e usabilità giustificano ampiamente questa evoluzione.


<a id="mail-templates-structure-2-a9dbf1647d"></a>

## Struttura Template Email

Fonte `mail-templates-structure-2.md`

#### Introduzione

Questo documento descrive la struttura corretta dei template email nel modulo Notify, utilizzando il pacchetto `spatie/laravel-database-mail-templates`.

#### Directory Structure
```
mail-layouts/
├── base.html              # Layout base per tutte le email
└── components/           # Componenti riutilizzabili
    ├── button.html
    ├── header.html
    └── footer.html
```

#### Base Layout
Il file `base.html` contiene la struttura HTML base per tutte le email, inclusi:
- Meta tags per client email
- Reset CSS per compatibilità
- Supporto responsive
- Supporto dark mode
- Placeholder per il contenuto (`{{{ body }}}`)

#### Componenti
I componenti in `components/` sono parti riutilizzabili del layout:
- `button.html`: Pulsanti CTA
- `header.html`: Header con logo
- `footer.html`: Footer con social e opt-out

#### Gestione Template
I template sono gestiti tramite la tabella `mail_templates` usando il pacchetto `spatie/laravel-database-mail-templates`:

```php
MailTemplate::create([
    'mailable' => WelcomeMail::class,
    'subject' => 'Benvenuto, {{ name }}',
    'html_template' => '<h1>Benvenuto, {{ name }}!</h1>',
    'text_template' => 'Benvenuto, {{ name }}!',
]);
```

#### Best Practices
1. Mantenere una struttura pulita
2. Creare componenti riutilizzabili
3. Usare HTML email-safe
4. Testare su vari client email
5. Supportare dark mode
6. Ottimizzare per performance

#### Gestione Allegati

##### Struttura Corretta
Gli allegati devono essere passati come array di array, anche per un singolo allegato:

```php
$attachments = [
    [
        'path' => 'path/to/file.png',
        'as' => 'filename.png',
        'mime' => 'image/png'
    ]
];
```

##### Errori Comuni
1. **Errore**: `Cannot access offset of type string on string`
   - **Causa**: Passaggio di un singolo array invece di un array di array
   - **Soluzione**: Wrappare l'array dell'allegato in un array esterno

2. **Errore**: `File not found`
   - **Causa**: Path relativo non corretto
   - **Soluzione**: Usare path assoluto o relativo alla root del progetto

3. **Errore**: `Invalid mime type`
   - **Causa**: Mime type non supportato
   - **Soluzione**: Verificare il mime type corretto del file

##### Best Practices Allegati
1. Usare sempre array di array per gli allegati
2. Verificare l'esistenza del file prima dell'invio
3. Specificare sempre il mime type corretto
4. Usare path assoluti o relativi alla root
5. Limitare la dimensione degli allegati
6. Verificare i permessi dei file

##### Esempio di Implementazione
```php
// Corretto
$attachments = [
    [
        'path' => storage_path('app/public/logo.png'),
        'as' => 'logo.png',
        'mime' => 'image/png'
    ]
];

// Errore
$attachments = [
    'path' => 'logo.png',  // Array singolo invece di array di array
    'as' => 'logo.png',
    'mime' => 'image/png'
];
```

#### Supporto Client Email
- Gmail
- Outlook
- Apple Mail
- Yahoo Mail
- Client mobile

#### Test
1. Testare su vari client email
2. Verificare responsive design
3. Controllare dark mode
4. Testare allegati
5. Verificare performance

#### Collegamenti Correlati

- [Documentazione MailPace](https://github.com/mailpace/templates)
- [Best Practices Email HTML](../reference/raccolta-conoscenza.md#email-html-best-practices-a804f9531a)
- [Guida Testing](../../email_testing.md)

#### Supporto

Per supporto tecnico:
- Email: support@example.com
- Documentazione: https://docs.example.com
- Repository: https://github.com/organization/notify 

#### Lezioni Apprese

##### Gestione Allegati

###### Approccio Corretto
1. **Struttura Dati**:
   - Gli allegati devono essere un array di array
   - Ogni allegato deve avere `path`, `as` e `mime`
   - Il path deve essere relativo alla root del progetto

2. **Path Relativi**:
   - Usare path relativi alla root del progetto
   - Esempio: `modules/notify/resources/assets/images/logo.png`
   - Non usare `storage_path()` o `base_path()`

3. **Mime Type**:
   - Specificare sempre il mime type corretto
   - Esempio: `image/png` per immagini PNG
   - Verificare la compatibilità con i client email

###### Errori da Evitare
1. **Path Assoluti**:
   - ❌ `storage_path('app/public/logo.png')`
   - ❌ `base_path('resources/assets/logo.png')`
   - ✅ `modules/notify/resources/assets/images/logo.png`

2. **Struttura Array**:
   - ❌ Array singolo per allegati
   - ✅ Array di array per allegati

3. **Mime Type**:
   - ❌ Lasciare il mime type predefinito
   - ✅ Specificare sempre il mime type corretto

###### Best Practices Verificate
1. **Organizzazione File**:
   - Mantenere gli allegati in directory dedicate
   - Usare una struttura chiara e organizzata
   - Documentare la posizione dei file

2. **Naming**:
   - Usare nomi descrittivi per i file
   - Evitare spazi e caratteri speciali
   - Mantenere una convenzione coerente

3. **Manutenzione**:
   - Verificare periodicamente i file
   - Aggiornare i mime type se necessario
   - Mantenere la documentazione aggiornata

##### Integrazione con Spatie

###### Configurazione
1. **Template**:
   - I template sono gestiti nel database
   - Gli allegati sono gestiti nel codice
   - Separare contenuto e allegati

2. **Mailable**:
   - Estendere `TemplateMailable`
   - Gestire gli allegati nel costruttore
   - Passare le variabili necessarie

3. **Invio**:
   - Usare `Mail::to()->send()`
   - Specificare la locale
   - Gestire gli errori

###### Workflow Corretto
1. **Preparazione**:
   - Verificare l'esistenza dei file
   - Controllare i mime type
   - Validare i path

2. **Invio**:
   - Preparare gli allegati
   - Configurare il template
   - Inviare l'email

3. **Verifica**:
   - Controllare i log
   - Verificare la consegna
   - Testare gli allegati

##### Note Importanti
1. La struttura degli allegati è fondamentale
2. I path relativi sono preferibili
3. I mime type devono essere corretti
4. La documentazione deve essere aggiornata
5. I test devono essere completi


<a id="modern-email-design-patterns-1-ded9ee2d4a"></a>

## Pattern di Design per Email Moderne

Fonte `modern-email-design-patterns-1.md`

#### Introduzione

Questo documento esplora i pattern di design più efficaci per le email moderne, basati sull'analisi di numerosi framework e risorse specializzate nel settore. L'obiettivo è fornire linee guida per creare email che massimizzino l'engagement mantenendo compatibilità cross-client e aderenza alle best practices di <nome progetto>.

#### Pattern Principali

##### 1. Modular Design System

Il design modulare consente di costruire email complesse assemblando componenti riutilizzabili:

```
┌─────────────────────────┐
│        HEADER           │
├─────────────────────────┤
│      HERO SECTION       │
├─────────────────────────┤
│    CONTENT SECTION 1    │
├─────────────────────────┤
│    CONTENT SECTION 2    │
├─────────────────────────┤
│         FOOTER          │
└─────────────────────────┘
```

**Vantaggi**:
- Facilità di manutenzione e aggiornamento
- Coerenza visiva tra diverse email
- Testing semplificato di singoli componenti

##### 2. Approccio Mobile-First

Progettare prima per dispositivi mobili, poi espandere per desktop:

```css
/* Base styles for mobile */
.column {
  width: 100%;
  display: block;
}

/* Then enhance for larger screens */
@media screen and (min-width: 600px) {
  .column {
    width: 50%;
    display: inline-block;
  }
}
```

**Vantaggi**:
- Priorità all'esperienza della maggioranza degli utenti
- Semplificazione delle decisioni di design
- Caricamento più veloce su dispositivi mobili

##### 3. Progressive Enhancement

Implementare funzionalità avanzate con fallback per client meno supportati:

```html
<!-- Base version works everywhere -->
<div style="background-color: #f0f0f0; padding: 20px;">
  <!-- Enhanced version with modern CSS -->
  <!--[if !mso]><!-->
  <div style="background-image: linear-gradient(#f0f0f0, #ffffff); border-radius: 8px;">
  <!--<![endif]-->
    Content here
  <!--[if !mso]><!-->
  </div>
  <!--<![endif]-->
</div>
```

**Vantaggi**:
- Esperienza ottimale su client moderni
- Compatibilità universale
- Future-proof design

#### Componenti Ottimizzati

##### 1. Header Efficace

Un header ottimizzato include:

```html
<div class="header">
  <div class="logo">
    <img src="{{ asset('modules/notify/images/logo.png') }}" alt="{{ config('app.name') }}" width="180" height="40">
  </div>
  <div class="preheader" style="display:none; font-size:1px; color:#ffffff; line-height:1px; max-height:0px; max-width:0px; opacity:0; overflow:hidden;">
    {{ $preheader ?? 'Anteprima del messaggio che appare nella casella di posta' }}
  </div>
</div>
```

**Elementi chiave**:
- Logo ad alta risoluzione con dimensioni definite
- Preheader nascosto per anteprima nelle inbox
- Design minimalista per caricamento rapido

##### 2. Call-to-Action Ottimizzati

```html
<!-- Primary CTA Button -->
<table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center">
  <tr>
    <td style="border-radius: 6px; background: #4F46E5;">
      <a href="{{ $cta_url }}" target="_blank" style="padding: 16px 24px; border-radius: 6px; color: #ffffff; font-size: 16px; font-weight: bold; text-decoration: none; display: inline-block;">
        {{ $cta_text ?? 'SCOPRI DI PIÙ' }}
      </a>
    </td>
  </tr>
</table>

<!-- Text Fallback for Better Accessibility -->
<div style="margin-top: 10px; text-align: center;">
  <small style="color: #666666;">Problemi con il pulsante? <a href="{{ $cta_url }}" style="color: #4F46E5; text-decoration: underline;">Clicca qui</a></small>
</div>
```

**Elementi chiave**:
- Struttura tabellare per compatibilità
- Dimensione touch-friendly (min 44x44px)
- Contrasto elevato per accessibilità
- Fallback testuale

##### 3. Griglia Responsive a Due Colonne

```html
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
  <tr>
    <!-- Column One -->
    <td class="column" width="50%" style="padding: 0 10px;">
      <img src="{{ $image1_url }}" alt="{{ $image1_alt }}" width="100%" style="max-width: 280px; height: auto; display: block; margin: 0 auto;">
      <h3 style="font-size: 18px; color: #333333;">{{ $title1 }}</h3>
      <p style="font-size: 14px; color: #666666;">{{ $content1 }}</p>
    </td>

    <!-- Column Two -->
    <td class="column" width="50%" style="padding: 0 10px;">
      <img src="{{ $image2_url }}" alt="{{ $image2_alt }}" width="100%" style="max-width: 280px; height: auto; display: block; margin: 0 auto;">
      <h3 style="font-size: 18px; color: #333333;">{{ $title2 }}</h3>
      <p style="font-size: 14px; color: #666666;">{{ $content2 }}</p>
    </td>
  </tr>
</table>

<style>
  @media screen and (max-width: 600px) {
    .column {
      width: 100% !important;
      display: block !important;
    }
  }
</style>
```

**Elementi chiave**:
- Layout a due colonne per desktop
- Collassa in colonna singola su mobile
- Immagini responsive con dimensioni esplicite
- Spaziatura coerente

##### 4. Footer Compliant

```html
<div class="footer" style="padding: 30px 0; background-color: #f9fafb; text-align: center; color: #6b7280; font-size: 12px;">
  <p>© {{ date('Y') }} {{ config('app.name') }}. Tutti i diritti riservati.</p>

  <p>{{ $company_address ?? 'Via Roma 123, 00100 Roma, Italia' }}</p>

  <p>
    <a href="{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), route('privacy-policy')) }}" style="color: #4b5563; text-decoration: underline;">Privacy Policy</a> |
    <a href="{{ LaravelLocalization::getLocalizedURL(LaravelLocalization::getCurrentLocale(), route('terms-of-service')) }}" style="color: #4b5563; text-decoration: underline;">Termini e Condizioni</a>
  </p>

  <p>Hai ricevuto questa email perché sei iscritto alle comunicazioni di {{ config('app.name') }}.</p>

  <p>
    <a href="{{ $unsubscribe_url }}" style="color: #4b5563; text-decoration: underline;">Annulla iscrizione</a> |
    <a href="{{ $preferences_url }}" style="color: #4b5563; text-decoration: underline;">Gestisci preferenze</a>
  </p>
</div>
```

**Elementi chiave**:
- Conforme alle normative GDPR
- Link di annullamento iscrizione e preferenze
- Informazioni legali complete
- Utilizzo di LaravelLocalization per URL localizzati

#### Dark Mode Support

```html
<meta name="color-scheme" content="light dark">
<meta name="supported-color-schemes" content="light dark">

<style>
  :root {
    color-scheme: light dark;
    supported-color-schemes: light dark;
  }

  @media (prefers-color-scheme: dark) {
    body {
      background-color: #121212 !important;
      color: #f5f5f5 !important;
    }
    .container {
      background-color: #1f1f1f !important;
    }
    .header {
      background-color: #333333 !important;
    }
    h1, h2, h3 {
      color: #ffffff !important;
    }
    p {
      color: #e0e0e0 !important;
    }
    .footer {
      background-color: #333333 !important;
      color: #a0aec0 !important;
    }
    .footer a {
      color: #90cdf4 !important;
    }
  }
</style>
```

**Note Importanti**:
- Utilizzare `!important` per sovrascrivere gli stili inline
- Testare su dispositivi reali con dark mode abilitata
- Fornire versioni adattate per immagini in dark mode

#### Integrazione con Traduzioni

```html
<h1>{{ __('email.welcome.title') }}</h1>
<p>{{ __('email.welcome.subtitle', ['name' => $name]) }}</p>

<a href="{{ $cta_url }}" class="cta-button">
  {{ __('email.welcome.cta') }}
</a>
```

Struttura del file di traduzione:

```php
// lang/it/email.php
return [
    'welcome' => [
        'title' => 'Benvenuto ',
        'subtitle' => 'Ciao :name, siamo felici di averti con noi',
        'cta' => 'ACCEDI AL TUO ACCOUNT',
    ],
];
```

#### Elementi di Engagement Avanzati

##### 1. Countdown Timer

```html
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
  <tr>
    <td style="background-color: #fef3c7; padding: 20px; text-align: center; border-radius: 8px;">
      <h3 style="color: #92400e; margin: 0 0 10px;">L'offerta scade tra:</h3>
      <div style="font-size: 24px; font-weight: bold; color: #b45309;">
        <!-- Immagine GIF del countdown -->
        <img src="{{ $countdown_url }}" alt="Countdown timer" width="300" height="60">
      </div>
      <p style="color: #92400e; margin-top: 10px;">Approfittane prima che sia troppo tardi!</p>
    </td>
  </tr>
</table>
```

##### 2. Personalizzazione Dinamica

```html
<!-- Saluto personalizzato basato sull'orario -->
<h2 style="font-size: 24px; color: #333333;">
  {{ $time < 12 ? __('email.greeting.morning') : ($time < 18 ? __('email.greeting.afternoon') : __('email.greeting.evening')) }},
  {{ $name }}!
</h2>

<!-- Contenuto personalizzato basato sul profilo -->
<div style="padding: 20px; background-color: {{ $user_preferences->favorite_color ?? '#f9fafb' }};">
  <p>Abbiamo selezionato questi contenuti in base ai tuoi interessi:</p>

  @foreach($recommended_items as $item)
    <div style="margin-bottom: 15px;">
      <h4>{{ $item->title }}</h4>
      <p>{{ $item->description }}</p>
    </div>
  @endforeach
</div>
```

##### 3. Micro-Interazioni

```html
<!-- Hover effect per CTA button -->
<style>
  .cta-button {
    transition: all 0.3s ease;
  }
  .cta-button:hover {
    background-color: #3730a3 !important;
    transform: translateY(-2px);
  }
</style>

<!-- Visualizzazione Progressiva (supportata in alcuni client) -->
<div style="opacity: 0; transform: translateY(20px); transition: all 0.5s ease; animation: fadeIn 0.5s forwards;">
  <p>Questo contenuto apparirà con un leggero effetto di fade-in dove supportato.</p>
</div>
<style>
  @keyframes fadeIn {
    to { opacity: 1; transform: translateY(0); }
  }
</style>
```

#### Considerazioni Tecniche Finali

1. **Performance**:
   - Peso totale email: max 100KB
   - Ottimizzazione immagini con [TinyPNG](https://tinypng.com/)
   - Minificazione HTML dove possibile

2. **Accessibilità**:
   - Attributi ALT per tutte le immagini
   - Contrasto WCAG AA (min 4.5:1)
   - Struttura semantica con titoli gerarchici
   - Test con screen reader

3. **Testing Cross-Client**:
   - Verifica su Gmail, Outlook, Apple Mail, Yahoo Mail
   - Test su dispositivi iOS e Android
   - Validazione per spam score con [Mail Tester](https://www.mail-tester.com/)

#### Riferimenti

- [Responsive Email Templates](../../responsive-email-templates-2.md)
- [Email Best Practices](../../mail-templates/email-best-practices-2.md)
- [HTML Email Compatibility](../../mail-templates/html-email-compatibility-2.md)
- [Spatie Email Integration](#spatie-email-usage-guide-2-966efe26d1)


<a id="notification-templates-2-92391427a5"></a>

## Template delle Notifiche

Fonte `notification-templates-2.md`

#### Architettura

Il sistema di template delle notifiche è progettato seguendo i principi di:
- Separazione delle responsabilità
- Type safety
- Gestione centralizzata delle traduzioni
- Modularità e riusabilità

#### Struttura

##### Namespace
- `Modules\Notify\Filament\Resources` - Risorse Filament
- `Modules\Notify\Models` - Modelli
- `Modules\Notify\Actions` - Azioni (usando Spatie QueableActions)

##### Componenti Principali

1. **NotificationTemplateResource**
   - Estende `XotBaseResource`
   - Gestisce CRUD dei template
   - Implementa preview in tempo reale
   - Supporta traduzioni multilingua

2. **NotificationTemplate Model**
   - Implementa `HasMedia` per gestione file
   - Usa `Spatie\Translatable\HasTranslations`
   - Supporta preview data per test

3. **Preview System**
   - Pagina dedicata per preview
   - Supporto per versione testo e HTML
   - Integrazione con sistema di traduzioni

#### Best Practices

1. **Traduzioni**
   - Usare sempre chiavi di traduzione
   - Evitare hardcoding di stringhe
   - Mantenere traduzioni nel modulo

2. **Type Safety**
   - Usare enum per tipi di notifica
   - Definire tipi per tutti i parametri
   - Evitare mixed quando possibile

3. **File Management**
   - Usare Spatie Media Library
   - Configurare collezioni appropriate
   - Implementare conversioni necessarie

#### Integrazione

##### Con altri moduli
- `User` - Per destinatari
- `Media` - Per gestione file
- `Xot` - Per funzionalità base

##### Con Filament
- Usare sempre classi XotBase
- Seguire convenzioni di naming
- Implementare interfacce standard

#### Sicurezza

1. **Validazione**
   - Validare input
   - Sanitizzare output
   - Gestire permessi

2. **Audit**
   - Logging delle modifiche
   - Tracciamento accessi
   - Versioning dei template

#### Performance

1. **Caching**
   - Cache dei template
   - Cache delle traduzioni
   - Ottimizzazione query

2. **Queue**
   - Processamento asincrono
   - Rate limiting
   - Retry logic

#### Manutenzione

1. **Testing**
   - Unit test
   - Feature test
   - Integration test

2. **Documentazione**
   - Aggiornare docs
   - Mantenere esempi
   - Documentare cambiamenti

#### Link Correlati

- [Documentazione Filament](../../../../../project_docs/filament.md)
- [Documentazione Media Library](../../../../../project_docs/media-library.md)
- [Documentazione Traduzioni](../../../../../project_docs/translations.md)


<a id="responsive-email-templates-1-988697173b"></a>

## Responsive Email Templates - Guida Completa

Fonte `responsive-email-templates-1.md`

#### Introduzione

Questa guida fornisce una panoramica completa sulla creazione e l'utilizzo di template email HTML responsive nel contesto di <nome progetto>, con focus su compatibilità, engagement e best practices di settore.

#### Principi Fondamentali

##### 1. Responsive Design

Le email responsive si adattano automaticamente a diverse dimensioni di schermo, garantendo un'esperienza ottimale su qualsiasi dispositivo:

- **Desktop**: Layout completo con larghezza 600-800px
- **Mobile**: Layout semplificato a colonna singola
- **Media Queries**: `@media (max-width: 600px)` per adattamenti specifici
- **Viewport Meta Tag**: `<meta name="viewport" content="width=device-width, initial-scale=1.0">`

##### 2. Struttura HTML

```html
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{{ $subject }}</title>
    <style>
        /* Stili CSS */
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <!-- Header content -->
        </div>
        <div class="content">
            <!-- Main content -->
        </div>
        <div class="footer">
            <!-- Footer with unsubscribe options -->
        </div>
    </div>
</body>
</html>
```

##### 3. Layout Tabellare vs CSS

Esistono due approcci principali alla struttura di email HTML:

###### Approccio Tabellare

Più ampiamente supportato dai client email legacy:

```html
<table cellpadding="0" cellspacing="0" border="0" width="100%">
    <tr>
        <td width="50%" style="padding: 10px;">Colonna 1</td>
        <td width="50%" style="padding: 10px;">Colonna 2</td>
    </tr>
</table>
```

###### Approccio CSS Moderno

Migliore esperienza su client moderni:

```html
<div class="row" style="display: flex; width: 100%;">
    <div class="column" style="width: 50%; padding: 10px;">Colonna 1</div>
    <div class="column" style="width: 50%; padding: 10px;">Colonna 2</div>
</div>
```

Per <nome progetto>, si raccomanda un **approccio ibrido**:
- Struttura base con tabelle per massima compatibilità
- CSS moderno con fallback per funzionalità avanzate

#### Compatibilità Client Email

I principali client email supportano diversi insiemi di funzionalità HTML/CSS:

| Client          | Supporto CSS     | Media Queries | Dark Mode | Note                      |
|-----------------|------------------|---------------|-----------|---------------------------|
| Gmail           | Moderato         | Sì            | Sì        | Limitazioni in stili `<head>` |
| Apple Mail      | Eccellente       | Sì            | Sì        | Supporto CSS moderno      |
| Outlook Windows | Limitato         | No            | No        | Usa motore Word           |
| Outlook Web     | Buono            | Sì            | Parziale  | Migliorato recentemente   |
| Thunderbird     | Eccellente       | Sì            | Sì        | Supporto CSS moderno      |
| Samsung Mail    | Buono            | Sì            | Sì        | Alcune inconsistenze      |

#### Best Practices per Email ad Alto Engagement

##### Design e Layout

1. **Struttura Modulare**: Sezioni distinte facilmente componibili
2. **Gerarchia Visiva**: Elementi più importanti in alto
3. **Single Column Design**: Layout a colonna singola per mobile
4. **Spaziatura Generosa**: Facilita la lettura e il tap su elementi
5. **Dimensione Font**: Minimo 14px per testo corpo, 22px per titoli

##### Contenuti e Interattività

1. **Call-To-Action (CTA)**: Pulsanti grandi (minimo 44×44px)
2. **Personalizzazione**: Utilizzo di dati utente per personalizzare contenuti
3. **Preheader Text**: Testo visibile nelle anteprime, aumenta aperture
4. **Immagini**: Con attributi `width`, `height` e `alt`
5. **Tasso testo-immagini**: Equilibrio 60% testo, 40% immagini

##### Ottimizzazioni Tecniche

1. **CSS Inline**: Utilizzare stili inline per massima compatibilità
2. **Dimensione Email**: Massimo 102KB per evitare clipping
3. **Web Fonts**: Limitarsi a 1-2 font con fallback sicuri
4. **Dark Mode**: Supporto per visualizzazione in ambiente scuro
5. **Test Cross-Client**: Testare su almeno 5 principali client

#### Librerie e Framework Consigliati

1. **[MJML](https://mjml.io/)**: Framework per semplificare creazione email responsive
2. **[Foundation for Emails](https://get.foundation/emails.html)**: Framework completo con componenti predefiniti
3. **[Maizzle](https://maizzle.com/)**: Framework basato su Tailwind per email
4. **[Cerberus](https://tedgoas.github.io/Cerberus/)**: Pattern responsive minimali
5. **[Email Framework](https://emailframe.work/)**: Componenti CSS pronti all'uso

#### Integrazione con Spatie Laravel Database Mail Templates

Il package `spatie/laravel-database-mail-templates` permette di archiviare e gestire template HTML nel database:

##### Implementazione

```php
// Nel modello MailTemplate
public function getHtmlLayout(): string
{
    // Seleziona il layout in base al tipo di template
    $layoutType = $this->template_type ?? 'default';

    // Percorso dinamico al layout
    $layoutPath = module_path('Notify', "resources/mail-layouts/{$layoutType}.html");

    // Fallback se non esiste
    if (!file_exists($layoutPath)) {
        $layoutPath = module_path('Notify', "resources/mail-layouts/default.html");
    }

    return file_get_contents($layoutPath);
}

// Come inviare email utilizzando il template
MailTemplate::findBySlug('welcome-email')
    ->send($user->email, [
        'name' => $user->first_name,
        'action_url' => $confirmationUrl
    ]);
```

##### Variabili Supportate nei Template

I template nella directory `mail-layouts` supportano variabili Blade:

```html
<h1>Benvenuto, {{ $name }}!</h1>
<p>{{ $intro_text }}</p>
<a href="{{ $action_url }}">{{ $action_text }}</a>
```

#### Risorse e Strumenti

##### Tools di Testing

1. **[Email on Acid](https://www.emailonacid.com/)**: Testing su molteplici client
2. **[Litmus](https://www.litmus.com/)**: Suite completa per preview e test
3. **[HTML Email Check](https://www.htmlemailcheck.com/)**: Validazione codice email

##### Builder Visivi

1. **[Unlayer](https://unlayer.com/)**: Editor drag-and-drop per email professionali
2. **[Chamaileon](https://chamaileon.io/)**: Builder con preview responsive
3. **[Stripo](https://stripo.email/)**: Editor email con esportazione HTML

#### Riferimenti e Approfondimenti

- [Guida ai Layout Email](../../mail-layouts-guide-2.md)
- [Email Best Practices](../../mail-templates/email-best-practices-2.md)
- [HTML Email Compatibility](../../mail-templates/html-email-compatibility-2.md)
- [MailPace Integration](../../mail-templates/mailpace-templates-integration-2.md)


<a id="seasonal-email-templates-report-2-d9e6bbebcd"></a>

## Seasonal Email Templates Implementation Report

Fonte `seasonal-email-templates-report-2.md`

**Date**: 2025-12-19
**Status**: Completed

#### 1. Implementation Summary

We have successfully implemented the seasonal email templates as requested.

##### Created Files
- `Themes/Sixteen/resources/mail-layouts/christmas.html`: Classic Christmas theme (Red/Green/Gold) with falling snow animation.

##### Documentation Updated
- `Modules/Notify/docs/seasonal-email-templates.md`: Updated to include the new templates and usage instructions.
- `Themes/Sixteen/resources/mail-layouts/README.md`: Synced with the main documentation.

#### 2. Testing & Verification

##### Structural Validation
- Both templates follow the `base.html` structure.
- CSS animations use `@keyframes` which degrade gracefully on non-supporting clients (Outlook).
- Responsive media queries included for mobile support.
- Accessibility features (alt text, efficient contrast) implemented.

##### Static Analysis (PHPStan)
Ran `phpstan analyse Modules/Notify` to ensure no regression in the module.

**Result**:
- **Errors Found**: 10 (Existing errors, unrelated to template creation).
- **Context**: The errors reside in `SendRecordsNotificationBulkAction.php` and relate to PHPDoc types and array generics.
- **Impact on Task**: None. The HTML templates are decoupled from the PHP logic that currently has warnings.

#### 3. Recommendations

1. **Deployment**:
   - Ensure the `Themes/Sixteen` directory is correctly published/symlinked if necessary (though usually Themes are read directly).
   - Test email rendering on physical devices (iPhone, Android) and Outlook Desktop.

2. **Future Work**:
   - Resolve the 10 PHPStan errors in `Modules/Notify` (separate task).
   - Consider a dynamic switcher in the specific Filament page to preview different templates.

#### 4. Conclusion

The logic, philosophy, and implementation of the "Zen of Christmas Emails" have been established. The system is flexible enough to swap themes by files or context logic without code changes.


<a id="send-email-translation-fix-1-9b34bd1061"></a>

## Fix Traduzioni File send_email.php - Modulo Notify

Fonte `send-email-translation-fix-1.md`

#### Problemi Identificati

##### 1. Conflitti di Merge Non Risolti
- Presenza di marcatori git  nel file
- Codice duplicato e inconsistente

##### 2. Sintassi Obsoleta
- Uso di `array()` invece di sintassi breve `[]`
- Mancanza di `declare(strict_types=1);`

##### 3. Struttura Non Espansa
- Campi con struttura semplificata invece di struttura espansa
- Mancanza di `label`, `placeholder`, `help` per alcuni campi

##### 4. Campi Mancanti
- Programmazione invio (`scheduled_at`)
- Configurazione mittente (`from_email`, `from_name`)
- Priorità email (`priority`)
- Categoria email (`category`)
- Tracking (`tracking_enabled`)

##### 5. Azioni Incomplete
- Messaggi di successo/errore mancanti
- Conferme modali incomplete

##### 6. Validazione Incompleta
- Messaggi di validazione specifici mancanti
- Regole di validazione non documentate

#### Soluzioni Implementate

##### ✅ Struttura Espansa Completa
Ogni campo ora ha la struttura espansa completa:
```php
'field_name' => [
    'label' => 'Etichetta Campo',
    'placeholder' => 'Placeholder diverso',
    'help' => 'Testo di aiuto specifico',
    'description' => 'Descrizione del campo',
    'tooltip' => 'Tooltip informativo',
    'helper_text' => '', // Vuoto perché diverso da placeholder
],
```

##### ✅ Regola Critica: Tooltip e Helper Text
**REGOLA IMPORTANTE**: Ogni campo con `label` e `placeholder` DEVE avere:
- `tooltip`: Informazione aggiuntiva per l'utente
- `helper_text`: Impostato a `''` quando diverso da placeholder

##### ✅ Campi Aggiunti
- `sections`: Organizzazione logica dei campi
- `to`, `cc`, `bcc`: Separazione destinatari
- `content`: Contenuto testuale separato da HTML
- `parameters`: Parametri JSON per template
- `priority`: Priorità di invio
- `category`: Categorizzazione email
- `tracking_enabled`: Abilitazione tracking

##### ✅ Azioni Migliorate
- Messaggi di successo/errore completi
- Conferme modali con descrizioni dettagliate
- Tooltip per ogni azione

##### ✅ Validazione Completa
- Messaggi specifici per ogni regola di validazione
- Validazione per tutti i nuovi campi

#### Struttura Finale

##### Sezioni Organizzate
1. **Dettagli Email**: Oggetto, template
2. **Destinatari**: To, CC, BCC
3. **Contenuto**: Testo, HTML, parametri
4. **Allegati**: File da allegare
5. **Programmazione**: Invio programmato
6. **Avanzate**: Priorità, categoria, tracking

##### Campi Principali
- `subject`: Oggetto email
- `template_id`: Template predefinito
- `to`: Destinatario principale
- `cc`: Copia conoscenza
- `bcc`: Copia nascosta
- `from_email`: Email mittente
- `from_name`: Nome mittente
- `content`: Contenuto testuale
- `body_html`: Contenuto HTML
- `parameters`: Parametri template
- `attachments`: File allegati
- `priority`: Priorità invio
- `scheduled_at`: Programmazione
- `category`: Categoria email
- `tracking_enabled`: Abilita tracking

##### Azioni Disponibili
- `send`: Invio immediato
- `preview`: Anteprima email
- `save_draft`: Salva bozza
- `schedule`: Programma invio
- `test_smtp`: Test configurazione

#### Conformità Standard

##### ✅ Sintassi Moderna
- `declare(strict_types=1);` presente
- Sintassi breve array `[]`
- Tipizzazione corretta

##### ✅ Struttura Espansa
- Tutti i campi con struttura completa
- Tooltip e helper_text per ogni campo
- Organizzazione logica in sezioni

##### ✅ Completezza
- Tutti i campi necessari presenti
- Azioni complete con messaggi
- Validazione specifica

##### ✅ Coerenza
- Naming consistente
- Terminologia uniforme
- Struttura standardizzata

#### Collegamenti

- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../project_docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../project_docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../../docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Best Practices Filament](../../../../docs/filament_translation_best_practices.md)- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Documentazione Root](../../../../Lang/docs/translation-standards-links-2.md)
- [Regole Helper Text](../../../project_docs/translation-helper-text-standards.md)
- [Best Practices Filament](../../../project_docs/filament_translation_best_practices.md)

#### Note Importanti

##### Regola Critica: Tooltip e Helper Text
**OGNI CAMPO** con `label` e `placeholder` deve avere:
```php
'tooltip' => 'Informazione aggiuntiva per l\'utente',
'helper_text' => '', // Vuoto se diverso da placeholder
```

##### Struttura Espansa Obbligatoria
```php
'field_name' => [
    'label' => 'Etichetta',
    'placeholder' => 'Placeholder diverso',
    'help' => 'Aiuto specifico',
    'description' => 'Descrizione campo',
    'tooltip' => 'Tooltip informativo',
    'helper_text' => '',
],
```

*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*
*Ultimo aggiornamento: 2025-01-06*

<a id="send-email-translation-fix-2-18954f747a"></a>

Variante `send-email-translation-fix-2.md` di `send-email-translation-fix-1.md`: nessuna riga in più.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "send email translation fix"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "send email translation fix"
issues: []
discussions: []
~~~

</details>


<a id="send-email-translation-improvement-1-ac8605ab18"></a>

## Miglioramento File Traduzione send_email.php

Fonte `send-email-translation-improvement-1.md`

#### 🔍 Analisi del Problema

Il file `laravel/Modules/Notify/lang/it/send_email.php` presenta diversi problemi critici:

##### 1. Conflitto di Merge Non Risolto
- Presenza di marcatori
- Due versioni del file in conflitto
- Sintassi PHP non valida che impedisce l'esecuzione

##### 2. Problemi di Struttura
- Uso di sintassi `array()` invece di `[]` moderna
- Mancanza di `declare(strict_types=1);`
- Struttura non espansa per alcuni campi
- Duplicazioni e campi non necessari

##### 3. Non Conformità alle Best Practice Laraxot
- Mancanza di struttura espansa per tutti i campi
- Uso di `helper_text` uguale alla chiave dell'array
- Mancanza di organizzazione logica delle sezioni

#### 🛠️ Soluzioni Implementate

##### 1. Risoluzione Conflitto di Merge

**Prima**:
```php
declare(strict_types=1);

return [
    // Versione HEAD
];
return array (
    // Versione branch trans
);
```

**Dopo**:
```php
<?php

declare(strict_types=1);

return [
    // Struttura unificata e migliorata
];
```

##### 2. Modernizzazione Sintassi

**Prima**:
```php
return array (
  'navigation' =>
  array (
    'label' => 'Invio Email',
    // ...
  ),
);
```

**Dopo**:
```php
return [
    'navigation' => [
        'label' => 'Invio Email',
        // ...
    ],
];
```

##### 3. Struttura Espansa Completa

**Implementata per tutti i campi**:
```php
'fields' => [
    'field_name' => [
        'label' => 'Etichetta Campo',
        'placeholder' => 'Placeholder diverso',
        'help' => 'Testo di aiuto specifico',
        'description' => 'Descrizione dettagliata del campo'
    ]
]
```

##### 4. Organizzazione in Sezioni Logiche

```php
'sections' => [
    'email_details' => [
        'label' => 'Dettagli Email',
        'description' => 'Informazioni principali dell\'email',
    ],
    'recipients' => [
        'label' => 'Destinatari',
        'description' => 'Configurazione destinatari e copie',
    ],
    'content' => [
        'label' => 'Contenuto',
        'description' => 'Contenuto dell\'email e template',
    ],
    'attachments' => [
        'label' => 'Allegati',
        'description' => 'File da allegare all\'email',
    ],
    'scheduling' => [
        'label' => 'Programmazione',
        'description' => 'Configurazione invio programmato',
    ],
    'advanced' => [
        'label' => 'Avanzate',
        'description' => 'Opzioni avanzate per l\'invio',
    ],
],
```

##### 5. Campi Migliorati e Aggiunti

###### Campi per Programmazione
```php
'scheduled_at' => [
    'label' => 'Data e Ora Programmate',
    'placeholder' => 'Seleziona data e ora per l\'invio programmato',
    'help' => 'Programma l\'invio dell\'email per una data e ora specifiche',
    'description' => 'Data e ora per l\'invio programmato dell\'email',
],
```

###### Configurazione Mittente
```php
'from_email' => [
    'label' => 'Email Mittente',
    'placeholder' => 'mittente@dominio.com',
    'help' => 'Indirizzo email del mittente (se diverso dal default)',
    'description' => 'Indirizzo email del mittente personalizzato',
],
'from_name' => [
    'label' => 'Nome Mittente',
    'placeholder' => 'Nome del mittente',
    'help' => 'Nome visualizzato del mittente (se diverso dal default)',
    'description' => 'Nome visualizzato del mittente personalizzato',
],
```

###### Opzioni Priorità Migliorate
```php
'priority' => [
    'label' => 'Priorità',
    'placeholder' => 'Seleziona la priorità dell\'email',
    'help' => 'Imposta la priorità di invio dell\'email',
    'description' => 'Livello di priorità per l\'invio dell\'email',
    'options' => [
        'normal' => 'Normale',
        'high' => 'Alta',
        'urgent' => 'Urgente',
    ],
],
```

##### 6. Azioni Migliorate

```php
'actions' => [
    'send' => [
        'label' => 'Invia Email',
        'success' => 'Email inviata con successo al destinatario',
        'error' => 'Errore nell\'invio dell\'email. Verifica la configurazione.',
        'confirmation' => 'Sei sicuro di voler inviare questa email?',
        'tooltip' => 'Invia l\'email al destinatario specificato',
        'modal' => [
            'heading' => 'Conferma Invio Email',
            'description' => 'Stai per inviare un\'email. Questa azione non può essere annullata.',
            'confirm' => 'Invia Email',
            'cancel' => 'Annulla',
        ],
    ],
    'test_smtp' => [
        'label' => 'Test SMTP',
        'success' => 'Test SMTP completato con successo',
        'error' => 'Errore nel test SMTP',
        'tooltip' => 'Testa la configurazione SMTP prima dell\'invio',
        'modal' => [
            'heading' => 'Test Configurazione SMTP',
            'description' => 'Verifica la configurazione SMTP prima dell\'invio',
            'confirm' => 'Esegui Test',
            'cancel' => 'Annulla',
        ],
    ],
],
```

##### 7. Messaggi di Validazione Migliorati

```php
'validation' => [
    'subject_required' => 'L\'oggetto dell\'email è obbligatorio',
    'subject_max' => 'L\'oggetto non può superare i 255 caratteri',
    'to_required' => 'Il destinatario è obbligatorio',
    'to_valid' => 'Il destinatario deve essere un indirizzo email valido',
    'to_max' => 'L\'indirizzo email del destinatario è troppo lungo',
    'cc_valid' => 'Gli indirizzi in CC devono essere email valide',
    'cc_max' => 'Uno o più indirizzi in CC sono troppo lunghi',
    'bcc_valid' => 'Gli indirizzi in BCC devono essere email valide',
    'bcc_max' => 'Uno o più indirizzi in BCC sono troppo lunghi',
    'content_required' => 'Il contenuto testuale dell\'email è obbligatorio',
    'content_max' => 'Il contenuto testuale è troppo lungo (max 10000 caratteri)',
    'body_html_max' => 'Il contenuto HTML è troppo lungo (max 20000 caratteri)',
    'template_exists' => 'Il template selezionato non esiste',
    'parameters_required' => 'I parametri sono obbligatori quando si utilizza un template',
    'parameters_json' => 'I parametri devono essere in formato JSON valido',
    'parameters_max' => 'I parametri superano la lunghezza massima consentita',
    'priority_required' => 'La priorità è obbligatoria',
    'priority_valid' => 'La priorità deve essere una delle opzioni disponibili',
    'attachments_max' => 'Numero massimo di allegati consentito: :max',
    'attachments_total_size' => 'La dimensione totale degli allegati supera il limite consentito',
    'file_required' => 'Seleziona un file da allegare',
    'file_size_max' => 'Dimensione massima del file: :max_size',
    'file_type_allowed' => 'Tipo di file non consentito. Tipi supportati: :types',
    'scheduled_at_required' => 'Specifica la data e l\'ora per la programmazione',
    'scheduled_at_date' => 'La data di programmazione non è valida',
    'scheduled_at_after' => 'La data di programmazione deve essere futura',
],
```

##### 8. Stati e Categorie Migliorati

```php
'status' => [
    'draft' => 'Bozza',
    'scheduled' => 'Programmata',
    'sending' => 'Invio in corso',
    'sent' => 'Inviata',
    'delivered' => 'Consegnata',
    'opened' => 'Letta',
    'failed' => 'Fallita',
    'bounced' => 'Rimbalzata',
    'complained' => 'Segnalata come spam',
    'cancelled' => 'Annullata',
],

'categories' => [
    'marketing' => 'Marketing',
    'transactional' => 'Transazionale',
    'notification' => 'Notifica',
    'newsletter' => 'Newsletter',
    'system' => 'Sistema',
],
```

#### 📋 Validazione e Testing

##### 1. Controllo Sintassi PHP
```bash
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
cd laravel
php -l Modules/Notify/lang/it/send_email.php

# Output: No syntax errors detected
```

##### 2. Conformità Best Practice
- ✅ Sintassi array moderna `[]`
- ✅ `declare(strict_types=1);` presente
- ✅ Struttura espansa per tutti i campi
- ✅ Nessuna duplicazione
- ✅ Campi organizzati logicamente
- ✅ Messaggi di validazione completi
- ✅ Helper text diverso da placeholder e description
- ✅ Organizzazione in sezioni logiche

##### 3. Controllo PHPStan
```bash
./vendor/bin/phpstan analyze Modules/Notify/lang/it/send_email.php --level=9
```

#### 🔗 Collegamenti

##### Documentazione Correlata
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Regole Traduzioni Laraxot](../../../../../../docs/progetto/project/translation-standards.md)
- [Best Practice Filament](../../../../Xot/docs/consolidated/filament-best-practices-2.md)
- [Struttura Modulo Notify](../../README.md)

##### File Modificati
- `laravel/Modules/Notify/lang/it/send_email.php` - File principale migliorato
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione
- `laravel/Modules/Notify/docs/send-email-translation-improvement-2.md` - Questa documentazione- `laravel/Modules/Notify/project_docs/send-email-translation-improvement-2.md` - Questa documentazione

#### 📝 Note di Implementazione

1. **Backward Compatibility**: Le modifiche mantengono compatibilità con il codice esistente
2. **Estensibilità**: La nuova struttura permette facile aggiunta di nuovi campi
3. **Manutenibilità**: Organizzazione logica facilita la manutenzione
4. **Conformità**: Rispetta tutte le convenzioni Laraxot per traduzioni
5. **Struttura Espansa**: Tutti i campi hanno struttura espansa completa
6. **Helper Text**: Nessun helper_text uguale alla chiave dell'array

#### 🚀 Prossimi Passi

1. **Testing**: Verificare che tutte le traduzioni funzionino correttamente
2. **Documentazione**: Aggiornare documentazione Filament se necessario
3. **Review**: Code review per verificare conformità standards
4. **Deployment**: Deploy in ambiente di sviluppo per testing

---

title: "send email translation improvement 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "send email translation improvement 1"
issues: []
discussions: []
**Ultimo aggiornamento**: Gennaio 2025
**Autore**: Sistema di miglioramento automatico

<a id="send-email-translation-improvement-2-d70031567f"></a>

Variante `send-email-translation-improvement-2.md` di `send-email-translation-improvement-1.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "send email translation improvement"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "send email translation improvement"
issues: []
discussions: []
status: draft
~~~

</details>

> title: "send email translation improvement"
>
> qmd: "send email translation improvement"

~~~~text
cd /var/www/html/_bases/base_<nome progetto>/laravel
cd /var/www/html/_bases/base_saluteora/laravel
cd /var/www/html/_bases/base_techplanner_fila5/laravel
~~~~


<a id="spatie-database-mail-templates-2-29cf6f43e5"></a>

## Integrazione con Spatie Laravel Database Mail Templates

Fonte `spatie-database-mail-templates-2.md`

Questa guida documenta l'uso del pacchetto [spatie/laravel-database-mail-templates](https://github.com/spatie/laravel-database-mail-templates) all'interno del modulo **Notify**.

#### Installazione
```bash
composer require spatie/laravel-database-mail-templates
php artisan vendor:publish --provider="Spatie\MailTemplates\MailTemplatesServiceProvider"
```

#### Configurazione
Il pacchetto utilizza la tabella `mail_templates` per memorizzare i template. Il modello di base è `Spatie\MailTemplates\Models\MailTemplate`.

#### Uso di `SpatieEmail`
La classe `SpatieEmail` estende `TemplateMailable` e carica i dati:
```php
public function __construct(Model $record)
{
    $this->setAdditionalData($record->toArray());
}
```

##### Layout HTML
Il metodo `getHtmlLayout(): string` deve restituire il markup del layout:
- I file HTML con il layout devono essere posizionati in:
  `Modules/Notify/resources/mail-layouts/`
- Il placeholder `{{{ body }}}` indica dove inserire il contenuto del template.

```php
public function getHtmlLayout(): string
{
    return file_get_contents(base_path('Modules/Notify/resources/mail-layouts/main.html'));
}
```

#### Creazione di nuovi layout
Nella cartella `resources/mail-layouts/` creare file HTML, ad esempio `main.html`:

```html
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Email Template</title>
  <style>
    /* Inserisci qui gli stili CSS inline */
  </style>
</head>
<body>
  <header style="background:#f5f5f5;padding:20px;text-align:center;">
    <h1>Il Tuo Sito</h1>
  </header>

  {{{ body }}}

  <footer style="background:#f5f5f5;padding:20px;text-align:center;font-size:12px;">
    &copy; {{ date('Y') }} Il Tuo Sito. Tutti i diritti riservati.
  </footer>
</body>
</html>
```

> ![Anteprima Layout Email](../../mail-layouts/main-preview.png)


<a id="spatie-email-usage-guide-2-966efe26d1"></a>

## Guida all'utilizzo di SpatieEmail

Fonte `spatie-email-usage-guide-2.md`

#### Introduzione

Questa guida illustra come utilizzare la classe `SpatieEmail` per inviare email personalizzate nel sistema, basandosi sul pacchetto `spatie/laravel-database-mail-templates`.

#### Collegamenti correlati

- [README del modulo Notify](../../README.md)
- [Documentazione Email Templates](#email-templates-2-6097cf1611)
- [Email Specifiche per Dottori](../../doctor-emails-2.md)
- [Implementazione Database Mail](../reference/raccolta-architettura.md#database-mail-666a799161)
- [Documentazione Centrale](../../../../../../docs/collegamenti-documentazione.md)
- [Modulo Xot](../../../../../Xot/docs/README.md)

#### Implementazione attuale

il sistema utilizza il pacchetto `spatie/laravel-database-mail-templates` per gestire i template delle email nel database. L'implementazione attuale include:

1. **MailTemplate Model**: Estende `SpatieMailTemplate` e implementa `HasTranslations` per supportare traduzioni multilingua
2. **Migration**: Tabella `mail_templates` con colonne JSON per contenuti traducibili
3. **MailTemplateResource**: Resource Filament per gestire i template nel pannello amministrativo
4. **SpatieEmail**: Classe base che utilizza `TemplateMailable` per inviare email basate su template

#### Come funziona SpatieEmail

La classe `SpatieEmail` è progettata come un componente riutilizzabile per inviare diversi tipi di email utilizzando template memorizzati nel database. La classe:

```php
<?php
namespace Modules\Notify\Emails;

use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Models\MailTemplate;
use Spatie\MailTemplates\TemplateMailable;

class SpatieEmail extends TemplateMailable
{
    protected static $templateModelClass = MailTemplate::class;

    public function __construct(Model $record)
    {
        $data = $record->toArray();
        $this->setAdditionalData($data);
    }
    
    public function getHtmlLayout(): string
    {
        return '<header>Site name!</header>{{{ body }}}<footer>Copyright 2018</footer>';
    }
}
```

#### Come utilizzare SpatieEmail per diversi tipi di email

##### 1. Creare il template nel database

Prima di tutto, è necessario creare un template per ogni tipo di email nel database:

```php
use Modules\Notify\Models\MailTemplate;

// Email di benvenuto
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'subject' => [
        'it' => 'Benvenuto nella piattaforma, {{ first_name }}',
        'en' => 'Welcome to the application, {{ first_name }}'
    ],
    'html_template' => [
        'it' => '<p>Ciao {{ first_name }},</p><p>Grazie per esserti registrato nella piattaforma!</p>',
        'en' => '<p>Hello {{ first_name }},</p><p>Thank you for registering with the application!</p>'
    ],
    'text_template' => [
        'it' => 'Ciao {{ first_name }}, Grazie per esserti registrato nella piattaforma!',
        'en' => 'Hello {{ first_name }}, Thank you for registering with the application!'
    ]
]);

// Email per dottori (ripresa registrazione)
MailTemplate::create([
    'mailable' => \Modules\Notify\Emails\SpatieEmail::class,
    'subject' => [
        'it' => 'Completa la tua registrazione, Dottor {{ last_name }}',
        'en' => 'Complete your registration, Dr. {{ last_name }}'
    ],
    'html_template' => [
        'it' => '<p>Gentile Dottor {{ last_name }},</p><p>La invitiamo a completare la sua registrazione sulla piattaforma cliccando sul seguente link: <a href="{{ registration_url }}">Completa Registrazione</a></p>',
        'en' => '<p>Dear Dr. {{ last_name }},</p><p>We invite you to complete your registration on the application by clicking the following link: <a href="{{ registration_url }}">Complete Registration</a></p>'
    ],
    'text_template' => [
        'it' => 'Gentile Dottor {{ last_name }}, La invitiamo a completare la sua registrazione sulla piattaforma: {{ registration_url }}',
        'en' => 'Dear Dr. {{ last_name }}, We invite you to complete your registration on the application: {{ registration_url }}'
    ]
]);
```

##### 2. Inviare email specifiche

###### Email di benvenuto per nuovi utenti

```php
use Illuminate\Support\Facades\Mail;
use Modules\Notify\Emails\SpatieEmail;

// In un controller o action
public function sendWelcomeEmail(User $user): void
{
    // Il sistema selezionerà automaticamente il template corretto basato sulla classe mailable
    Mail::to($user->email)
        ->locale(app()->getLocale()) // Importante: usa sempre LaravelLocalization::getCurrentLocale() in produzione
        ->send(new SpatieEmail($user));
}
```

###### Email di promemoria per i dottori

```php
use Illuminate\Support\Facades\Mail;
use Modules\Notify\Emails\SpatieEmail;
use Modules\Doctor\Models\Doctor;

// In una Queueable Action (approccio raccomandato)
public function handle(Doctor $doctor, string $registrationUrl): void
{
    // Arricchiamo il model con dati aggiuntivi per il template
    $doctor->setAttribute('registration_url', $registrationUrl);
    
    Mail::to($doctor->email)
        ->locale(LaravelLocalization::getCurrentLocale())
        ->send(new SpatieEmail($doctor));
}
```

#### Best practices

1. **Utilizzo di Queueable Actions**: Seguendo le linee guida del progetto, implementare le logiche di invio email come azioni queueable:

```php
namespace Modules\Notify\Actions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Modules\Notify\Emails\SpatieEmail;
use Spatie\QueueableAction\QueueableAction;

class SendTemplatedEmailAction
{
    use QueueableAction;

    public function execute(Model $record, string $email, string $locale = null): void
    {
        Mail::to($email)
            ->locale($locale ?? LaravelLocalization::getCurrentLocale())
            ->send(new SpatieEmail($record));
    }
}
```

2. **Layout HTML personalizzato**: Sovrascrivere il metodo `getHtmlLayout()` per utilizzare un layout HTML più sofisticato:

```php
public function getHtmlLayout(): string
{
    return view('notify::emails.layouts.main')->render();
}
```

3. **Differenziazione dei template**: Creare template specifici per ogni tipo di email, utilizzando il campo `mailable` per distinguerli.

#### Esempi pratici di utilizzo

##### Email di benvenuto post-registrazione

```php
namespace Modules\User\Actions;

use Modules\Xot\Contracts\UserContract;
use Modules\Notify\Actions\SendTemplatedEmailAction;
use Spatie\QueueableAction\QueueableAction;

class SendWelcomeEmailAction
{
    use QueueableAction;

    public function __construct(
        protected SendTemplatedEmailAction $sendTemplatedEmailAction
    ) {}

    public function execute(User $user): void
    {
        $this->sendTemplatedEmailAction->execute($user, $user->email);
    }
}
```

##### Email di promemoria per completamento registrazione dottore

```php
namespace Modules\Doctor\Actions;

use Modules\Doctor\Models\Doctor;
use Modules\Notify\Actions\SendTemplatedEmailAction;
use Spatie\QueueableAction\QueueableAction;

class SendRegistrationReminderAction
{
    use QueueableAction;

    public function __construct(
        protected SendTemplatedEmailAction $sendTemplatedEmailAction
    ) {}

    public function execute(Doctor $doctor): void
    {
        // Generare URL sicuro per completamento registrazione
        $registrationUrl = route(
            'doctor.registration.continue', 
            ['token' => $doctor->registration_token]
        );
        
        // Aggiungi dati temporanei al modello
        $doctor->setAttribute('registration_url', $registrationUrl);
        
        $this->sendTemplatedEmailAction->execute($doctor, $doctor->email);
    }
}
```

#### Personalizzazione avanzata della classe SpatieEmail

Per necessità più complesse, è possibile estendere `SpatieEmail` per specifici casi d'uso:

```php
namespace Modules\Doctor\Emails;

use Modules\Doctor\Models\Doctor;
use Modules\Notify\Emails\SpatieEmail;

class DoctorRegistrationEmail extends SpatieEmail
{
    protected static string $templateName = 'doctor-registration';
    
    public function __construct(Doctor $doctor, string $registrationUrl)
    {
        $doctor->setAttribute('registration_url', $registrationUrl);
        parent::__construct($doctor);
    }
    
    // Override del layout per questo tipo specifico di email
    public function getHtmlLayout(): string
    {
        return view('doctor::emails.layouts.medical')->render();
    }
}
```

#### Risoluzione problemi comuni

1. **Template non trovato**: Verificare che il template sia stato correttamente registrato nel database con il nome della classe mailable corretto.

2. **Variabili non disponibili nel template**: Assicurarsi che tutti i dati necessari siano presenti nel modello passato al costruttore o aggiunti tramite `setAdditionalData()`.

3. **Layout HTML non corretto**: Controllare che `{{{ body }}}` sia presente nel layout, altrimenti il contenuto dell'email non verrà inserito.

#### Conclusione

L'utilizzo di `SpatieEmail` nel sistema permette di gestire in modo flessibile e centralizzato i template delle email, con supporto multilingua e personalizzazione avanzata. Seguendo le best practices e utilizzando le Queueable Actions, è possibile implementare un sistema di notifiche email robusto e manutenibile.


<a id="test-smtp-2-33be716cfa"></a>

## Test smtp

Fonte `test-smtp-2.md`

//----------------------------------------------------------------------------
Test Laravel SMTP Mail via Tinker
https://medium.com/@azishapidin/test-laravel-smtp-mail-via-tinker-cec59999214
//----------------------------------------------------------------------------


<a id="test-smtp-page-2-4525abbc77"></a>

## Test smtp page

Fonte `test-smtp-page-2.md`

<!--
  Qui c'erano due schermate della pagina (test-smtp-page.jpg e test-smtp-page-form.jpg).
  Rimosse e da non rimettere: mostravano il form compilato con la configurazione in uso,
  password compresa, in un repository pubblico (base_quaeris_fila5#284). Un'eventuale
  nuova immagine va fatta su una configurazione finta.
-->

E' possibile testare una qualsiasi configurazione smtp tramite la questa pagina di test.

Il sistema rileverà in automatico la configurazione di default, ma si potrà benissimo cambiarla in modo da provarne altre.

##### Versione HEAD

Inseriti le varie impostazioni, si potrà verificare il funzionamento di una determinata configurazione email.
#### Collegamenti tra versioni di test-smtp-page.md
* [test-smtp-page.md](../../../../../Notify/project_docs/test-smtp-page.md)
* [test-smtp-page.md](../../../../../Cms/project_docs/test-smtp-page.md)

##### Versione Incoming

Inseriti le varie impostazioni, si potrà verificare il funzionamento di una determinata configurazione email.

---

title: "test smtp page"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "test smtp page"
issues: []
discussions: []


<a id="translations-structure-template-2-8ee2e4c672"></a>

## Template di Struttura per le Traduzioni

Fonte `translations-structure-template-2.md`

#### Struttura Generale per i File di Traduzione

Ogni file di traduzione deve seguire questa struttura gerarchica:

```php
<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'Nome Singolare',
        'plural' => 'Nome Plurale',
    ],
    'navigation' => [
        'label' => 'Etichetta Menu',
        'group' => 'Gruppo Menu',
        'icon' => 'heroicon-o-icon-name',
        'sort' => 10, // ordine nel menu
    ],
    'fields' => [
        'field_name' => [
            'label' => 'Etichetta Campo',
            'placeholder' => 'Placeholder Campo',
            'helper_text' => 'Testo di aiuto',
        ],
        // altri campi...
    ],
    'actions' => [
        'action_name' => 'Etichetta Azione',
        // altre azioni...
    ],
    'messages' => [
        'success' => 'Messaggio di successo',
        'error' => 'Messaggio di errore',
        // altri messaggi...
    ],
    'notifications' => [
        'title' => 'Titolo Notifica',
        'body' => 'Corpo Notifica',
        // altre notifiche...
    ],
];
```

#### Esempio Specifico per SMS

```php
<?php

declare(strict_types=1);

return [
    'resource' => [
        'name' => 'SMS',
        'plural' => 'SMS',
    ],
    'navigation' => [
        'label' => 'Invio SMS',
        'group' => 'Notifiche',
        'icon' => 'heroicon-o-device-phone-mobile',
        'sort' => 10,
    ],
    'fields' => [
        'to' => [
            'label' => 'Destinatario',
            'placeholder' => 'Inserisci il numero di telefono',
            'helper_text' => 'Numero di telefono con prefisso internazionale (es. +39)',
        ],
        'message' => [
            'label' => 'Messaggio',
            'placeholder' => 'Inserisci il messaggio',
            'helper_text' => 'Il messaggio non può superare i 160 caratteri',
        ],
        'driver' => [
            'label' => 'Provider SMS',
            'placeholder' => 'Seleziona il provider',
            'helper_text' => 'Seleziona il provider da utilizzare per l\'invio',
        ],
    ],
    'actions' => [
        'send' => 'Invia SMS',
        'cancel' => 'Annulla',
    ],
    'messages' => [
        'success' => 'SMS inviato con successo',
        'error' => 'Errore nell\'invio SMS',
    ],
];
```

#### Convenzioni di Naming

1. **Nomi dei File**: snake_case (es. `send_sms.php`, non `send_s_m_s.php`)
2. **Acronimi**: Trattati come una singola parola (es. `send_aws_email.php`, non `send_a_w_s_email.php`)
3. **Chiavi**: snake_case per tutte le chiavi
4. **Struttura**: Gerarchica, non piatta


<a id="seasonal-email-system-implementation-2.divergenza-54e0def648"></a>

## Divergenza: `seasonal-email-system-implementation.md`

Fonte `wiki/integrations/_da-riconciliare/seasonal-email-system-implementation-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/seasonal-email-system-implementation.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/seasonal-email-system-implementation.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/seasonal-email-system-implementation.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).


<a id="seasonal-email-system-recommendations-2.divergenza-d5f0fcac0b"></a>

## Divergenza: `seasonal-email-system-recommendations.md`

Fonte `wiki/integrations/_da-riconciliare/seasonal-email-system-recommendations-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/seasonal-email-system-recommendations.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/seasonal-email-system-recommendations.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/seasonal-email-system-recommendations.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).

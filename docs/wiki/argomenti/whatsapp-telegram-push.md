---
title: "Notify · WhatsApp, Telegram e push"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, whatsapp-telegram-push]
qmd: "Notify WhatsApp, Telegram e push"
---

# Notify · WhatsApp, Telegram e push

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Git Commit & Push Workflow - AI Agent Rules](#git-commit-push-rule-2-c7faba3811) · `git-commit-push-rule-2.md`
- [Architettura Telegram Provider per SaluteOra](#telegram-provider-architecture-2-f524836167) · `telegram-provider-architecture-2.md`
- [Standard per Invio Messaggi Telegram nel Modulo Notify](#telegram-sending-standard-2-7a6527417a) · `telegram-sending-standard-2.md`
- [Architettura WhatsApp Provider per SaluteOra](#whatsapp-provider-architecture-2-a983ff1654) · `whatsapp-provider-architecture-2.md`
- [Standard per Invio Messaggi WhatsApp nel Modulo Notify](#whatsapp-sending-standard-2-c52c00cdb7) · `whatsapp-sending-standard-2.md`

<a id="git-commit-push-rule-2-c7faba3811"></a>

## Git Commit & Push Workflow - AI Agent Rules

Fonte `git-commit-push-rule-2.md`

**Status**: ✅ Active  
**Priority**: CRITICAL  
**Applies to**: All AI agents working on this repository

---

#### 🎯 CRITICAL RULE

##### **When You Are Sure Everything Works → COMMIT AND PUSH!**

**Rule**: 
> Quando sei sicuro che tutto funzioni, devi fare **git commit** e **git push** immediatamente!

**Why**:
- Changes not pushed are lost work
- GitHub Actions need committed code to run
- Other AI agents need to see your changes
- Verification requires code to be in repository
- Working code in working tree ≠ saved work

---

#### 📋 When to Commit & Push

##### ✅ **DO Commit & Push When**:

1. **GitHub Action Tested & Working**
   - Action completed with success ✅
   - All steps passed
   - Logs show expected behavior
   - → **COMMIT & PUSH IMMEDIATELY**

2. **Script Tested Locally**
   - Script runs without errors
   - Output is correct
   - Syntax is valid (`bash -n script.sh`)
   - → **COMMIT & PUSH**

3. **Documentation Created**
   - New docs files created
   - Existing docs updated
   - Content is accurate
   - → **COMMIT & PUSH**

4. **Configuration Changed**
   - Workflow files updated
   - Config files modified
   - Settings changed
   - → **COMMIT & PUSH**

5. **Bug Fixed**
   - Issue identified and resolved
   - Fix verified
   - → **COMMIT & PUSH**

##### ❌ **DON'T Commit & Push When**:

1. **Work In Progress**
   - Code is incomplete
   - Testing still ongoing
   - Known issues not fixed
   - → Wait until complete

2. **Unverified Changes**
   - Haven't tested yet
   - Not sure if it works
   - Need to verify first
   - → Test first, then commit

3. **Breaking Changes**
   - Changes that break existing functionality
   - Need coordination with other agents
   - → Coordinate first

---

#### 🔧 How to Commit & Push

##### Standard Workflow

```bash
# 1. Check what changed
git status

# 2. Add relevant files
git add <files>

# 3. Verify changes
git diff --cached

# 4. Commit with clear message
git commit -m "type: description"

# 5. Push immediately
git push origin <branch>
```

##### Commit Message Format

**Pattern**: `type: description`

**Types**:
- `feat:` - New feature
- `fix:` - Bug fix
- `docs:` - Documentation changes
- `ci:` - CI/CD changes
- `refactor:` - Code refactoring
- `test:` - Test additions/changes
- `chore:` - Maintenance tasks

**Examples**:
```bash
git commit -m "ci: Add sync remote repo GitHub Action"
git commit -m "docs: Add bashscripts documentation"
git commit -m "fix: Resolve symlink issues in CI"
git commit -m "feat: Implement auto-sync for submodules"
```

##### After GitHub Action Success

```bash
# Action completed successfully
# Verify in GitHub Actions tab

# Then immediately:
git add .github/workflows/sync-remote-repo.yml
git commit -m "ci: Add sync remote repo GitHub Action with manual trigger"
git push origin dev

# ✅ Work is now saved and visible to all agents
```

---

#### 🚨 Common Mistakes

##### ❌ WRONG: Not Pushing After Success

**Scenario**:
- GitHub Action runs successfully ✅
- Agent verifies logs show success
- Agent creates documentation
- **BUT** doesn't commit/push
- Next agent starts from old state
- Work is duplicated or lost

**CORRECT**:
```bash
# After verifying action success:
git add .
git commit -m "docs: Document successful sync action"
git push origin dev
```

##### ❌ WRONG: Committing Without Testing

**Scenario**:
- Create workflow file
- Commit immediately
- Push to remote
- Action fails due to syntax error
- Wastes CI/CD minutes

**CORRECT**:
```bash
# Before committing:
bash -n .github/workflows/sync-remote-repo.yml
# Verify syntax is OK

# Then commit:
git add .
git commit -m "ci: Add workflow (tested locally)"
git push
```

##### ❌ WRONG: Vague Commit Messages

**WRONG**:
```bash
git commit -m "fix stuff"
git commit -m "update"
git commit -m "changes"
```

**CORRECT**:
```bash
git commit -m "fix: Resolve gitmodules.ini path in sync script"
git commit -m "ci: Add manual trigger to sync workflow"
git commit -m "docs: Add sync remote repo documentation"
```

---

#### 📊 Verification Checklist

Before committing:

- [ ] Changes tested locally (if applicable)
- [ ] GitHub Action completed successfully (if applicable)
- [ ] Syntax is valid (`bash -n`, `yaml-lint`, etc.)
- [ ] No breaking changes (or coordinated)
- [ ] Commit message is clear and descriptive
- [ ] Only relevant files staged

After pushing:

- [ ] Verify on GitHub (commits tab)
- [ ] Check Actions tab (if workflow triggered)
- [ ] Confirm branch is up to date
- [ ] Document in relevant issues

---

#### 🎯 AI Agent Collaboration

##### Why This Matters for Multi-Agent

1. **Shared State**
   - All agents work from same codebase
   - Unpushed changes are invisible to others
   - Pushed changes are immediately available

2. **Avoid Duplication**
   - Agent A creates feature (doesn't push)
   - Agent B doesn't see it, creates duplicate
   - Wasted effort, potential conflicts

3. **Continuous Verification**
   - Agent A pushes working code
   - Agent B can verify and build on it
   - Progress is incremental and visible

4. **GitHub Actions**
   - Actions only run on committed code
   - Can't verify uncommitted changes
   - Push triggers automated testing

---

#### 📝 Examples from This Project

##### ✅ GOOD: Sync Remote Repo Action

**What Happened**:
1. Created workflow file
2. Tested on GitHub (triggered manually)
3. Verified success in logs
4. **Immediately committed and pushed**:
   ```bash
   git add .github/workflows/sync-remote-repo.yml
   git commit -m "ci: Add sync remote repo GitHub Action"
   git push origin dev
   ```
5. Next agent could see and verify

##### ❌ BAD: Documentation Not Pushed

**What Happened**:
1. Agent created documentation files
2. Verified content is correct
3. **Did NOT commit/push** (bashscripts/ is in .gitignore)
4. Next agent couldn't see docs
5. Had to recreate

**Lesson**: Even if in .gitignore, document what you did in issues/PRs

---

#### 🔐 Special Cases

##### Files in .gitignore

Some important files are in `.gitignore`:
- `bashscripts/` folder
- `laravel/Modules/*/docs/`
- `laravel/Themes/*/docs/`

**How to Handle**:
1. Document changes in GitHub issues
2. Create summary in main `docs/` folder
3. Reference ignored files in commit messages
4. Use GitHub Discussions for major changes

**Example**:
```bash
# Can't commit bashscripts/docs/, but can document it:
git add docs/BASHSCRIPTS_SYNC_SUMMARY.md
git commit -m "docs: Document bashscripts sync system
- Created docs in bashscripts/docs/git/subtrees/ (ignored)
- See issue #9 for testing details"
git push
```

##### Workflow-Only Changes

When only changing workflows:
```bash
git add .github/workflows/
git commit -m "ci: Update sync workflow
- Added manual trigger
- Fixed path handling
- Tested successfully (run #23047488623)"
git push
```

---

#### 📚 Related Documentation

- [Git Workflow](../../git-workflow.md)
- [Commit Message Guidelines](../../commit-messages.md)
- [GitHub Actions Guide](../../github-actions.md)
- [AI Agent Collaboration](../../ai-collaboration.md)

---

#### 🎯 Summary

**CRITICAL RULE**:
> Quando sei sicuro che tutto funzioni → **git commit && git push**

**Remember**:
- ✅ Tested + Working = Commit & Push
- ✅ Action Success = Commit & Push
- ✅ Docs Created = Commit & Push (or document in issues)
- ❌ Unverified = Don't Commit
- ❌ WIP = Don't Commit

**For AI Agents**:
- Your work isn't done until it's pushed
- Other agents can't see uncommitted changes
- GitHub Actions need committed code
- Progress = Committed + Pushed + Verified

---

**Status**: ✅ Active  
**Enforced**: Yes  
**Priority**: CRITICAL  
**Last Updated**: 2026-03-13


<a id="telegram-provider-architecture-2-f524836167"></a>

## Architettura Telegram Provider per SaluteOra

Fonte `telegram-provider-architecture-2.md`

Questo documento definisce l'architettura e gli standard per l'implementazione dei provider Telegram nel modulo Notify di SaluteOra, mantenendo coerenza con le architetture esistenti per SMS, email e WhatsApp.

#### Principi Architetturali Fondamentali

L'architettura dei provider Telegram segue gli stessi principi dei provider SMS, email e WhatsApp, rispettando i seguenti punti:

1. **Separazione delle Interfacce**: Le interfacce sono definite in `app/Contracts/`, mai nelle directory di implementazione
2. **Implementazioni in Directory Dedicate**: Tutte le azioni di provider sono in `app/Actions/Telegram/`
3. **Data Transfer Objects (DTO)**: Utilizzo di DTO specifici per i messaggi Telegram in `app/Datas/`
4. **Configurazione Centralizzata**: Configurazione in `config/telegram.php`

#### Struttura Directory e Namespace

```
/var/www/html/saluteora/laravel/Modules/Notify/
├── app/
│   ├── Actions/
│   │   └── Telegram/
│   │       ├── SendBotTelegramAction.php
│   │       └── SendApiTelegramAction.php
│   ├── Contracts/
│   │   └── TelegramProviderActionInterface.php
│   ├── Datas/
│   │   └── TelegramData.php
│   └── Channels/
│       └── TelegramChannel.php
└── config/
    └── telegram.php
```

#### Interfaccia del Provider Telegram

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Contracts;

use Modules\Notify\Datas\TelegramData;

/**
 * Interfaccia per tutte le azioni di invio Telegram.
 * 
 * Tutte le implementazioni di provider Telegram devono implementare questa interfaccia
 * per garantire una coerenza nel modo in cui vengono gestiti i messaggi
 * indipendentemente dal provider specifico utilizzato.
 */
interface TelegramProviderActionInterface
{
    /**
     * Invia un messaggio Telegram utilizzando il provider specifico.
     *
     * @param TelegramData $telegramData I dati del messaggio Telegram da inviare
     * @return array Risultato dell'operazione con almeno la chiave 'success'
     * @throws \Exception Se l'invio fallisce per motivi tecnici
     */
    public function execute(TelegramData $telegramData): array;
}
```

#### Data Transfer Object per Telegram

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Datas;

class TelegramData
{
    /**
     * @param string $chatId ID della chat di destinazione
     * @param string $text Testo del messaggio
     * @param string|null $parseMode Modalità di parsing del testo (HTML, Markdown, MarkdownV2)
     * @param bool $disableWebPagePreview Se disabilitare l'anteprima dei link
     * @param bool $disableNotification Se inviare il messaggio silenziosamente
     * @param int|null $replyToMessageId ID del messaggio a cui rispondere
     * @param array $replyMarkup Markup di risposta come tastiere inline o normali
     * @param array $files Array di file da inviare (opzionale)
     * @param array $buttons Array di bottoni inline (opzionale)
     * @param array $context Dati di contesto aggiuntivi (opzionale)
     */
    public function __construct(
        public readonly string $chatId,
        public readonly string $text,
        public readonly ?string $parseMode = null,
        public readonly bool $disableWebPagePreview = false,
        public readonly bool $disableNotification = false,
        public readonly ?int $replyToMessageId = null,
        public readonly array $replyMarkup = [],
        public readonly array $files = [],
        public readonly array $buttons = [],
        public readonly array $context = []
    ) {
    }
}
```

#### Configurazione Telegram

```php
<?php

// config/telegram.php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Telegram Provider
    |--------------------------------------------------------------------------
    |
    | This option controls the default provider that will be used to send
    | telegram messages.
    |
    */
    'default' => env('TELEGRAM_PROVIDER', 'bot'),
    
    /*
    |--------------------------------------------------------------------------
    | Telegram Providers
    |--------------------------------------------------------------------------
    |
    | Here you may configure the telegram providers for your application.
    |
    */
    'providers' => [
        'bot' => [
            'token' => env('TELEGRAM_BOT_TOKEN'),
            'api_url' => env('TELEGRAM_API_URL', 'https://api.telegram.org'),
            'certificate_path' => env('TELEGRAM_CERTIFICATE_PATH'),
        ],
        
        'api' => [
            'token' => env('TELEGRAM_API_TOKEN'),
            'api_id' => env('TELEGRAM_API_ID'),
            'api_hash' => env('TELEGRAM_API_HASH'),
            'proxy' => env('TELEGRAM_PROXY'),
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Global Debug Mode
    |--------------------------------------------------------------------------
    */
    'debug' => env('TELEGRAM_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Telegram Queue
    |--------------------------------------------------------------------------
    */
    'queue' => env('TELEGRAM_QUEUE', 'default'),

    /*
    |--------------------------------------------------------------------------
    | Global Timeout
    |--------------------------------------------------------------------------
    */
    'timeout' => env('TELEGRAM_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Default Chat ID
    |--------------------------------------------------------------------------
    */
    'default_chat_id' => env('TELEGRAM_DEFAULT_CHAT_ID'),

    /*
    |--------------------------------------------------------------------------
    | Retry Configuration
    |--------------------------------------------------------------------------
    */
    'retry' => [
        'attempts' => env('TELEGRAM_RETRY_ATTEMPTS', 3),
        'delay' => env('TELEGRAM_RETRY_DELAY', 60),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */
    'rate_limit' => [
        'enabled' => env('TELEGRAM_RATE_LIMIT_ENABLED', true),
        'max_attempts' => env('TELEGRAM_RATE_LIMIT_MAX_ATTEMPTS', 30),
        'decay_minutes' => env('TELEGRAM_RATE_LIMIT_DECAY_MINUTES', 1),
    ],
];
```

#### Implementazione dei Provider Telegram

##### Provider Bot Telegram (Esempio)

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Telegram;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;
use Modules\Notify\Contracts\TelegramProviderActionInterface;
use Modules\Notify\Datas\TelegramData;
use Spatie\QueueableAction\QueueableAction;

final class SendBotTelegramAction implements TelegramProviderActionInterface
{
    use QueueableAction;

    private string $token;
    private string $apiUrl;
    private ?string $certificatePath;
    private bool $debug;
    private int $timeout;

    /**
     * Create a new action instance.
     *
     * @throws Exception Se le credenziali non sono configurate
     */
    public function __construct()
    {
        $token = config('telegram.providers.bot.token');
        
        if (!is_string($token)) {
            throw new Exception('Il token del bot Telegram deve essere configurato in config/telegram.php');
        }
        
        $this->token = $token;
        $this->apiUrl = rtrim(config('telegram.providers.bot.api_url', 'https://api.telegram.org'), '/');
        $this->certificatePath = config('telegram.providers.bot.certificate_path');
        
        // Parametri globali
        $this->debug = (bool) config('telegram.debug', false);
        $this->timeout = (int) config('telegram.timeout', 30);
    }

    /**
     * Execute the action.
     *
     * @param TelegramData $telegramData I dati del messaggio Telegram
     * @return array Risultato dell'operazione
     * @throws Exception In caso di errore durante l'invio
     */
    public function execute(TelegramData $telegramData): array
    {
        $client = new Client([
            'base_uri' => $this->apiUrl,
            'timeout' => $this->timeout,
            'http_errors' => false,
        ]);
        
        try {
            // Prepara i parametri per la richiesta
            $params = [
                'chat_id' => $telegramData->chatId,
                'text' => $telegramData->text,
            ];
            
            // Aggiungi parametri opzionali se presenti
            if ($telegramData->parseMode) {
                $params['parse_mode'] = $telegramData->parseMode;
            }
            
            if ($telegramData->disableWebPagePreview) {
                $params['disable_web_page_preview'] = true;
            }
            
            if ($telegramData->disableNotification) {
                $params['disable_notification'] = true;
            }
            
            if ($telegramData->replyToMessageId) {
                $params['reply_to_message_id'] = $telegramData->replyToMessageId;
            }
            
            // Gestione dei pulsanti
            if (!empty($telegramData->buttons)) {
                $params['reply_markup'] = json_encode([
                    'inline_keyboard' => $this->formatButtons($telegramData->buttons),
                ]);
            } elseif (!empty($telegramData->replyMarkup)) {
                $params['reply_markup'] = json_encode($telegramData->replyMarkup);
            }
            
            // Determina se inviare un messaggio semplice o con file
            if (empty($telegramData->files)) {
                // Messaggio semplice
                $response = $client->post(
                    "/bot{$this->token}/sendMessage",
                    ['form_params' => $params]
                );
            } else {
                // Messaggio con file (solo primo file supportato)
                $file = $telegramData->files[0];
                $method = $this->determineFileMethod($file);
                
                // Aggiunge il file come multipart
                $multipart = [
                    [
                        'name' => 'chat_id',
                        'contents' => $telegramData->chatId,
                    ],
                    [
                        'name' => 'caption',
                        'contents' => $telegramData->text,
                    ],
                ];
                
                // Aggiunge il file alla richiesta multipart
                $multipart[] = [
                    'name' => $this->getFileParameterName($method),
                    'contents' => fopen($file['path'], 'r'),
                    'filename' => $file['name'] ?? basename($file['path']),
                ];
                
                // Aggiunge parametri opzionali
                if ($telegramData->parseMode) {
                    $multipart[] = [
                        'name' => 'parse_mode',
                        'contents' => $telegramData->parseMode,
                    ];
                }
                
                if (!empty($telegramData->buttons)) {
                    $multipart[] = [
                        'name' => 'reply_markup',
                        'contents' => json_encode([
                            'inline_keyboard' => $this->formatButtons($telegramData->buttons),
                        ]),
                    ];
                }
                
                $response = $client->post(
                    "/bot{$this->token}/{$method}",
                    ['multipart' => $multipart]
                );
            }
            
            // Elabora la risposta
            $statusCode = $response->getStatusCode();
            $responseBody = json_decode((string) $response->getBody(), true);
            
            if ($statusCode === 200 && ($responseBody['ok'] ?? false)) {
                return [
                    'success' => true,
                    'message_id' => $responseBody['result']['message_id'] ?? null,
                    'provider' => 'telegram-bot',
                    'data' => $responseBody['result'] ?? [],
                ];
            }
            
            // Log in caso di errore
            if ($this->debug) {
                Log::error('Telegram error', [
                    'status_code' => $statusCode,
                    'response' => $responseBody,
                ]);
            }
            
            return [
                'success' => false,
                'error' => $responseBody['description'] ?? 'Unknown error',
                'provider' => 'telegram-bot',
                'status_code' => $statusCode,
                'data' => $responseBody,
            ];
        } catch (ClientException $e) {
            // Log dell'errore dettagliato
            if ($this->debug) {
                Log::error('Telegram request error', [
                    'exception' => $e->getMessage(),
                    'response' => $e->getResponse() ? (string) $e->getResponse()->getBody() : null,
                ]);
            }
            
            throw new Exception('Errore durante l\'invio del messaggio Telegram: ' . $e->getMessage(), 0, $e);
        } catch (Exception $e) {
            // Log dell'errore generico
            if ($this->debug) {
                Log::error('Telegram general error', [
                    'exception' => $e->getMessage(),
                ]);
            }
            
            throw new Exception('Errore durante l\'invio del messaggio Telegram: ' . $e->getMessage(), 0, $e);
        }
    }
    
    /**
     * Formatta i pulsanti per Telegram.
     *
     * @param array $buttons Array di pulsanti
     * @return array Pulsanti formattati per Telegram
     */
    private function formatButtons(array $buttons): array
    {
        $formattedButtons = [];
        $row = [];
        
        foreach ($buttons as $button) {
            $buttonData = [];
            
            if (isset($button['text'])) {
                $buttonData['text'] = $button['text'];
            }
            
            if (isset($button['url'])) {
                $buttonData['url'] = $button['url'];
            } elseif (isset($button['callback_data'])) {
                $buttonData['callback_data'] = $button['callback_data'];
            }
            
            $row[] = $buttonData;
            
            // Se è impostato 'new_row' o è l'ultimo pulsante, aggiungi la riga
            if (($button['new_row'] ?? false) || end($buttons) === $button) {
                $formattedButtons[] = $row;
                $row = [];
            }
        }
        
        return $formattedButtons;
    }
    
    /**
     * Determina il metodo API appropriato per inviare un determinato tipo di file.
     *
     * @param array $file Informazioni sul file
     * @return string Nome del metodo API Telegram
     */
    private function determineFileMethod(array $file): string
    {
        $type = $file['type'] ?? $this->guessFileType($file['path']);
        
        return match ($type) {
            'photo' => 'sendPhoto',
            'audio' => 'sendAudio',
            'document' => 'sendDocument',
            'video' => 'sendVideo',
            'animation' => 'sendAnimation',
            'voice' => 'sendVoice',
            'video_note' => 'sendVideoNote',
            default => 'sendDocument',
        };
    }
    
    /**
     * Ottiene il nome del parametro per il file in base al metodo.
     *
     * @param string $method Nome del metodo API
     * @return string Nome del parametro per il file
     */
    private function getFileParameterName(string $method): string
    {
        return match ($method) {
            'sendPhoto' => 'photo',
            'sendAudio' => 'audio',
            'sendDocument' => 'document',
            'sendVideo' => 'video',
            'sendAnimation' => 'animation',
            'sendVoice' => 'voice',
            'sendVideoNote' => 'video_note',
            default => 'document',
        };
    }
    
    /**
     * Indovina il tipo di file in base all'estensione.
     *
     * @param string $path Percorso del file
     * @return string Tipo di file per Telegram
     */
    private function guessFileType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        
        return match ($extension) {
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'photo',
            'mp3', 'm4a', 'ogg' => 'audio',
            'mp4' => 'video',
            'gif' => 'animation',
            'ogg', 'oga' => 'voice',
            default => 'document',
        };
    }
}
```

#### Notifica Laravel per Telegram

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Notify\Channels\TelegramChannel;
use Modules\Notify\Datas\TelegramData;

class TelegramNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param string $text Testo del messaggio
     * @param array $files Allegati opzionali
     * @param array $buttons Pulsanti inline opzionali
     * @param array $options Opzioni aggiuntive
     */
    public function __construct(
        public readonly string $text,
        public readonly array $files = [],
        public readonly array $buttons = [],
        public readonly array $options = []
    ) {
    }

    /**
     * Ottieni i canali di consegna.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [TelegramChannel::class];
    }

    /**
     * Ottieni la rappresentazione Telegram della notifica.
     */
    public function toTelegram(object $notifiable): TelegramData
    {
        // Ottieni il chat_id dal notifiable o dalla configurazione predefinita
        $chatId = $notifiable->routeNotificationForTelegram($this) 
            ?? config('telegram.default_chat_id');
        
        if (!$chatId) {
            throw new \Exception('Nessun chat_id specificato per la notifica Telegram');
        }
        
        // Prepara i parametri opzionali
        $parseMode = $this->options['parse_mode'] ?? 'HTML';
        $disableWebPagePreview = $this->options['disable_web_page_preview'] ?? false;
        $disableNotification = $this->options['disable_notification'] ?? false;
        $replyToMessageId = $this->options['reply_to_message_id'] ?? null;
        $replyMarkup = $this->options['reply_markup'] ?? [];
        
        return new TelegramData(
            chatId: $chatId,
            text: $this->text,
            parseMode: $parseMode,
            disableWebPagePreview: $disableWebPagePreview,
            disableNotification: $disableNotification,
            replyToMessageId: $replyToMessageId,
            replyMarkup: $replyMarkup,
            files: $this->files,
            buttons: $this->buttons,
            context: $this->options
        );
    }
}
```

#### Canale Telegram

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Channels;

use Exception;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Modules\Notify\Actions\Telegram\SendBotTelegramAction;
use Modules\Notify\Actions\Telegram\SendApiTelegramAction;
use Modules\Notify\Datas\TelegramData;

class TelegramChannel
{
    /**
     * Invia la notifica specificata.
     *
     * @param mixed $notifiable
     * @param \Illuminate\Notifications\Notification $notification
     * @return array|null
     */
    public function send($notifiable, Notification $notification): ?array
    {
        if (! method_exists($notification, 'toTelegram')) {
            throw new Exception('La notifica deve implementare il metodo toTelegram()');
        }

        $telegramData = $notification->toTelegram($notifiable);

        if (! $telegramData instanceof TelegramData) {
            throw new Exception('Il metodo toTelegram() deve restituire un\'istanza di TelegramData');
        }

        // Recupera il provider predefinito dalla configurazione
        $provider = $telegramData->context['provider'] ?? config('telegram.default', 'bot');

        // Seleziona l'azione appropriata in base al provider
        $action = match ($provider) {
            'bot' => app(SendBotTelegramAction::class),
            'api' => app(SendApiTelegramAction::class),
            default => throw new Exception("Provider Telegram non supportato: {$provider}")
        };

        try {
            // Esegui l'azione e ottieni il risultato
            $result = $action->execute($telegramData);

            // Log del risultato se in debug mode
            if (config('telegram.debug', false)) {
                Log::info('Telegram message sent', [
                    'provider' => $provider,
                    'result' => $result,
                ]);
            }

            return $result;
        } catch (Exception $e) {
            Log::error('Telegram message sending failed', [
                'provider' => $provider,
                'exception' => $e->getMessage(),
            ]);

            // Rilancia l'eccezione solo in ambiente di sviluppo o se specificato nella configurazione
            if (config('app.debug', false) || config('telegram.throw_exceptions', false)) {
                throw $e;
            }

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'provider' => $provider,
            ];
        }
    }
}
```

#### Integrazione con l'API di Telegram

##### Bot API di Telegram

La Bot API di Telegram è la soluzione più comune per integrare Telegram nelle applicazioni:

1. **Creazione di un Bot**: Utilizzare @BotFather su Telegram per creare un nuovo bot
2. **Ottenere il Token**: Una volta creato il bot, BotFather fornirà un token API
3. **Configurazione Webhook**: Per ricevere aggiornamenti in tempo reale, configurare un webhook
4. **Gestione degli Aggiornamenti**: Implementare endpoint per ricevere aggiornamenti dal bot

##### TDLib (Telegram Database Library)

Per funzionalità avanzate o accesso all'API client completa:

1. **Installazione di TDLib**: Compilare o installare la libreria TDLib
2. **Configurazione Credenziali**: Ottenere API ID e API Hash da my.telegram.org
3. **Autenticazione Utente**: Implementare flusso di autenticazione utente o bot
4. **Operazioni API**: Utilizzare metodi TDLib per operazioni avanzate

#### Best Practices per i Messaggi Telegram

1. **Rispettare i Limiti di Rate**: Telegram limita le richieste API a 30 messaggi al secondo
2. **Utilizzare ParseMode Appropriato**: Supporto per formattazione HTML e Markdown
3. **Gestire Correttamente i File**: Rispettare i limiti di dimensione per i file allegati
4. **Implementare Retry con Backoff**: Per gestire interruzioni temporanee del servizio
5. **Utilizzare Webhooks**: Per ricevere risposte in tempo reale
6. **Sicurezza**: Proteggere token bot e credenziali API
7. **Localizzazione**: Supportare più lingue nei messaggi

#### Aggiornamento della Configurazione

In fase di installazione:

1. Creare un bot Telegram tramite @BotFather
2. Ottenere il token bot e aggiungerlo al file `.env`
3. Implementare l'endpoint webhook se necessario
4. Configurare l'URL del webhook se si utilizza la Bot API

#### Troubleshooting

##### Problemi Comuni e Soluzioni

1. **Errore di Autenticazione**: Verificare token del bot e credenziali API
2. **Rate Limiting**: Implementare coda e pausa tra le richieste
3. **Errori di Formattazione**: Verificare la correttezza della sintassi HTML/Markdown
4. **Errori Webhook**: Verificare che l'URL sia accessibile e con SSL valido
5. **Dimensione File**: Rispettare i limiti di dimensione dei file


<a id="telegram-sending-standard-2-7a6527417a"></a>

## Standard per Invio Messaggi Telegram nel Modulo Notify

Fonte `telegram-sending-standard-2.md`

#### Introduzione
Questa guida definisce lo standard per l'invio di messaggi Telegram all'interno del modulo Notify, seguendo la stessa architettura modulare, configurazione e best practice già adottate per email, SMS e WhatsApp. L'obiettivo è garantire coerenza, riusabilità e facilità di manutenzione, indipendentemente dal provider utilizzato (Bot API ufficiale, pacchetti community, ecc.).

---

title: "telegram sending standard"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "telegram sending standard"
issues: []
discussions: []
#### 1. Struttura delle Azioni Telegram

- Ogni provider Telegram deve avere una propria action in `app/Actions/Telegram`.
- Tutte le azioni devono implementare una interfaccia comune, ad esempio `TelegramActionInterface` (da posizionare in `app/Contracts`).
- Le azioni devono accettare un DTO standardizzato (es. `TelegramMessageData` in `app/Datas`).
- La naming convention è: `Send<Provider>TelegramAction.php` (es. `SendBotApiTelegramAction.php`).

**Esempio di interfaccia:**
```php
namespace Modules\Notify\Contracts;

use Modules\Notify\Datas\TelegramMessageData;

interface TelegramActionInterface
{
    /**
     * Invia un messaggio Telegram tramite provider specifico.
     * @param TelegramMessageData $data
     * @return array
     */
    public function execute(TelegramMessageData $data): array;
}
```

---

#### 2. Configurazione

- Tutti i provider Telegram vanno configurati in `config/telegram.php` (o in una sezione dedicata di `config/services.php` o `config/notify.php`).
- I parametri generici (retry, rate_limit, timeout, circuit_breaker, debug) devono essere globali e non duplicati nei singoli driver.
- I parametri specifici del provider (es. bot_token, chat_id, endpoint) vanno nella sezione del driver.

**Esempio di configurazione:**
```php
return [
    'default' => env('TELEGRAM_DRIVER', 'botapi'),
    'drivers' => [
        'botapi' => [
            'bot_token' => env('TELEGRAM_BOT_TOKEN'),
            'default_chat_id' => env('TELEGRAM_DEFAULT_CHAT_ID'),
        ],
        // ... altri provider
    ],
    'debug' => env('TELEGRAM_DEBUG', false),
    'retry' => [
        'attempts' => env('TELEGRAM_RETRY_ATTEMPTS', 3),
        'delay' => env('TELEGRAM_RETRY_DELAY', 60),
    ],
    'rate_limit' => [
        'enabled' => env('TELEGRAM_RATE_LIMIT_ENABLED', true),
        'max_attempts' => env('TELEGRAM_RATE_LIMIT_MAX_ATTEMPTS', 60),
        'decay_minutes' => env('TELEGRAM_RATE_LIMIT_DECAY_MINUTES', 1),
    ],
    'timeout' => env('TELEGRAM_TIMEOUT', 30),
];
```

---

#### 3. DTO Standardizzato

- I dati del messaggio Telegram devono essere incapsulati in un DTO in `app/Datas/TelegramMessageData.php`.
- Utilizzare `spatie/laravel-data` per la validazione e la tipizzazione.

**Esempio:**
```php
namespace Modules\Notify\Datas;

use Spatie\LaravelData\Data;

class TelegramMessageData extends Data
{
    public string $chat_id;
    public string $text;
    public ?array $options = null; // opzionale, per markup, media, ecc.
}
```

---

#### 4. Esempio di Implementazione di una Action

```php
namespace Modules\Notify\Actions\Telegram;

use Exception;
use GuzzleHttp\Client;
use Modules\Notify\Contracts\TelegramActionInterface;
use Modules\Notify\Datas\TelegramMessageData;
use Spatie\QueueableAction\QueueableAction;

final class SendBotApiTelegramAction implements TelegramActionInterface
{
    use QueueableAction;

    public function execute(TelegramMessageData $data): array
    {
        $client = new Client();
        $botToken = config('telegram.drivers.botapi.bot_token');
        $endpoint = 'https://api.telegram.org/bot' . $botToken . '/sendMessage';

        $body = [
            'chat_id' => $data->chat_id,
            'text' => $data->text,
        ];
        if ($data->options) {
            $body = array_merge($body, $data->options);
        }

        try {
            $response = $client->post($endpoint, [
                'json' => $body,
            ]);
            return [
                'status_code' => $response->getStatusCode(),
                'body' => $response->getBody()->getContents(),
            ];
        } catch (Exception $e) {
            throw new Exception('Errore invio Telegram: ' . $e->getMessage(), $e->getCode(), $e);
        }
    }
}
```

---

#### 5. Utilizzo e Queue

**Invio sincrono:**
```php
use Modules\Notify\Datas\TelegramMessageData;
use Modules\Notify\Actions\Telegram\SendBotApiTelegramAction;

$data = new TelegramMessageData(
    chat_id: '123456789',
    text: 'Messaggio di test'
);

$action = new SendBotApiTelegramAction();
$result = $action->execute($data);
```

**Invio asincrono (in coda):**
```php
$action->onQueue('telegram')->execute($data);
```

---

#### 6. Gestione Errori e Logging

- Gestire tutte le eccezioni e loggare errori critici.
- Restituire sempre un array con `status_code` e `body`.
- Implementare retry e circuit breaker secondo la configurazione globale.

---

#### 7. Best Practice

- **Non duplicare parametri generici nei driver**: retry, rate_limit, timeout, debug sono globali.
- **DTO obbligatorio**: nessun invio senza validazione dati.
- **Naming e path**: rispettare PSR-4, tutto minuscolo per `app/`.
- **Mai riferimenti a progetti specifici**.
- **Documentare ogni provider aggiunto**.
- **Testare ogni action in modo indipendente**.
- **Aggiornare la documentazione ad ogni modifica strutturale**.

---

#### 8. Provider Supportati e Link Utili

- [Telegram Bot API](https://core.telegram.org/bots/api)
- [irazasyed/telegram-bot-sdk](https://github.com/irazasyed/telegram-bot-sdk)
- [spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action)
- [Esempi community](https://laracasts.com/discuss/channels/laravel/telegram-bot-integration)
- [Altri pacchetti open source](https://github.com/telegram-bot-sdk/telegram-bot-sdk), [sycho/laravel-telegram-notifications](https://github.com/sycho/laravel-telegram-notifications)

---

#### 9. Testing

- Ogni action deve avere test di unità e di integrazione.
- Simulare risposte dei provider e gestire casi di errore.
- Verificare la validazione dei DTO.

---

#### 10. Troubleshooting

- Verificare sempre la configurazione delle credenziali.
- Controllare i log in caso di errori di invio.
- Usare strumenti di monitoraggio per le code e i retry.

---

#### 11. Aggiornamento Regole e Memorie

- Aggiornare sempre le regole interne, la documentazione e le memorie ogni volta che si aggiunge o modifica un provider Telegram.
- Non ripetere mai errori di path, naming, duplicazione parametri o riferimenti a progetti specifici.

---

**Seguendo questo standard, l'invio di messaggi Telegram sarà sempre coerente, sicuro, testabile e facilmente estendibile.**


<a id="whatsapp-provider-architecture-2-a983ff1654"></a>

## Architettura WhatsApp Provider per SaluteOra

Fonte `whatsapp-provider-architecture-2.md`

Questo documento definisce l'architettura e gli standard per l'implementazione dei provider WhatsApp nel modulo Notify di SaluteOra, mantenendo coerenza con le architetture esistenti per SMS ed email.

#### Principi Architetturali Fondamentali

L'architettura dei provider WhatsApp segue gli stessi principi dei provider SMS ed email, rispettando i seguenti punti:

1. **Separazione delle Interfacce**: Le interfacce sono definite in `app/Contracts/`, mai nelle directory di implementazione
2. **Implementazioni in Directory Dedicate**: Tutte le azioni di provider sono in `app/Actions/WhatsApp/`
3. **Data Transfer Objects (DTO)**: Utilizzo di DTO specifici per i messaggi WhatsApp in `app/Datas/`
4. **Configurazione Centralizzata**: Configurazione in `config/whatsapp.php`

#### Struttura Directory e Namespace

```
/var/www/html/saluteora/laravel/Modules/Notify/
├── app/
│   ├── Actions/
│   │   └── WhatsApp/
│   │       ├── SendTwilioWhatsAppAction.php
│   │       ├── SendMeta360WhatsAppAction.php
│   │       └── SendVonageWhatsAppAction.php
│   ├── Contracts/
│   │   └── WhatsAppProviderActionInterface.php
│   ├── Datas/
│   │   └── WhatsAppData.php
│   └── Channels/
│       └── WhatsAppChannel.php
└── config/
    └── whatsapp.php
```

#### Interfaccia del Provider WhatsApp

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Contracts;

use Modules\Notify\Datas\WhatsAppData;

/**
 * Interfaccia per tutte le azioni di invio WhatsApp.
 * 
 * Tutte le implementazioni di provider WhatsApp devono implementare questa interfaccia
 * per garantire una coerenza nel modo in cui vengono gestiti i messaggi
 * indipendentemente dal provider specifico utilizzato.
 */
interface WhatsAppProviderActionInterface
{
    /**
     * Invia un messaggio WhatsApp utilizzando il provider specifico.
     *
     * @param WhatsAppData $whatsAppData I dati del messaggio WhatsApp da inviare
     * @return array Risultato dell'operazione con almeno la chiave 'success'
     * @throws \Exception Se l'invio fallisce per motivi tecnici
     */
    public function execute(WhatsAppData $whatsAppData): array;
}
```

#### Data Transfer Object per WhatsApp

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Datas;

class WhatsAppData
{
    /**
     * @param string $to Numero di telefono del destinatario in formato internazionale E.164 (es. +393401234567)
     * @param string $from Numero di telefono o ID mittente (specifico del provider)
     * @param string $body Testo del messaggio
     * @param array $attachments Array di allegati (opzionale)
     * @param array $interactive Componenti interattivi come bottoni o liste (opzionale)
     * @param array $template Informazioni sul template da utilizzare (opzionale)
     * @param array $context Dati di contesto per il messaggio (opzionale)
     */
    public function __construct(
        public readonly string $to,
        public readonly string $from,
        public readonly string $body,
        public readonly array $attachments = [],
        public readonly array $interactive = [],
        public readonly array $template = [],
        public readonly array $context = []
    ) {
    }
}
```

#### Configurazione WhatsApp

```php
// config/whatsapp.php

return [
    'default' => env('WHATSAPP_PROVIDER', 'twilio'),
    
    'providers' => [
        'twilio' => [
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
            'from_phone_number' => env('TWILIO_WHATSAPP_FROM'),
            'edge' => env('TWILIO_EDGE', 'frankfurt'),
        ],
        
        'meta360' => [
            'app_id' => env('META_APP_ID'),
            'app_secret' => env('META_APP_SECRET'),
            'business_account_id' => env('META_BUSINESS_ACCOUNT_ID'),
            'phone_number_id' => env('META_PHONE_NUMBER_ID'),
            'access_token' => env('META_WHATSAPP_ACCESS_TOKEN'),
        ],
        
        'vonage' => [
            'api_key' => env('VONAGE_API_KEY'),
            'api_secret' => env('VONAGE_API_SECRET'),
            'from_number' => env('VONAGE_WHATSAPP_FROM'),
        ],
    ],
    
    // Configurazioni globali per tutti i provider
    'from' => env('WHATSAPP_FROM'),
    'debug' => (bool) env('WHATSAPP_DEBUG', false),
    'timeout' => (int) env('WHATSAPP_TIMEOUT', 30),
    'retry' => [
        'enabled' => (bool) env('WHATSAPP_RETRY_ENABLED', true),
        'attempts' => (int) env('WHATSAPP_RETRY_ATTEMPTS', 3),
        'delay' => (int) env('WHATSAPP_RETRY_DELAY', 5),
    ],
];
```

#### Implementazione dei Provider WhatsApp

##### Provider Twilio (Esempio)

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\WhatsApp;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\Notify\Contracts\WhatsAppProviderActionInterface;
use Modules\Notify\Datas\WhatsAppData;
use Spatie\QueueableAction\QueueableAction;

final class SendTwilioWhatsAppAction implements WhatsAppProviderActionInterface
{
    use QueueableAction;

    private string $accountSid;
    private string $authToken;
    private string $fromPhoneNumber;
    private string $edge;
    private bool $debug;
    private int $timeout;

    /**
     * Create a new action instance.
     *
     * @throws Exception Se le credenziali non sono configurate
     */
    public function __construct()
    {
        $accountSid = config('whatsapp.providers.twilio.account_sid');
        $authToken = config('whatsapp.providers.twilio.auth_token');
        
        if (!is_string($accountSid) || !is_string($authToken)) {
            throw new Exception('Twilio Account SID e Auth Token devono essere configurati in config/whatsapp.php');
        }
        
        $this->accountSid = $accountSid;
        $this->authToken = $authToken;
        $this->fromPhoneNumber = config('whatsapp.providers.twilio.from_phone_number') ?? config('whatsapp.from');
        $this->edge = config('whatsapp.providers.twilio.edge', 'frankfurt');
        
        // Parametri globali
        $this->debug = (bool) config('whatsapp.debug', false);
        $this->timeout = (int) config('whatsapp.timeout', 30);
    }

    /**
     * Execute the action.
     *
     * @param WhatsAppData $whatsAppData I dati del messaggio WhatsApp
     * @return array Risultato dell'operazione
     * @throws Exception In caso di errore durante l'invio
     */
    public function execute(WhatsAppData $whatsAppData): array
    {
        // Normalizza il numero di telefono
        $to = $this->normalizePhoneNumber($whatsAppData->to);
        
        // Crea il client Twilio
        $client = new Client([
            'base_uri' => "https://api.{$this->edge}.twilio.com/2010-04-01/",
            'auth' => [$this->accountSid, $this->authToken],
            'timeout' => $this->timeout,
            'http_errors' => false,
        ]);
        
        // Prepara il payload del messaggio
        $from = "whatsapp:{$whatsAppData->from}";
        $to = "whatsapp:{$to}";
        
        try {
            $payload = [
                'form_params' => [
                    'From' => $from,
                    'To' => $to,
                    'Body' => $whatsAppData->body,
                ],
            ];
            
            // Gestione degli allegati
            if (!empty($whatsAppData->attachments)) {
                $payload['form_params']['MediaUrl'] = $whatsAppData->attachments[0];
            }
            
            // Invia la richiesta
            $response = $client->post(
                "Accounts/{$this->accountSid}/Messages.json",
                $payload
            );
            
            // Elabora la risposta
            $statusCode = $response->getStatusCode();
            $responseBody = json_decode((string) $response->getBody(), true);
            
            if ($statusCode >= 200 && $statusCode < 300) {
                return [
                    'success' => true,
                    'message_id' => $responseBody['sid'] ?? null,
                    'provider' => 'twilio',
                    'data' => $responseBody,
                ];
            }
            
            // Log in caso di errore
            if ($this->debug) {
                Log::error('Twilio WhatsApp error', [
                    'status_code' => $statusCode,
                    'response' => $responseBody,
                ]);
            }
            
            return [
                'success' => false,
                'error' => $responseBody['message'] ?? 'Unknown error',
                'provider' => 'twilio',
                'status_code' => $statusCode,
                'data' => $responseBody,
            ];
        } catch (ClientException $e) {
            // Log dell'errore dettagliato
            if ($this->debug) {
                Log::error('Twilio WhatsApp request error', [
                    'exception' => $e->getMessage(),
                    'response' => $e->getResponse() ? (string) $e->getResponse()->getBody() : null,
                ]);
            }
            
            throw new Exception('Errore durante l\'invio del messaggio WhatsApp con Twilio: ' . $e->getMessage(), 0, $e);
        } catch (Exception $e) {
            // Log dell'errore generico
            if ($this->debug) {
                Log::error('Twilio WhatsApp general error', [
                    'exception' => $e->getMessage(),
                ]);
            }
            
            throw new Exception('Errore durante l\'invio del messaggio WhatsApp con Twilio: ' . $e->getMessage(), 0, $e);
        }
    }
    
    /**
     * Normalizza il numero di telefono nel formato internazionale E.164.
     *
     * @param string $phoneNumber Il numero di telefono da normalizzare
     * @return string Il numero normalizzato
     */
    private function normalizePhoneNumber(string $phoneNumber): string
    {
        // Rimuovi tutti i caratteri non numerici
        $phoneNumber = preg_replace('/[^0-9+]/', '', $phoneNumber);
        
        // Se il numero inizia con 00, sostituisci con +
        if (Str::startsWith($phoneNumber, '00')) {
            $phoneNumber = '+' . mb_substr($phoneNumber, 2);
        }
        
        // Se il numero non ha prefisso internazionale, aggiungi +39 (Italia)
        if (!Str::startsWith($phoneNumber, '+')) {
            $phoneNumber = '+39' . $phoneNumber;
        }
        
        return $phoneNumber;
    }
}
```

#### Notifica Laravel per WhatsApp

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\Notify\Channels\WhatsAppChannel;
use Modules\Notify\Datas\WhatsAppData;

class WhatsAppNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param string $message Contenuto del messaggio
     * @param array $attachments Allegati opzionali
     * @param array $options Opzioni aggiuntive
     */
    public function __construct(
        public readonly string $message,
        public readonly array $attachments = [],
        public readonly array $options = []
    ) {
    }

    /**
     * Ottieni i canali di consegna.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [WhatsAppChannel::class];
    }

    /**
     * Ottieni la rappresentazione WhatsApp della notifica.
     */
    public function toWhatsApp(object $notifiable): WhatsAppData
    {
        $from = $this->options['from'] ?? config('whatsapp.from');
        
        // Ottieni il numero dal notifiable
        $to = $notifiable->routeNotificationForWhatsApp($this);
        
        return new WhatsAppData(
            to: $to,
            from: $from,
            body: $this->message,
            attachments: $this->attachments,
            interactive: $this->options['interactive'] ?? [],
            template: $this->options['template'] ?? [],
            context: $this->options['context'] ?? []
        );
    }
}
```

#### Canale WhatsApp

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Channels;

use Exception;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Modules\Notify\Actions\WhatsApp\SendTwilioWhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendMeta360WhatsAppAction;
use Modules\Notify\Actions\WhatsApp\SendVonageWhatsAppAction;
use Modules\Notify\Datas\WhatsAppData;

class WhatsAppChannel
{
    /**
     * Invia la notifica specificata.
     *
     * @param mixed $notifiable
     * @param \Illuminate\Notifications\Notification $notification
     * @return array|null
     */
    public function send($notifiable, Notification $notification): ?array
    {
        if (! method_exists($notification, 'toWhatsApp')) {
            throw new Exception('La notifica deve implementare il metodo toWhatsApp()');
        }

        $whatsAppData = $notification->toWhatsApp($notifiable);

        if (! $whatsAppData instanceof WhatsAppData) {
            throw new Exception('Il metodo toWhatsApp() deve restituire un\'istanza di WhatsAppData');
        }

        // Recupera il provider predefinito dalla configurazione
        $provider = $whatsAppData->context['provider'] ?? config('whatsapp.default', 'twilio');

        // Seleziona l'azione appropriata in base al provider
        $action = match ($provider) {
            'twilio' => app(SendTwilioWhatsAppAction::class),
            'meta360' => app(SendMeta360WhatsAppAction::class),
            'vonage' => app(SendVonageWhatsAppAction::class),
            default => throw new Exception("Provider WhatsApp non supportato: {$provider}")
        };

        try {
            // Esegui l'azione e ottieni il risultato
            $result = $action->execute($whatsAppData);

            // Log del risultato se in debug mode
            if (config('whatsapp.debug', false)) {
                Log::info('WhatsApp message sent', [
                    'provider' => $provider,
                    'result' => $result,
                ]);
            }

            return $result;
        } catch (Exception $e) {
            Log::error('WhatsApp message sending failed', [
                'provider' => $provider,
                'exception' => $e->getMessage(),
            ]);

            // Rilancia l'eccezione solo in ambiente di sviluppo o se specificato nella configurazione
            if (config('app.debug', false) || config('whatsapp.throw_exceptions', false)) {
                throw $e;
            }

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'provider' => $provider,
            ];
        }
    }
}
```

#### Integrazione con Sistemi Esterni

##### Meta Business Platform (WhatsApp Business API)

Per integrare con la Business API di Meta (Facebook), occorre:

1. Creare un'app su [Meta for Developers](https://developers.facebook.com/)
2. Configurare un Business Account e ottenere le credenziali
3. Implementare l'autenticazione OAuth2
4. Utilizzare l'endpoint `/{phone-number-id}/messages` per inviare messaggi

##### Twilio API per WhatsApp

Per integrare con Twilio:

1. Creare un account su [Twilio](https://www.twilio.com/)
2. Acquisire un numero WhatsApp Business o configurare un Sandbox
3. Configurare Account SID e Auth Token
4. Utilizzare l'endpoint REST `/2010-04-01/Accounts/{AccountSid}/Messages.json`

##### Vonage API per WhatsApp

Per integrare con Vonage (ex Nexmo):

1. Creare un account su [Vonage](https://www.vonage.com/)
2. Configurare un'applicazione per WhatsApp
3. Ottenere API Key e API Secret
4. Utilizzare l'endpoint `/v1/messages` con il canale `whatsapp`

#### Gestione dei Template

WhatsApp Business richiede l'uso di template pre-approvati per i messaggi iniziali. Implementare una gestione dei template:

```php
// Esempio di struttura per template WhatsApp
$template = [
    'name' => 'appointment_reminder',
    'language' => 'it',
    'components' => [
        [
            'type' => 'header',
            'parameters' => [
                ['type' => 'text', 'text' => 'Promemoria Appuntamento'],
            ],
        ],
        [
            'type' => 'body',
            'parameters' => [
                ['type' => 'text', 'text' => 'Dr. Rossi'],
                ['type' => 'text', 'text' => '15 maggio 2025'],
                ['type' => 'text', 'text' => '10:30'],
            ],
        ],
    ],
];
```

#### Best Practices per i Messaggi WhatsApp

1. **Rispettare le Policy di WhatsApp Business**: Seguire le linee guida ufficiali per evitare blocchi
2. **Utilizzare Template per Messaggi Iniziali**: Necessari per iniziare conversazioni
3. **Gestire Correttamente le Risposte**: Implementare webhook per ricevere risposte
4. **Mantenere Alta Qualità**: Evitare spam e rispettare le preferenze utente
5. **Normalizzare Numeri Telefonici**: Utilizzare sempre il formato E.164 (+393401234567)
6. **Implementare Retry con Backoff Esponenziale**: Per garantire la consegna
7. **Gestire Correttamente Media e Allegati**: Rispettare limiti di dimensione e formato

#### Troubleshooting

##### Problemi Comuni e Soluzioni

1. **Errore di Autenticazione**: Verificare credenziali e token di accesso
2. **Template Non Approvato**: Rivedere e modificare secondo le linee guida
3. **Numero Non Verificato**: Completare processo di verifica del numero
4. **Rate Limiting**: Implementare retry con backoff esponenziale
5. **Errori di Formattazione**: Verificare che i numeri siano in formato E.164

#### Test e Development

Per sviluppo e test:

1. Utilizzare sandbox WhatsApp quando disponibili
2. Implementare mock per test unitari
3. Utilizzare numeri di test autorizzati durante lo sviluppo
4. Implementare logging dettagliato in ambiente di sviluppo


<a id="whatsapp-sending-standard-2-c52c00cdb7"></a>

## Standard per Invio Messaggi WhatsApp nel Modulo Notify

Fonte `whatsapp-sending-standard-2.md`

#### Introduzione
Questa guida definisce lo standard per l'invio di messaggi WhatsApp all'interno del modulo Notify, seguendo la stessa architettura modulare, configurazione e best practice già adottate per email e SMS. L'obiettivo è garantire coerenza, riusabilità e facilità di manutenzione, indipendentemente dal provider utilizzato (Twilio, Vonage, WhatsApp Business API, ecc.).

---

title: "whatsapp sending standard"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "whatsapp sending standard"
issues: []
discussions: []
#### 1. Struttura delle Azioni WhatsApp

- Ogni provider WhatsApp deve avere una propria action in `app/Actions/WhatsApp`.
- Tutte le azioni devono implementare una interfaccia comune, ad esempio `WhatsAppActionInterface` (da posizionare in `app/Contracts`).
- Le azioni devono accettare un DTO standardizzato (es. `WhatsAppMessageData` in `app/Datas`).
- La naming convention è: `Send<Provider>WhatsAppAction.php` (es. `SendTwilioWhatsAppAction.php`).

**Esempio di interfaccia:**
```php
namespace Modules\Notify\Contracts;

use Modules\Notify\Datas\WhatsAppMessageData;

interface WhatsAppActionInterface
{
    /**
     * Invia un messaggio WhatsApp tramite provider specifico.
     * @param WhatsAppMessageData $data
     * @return array
     */
    public function execute(WhatsAppMessageData $data): array;
}
```

---

#### 2. Configurazione

- Tutti i provider WhatsApp vanno configurati in `config/whatsapp.php` (o in una sezione dedicata di `config/services.php` o `config/notify.php`).
- I parametri generici (retry, rate_limit, timeout, circuit_breaker, debug) devono essere globali e non duplicati nei singoli driver.
- I parametri specifici del provider (es. api_key, sender, endpoint) vanno nella sezione del driver.

**Esempio di configurazione:**
```php
return [
    'default' => env('WHATSAPP_DRIVER', 'twilio'),
    'drivers' => [
        'twilio' => [
            'account_sid' => env('TWILIO_ACCOUNT_SID'),
            'auth_token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_WHATSAPP_FROM'),
        ],
        'vonage' => [
            'api_key' => env('VONAGE_API_KEY'),
            'api_secret' => env('VONAGE_API_SECRET'),
            'from' => env('VONAGE_WHATSAPP_FROM'),
        ],
        // ... altri provider
    ],
    'debug' => env('WHATSAPP_DEBUG', false),
    'retry' => [
        'attempts' => env('WHATSAPP_RETRY_ATTEMPTS', 3),
        'delay' => env('WHATSAPP_RETRY_DELAY', 60),
    ],
    'rate_limit' => [
        'enabled' => env('WHATSAPP_RATE_LIMIT_ENABLED', true),
        'max_attempts' => env('WHATSAPP_RATE_LIMIT_MAX_ATTEMPTS', 60),
        'decay_minutes' => env('WHATSAPP_RATE_LIMIT_DECAY_MINUTES', 1),
    ],
    'timeout' => env('WHATSAPP_TIMEOUT', 30),
];
```

---

#### 3. DTO Standardizzato

- I dati del messaggio WhatsApp devono essere incapsulati in un DTO in `app/Datas/WhatsAppMessageData.php`.
- Utilizzare `spatie/laravel-data` per la validazione e la tipizzazione.

**Esempio:**
```php
namespace Modules\Notify\Datas;

use Spatie\LaravelData\Data;

class WhatsAppMessageData extends Data
{
    public string $to;
    public string $from;
    public string $body;
    public ?array $media = null; // opzionale, per immagini/documenti
}
```

---

#### 4. Esempio di Implementazione di una Action

```php
namespace Modules\Notify\Actions\WhatsApp;

use Exception;
use GuzzleHttp\Client;
use Modules\Notify\Contracts\WhatsAppActionInterface;
use Modules\Notify\Datas\WhatsAppMessageData;
use Spatie\QueueableAction\QueueableAction;

final class SendTwilioWhatsAppAction implements WhatsAppActionInterface
{
    use QueueableAction;

    public function execute(WhatsAppMessageData $data): array
    {
        $client = new Client();
        $endpoint = 'https://api.twilio.com/2010-04-01/Accounts/' . config('whatsapp.drivers.twilio.account_sid') . '/Messages.json';
        $auth = [config('whatsapp.drivers.twilio.account_sid'), config('whatsapp.drivers.twilio.auth_token')];

        $body = [
            'From' => config('whatsapp.drivers.twilio.from'),
            'To' => $data->to,
            'Body' => $data->body,
        ];
        if ($data->media) {
            $body['MediaUrl'] = $data->media;
        }

        try {
            $response = $client->post($endpoint, [
                'auth' => $auth,
                'form_params' => $body,
            ]);
            return [
                'status_code' => $response->getStatusCode(),
                'body' => $response->getBody()->getContents(),
            ];
        } catch (Exception $e) {
            throw new Exception('Errore invio WhatsApp: ' . $e->getMessage(), $e->getCode(), $e);
        }
    }
}
```

---

#### 5. Utilizzo e Queue

**Invio sincrono:**
```php
use Modules\Notify\Datas\WhatsAppMessageData;
use Modules\Notify\Actions\WhatsApp\SendTwilioWhatsAppAction;

$data = new WhatsAppMessageData(
    to: '+393331234567',
    from: 'whatsapp:+14155238886',
    body: 'Messaggio di test'
);

$action = new SendTwilioWhatsAppAction();
$result = $action->execute($data);
```

**Invio asincrono (in coda):**
```php
$action->onQueue('whatsapp')->execute($data);
```

---

#### 6. Gestione Errori e Logging

- Gestire tutte le eccezioni e loggare errori critici.
- Restituire sempre un array con `status_code` e `body`.
- Implementare retry e circuit breaker secondo la configurazione globale.

---

#### 7. Best Practice

- **Non duplicare parametri generici nei driver**: retry, rate_limit, timeout, debug sono globali.
- **DTO obbligatorio**: nessun invio senza validazione dati.
- **Naming e path**: rispettare PSR-4, tutto minuscolo per `app/`.
- **Mai riferimenti a progetti specifici**.
- **Documentare ogni provider aggiunto**.
- **Testare ogni action in modo indipendente**.
- **Aggiornare la documentazione ad ogni modifica strutturale**.

---

#### 8. Provider Supportati e Link Utili

- [Twilio WhatsApp API](https://www.twilio.com/docs/whatsapp)
- [Vonage WhatsApp API](https://developer.vonage.com/en/messages/whatsapp/overview)
- [WhatsApp Business API Facebook](https://developers.facebook.com/docs/whatsapp)
- [spatie/laravel-queueable-action](https://github.com/spatie/laravel-queueable-action)
- [Esempi community](https://laracasts.com/discuss/channels/laravel/send-whatsapp-message-with-laravel)
- [Altri pacchetti open source](https://github.com/netflie/laravel-notification-whatsapp), [MissaelAnda/laravel-whatsapp](https://github.com/MissaelAnda/laravel-whatsapp), [xaamin/whatsapi](https://github.com/xaamin/whatsapi), [cipto-hd/laravel-whatsapp-notification](https://github.com/cipto-hd/laravel-whatsapp-notification), [7span/laravel-whatsapp](https://github.com/7span/laravel-whatsapp), [sawirricardo/laravel-whatsapp](https://github.com/sawirricardo/laravel-whatsapp)

---

#### 9. Testing

- Ogni action deve avere test di unità e di integrazione.
- Simulare risposte dei provider e gestire casi di errore.
- Verificare la validazione dei DTO.

---

#### 10. Troubleshooting

- Verificare sempre la configurazione delle credenziali.
- Controllare i log in caso di errori di invio.
- Usare strumenti di monitoraggio per le code e i retry.

---

#### 11. Aggiornamento Regole e Memorie

- Aggiornare sempre le regole interne, la documentazione e le memorie ogni volta che si aggiunge o modifica un provider WhatsApp.
- Non ripetere mai errori di path, naming, duplicazione parametri o riferimenti a progetti specifici.

---

**Seguendo questo standard, l'invio di messaggi WhatsApp sarà sempre coerente, sicuro, testabile e facilmente estendibile.**

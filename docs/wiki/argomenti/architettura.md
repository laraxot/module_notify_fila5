---
title: "Notify · Architettura e principi"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, architettura]
qmd: "Notify Architettura e principi"
---

# Notify · Architettura e principi

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Architectural Rules & Guidelines](#architecture-b82bfe7e81) · `architecture.md`
- [Chiarimento sulla Struttura delle Interfacce](#interface-structure-clarification-2-a86d2dde32) · `interface-structure-clarification-2.md`
  - variante [`interface-structure-clarification-1.md`](#interface-structure-clarification-1-70570ecf98)
- [🚀 START HERE - REPLIKATE Phase 2](#start-here-replikate-phase2-2-4d2585a123) · `start-here-replikate-phase2-2.md` · stato superseded
- [Standard di Struttura nel Modulo Notify](#structure-standards-2-755c91b55c) · `structure-standards-2.md`
- [🧘 Zen of Notify - Complete Philosophy](#zen-of-app-2-eb8cf58310) · `zen-of-app-2.md`

<a id="architecture-b82bfe7e81"></a>

## Architectural Rules & Guidelines

Fonte `architecture.md`

This module adheres to the **Laraxot Architecture** and **Super Cow Methodology**.

For strict coding standards, Filament extension rules, and PHPStan guidelines, please refer to the central documentation in the **Xot Module**:

-   [Super Cow Methodology](../../../../xot/docs/super_cow_methodology.md)
-   [PHP Quality Guide](../../../../xot/docs/php_quality_guide.md)
-   [Filament Extension Rules](../../../../xot/docs/filament-extension-rules-2.md)

**Key Principles:**
1.  **DRY & KISS**: Don't repeat yourself, keep it simple.
2.  **Zero Errors**: PHPStan Level 10 compliance is mandatory.
3.  **XotBase**: Always extend `XotBase` classes, never Filament classes directly.
4.  **Translations**: Use `LangServiceProvider` for automatic label resolution.
### Notify Module Architecture

#### Overview
This document outlines the architectural design of the Notify module, focusing on its structure and integration points within a Laravel application.

#### Key Principles
1. **Separation of Concerns**: Each component of the Notify module handles a specific aspect of notification management.
2. **Flexibility**: Designed to support multiple notification channels and providers with ease.
3. **Scalability**: Built to handle increasing notification volumes through queueing and optimization.

#### Architecture Components
##### 1. Core Components
- **Notification Service**: Central service for handling notification logic and dispatching.
- **Channel Providers**: Interfaces for different notification channels like email, SMS, etc.
- **Template Engine**: Manages notification content formatting and rendering.

##### 2. Integration Points
- **Laravel Integration**: Hooks into Laravel's event system and queue for notification triggering and processing.
  ```php
  // Example Event Listener for Notification
  class UserRegisteredListener
  {
      public function handle(UserRegistered $event)
      {
          $event->user->notify(new WelcomeNotification());
      }
  }
  ```

##### 3. Data Flow
- Notifications are triggered by events or direct calls, processed by the notification service, and sent via the appropriate channel provider.

#### Common Issues and Fixes
- **Integration Errors**: Ensure event listeners are properly registered to trigger notifications.
- **Channel Configuration**: Verify provider configurations to prevent delivery failures.

#### Documentation and Updates
- Document any architectural changes or new integration points in the relevant module's documentation folder.
- Update this document if significant changes are made to the Notify module architecture.

#### Links to Related Documentation
- [Notify Module Index](../../index.md)
- [Notification Channels Implementation](../../notification-channels-implementation-2.md)
- [Email Templates](email.md#email-templates-2-6097cf1611)
- [SMS Implementation](sms.md#sms-implementation-2-6d46114bc3)
- [Troubleshooting](../reference/raccolta-interfaccia.md#troubleshooting-4fdfa57f3f)
- [Troubleshooting](../reference/raccolta-interfaccia.md#troubleshooting-4fdfa57f3f)

---

title: "architecture"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "architecture"
issues: []
discussions: []
<!-- Merged from architecture.md, which collided with this file on case-insensitive filesystems. -->

---
title: "Notify Module Architecture"
type: architecture
tags: [module, architecture, notify]
created: 2026-08-04
updated: 2026-08-04
---
### Notify Module — Architecture

#### Purpose
Notify module for Laraxot platform.

#### Core Components
- Models, Actions, Resources
- Standard Laraxot module structure

#### Quality Gates
- PHPStan L10 compliance
- Test coverage requirements


<a id="interface-structure-clarification-2-a86d2dde32"></a>

## Chiarimento sulla Struttura delle Interfacce

Fonte `interface-structure-clarification-2.md`

#### Struttura Corretta per le Interfacce SMS

, le interfacce per le azioni SMS seguono questa struttura:

```
/var/www/html/saluteora/laravel/Modules/Notify/app/Contracts/SMS/SmsActionContract.php
```

Con il namespace corrispondente:

```php
namespace Modules\Notify\Contracts\SMS;
```

#### Implementazione nelle Classi

Tutte le classi di azione SMS devono implementare questa interfaccia:

```php
use Modules\Notify\Contracts\SMS\SmsActionContract;

final class SendNetfunSMSAction implements SmsActionContract
{
    // Implementazione...
}
```

#### Nota sulla Discrepanza nella Documentazione

Si noti che esiste una discrepanza nella documentazione del progetto:

1. **path-and-interface-rules-2.md** indica che le interfacce dovrebbero essere nella directory principale `Contracts` e non in sottodirectory.
2. **sms-actions-2.md** indica che le interfacce SMS sono definite in `app/Contracts/SMS/`.

**La struttura corretta e funzionante è quella indicata in sms-actions-2.md**, con le interfacce SMS posizionate nella sottodirectory `Contracts/SMS/`.

#### Convenzioni di Naming

Indipendentemente dalla posizione, tutte le interfacce  devono seguire queste convenzioni di naming:

1. Utilizzare il suffisso `Contract` e non `Interface`
2. Seguire il pattern PascalCase
3. Essere descrittive del loro scopo

#### Verifica dell'Implementazione Corretta

Per verificare che una classe implementi correttamente l'interfaccia:

```php
// Nella Factory
if (!($instance instanceof SmsActionContract)) {
    throw new Exception("Class {$className} does not implement SmsActionContract.");
}
```

<a id="interface-structure-clarification-1-70570ecf98"></a>

Variante `interface-structure-clarification-1.md` di `interface-structure-clarification-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "interface structure clarification 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "interface structure clarification 1"
issues: []
discussions: []
~~~

</details>

~~~~text
Modules/Notify/app/Contracts/SMS/SmsActionContract.php
~~~~


<a id="start-here-replikate-phase2-2-4d2585a123"></a>

## 🚀 START HERE - REPLIKATE Phase 2

Fonte `start-here-replikate-phase2-2.md` · stato superseded

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "START HERE REPLIKATE PHASE2"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "START HERE REPLIKATE PHASE2"
issues: []
discussions: []
status: superseded
superseded_by: start-here-replikate-phase2.md
~~~

</details>

Testo uguale o quasi a [start here replikate phase2](../reference/raccolta-funzionalita.md#start-here-replikate-phase2-f71d6b1ea3), [HTML Parity Analysis Rules](documentazione-e-agenti-1.md#html-parity-rules-2-41d41f6a15). Originale: `git cat-file -p 2f5d19007de51cdf2d063c1a96c16a8d0fefc176`.

Righe presenti solo qui:

title: "START HERE REPLIKATE PHASE2"
qmd: "START HERE REPLIKATE PHASE2"


<a id="structure-standards-2-755c91b55c"></a>

## Standard di Struttura nel Modulo Notify

Fonte `structure-standards-2.md`

#### Directory Principali e Convenzioni di Denominazione

| Directory | Scopo | Esempio Classe |
|-----------|-------|----------------|
| `app/Datas/` | **Data Transfer Objects** (usati per trasferire dati tra componenti) | `NetfunSmsData.php` |
| `app/Actions/` | **Azioni** (business logic, usano Spatie Queueable Action) | `SendNetfunSMSAction.php` |
| `app/Services/` | **Servizi** (logica di business complessa, orchestrazione) | `SmsService.php` |
| `app/Channels/` | **Canali di notifica** (implementazioni per Laravel Notifications) | `NetfunChannel.php` |

#### Importante: `app/Datas/` vs Altri Pattern

##### ✅ CORRETTO: USARE `app/Datas/`

Questo è lo standard stabilito nel modulo Notify per tutti i DTOs:

```
/var/www/html/saluteora/laravel/Modules/Notify/app/Datas/NetfunSmsData.php
/var/www/html/saluteora/laravel/Modules/Notify/app/Datas/NetfunSmsRequestData.php
/var/www/html/saluteora/laravel/Modules/Notify/app/Datas/NetfunSmsResponseData.php
/var/www/html/saluteora/laravel/Modules/Notify/app/Datas/SmsData.php
```

##### ❌ ERRATO: ALTERNATIVE COMUNI MA ERRATE

- `app/Data/` (singolare) - errore comune ma non standard nel nostro progetto
- `app/DTOs/` - standard in altri progetti ma non nel modulo Notify
- `app/DataObjects/` - non utilizzato in questo contesto

##### Perché Questa Distinzione è Importante

1. **Consistenza nel codebase**: Mantenere lo stesso pattern in tutto il progetto
2. **Namespace corretti**: Il namespace deve allinearsi con la directory (`Modules\Notify\Datas`)
3. **PSR-4 Autoloading**: Laravel caricherà le classi solo se i percorsi sono corretti

#### Verifica dei Percorsi Prima di Utilizzarli

1. **Usa `find_by_name` per verificare la directory corretta** 
2. **Esamina file simili esistenti per convenzioni di nomenclatura**
3. **Controlla il PSR-4 nel composer.json del modulo** 

##### Verificare Sempre le Directory Esistenti

```bash
find /var/www/html/saluteora/laravel/Modules/Notify/app -type d -name "Data*"
```

Questo restituirà:
```
/var/www/html/saluteora/laravel/Modules/Notify/app/Datas
/var/www/html/saluteora/laravel/Modules/Notify/app/Datas/SMS
```

#### Esempi di Importazioni Corrette

```php
use Modules\Notify\Datas\NetfunSmsData;  // ✅ Corretto
use Modules\Notify\Datas\SmsData;        // ✅ Corretto

use Modules\Notify\Data\NetfunSmsData;   // ❌ Errato
use Modules\Notify\DTOs\NetfunSmsData;   // ❌ Errato
use Modules\Notify\App\Datas\SmsData;    // ❌ Errato (App non è parte del namespace)
```

### Standard di Struttura per le Pagine Filament

#### Regola di Naming per le Pagine

Tutte le classi nella cartella `app/Filament/Clusters/*/Pages` **devono terminare con `Page`**.

##### Motivazione
- Chiarezza: è subito evidente che si tratta di una pagina Filament.
- Coerenza: tutte le pagine sono uniformi e facilmente ricercabili.
- Supporto a strumenti automatici: alcuni strumenti/autodiscovery si basano su questa convenzione.
- Manutenzione: più facile refactoring e ricerca.
- Rispetto delle convenzioni Filament e PSR-4.

##### Best Practice
- Prima di committare, verificare che tutte le nuove pagine rispettino questa regola.
- In caso di refactoring, aggiornare sia il nome del file che della classe e tutti i riferimenti.
- Non usare mai nomi generici o ambigui (es. `SendNetfunSMS`), ma sempre `SendNetfunSMSPage`.

---

title: "structure standards"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "structure standards"
issues: []
discussions: []
#### Esempio

- File: `SendNetfunSMS.php` → `SendNetfunSMSPage.php`
- Classe: `class SendNetfunSMS extends XotBasePage` → `class SendNetfunSMSPage extends XotBasePage`

### Regola di Estensione delle Pagine Filament

#### Non estendere mai direttamente Filament\Pages\Page

Tutte le pagine custom devono estendere una classe base personalizzata (es. `Modules\Xot\Filament\Pages\XotBasePage`) e **non** direttamente `Filament\Pages\Page`.

##### Motivazione
- Centralizzazione della logica e delle convenzioni di progetto
- Facilità di manutenzione e aggiornamento
- Coerenza tra tutti i moduli
- Possibilità di override e personalizzazione globale
- Isolamento da breaking changes di Filament

##### Best Practice
- Verificare sempre la classe base nelle nuove pagine
- Aggiornare la documentazione e le regole interne in caso di modifica della base
- Aggiungere test statici/CI che segnalano errori di estensione diretta

##### Esempio

```php
// ❌ ERRATO
class MyPage extends \Filament\Pages\Page {}

// ✅ CORRETTO
class MyPage extends Modules\Xot\Filament\Pages\XotBasePage {}
```
#### Esempio
### Regola di Estensione delle Pagine Filament
#### Non estendere mai direttamente Filament\Pages\Page
##### Motivazione
##### Best Practice
##### Esempio


<a id="zen-of-app-2-eb8cf58310"></a>

## 🧘 Zen of Notify - Complete Philosophy

Fonte `zen-of-app-2.md`

**Version**: 2.0  
**Created**: 2026-03-30  
**Status**: ✅ Active  
**Owner**: Multi-Agent Team

---

#### 🎯 The Five Pillars

##### 1. **Git Forward-Only** 🚀

> **Non si torna mai indietro. Si studia il passato per migliorare.**

**Principi**:
- ✅ `git rebase` invece di `git reset`
- ✅ `git revert` invece di `git checkout <old-commit>`
- ✅ Studiare commit history per capire decisioni
- ✅ Documentare lezioni apprese
- ✅ Mai force-push su branch condivisi

**Comandi**:
```bash
# ✅ CORRETTO: Rebase per pulire history
git rebase -i HEAD~5

# ✅ CORRETTO: Revert per annullare cambiamenti
git revert <commit-hash>

# ❌ SBAGLIATO: Reset che distrugge history
git reset --hard HEAD~5

# ❌ SBAGLIATO: Checkout di vecchi commit
git checkout abc123
```

**Perché**:
- La history è sacra
- Ogni commit racconta una storia
- Si può imparare dal passato
- I team collaborano meglio

---

##### 2. **DRY + KISS** 📐

> **Ogni concetto UNA volta. Semplice, non stupido.**

**DRY (Don't Repeat Yourself)**:
- Ogni concetto documentato UNA volta
- Codice riutilizzabile, non copiato
- Single Source of Truth (SSOT)
- Cross-reference invece di duplicazione

**KISS (Keep It Simple, Stupid)**:
- Max 3 livelli di nesting
- File < 500 righe
- Funzioni < 50 righe
- Naming descrittivo

**Esempi**:

**❌ SBAGLIATO** (38 file identici):
```
pages/tests/argomenti.blade.php
pages/tests/homepage.blade.php
pages/tests/servizi.blade.php
... (35 più)
```

**✅ CORRETTO** (1 file dinamico):
```
pages/tests/[slug].blade.php  // Gestisce 38 pagine
```

---

##### 3. **Universal Block Taxonomy** 🧱

> **I blocchi vengono da Flowbite, Tailwind UI, DaisyUI.**

**10 Categorie Universali**:

| Categoria | Scopo | Esempi |
|-----------|-------|--------|
| `navigation` | Navigazione | navbar, breadcrumb, steps, tabs |
| `hero` | Header pagina | center, left, right, with-image |
| `marketing` | Promozione | features, cta, testimonials, faq |
| `content` | Contenuto | text, image, video, cards, topics-grid |
| `layout` | Struttura | container, grid, columns, divider |
| `data` | Dati | stats, table, list, description-list |
| `forms` | Input | contact-form, search-form, signin |
| `feedback` | Feedback | alert, banner, toast, progress |
| `ecommerce` | Shopping | product-card, cart, checkout |
| `dashboard` | Admin | stats-cards, activity-feed |

**Golden Rule**:
```
Block type: <category>/<block_type>
View: pub_theme::components.blocks.<category>.<block_type>
File: blocks/<category>/<block_type>.blade.php
```

**Esempio Corretto**:
```json
{
  "type": "content/topics-grid",
  "data": {
    "view": "pub_theme::components.blocks.content.topics-grid"
  }
}
```

**❌ SBAGLIATO**:
```json
{
  "type": "argomenti",
  "data": {
    "view": "pub_theme::components.blocks.tests.argomenti"
  }
}
```

---

##### 4. **Folio + Volt Routing** ⚡

> **File-based routing, zero configurazione.**

**Pattern**:
```
pages/
├── tests/
│   ├── [slug].blade.php    // Dynamic: 38 pages
│   └── index.blade.php     // Static: index
```

**[slug].blade.php**:
```php
new class extends Component {
    public function mount(string $slug): void
    {
        $this->pageSlug = 'tests.'.$slug;
    }
};
```

**Perché**:
- ✅ 38 pagine → 1 file
- ✅ Zero routing configuration
- ✅ Automatico, convenzionale
- ✅ DRY + KISS compliant

---

##### 5. **Multi-Agent Collaboration** 🤖

> **Più agenti AI lavorano insieme. Coordina, non isolare.**

**Strumenti**:

| Strumento | Scopo | Comando |
|-----------|-------|---------|
| **OpenViking** | Context preservation | `openviking add-memory` |
| **BMAD** | Requirements & Architecture | `_bmad/threads/` |
| **GSD** | Phase execution | `.planning/phases/` |
| **Ralph Loop** | Autonomous tasks | `ralph-loop run` |
| **NotebookLM** | Source-grounded Q&A | `python scripts/run.py ask_question.py` |

**Protocollo**:
1. Check OpenViking context
2. Check BMAD threads
3. Declare intention su GitHub
4. Execute con GSD phases
5. Log decisions
6. Run quality gates
7. Commit with evidence

---

#### 📚 Documentation Philosophy

##### Living Documentation

> **La documentazione che si aggiorna da sola.**

**Strumenti**:
- **PHPDoc** → Genera API docs automaticamente
- **Tests** → Documentano comportamento
- **Type hints** → Documentano contratti
- **Git history** → Traccia cambiamenti temporali

**❌ SBAGLIATO**:
```markdown
# Last Updated: 2026-03-30
# Version: 1.0.0
```

**✅ CORRETTO**:
```markdown
<!-- No temporal strings -->
<!-- Use git log --follow docs/file.md for history -->
```

##### Single Source of Truth

> **Ogni concetto documentato UNA volta.**

**Struttura**:
```
docs/                              # Root (SSOT)
├── master-documentation-index-2.md
├── zen-of-documentation-2.md
├── architecture/
├── guides/
└── conventions/

laravel/Modules/*/docs/            # Module-specific (1 index)
├── 00-index.md
├── architecture/
└── guides/

laravel/Themes/*/docs/             # Theme-specific (1 index)
├── 00-index.md
└── design-comuni/
```

**Regole**:
- 1 index per modulo
- Cross-reference invece di duplicazione
- No temporal strings
- Bidirectional linking

---

#### 🛠️ Quality Gates

##### Git Forward-Only

```bash
# Pre-commit hook
if git rev-parse --verify HEAD >/dev/null 2>&1; then
    # Check for reset/revert attempts
    if git diff --cached --name-only | grep -q "reset\|revert"; then
        echo "❌ Use git revert, not git reset"
        exit 1
    fi
fi
```

##### DRY Check

```bash
# Find duplicate content
./bashscripts/docs/check-duplicates.sh

# Target: <1% duplicate content
```

##### Block View Validation

```bash
# Validate block views exist
./bashscripts/docs/validate-block-views.sh

# Target: 100% compliance
```

##### Documentation Index

```bash
# Check all docs are indexed
./bashscripts/docs/check-orphans.sh

# Target: <5% orphaned files
```

---

#### 📊 Metrics

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Git Reset/Revert | 0 | 0 | ✅ |
| Duplicate Content | <1% | 43-57% | 🔴 |
| Universal Block Compliance | 100% | 10% | 🔴 |
| Folio + Volt Pages | 100% | 100% | ✅ |
| Documentation Indexed | 95%+ | 50% | 🔴 |
| Multi-Agent Coordination | 100% | 80% | 🟡 |

---

#### 🚀 Implementation Roadmap

##### Phase 1: Foundation ✅
- [x] Define Zen philosophy
- [x] Create documentation structure
- [x] Establish Git forward-only

##### Phase 2: Block Taxonomy 🟡
- [x] Define universal categories
- [ ] Create all block views (GSD Phase 06)
- [ ] Refactor JSON files

##### Phase 3: Documentation Cleanup ⏳
- [ ] Remove duplicates
- [ ] Create indices
- [ ] Add cross-references

##### Phase 4: Automation ⏳
- [ ] CI/CD quality gates
- [ ] Automated validation
- [ ] Ralph Loop maintenance

---

#### 📞 Coordination

##### OpenViking Context

```bash
openviking add-memory \
  --title="Zen of Notify" \
  --content="5 pillars: Git Forward-Only, DRY+KISS, Universal Blocks, Folio+Volt, Multi-Agent"
```

##### BMAD Thread

```
_bmad/threads/zen-documentation.md
```

##### GSD Phases

```
.planning/phases/
├── 05-create-tests-blocks/
├── 06-create-universal-blocks/
├── 07-documentation-cleanup/
└── 08-automation/
```

---

#### 🎯 Success Criteria

- ✅ Git history preservata (no reset/revert)
- ✅ 0% duplicate content
- ✅ 100% universal block compliance
- ✅ 100% Folio + Volt routing
- ✅ 95%+ documentation indexed
- ✅ Multi-agent coordination 100%

---

**Last Updated**: 2026-03-30  
**Next Review**: After Phase 2 completion  
**Owner**: Multi-Agent Team

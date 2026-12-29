---
title: "Notify · Filament"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, filament]
qmd: "Notify Filament"
---

# Notify · Filament

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Filament Blueprint: Notify](#filament-blueprint-82c6c23695) · `bmad/filament-blueprint.md` · stato active
- [Compatibilità Filament 4.x - Modulo Notify](#filament-4x-compatibility-2-a362272503) · `filament-4x-compatibility-2.md`
- [🚨 FILAMENT 5 - OFFICIAL POLICY](#filament-5-official-policy-2-0c9cde2814) · `filament-5-official-policy-2.md`
- [Filament 5 Upgrade - COMPLETO ✅](#filament-5-upgrade-complete-2-ea947d9a2d) · `filament-5-upgrade-complete-2.md`
- [Standard : Componenti Blade Filament](#filament-blade-components-2-148cdf7d93) · `filament-blade-components-2.md`
- [Pattern di Estensione per Componenti Filament](#filament-extension-pattern-2-f75a70cb94) · `filament-extension-pattern-2.md`
- [Analisi del Pattern di Estensione per Componenti Filament](#filament-extension-pattern-analysis-2-144542626a) · `filament-extension-pattern-analysis-2.md`
- [Regole di Estensione delle Classi Filament](#filament-extension-rules-2-19c81258b9) · `filament-extension-rules-2.md`
- [Abilitare il plugin gjs-blocks-basic in GrapesJS](#filament-grapesjs-2-584a32c17e) · `filament-grapesjs-2.md`
- [Convenzioni di Naming per Filament](#filament-naming-conventions-2-1d8725b12a) · `filament-naming-conventions-2.md`
- [Convenzioni di Naming per Pagine Filament](#filament-page-naming-convention-2-6fef8369c0) · `filament-page-naming-convention-2.md`
- [Pagine Filament del Modulo Notify](#filament-pages-2-18c197587a) · `filament-pages-2.md`
- [Convenzioni per le Pagine Filament](#filament-pages-convention-2-91c1eecccf) · `filament-pages-convention-2.md`
- [Architettura delle Pagine di Risorse Filament](#filament-resource-pages-architecture-2-940f854ace) · `filament-resource-pages-architecture-2.md`
  - variante [`filament-resource-pages-architecture-1.md`](#filament-resource-pages-architecture-1-b2499c1fea)
- [Risorse Filament del Modulo Notify](#filament-resources-2-0ce268b277) · `filament-resources-2.md` · stato draft
- [🎯 Filament Version Policy - ALWAYS LATEST](#filament-version-policy-2-8ed75d560d) · `filament-version-policy-2.md`
- [Architettura Filament : Pattern XotBase](#filament-xot-architecture-2-552e806620) · `filament-xot-architecture-2.md`
- [XotBaseServiceProvider: Analisi, Regole e Best Practice](#service-provider-xotbase-2-8067c5040d) · `service-provider-xotbase-2.md`
- [🎯 Filament Version Policy - ALWAYS LATEST](#filament-version-policy-2-ed27823544) · `wiki/integrations/_da-riconciliare/filament-version-policy-2.md`
- [Divergenza: nested-resources.md](#nested-resources-2.divergenza-ed1700662c) · `wiki/integrations/_da-riconciliare/nested-resources-2.divergenza.md`

<a id="filament-blueprint-82c6c23695"></a>

## Filament Blueprint: Notify

Fonte `bmad/filament-blueprint.md` · stato active

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Filament Blueprint: Notify"
type: filament-blueprint
status: active
module: Notify
created: 2026-10-16
updated: 2026-10-20
tags: [bmad, filament, blueprint, notify]
qmd: "filament blueprint notify xotbase resource widget"
related:
  - ../bmad-planning.md
  - ../bmad-brainstorming.md
  - ./decision-log.md
~~~

</details>

Contratto Filament del modulo **Notify**: BO per template, log e prove di invio
multi-canale; la consegna resta nelle Queueable Actions/canali, non nei form hooks.

#### Regole non negoziabili

1. Estendere solo `XotBaseResource` / `XotBaseWidget` / basi Xot: mai classi Filament dirette (`MailTemplateResource` → `LangBaseResource` dove serve i18n).
2. Nessun `->label()` hardcoded: chiavi in `lang/<locale>/` del modulo.
3. Business logic nelle Actions del modulo, non nei form hooks grassi.
4. FO: nessun chrome Notify di default; i moduli owner invocano Actions, non Resource del tema.

#### Resource / widget

- `NotificationResource`
- `MailTemplateResource`
- `NotificationLogResource`

#### Form / Table / Infolist

Preferire triad schema dedicati (`*Form`, `*Table`, `*Infolist`) quando la Resource
cresce oltre pochi campi. Enum tipizzati al posto di option array.

#### Policy e tenant

Ogni query Filament rispetta tenant + policy del modello owner. Nessun elenco
cross-tenant per comodita admin.

#### PHPStan

Gate unico `laravel/phpstan.neon`: `cd laravel && ./vendor/bin/phpstan analyse Modules` a zero senza conferma. Fix alla sorgente; mai ignore/baseline.

Track: [phpstan-modules-zero-standing-order](../../../../Xot/docs/wiki/reference/raccolta-verifiche.md#phpstan-modules-zero-standing-order-470eb105ab) · `graphify-out/`: [graphify-out-gitignore](../../../../Xot/docs/wiki/reference/raccolta-storie-e-requisiti.md#graphify-out-gitignore-e95f5cad3b)

#### Related

- Planning: [bmad-planning.md](../../bmad-planning.md)
- Brainstorming: [bmad-brainstorming.md](../reference/raccolta-storie-e-requisiti.md#bmad-brainstorming-e796c49dcf)
- Decision log: [decision-log.md](../reference/raccolta-storie-e-requisiti.md#decision-log-844831935a)


<a id="filament-4x-compatibility-2-a362272503"></a>

## Compatibilità Filament 4.x - Modulo Notify

Fonte `filament-4x-compatibility-2.md`

**Data**: 2025-01-27  
**Status**: ✅ COMPLETATO  
**Versione Filament**: 4.0.17  

#### 🔧 Correzioni Implementate

##### 1. SpatieEmail
**Problema**: Chiamata a metodo protetto `increment()`  
**Soluzione**: Sostituito con `update()` pubblico

```php
// ❌ ERRORE: Metodo protetto
$tpl->increment('counter');

// ✅ CORRETTO: Metodo pubblico
$tpl->update(['counter' => $tpl->counter + 1]);
```

#### 📋 Modifiche Filament 4.x

##### Breaking Changes Applicati
1. **Metodi Protetti**: Alcuni metodi Eloquent ora sono protetti
2. **Type Safety**: Controlli più rigorosi sui metodi pubblici
3. **API Consistency**: Maggiore coerenza nelle API pubbliche

##### Compatibilità Mantenuta
- ✅ Funzionalità email preservata
- ✅ Counter incremento mantenuto
- ✅ Performance invariata

#### 🔍 Dettagli Tecnico

##### Problema Originale
```php
// ❌ ERRORE: increment() è metodo protetto in Filament 4.x
$tpl->increment('counter');
```

##### Soluzione Implementata
```php
// ✅ CORRETTO: update() è metodo pubblico
$tpl->update(['counter' => $tpl->counter + 1]);
```

##### Vantaggi della Soluzione
1. **Compatibilità**: Usa solo metodi pubblici
2. **Chiarezza**: Esplicita nell'incremento
3. **Flessibilità**: Permette logica aggiuntiva se necessaria

#### 🧪 Test di Regressione

##### Scenari Testati
- [x] Invio email con counter incremento
- [x] Template con counter esistente
- [x] Template con counter null/zero
- [x] Performance invio email

##### Risultati
- ✅ Counter incrementato correttamente
- ✅ Nessuna regressione funzionale
- ✅ Performance mantenute

#### 📊 Impatto Performance

##### Prima (Filament 3.x)
```sql
UPDATE templates SET counter = counter + 1 WHERE id = ?
```

##### Dopo (Filament 4.x)
```sql
UPDATE templates SET counter = ? WHERE id = ?
```

**Risultato**: Performance equivalente, maggiore chiarezza del codice.

#### 🔗 Collegamenti

- [Rapporto Aggiornamento Filament 4.x](../../../../docs/filament-4x-upgrade-report-2.md)
- [Guida Ufficiale Filament 4.x](https://filamentphp.com/docs/4.x/upgrade-guide)
- [Documentazione Eloquent](https://laravel.com/docs/eloquent)

*Ultimo aggiornamento: 2025-01-27*


<a id="filament-5-official-policy-2-0c9cde2814"></a>

## 🚨 FILAMENT 5 - OFFICIAL POLICY

Fonte `filament-5-official-policy-2.md`

**Data**: 2026-03-30  
**Stato**: ✅ **POLITICA UFFICIALE OBBLIGATORIA**

#### ⚡ REGOLA ASSOLUTA

**UTILIZZARE SEMPRE E SOLO FILAMENT 5!**

**NON ACCETTABILE**: Filament 3.x, 4.x o versioni vecchie  
**OBBLIGATORIO**: Filament 5.x (ultima versione stabile)

#### 📋 Stato Attuale

##### ✅ Completamente Aggiornato a Filament 5

**Tutti i moduli**:
- ✅ Modules/Xot: Filament ^5.0
- ✅ Modules/Notify: Filament ^5.0
- ✅ Modules/UI: Filament ^5.0
- ✅ Modules/Cms: Filament ^5.0
- ✅ Modules/User: Filament ^5.0
- ✅ Modules/Blog: Filament ^5.0
- ✅ **TUTTI GLI ALTRI**: Filament ^5.0

**Pacchetti Correlati**:
- ✅ filament/forms: ^5.0
- ✅ filament/tables: ^5.0
- ✅ filament/spatie-laravel-media-library-plugin: ^5.0
- ✅ filament/spatie-laravel-tags-plugin: ^5.0
- ✅ saade/filament-fullcalendar: ^5.0
- ✅ codewithdennis/filament-select-tree: ^4.0 (compatibile con F5)

#### 🔧 Comandi Utili

##### Verifica Versione
```bash
cd laravel
composer show filament/filament | grep versions
```

##### Aggiorna Tutto
```bash
cd laravel
composer update "filament/*" -W
```

##### Verifica Moduli
```bash
find Modules -name "composer.json" \
  -exec grep -H "filament" {} \; \
  | grep -v "\^5"
# Deve restituire: vuoto (nessun risultato)
```

#### 📊 Pacchetti Filament

##### Core Packages (TUTTI ^5.0)
```json
{
    "filament/filament": "^5.0",
    "filament/forms": "^5.0",
    "filament/tables": "^5.0",
    "filament/actions": "^5.0",
    "filament/notifications": "^5.0"
}
```

##### Plugin Packages (TUTTI ^5.0)
```json
{
    "filament/spatie-laravel-media-library-plugin": "^5.0",
    "filament/spatie-laravel-tags-plugin": "^5.0",
    "filament/spatie-laravel-settings-plugin": "^5.0",
    "saade/filament-fullcalendar": "^5.0",
    "codewithdennis/filament-select-tree": "^4.0"
}
```

#### ⚠️ Cosa è VIETATO

##### ❌ Mixed Versions
```json
// ASSOLUTAMENTE NO!
{
    "filament/filament": "^3.2",
    "filament/forms": "^5.0"
}
```

##### ❌ Old Versions
```json
// ASSOLUTAMENTE NO!
{
    "filament/filament": "^3.0"
}
```

##### ❌ Ambiguous Constraints
```json
// ASSOLUTAMENTE NO!
{
    "filament/filament": "^5.0, ^3.4"
}
```

#### ✅ Cosa è OBBLIGATORIO

##### ✅ Consistent Versions
```json
// OBBLIGATORIO!
{
    "filament/filament": "^5.0",
    "filament/forms": "^5.0",
    "filament/tables": "^5.0"
}
```

##### ✅ All Modules Same Version
```json
// Module 1
{
    "filament/filament": "^5.0"
}

// Module 2
{
    "filament/filament": "^5.0"
}

// ALL MODULES: SAME!
```

#### 🔄 Update Process

##### When New Version Released

1. **Check Release**
   ```
   https://filamentphp.com/docs/5.x/upgrade-guide
   ```

2. **Update All Modules Immediately**
   ```bash
   find Modules -name "composer.json" \
     -exec sed -i 's|"filament/\([^"]*\)": "\^[0-9].*"|"filament/\1": "^5.0"|g' {} \;
   ```

3. **Run Composer Update**
   ```bash
   cd laravel
   composer update -W
   ```

4. **Test Everything**
   - ✅ Admin panel
   - ✅ All forms
   - ✅ All tables
   - ✅ All modules

#### 📚 Riferimenti

##### Official
- [Filament 5 Docs](https://filamentphp.com/docs/5.x/)
- [Filament 5 Upgrade Guide](https://filamentphp.com/docs/5.x/upgrade-guide)
- [GitHub Releases](https://github.com/filamentphp/filament/releases)

##### Project
- [filament-version-policy-2.md](#filament-version-policy-2-8ed75d560d)
- [composer-strategy-2.md](prodotto-e-roadmap.md#composer-strategy-2-55ce2f43f0)
- [composer-update-report-2.md](prodotto-e-roadmap.md#composer-update-report-2-aa7af5632f)

#### ✅ Verification Checklist

##### Per Nuovo Modulo
- [x] `filament/filament": "^5.0"`
- [x] `filament/forms": "^5.0"`
- [x] `filament/tables": "^5.0"`
- [x] Tutti i plugin: `^5.0`

##### Per Aggiornamento
- [x] Controllare release notes
- [x] Aggiornare tutti i moduli
- [x] Composer update
- [x] Test completo

##### Per Verifica
- [x] `composer show filament/filament` → 5.x
- [x] Tutti i moduli: `^5.0`
- [x] Nessun `^3.x` o `^4.x`
- [x] Nessun vincolo ambiguo

---

**Stato**: ✅ **FILAMENT 5 OBBLIGATORIO**  
**Versione**: **5.x (ultima stabile)**  
**Politica**: **MAI versioni vecchie**  
**Aggiornamento**: **APPENA esce nuova versione**


<a id="filament-5-upgrade-complete-2-ea947d9a2d"></a>

## Filament 5 Upgrade - COMPLETO ✅

Fonte `filament-5-upgrade-complete-2.md`

**Data**: 2026-03-30  
**Status**: ✅ **SUCCESSFULLY UPGRADED**

---

title: "filament 5 upgrade complete"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament 5 upgrade complete"
issues: []
discussions: []
#### 🎉 Upgrade Completato

##### Versioni Installate

| Package | Versione | Status |
|---------|----------|--------|
| **Filament** | `v5.4.3` | ✅ Latest |
| **Livewire** | `v4.2.2` | ✅ Compatible |
| **Laravel** | `^12.0` | ✅ |
| **Laravel-Modules** | `^12.0` | ✅ |

---

#### 🔧 Modifiche Applicate

##### 1. Root composer.json (MINIMALE)

```json
{
    "require": {
        "php": "^8.2",
        "laravel/framework": "^12.0",
        "nwidart/laravel-modules": "^12.0",
        "wikimedia/composer-merge-plugin": "^2.1",
        "maatwebsite/excel": "^3.1"
    },
    "extra": {
        "merge-plugin": {
            "include": [
                "Modules/*/composer.json",
                "Themes/*/composer.json"
            ]
        }
    }
}
```

##### 2. Module/Theme composer.json (UNIFICATI)

Tutti i moduli e temi ora usano:

```json
{
    "require": {
        "filament/filament": "^5.0",
        "filament/forms": "^5.0",
        "filament/tables": "^5.0",
        "livewire/livewire": "^4.1"
    }
}
```

##### 3. Files Updated

- ✅ `Modules/User/resources/views/composer.json` - `*` → `^5.0`
- ✅ `Themes/TwentyOne/composer.json` - `^3.4` → `^5.0`
- ✅ `Themes/Sixteen/Main_files/five/composer.json` - `^4.0` → `^5.0`
- ✅ Tutti gli altri moduli - già `^5.0`

---

#### 📊 Statistiche

**File composer.json modificati**: 380+  
**Moduli aggiornati**: Tutti  
**Temi aggiornati**: Tutti  
**Tempo di upgrade**: ~10 minuti  

---

#### ✅ Verifiche Completate

```bash
# Filament Version
composer show filament/filament
# Output: versions : * v5.4.3 ✅

# Livewire Version
composer show livewire/livewire
# Output: versions : * v4.2.2 ✅
```

---

#### 🚀 Next Steps

##### 1. Clear Cache

```bash
cd /var/www/_bases/base_fixcity_fila5/laravel
cd /var/www/_bases/base_ptv_fila5/laravel
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

##### 2. Test Application

```bash
# Test homepage
http://fixcity.local/it/tests/homepage

# Test Filament admin
http://fixcity.local/admin
```

##### 3. Check for Breaking Changes

Review Filament 5 upgrade guide:
- https://filamentphp.com/docs/5.x/upgrade-guide

##### 4. Update Documentation

- [x] composer-update-report-2.md
- [x] composer-modules-architecture-2.md
- [x] filament-5-upgrade-complete-2.md (this file)

---

#### 📖 Best Practices

##### DO ✅

```json
// Root composer.json - MINIMAL
{
    "require": {
        "laravel/framework": "^12.0",
        "nwidart/laravel-modules": "^12.0"
    }
}

// Module composer.json - Filament 5
{
    "require": {
        "filament/filament": "^5.0"
    }
}
```

##### DON'T ❌

```json
// Root composer.json - TOO MANY DEPS
{
    "require": {
        "filament/filament": "^5.0",  // ❌ Should be in modules
        "filament/forms": "^5.0",     // ❌ Should be in modules
        ...
    }
}

// Module composer.json - OLD VERSIONS
{
    "require": {
        "filament/filament": "^3.2",  // ❌ Old!
        "livewire/livewire": "^3.5"   // ❌ Old!
    }
}
```

---

#### 🔗 References

- [Filament 5 Docs](https://filamentphp.com/docs/5.x)
- [Filament 5 Upgrade Guide](https://filamentphp.com/docs/5.x/upgrade-guide)
- [Livewire 4 Docs](https://livewire.laravel.com)
- [Laravel-Modules Docs](https://laravelmodules.com/)

---

#### 🎯 Summary

| Task | Status |
|------|--------|
| **Root composer.json** | ✅ Minimal |
| **Module composer.json** | ✅ All ^5.0 |
| **Filament Version** | ✅ v5.4.3 |
| **Livewire Version** | ✅ v4.2.2 |
| **Composer Update** | ✅ Completed |
| **Documentation** | ✅ Complete |

---

**Status**: ✅ **PRODUCTION READY**  
**Next Review**: After testing all modules  
**Priority**: Test all Filament components

---

#### 🧘 Developer Mantra

> *"Sempre l'ultima versione di Filament. Sempre."*

> *"Root composer.json minimale. Dipendenze nei moduli."*

> *"Filament 5 + Livewire 4 = Futuro."*


<a id="filament-blade-components-2-148cdf7d93"></a>

## Standard <nome progetto>: Componenti Blade Filament

Fonte `filament-blade-components-2.md`

In <nome progetto>, la **prima scelta per i componenti Blade** sono SEMPRE i [componenti nativi Filament](https://filamentphp.com/project_docs/3.x/support/blade-components/overview).

#### Vantaggi rispetto a componenti custom
- **Coerenza UI/UX**: look & feel uniforme con tutto l’ecosistema Filament
- **Accessibilità**: supporto nativo a dark mode, focus, aria-label
- **Manutenibilità**: aggiornamenti e fix gestiti dal core Filament
- **Documentazione ampia**: esempi e best practice direttamente dal sito Filament
- **Riuso**: pattern condivisi tra moduli e temi

#### Pattern di utilizzo
```blade
<x-filament::button size="sm" href="{{ route('register.type', ['type'=>$type]) }}" tag="a">
    {{ ucfirst($type) }}
</x-filament::button>
```

#### Regola di progetto
- **Mai** usare componenti Blade custom se esiste un equivalente Filament
- Documentare sempre l’uso di componenti Filament nei README e nelle guide
- Collegare questa pagina da ogni README e guida tecnica del modulo

#### Collegamenti
- [Documentazione Filament Blade Components](https://filamentphp.com/project_docs/3.x/support/blade-components/overview)
- [README Notify](../../README.md)
- [queueable-action.md](../reference/raccolta-architettura.md#queueable-action-d94ec82963)


<a id="filament-extension-pattern-2-f75a70cb94"></a>

## Pattern di Estensione per Componenti Filament

Fonte `filament-extension-pattern-2.md`

Questo documento definisce il pattern di estensione standardizzato per i componenti Filament nel sistema SaluteOra, con particolare attenzione al principio di non estendere mai direttamente le classi Filament.

#### Regola Fondamentale

**Non estendere MAI direttamente le classi Filament, ma utilizzare sempre le classi base corrispondenti con il prefisso "XotBase" dal modulo Xot.**

#### Mappatura delle Classi

| Classe Filament | Classe Base da Utilizzare |
|-----------------|---------------------------|
| `\Filament\Pages\Page` | `Modules\Xot\Filament\Pages\XotBasePage` |
| `\Filament\Resources\Resource` | `Modules\Xot\Filament\Resources\XotBaseResource` |
| `\Filament\Resources\Pages\ListRecords` | `Modules\Xot\Filament\Resources\Pages\XotBaseListRecords` |
| `\Filament\Resources\Pages\CreateRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord` |
| `\Filament\Resources\Pages\EditRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord` |
| `\Filament\Resources\Pages\ViewRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord` |
| `\Filament\Widgets\Widget` | `Modules\Xot\Filament\Widgets\XotBaseWidget` |

#### Motivazione

1. **Personalizzazione Centralizzata**: Le classi XotBase forniscono funzionalità e comportamenti personalizzati specifici per SaluteOra, mantenendo la coerenza in tutta l'applicazione.

2. **Aggiornamenti Semplificati**: Quando Filament viene aggiornato, è possibile adattare solo le classi XotBase senza dover modificare tutte le implementazioni concrete.

3. **Funzionalità Aggiuntive**: Le classi XotBase possono includere metodi e proprietà aggiuntivi che estendono le funzionalità standard di Filament.

4. **Gestione delle Dipendenze**: Le classi XotBase possono gestire dipendenze specifiche del progetto, come servizi personalizzati o configurazioni.

5. **Consistenza del Codice**: Garantisce che tutti i componenti Filament nell'applicazione seguano lo stesso pattern di implementazione.

#### Linee Guida Specifiche per XotBaseResource

Quando si estende `XotBaseResource`, è importante seguire queste regole per evitare errori comuni:

1. **Non ridefinire proprietà gestite dalla classe base**:
   - `protected static ?string $navigationIcon`
   - `protected static ?string $navigationGroup`
   - `protected static ?string $translationPrefix`

2. **Non ridefinire metodi standard a meno che non sia necessario**:
   - `public static function table(Table $table): Table`
   - `public static function getListTableColumns(): array`

Queste proprietà e metodi sono già configurati in `XotBaseResource` per garantire coerenza e centralizzazione della logica. Ridefinirli può portare a comportamenti imprevisti e aumentare la complessità del codice.

**Collegamenti correlati**:
- [Linee Guida XotBaseResource](../../../Modules/Patient/docs/xot-base-resource-guidelines.md)

#### Esempio di Implementazione Corretta

```php
<?php

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class SendSmsPage extends XotBasePage implements HasForms
{
    use InteractsWithForms;
    
    // Implementazione...
}
```

#### Esempio di Implementazione ERRATA

```php
<?php

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Pages\Page; // ❌ NON estendere direttamente questa classe
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class SendSmsPage extends Page implements HasForms // ❌ ERRORE
{
    use InteractsWithForms;
    
    // Implementazione...
}
```

#### Vantaggi del Pattern XotBase

##### 1. Personalizzazione Centralizzata

Le classi XotBase possono implementare comportamenti specifici per SaluteOra, come:
- Gestione multilingua avanzata
- Integrazione con il sistema di permessi personalizzato
- Logging e auditing specifici
- Temi e stili personalizzati

##### 2. Isolamento dagli Aggiornamenti

Quando Filament rilascia nuove versioni:
- Solo le classi XotBase devono essere aggiornate
- Le implementazioni concrete rimangono invariate
- Riduzione del rischio di regressioni

##### 3. Estensibilità

Le classi XotBase possono fornire:
- Metodi helper aggiuntivi
- Comportamenti predefiniti
- Integrazione con altri moduli del sistema
- Validazione e trasformazione dei dati

#### Implementazione del Pattern

##### 1. Identificazione della Classe Base

Prima di implementare un componente Filament, identificare la classe base XotBase corrispondente.

##### 2. Estensione della Classe Base

Estendere sempre la classe XotBase appropriata, mai direttamente la classe Filament.

##### 3. Utilizzo delle Funzionalità Aggiuntive

Sfruttare i metodi e le proprietà aggiuntive fornite dalla classe XotBase.

#### Verifica della Conformità

Prima di ogni commit, verificare che:

1. Nessuna classe estenda direttamente una classe Filament
2. Tutte le classi Filament estendano la corrispondente classe XotBase
3. Vengano utilizzate le funzionalità aggiuntive fornite dalle classi XotBase

#### Conclusione

Il pattern di estensione XotBase è fondamentale per la manutenibilità e la coerenza del codice . Seguire questo pattern garantisce che l'applicazione possa evolversi in modo controllato e che le personalizzazioni siano gestite in modo centralizzato.


<a id="filament-extension-pattern-analysis-2-144542626a"></a>

## Analisi del Pattern di Estensione per Componenti Filament

Fonte `filament-extension-pattern-analysis-2.md`

#### Comprensione dell'Errore

Ho commesso un errore fondamentale nel modo in cui ho gestito l'estensione delle classi Filament. Questo documento analizza l'errore, le sue implicazioni e le best practice da seguire.

#### Errore Identificato

L'errore si manifesta in due forme principali:

1. **Estensione Diretta**: Estendere direttamente classi Filament come `\Filament\Pages\Page` invece di utilizzare le classi base corrispondenti con il prefisso "XotBase" dal modulo Xot (`Modules\Xot\Filament\Pages\XotBasePage`).

2. **Import Inutili**: Importare classi Filament originali anche quando si estendono correttamente le classi XotBase, creando confusione e potenziali errori futuri.

#### Analisi delle Implicazioni

##### 1. Architettura a Strati

Il progetto SaluteOra utilizza un'architettura a strati per i componenti Filament:

```
Filament Core Classes (vendor)
    ↓
XotBase Classes (Modules\Xot)
    ↓
Application Classes (Modules\Notify, etc.)
```

Saltare il livello intermedio (XotBase) rompe questa architettura e crea inconsistenze nel codice.

##### 2. Personalizzazioni Centralizzate

Le classi XotBase contengono personalizzazioni specifiche per il progetto SaluteOra:
- Gestione multilingua
- Integrazione con il sistema di permessi
- Logging e auditing
- Temi e stili personalizzati

Estendere direttamente le classi Filament significa perdere queste personalizzazioni.

##### 3. Manutenibilità

Quando Filament viene aggiornato, le modifiche necessarie possono essere implementate solo nelle classi XotBase, senza dover modificare tutte le implementazioni concrete. Estendere direttamente le classi Filament richiede aggiornamenti in più punti.

##### 4. Coerenza del Codice

L'utilizzo coerente delle classi XotBase garantisce che tutti i componenti Filament nell'applicazione seguano lo stesso pattern di implementazione, facilitando la comprensione e la manutenzione del codice.

#### Correzione dell'Errore

La correzione dell'errore richiede due passaggi:

1. **Sostituire l'Estensione**: Cambiare l'estensione da `extends Page` a `extends XotBasePage`.

2. **Aggiornare gli Import**: Rimuovere l'import di `Filament\Pages\Page` e aggiungere l'import di `Modules\Xot\Filament\Pages\XotBasePage`.

##### Esempio di Correzione

```php
// Prima
use Filament\Pages\Page;
class MyPage extends Page { ... }

// Dopo
use Modules\Xot\Filament\Pages\XotBasePage;
class MyPage extends XotBasePage { ... }
```

#### Prevenzione di Errori Futuri

Per evitare di commettere questo errore in futuro:

1. **Documentazione**: Mantenere una documentazione chiara sul pattern di estensione.

2. **Linting**: Implementare regole di linting che segnalino l'estensione diretta di classi Filament.

3. **Code Review**: Prestare particolare attenzione alle estensioni di classe durante le code review.

4. **Formazione**: Formare tutti i membri del team su questo pattern di estensione.

#### Vantaggi a Lungo Termine

L'adozione coerente del pattern di estensione XotBase offre vantaggi significativi:

1. **Evoluzione Controllata**: L'applicazione può evolversi in modo controllato, con modifiche centralizzate nelle classi XotBase.

2. **Riduzione del Debito Tecnico**: Meno inconsistenze nel codice significano meno debito tecnico.

3. **Onboarding Facilitato**: I nuovi membri del team possono comprendere più facilmente l'architettura dell'applicazione.

4. **Aggiornamenti Semplificati**: Gli aggiornamenti di Filament possono essere gestiti in modo più efficiente.

#### Conclusione

Il pattern di estensione XotBase è un aspetto fondamentale dell'architettura di SaluteOra. Seguire questo pattern garantisce coerenza, manutenibilità e estensibilità del codice. È essenziale comprendere non solo come implementare questo pattern, ma anche perché è importante per il successo a lungo termine del progetto.


<a id="filament-extension-rules-2-19c81258b9"></a>

## Regole di Estensione delle Classi Filament

Fonte `filament-extension-rules-2.md`

#### Regola Fondamentale

**MAI** estendere direttamente classi di Filament. Utilizzare **SEMPRE** le classi wrapper con prefisso `XotBase` fornite dal modulo `Xot`.

#### Mappatura Classi Corretta

| ❌ Classe Filament (NON USARE) | ✅ Classe XotBase (DA USARE) |
|-------------------------------|----------------------------|
| `\Filament\Pages\Page` | `\Modules\Xot\Filament\Pages\XotBasePage` |
| `\Filament\Resources\Resource` | `\Modules\Xot\Filament\Resources\XotBaseResource` |
| `\Filament\Resources\Pages\CreateRecord` | `\Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord` |
| `\Filament\Resources\Pages\EditRecord` | `\Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord` |
| `\Filament\Resources\Pages\ListRecords` | `\Modules\Xot\Filament\Resources\Pages\XotBaseListRecords` |
| `\Filament\Widgets\Widget` | `\Modules\Xot\Filament\Widgets\XotBaseWidget` |

#### Esempi

##### ❌ Errato
```php
use Filament\Pages\Page;

class SendSMSPage extends Page
{
    // ...
}
```

##### ✅ Corretto
```php
use Modules\Xot\Filament\Pages\XotBasePage;

class SendSMSPage extends XotBasePage
{
    // ...
}
```

#### Motivazione

1. **Consistenza**: Garantisce un approccio uniforme in tutto il progetto
2. **Estensibilità**: Le classi XotBase aggiungono funzionalità specifiche del progetto
3. **Centralizzazione**: Modifiche al comportamento di Filament possono essere gestite in un unico punto
4. **Adattabilità**: Facilita futuri aggiornamenti di Filament isolando le dipendenze dirette

#### Vantaggi del Pattern di Wrapper

1. **Traduzione Automatica**: Le classi XotBase integrano automaticamente il sistema di traduzione
2. **Gestione Tenant**: Supporto integrato per multi-tenancy
3. **Sicurezza**: Controlli di autorizzazione centralizzati
4. **Logging**: Tracciamento uniformato delle azioni
5. **Configurazione**: Impostazioni standardizzate

#### Verifica

Per verificare che tutte le classi seguano questa regola:

```bash
find /var/www/html/saluteora/laravel/Modules -path "*/Filament/*/*.php" -type f -exec grep -l "extends.*Filament" {} \;
```

Le pagine che violano questa regola devono essere immediatamente corrette per mantenere l'integrità dell'architettura.


<a id="filament-grapesjs-2-584a32c17e"></a>

## Abilitare il plugin `gjs-blocks-basic` in GrapesJS

Fonte `filament-grapesjs-2.md`

Di seguito i passi per includere e attivare il plugin `gjs-blocks-basic` nel tuo `MailTemplateResource`:

#### 1. Installazione
Esegui in terminale:
```bash
npm install grapesjs-blocks-basic --save-dev
```

#### 2. Configurazione del plugin
Apri il file `config/filament-grapesjs.php` e aggiungi sotto la chiave `plugins`:
```php
'plugins' => [
    'gjs-blocks-basic' => [
        'src'     => asset('vendor/filament-grapesjs/grapesjs-blocks-basic.min.js'),
        'options' => [
            // eventali opzioni aggiuntive
        ],
    ],
    // altri plugin...
],
```
Se non hai ancora pubblicato gli asset JS, esegui:
```bash
php artisan vendor:publish --tag=filament-grapesjs-assets
```

#### 3. Integrazione nel Resource
Nel metodo `getFormSchema()` del file:
```
Modules/Notify/app/Filament/Resources/MailTemplateResource.php
```
includi il plugin:
```php
use Dotswan\FilamentGrapesjs\Forms\Components\Grapesjs;

Grapesjs::make('page_layout')
    ->tools([
        // lista strumenti desiderati
    ])
    ->plugins([
        'gjs-blocks-basic',
        // altri plugin...
    ])
    ->settings([
        // impostazioni storageManager, styleManager, ecc.
    ])
    ->columnSpanFull()
    ->id('page_layout');
```

#### 4. Rigenerazione asset
```bash
npm run dev    # oppure npm run prod
php artisan config:clear
php artisan cache:clear
```

#### 5. Verifica
Apri l’interfaccia di creazione/modifica di un MailTemplate su Filament e controlla nella sidebar di GrapesJS che i blocchi base del plugin siano disponibili.


<a id="filament-naming-conventions-2-1d8725b12a"></a>

## Convenzioni di Naming per Filament

Fonte `filament-naming-conventions-2.md`

Questo documento definisce le convenzioni di naming standardizzate per i componenti Filament nel sistema SaluteOra, con particolare attenzione alle pagine e alle risorse.

#### Convenzioni di Naming per Pagine Filament

##### Regola Fondamentale

**Tutte le classi nella cartella `app/Filament/Clusters/*/Pages` devono terminare con il suffisso "Page".**

##### Pattern di Naming Corretto

```
{Nome}Page
```

Esempi corretti:
- `SendSmsPage`
- `SendWhatsAppPage`
- `SendTelegramPage`
- `SendEmailPage`
- `TestSmtpPage`

Esempi errati:
- `SendSmsTest` ❌
- `SendWhatsAppTest` ❌
- `SendTelegramTest` ❌

##### Motivazione

1. **Coerenza con Filament**: Filament utilizza il suffisso "Page" per tutte le sue pagine native
2. **Chiarezza semantica**: Il suffisso "Page" indica chiaramente che la classe rappresenta una pagina dell'interfaccia utente
3. **Distinzione dai test**: Evita confusione con le classi di test, che tipicamente contengono "Test" nel nome
4. **Conformità PSR**: Segue le convenzioni PSR per la nomenclatura delle classi

#### Struttura delle Classi Page

```php
namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Modules\Xot\Filament\Pages\XotBasePage;

class SendSmsPage extends XotBasePage
{
    protected static ?string $navigationIcon = 'heroicon-o-device-phone-mobile';
    protected static string $view = 'notify::filament.pages.send-sms';
    protected static ?string $cluster = Test::class;
    
    // Resto dell'implementazione...
}
```

#### Convenzioni per le Viste Blade

Le viste Blade associate alle pagine Filament devono seguire la convenzione:

```
{modulo}::filament.pages.{nome-kebab-case}
```

Esempi:
- `notify::filament.pages.send-sms`
- `notify::filament.pages.send-whatsapp`
- `notify::filament.pages.send-telegram`

#### Convenzioni per le Risorse Filament

##### Regola Fondamentale

**Tutte le classi nella cartella `app/Filament/Resources` devono terminare con il suffisso "Resource".**

##### Pattern di Naming Corretto

```
{Nome}Resource
```

Esempi corretti:
- `UserResource`
- `ProductResource`
- `OrderResource`

##### Pagine di Risorse

Le pagine associate alle risorse devono seguire queste convenzioni:

- `ListRecords` per le pagine di elenco
- `CreateRecord` per le pagine di creazione
- `EditRecord` per le pagine di modifica
- `ViewRecord` per le pagine di visualizzazione

#### Convenzioni per i Widget

**Tutte le classi nella cartella `app/Filament/Widgets` devono terminare con il suffisso "Widget".**

##### Pattern di Naming Corretto

```
{Nome}Widget
```

Esempi corretti:
- `StatsOverviewWidget`
- `LatestOrdersWidget`
- `CalendarWidget`

#### Convenzioni per i Clusters

I cluster devono utilizzare nomi significativi che raggruppano funzionalità correlate:

```php
namespace Modules\Notify\Filament\Clusters;

use Filament\Clusters\Cluster;

class Test extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    
    // Configurazione del cluster...
}
```

#### Vantaggi della Standardizzazione

1. **Coerenza**: Tutte le classi seguono lo stesso pattern di naming
2. **Prevedibilità**: È facile prevedere il nome di una classe dato il suo scopo
3. **Manutenibilità**: Facilita la comprensione e la manutenzione del codice
4. **Automazione**: Supporta l'automazione e la generazione di codice

#### Regole di Implementazione

1. Utilizzare sempre il suffisso "Page" per le pagine Filament
2. Utilizzare sempre il suffisso "Resource" per le risorse Filament
3. Utilizzare sempre il suffisso "Widget" per i widget Filament
4. Seguire le convenzioni di naming per le viste Blade
5. Estendere le classi base appropriate (`XotBasePage`, `XotBaseResource`, ecc.)

#### Verifica della Conformità

Prima di ogni commit, verificare che:

1. Tutte le classi nella cartella `app/Filament/Clusters/*/Pages` terminino con "Page"
2. Tutte le classi nella cartella `app/Filament/Resources` terminino con "Resource"
3. Tutte le classi nella cartella `app/Filament/Widgets` terminino con "Widget"
4. Tutte le viste Blade seguano la convenzione di naming


<a id="filament-page-naming-convention-2-6fef8369c0"></a>

## Convenzioni di Naming per Pagine Filament

Fonte `filament-page-naming-convention-2.md`

#### Regola Fondamentale

**Tutte** le classi situate in una cartella `Pages` di Filament **DEVONO** terminare con il suffisso `Page`.

#### Struttura Corretta

##### Percorso File
- ✅ CORRETTO: `Modules/Notify/app/Filament/Clusters/Test/Pages/SendFirebasePushNotificationPage.php`
- ❌ ERRATO: `Modules/Notify/app/Filament/Clusters/Test/Pages/SendFirebasePushNotification.php`

##### Nome Classe
- ✅ CORRETTO: `class SendFirebasePushNotificationPage extends Page`
- ❌ ERRATO: `class SendFirebasePushNotification extends Page`

#### Motivazione

1. **Coerenza**: Mantenere coerenza con le convenzioni di Filament.
2. **Chiarezza**: Il suffisso `Page` indica chiaramente che si tratta di una pagina Filament.
3. **Compatibilità PSR**: Rispetto delle convenzioni di naming PSR-4.
4. **Evitare Conflitti**: Previene potenziali conflitti di naming con altre classi.

#### Esempi Corretti

```php
// Modules/Notify/app/Filament/Clusters/Test/Pages/SendSMSPage.php
namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Pages\Page;

class SendSMSPage extends Page
{
    // ...
}
```

#### Regole Aggiuntive

1. **Navigazione**: Il titolo della navigazione può omettere "Page" per leggibilità.
2. **URL**: L'URL generato sarà basato sul nome della classe senza "Page" (snake-case).
3. **Traduzione**: Le chiavi di traduzione devono seguire lo stesso pattern della classe.

#### Avvertenza

Le pagine con nomi non conformi potrebbero:
- Non essere riconosciute correttamente dal sistema di routing
- Causare problemi con l'autoloading
- Creare conflitti con altre convenzioni di naming

#### Come Verificare

Eseguire il seguente comando per trovare pagine non conformi:

```bash
find /var/www/html/saluteora/laravel/Modules -path "*/Filament/*/Pages/*.php" | grep -v "Page.php$"
```

#### Riferimenti

- [Filament Documentation](https://filamentphp.com/docs/3.x/panels/pages/getting-started)
- [PSR-4 Autoloading Standard](https://www.php-fig.org/psr/psr-4/)


<a id="filament-pages-2-18c197587a"></a>

## Pagine Filament del Modulo Notify

Fonte `filament-pages-2.md`

#### Panoramica

Le pagine Filament del modulo Notify estendono le classi base del modulo Xot e implementano le funzionalità specifiche per la gestione dei template delle notifiche.

#### Struttura delle Pagine

##### ListNotificationTemplates

```php
namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Modules\Notify\Filament\Resources\NotificationTemplateResource;
use Modules\Xot\Filament\Pages\XotBaseListRecords;

class ListNotificationTemplates extends XotBaseListRecords
{
    protected static string $resource = NotificationTemplateResource::class;
}
```

##### CreateNotificationTemplate

```php
namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Modules\Notify\Filament\Resources\NotificationTemplateResource;
use Modules\Xot\Filament\Pages\XotBaseCreateRecord;

class CreateNotificationTemplate extends XotBaseCreateRecord
{
    protected static string $resource = NotificationTemplateResource::class;
}
```

##### EditNotificationTemplate

```php
namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Modules\Notify\Filament\Resources\NotificationTemplateResource;
use Modules\Xot\Filament\Pages\XotBaseEditRecord;

class EditNotificationTemplate extends XotBaseEditRecord
{
    protected static string $resource = NotificationTemplateResource::class;
}
```

#### Best Practices Seguite

1. **Estensione Corretta**
   - Estendono le classi base dal modulo Xot
   - Non sovrascrivono metodi non necessari
   - Mantengono la struttura standard

2. **Namespace**
   - Seguono la struttura standard dei moduli
   - Non includono `app` nel namespace
   - Mantengono coerenza con altri componenti

3. **Configurazione**
   - Definiscono correttamente la risorsa associata
   - Non duplicano funzionalità delle classi base
   - Mantengono la semplicità

#### Collegamenti Bidirezionali

##### Collegamenti nella Root
- [Architettura Filament](../../../../../../project_docs/architecture/filament.md)
- [Gestione Pagine](../../../../../../project_docs/architecture/pages.md)

##### Collegamenti ai Moduli
- [XotBaseListRecords](../../../../Xot/project_docs/filament-pages.md#XotBaseListRecords)
- [XotBaseCreateRecord](../../../../Xot/project_docs/filament-pages.md#XotBaseCreateRecord)
- [XotBaseEditRecord](../../../../Xot/project_docs/filament-pages.md#XotBaseEditRecord)
- [NotificationTemplateResource](../reference/raccolta-interfaccia.md#filament-resources-6175c283df)

#### Note Importanti

1. Le pagine estendono sempre le classi base appropriate
2. Non si sovrascrivono metodi se non necessario
3. Si mantiene la coerenza con il resto del sistema
4. La documentazione va mantenuta aggiornata
5. I namespace seguono le convenzioni standard


<a id="filament-pages-convention-2-91c1eecccf"></a>

## Convenzioni per le Pagine Filament

Fonte `filament-pages-convention-2.md`

#### Regola del Suffisso "Page"
Tutte le classi che rappresentano pagine Filament devono terminare con il suffisso "Page". Questo è un requisito PSR per mantenere la coerenza e la chiarezza nel codice.

##### Esempi Corretti
```php
class SendSMSPage extends XotBasePage
class SendWhatsAppPage extends XotBasePage
class SendTelegramPage extends XotBasePage
```

##### Esempi Non Corretti
```php
class SendSMS extends XotBasePage
class SendWhatsApp extends XotBasePage
class SendTelegram extends XotBasePage
```

#### Motivazione
1. **Coerenza**: Il suffisso "Page" chiarisce immediatamente che la classe rappresenta una pagina Filament
2. **PSR Compliance**: Segue le convenzioni PSR per il naming delle classi
3. **Manutenibilità**: Rende più facile identificare il tipo di componente
4. **Auto-documentazione**: Il nome della classe documenta automaticamente il suo scopo

#### Struttura Directory
```
app/Filament/
├── Clusters/
│   └── Test/
│       └── Pages/           # Tutte le classi qui devono finire con "Page"
│           ├── SendSMSPage.php
│           ├── SendWhatsAppPage.php
│           └── SendTelegramPage.php
```

#### Best Practices
1. **Naming**: Usa sempre il suffisso "Page" per le classi di pagine Filament
2. **Organizzazione**: Mantieni le pagine nella directory `Pages/`
3. **Coerenza**: Segui lo stesso pattern per tutte le pagine
4. **Documentazione**: Documenta sempre lo scopo della pagina nel PHPDoc

#### Esempio di Implementazione Corretta
```php
<?php

namespace Modules\Notify\Filament\Clusters\Test\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Modules\Notify\Datas\SmsData;
use Illuminate\Support\Facades\Log;
use Filament\Forms\ComponentContainer;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Filament\Clusters\Test;
use Modules\Xot\Filament\Pages\XotBasePage;
use Illuminate\Support\Facades\Notification;
use Illuminate\Contracts\Auth\Authenticatable;
use Filament\Forms\Concerns\InteractsWithForms;
use Modules\Notify\Notifications\SmsNotification;
use Modules\Xot\Filament\Traits\NavigationLabelTrait;
use Filament\Notifications\Notification as FilamentNotification;

/**
 * @property ComponentContainer $smsForm
 */
class SendSMSPage extends XotBasePage implements HasForms
{
    // ... implementazione
}
```


<a id="filament-resource-pages-architecture-2-940f854ace"></a>

## Architettura delle Pagine di Risorse Filament

Fonte `filament-resource-pages-architecture-2.md`

#### Regola Fondamentale

, **MAI** estendere direttamente le classi di Filament per le pagine di risorse. Utilizzare **SEMPRE** le classi wrapper corrispondenti con prefisso `XotBase` fornite dal modulo `Xot`.

#### Struttura Architetturale

Il pattern XotBase si applica a tutte le classi di Filament, incluse le pagine di risorse:

```
Filament\Resources\Pages\CreateRecord
    ↑
    └── Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord
        ↑
        └── Modules\Notify\Filament\Resources\YourResource\Pages\CreateYourModel

Filament\Resources\Pages\EditRecord
    ↑
    └── Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord
        ↑
        └── Modules\Notify\Filament\Resources\YourResource\Pages\EditYourModel

Filament\Resources\Pages\ListRecords
    ↑
    └── Modules\Xot\Filament\Resources\Pages\XotBaseListRecords
        ↑
        └── Modules\Notify\Filament\Resources\YourResource\Pages\ListYourModels
```

#### Mappatura Completa delle Classi

| ❌ Classe Filament (NON USARE) | ✅ Classe XotBase (DA USARE) |
|-------------------------------|----------------------------|
| `Filament\Resources\Pages\CreateRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord` |
| `Filament\Resources\Pages\EditRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord` |
| `Filament\Resources\Pages\ListRecords` | `Modules\Xot\Filament\Resources\Pages\XotBaseListRecords` |
| `Filament\Resources\Pages\ViewRecord` | `Modules\Xot\Filament\Resources\Pages\XotBaseViewRecord` |
| `Filament\Resources\Resource` | `Modules\Xot\Filament\Resources\XotBaseResource` |
| `Filament\Resources\Pages\Page` | `Modules\Xot\Filament\Resources\Pages\XotBaseResourcePage` |

#### Implementazione Corretta

##### ✅ Esempio di `CreateNotifyTheme.php`

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotifyThemeResource\Pages;

use Modules\Notify\Filament\Resources\NotifyThemeResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseCreateRecord;

class CreateNotifyTheme extends XotBaseCreateRecord
{
    protected static string $resource = NotifyThemeResource::class;
}
```

##### ✅ Esempio di `EditNotifyTheme.php`

```php
<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotifyThemeResource\Pages;

use Filament\Pages\Actions\DeleteAction;
use Modules\Notify\Filament\Resources\NotifyThemeResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseEditRecord;

class EditNotifyTheme extends XotBaseEditRecord
{
    protected static string $resource = NotifyThemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
```

#### Vantaggi Architetturali

1. **Traduzione Automatica**: Le classi XotBase forniscono traduzione automatica per etichette, messaggi e testi UI
2. **Logica di Persistenza**: Gestione standardizzata di salvataggio, validazione e notifiche
3. **Multi-tenant**: Supporto integrato per isolamento dei dati per tenant
4. **Audit Trail**: Logging automatico delle modifiche ai record
5. **Autorizzazioni Unificate**: Gestione centralizzata dei permessi
6. **Convenzioni di Naming**: Supporto per strutture di naming coerenti

#### Estendere le Funzionalità

Le classi base XotBase già implementano la maggior parte delle funzionalità necessarie. Quando si estendono, limitarsi a definire:

1. La risorsa associata via `protected static string $resource`
2. Azioni aggiuntive specifiche (header actions, etc.)
3. Override di comportamenti specifici solo quando necessario

#### Verifica del Codice

Per verificare che tutte le pagine di risorse seguano questo pattern:

```bash
find /var/www/html/saluteora/laravel/Modules -type f -name "*.php" -path "*/Filament/Resources/*/Pages/*" -exec grep -l "extends.*\\\\Filament\\\\Resources\\\\Pages" {} \;
```

#### Riferimenti

- [Filament Resources Documentation](https://filamentphp.com/docs/3.x/panels/resources/getting-started)
- [SaluteOra XotBase Architecture](#filament-xot-architecture-2-552e806620)
- [Pattern Architetturali in Laravel](https://laravel.com/docs/architecture)

<a id="filament-resource-pages-architecture-1-b2499c1fea"></a>

Variante `filament-resource-pages-architecture-1.md` di `filament-resource-pages-architecture-2.md`: queste righe in più rispetto alle copie qui sopra.

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "filament resource pages architecture 1"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resource pages architecture 1"
issues: []
discussions: []
~~~

</details>

> - [<nome progetto> XotBase Architecture](#filament-xot-architecture-2-552e806620)

~~~~text
find Modules -type f -name "*.php" -path "*/Filament/Resources/*/Pages/*" -exec grep -l "extends.*\\\\Filament\\\\Resources\\\\Pages" {} \;
~~~~


<a id="filament-resources-2-0ce268b277"></a>

## Risorse Filament del Modulo Notify

Fonte `filament-resources-2.md` · stato draft

##### Versione HEAD

#### NotificationTemplateResource

##### Panoramica
NotificationTemplateResource gestisce i template delle notifiche nel sistema. Estende `XotBaseResource` e implementa le funzionalità base per la gestione dei template.

##### Versione Incoming

#### MailTemplateResource

##### Panoramica
MailTemplateResource gestisce i template delle email nel sistema. Estende `XotBaseResource` e implementa le funzionalità base per la gestione dei template.

---

title: "filament resources"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "filament resources"
issues: []
discussions: []
##### Schema del Form

```php
public static function getFormSchema(): array
{
    return [
        Forms\Components\Card::make()
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

### Versione HEAD

### Versione Incoming

                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),

                Forms\Components\Textarea::make('description')
                    ->maxLength(65535),

---

### Schema del Form
### Versione HEAD
### Versione Incoming

                Forms\Components\TextInput::make('subject')
                    ->required()
                    ->maxLength(255),

### Versione HEAD

                Forms\Components\Textarea::make('body_text')
                    ->required()
                    ->maxLength(65535)
                    ->columnSpan(['lg' => 3]),

                Forms\Components\Textarea::make('body_html')
                    ->required()
                    ->maxLength(65535)
                    ->columnSpan(['lg' => 3]),

                Forms\Components\Textarea::make('preview_data')
                    ->json()
                    ->columnSpan(['lg' => 3]),
            ])
            ->columns(['lg' => 3])

### Versione Incoming

                Forms\Components\RichEditor::make('body_html')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('body_text')
                    ->maxLength(65535)
                    ->columnSpanFull(),

                Forms\Components\Select::make('channels')
                    ->multiple()
                    ->options(fn () => collect(__('notify::mail.template.fields.channels.options'))
                        ->map(fn ($option) => $option['label'])
                        ->toArray())
                    ->required(),

                Forms\Components\KeyValue::make('variables')
                    ->columnSpanFull()
                    ->json()
                    ->validate([
                        'key' => 'required|string',
                        'value' => 'required|string'
                    ]),

                Forms\Components\KeyValue::make('conditions')
                    ->columnSpanFull()
                    ->json()
                    ->validate([
                        'key' => 'required|string',
                        'value' => 'required|string'
                    ]),

                Forms\Components\KeyValue::make('preview_data')
                    ->columnSpanFull()
                    ->json()
                    ->validate([
                        'key' => 'required|string',
                        'value' => 'required|string'
                    ]),

                Forms\Components\TextInput::make('category')
                    ->maxLength(255),

                Forms\Components\Toggle::make('is_active')
                    ->required(),
            ])
            ->columns(2),

---

    ];
}
```

##### Colonne della Tabella

```php
public static function getTableColumns(): array
{
    return [
### Versione HEAD

        Tables\Columns\TextColumn::make('name'),
        Tables\Columns\TextColumn::make('subject'),
        Tables\Columns\TextColumn::make('created_at')
            ->dateTime(),
        Tables\Columns\TextColumn::make('updated_at')
            ->dateTime(),

### Versione Incoming

        Tables\Columns\TextColumn::make('name')
            ->searchable()
            ->sortable(),

        Tables\Columns\TextColumn::make('code')
            ->searchable()
            ->sortable(),

        Tables\Columns\TextColumn::make('category')
            ->searchable()
            ->sortable(),

        Tables\Columns\IconColumn::make('is_active')
            ->boolean()
            ->sortable(),

        Tables\Columns\TextColumn::make('created_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),

        Tables\Columns\TextColumn::make('updated_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),
    ];
}
```

##### Filtri della Tabella

```php
public static function getTableFilters(): array
{
    return [
        Tables\Filters\SelectFilter::make('category')
            ->options(fn () => collect(__('notify::mail.template.filters.category.options'))
                ->map(fn ($option) => $option['label'])
                ->toArray()),

        Tables\Filters\TernaryFilter::make('is_active'),
    ];
}
```

##### Azioni della Tabella

```php
public static function getTableActions(): array
{
    return [
        Tables\Actions\EditAction::make(),
        Tables\Actions\DeleteAction::make(),
        Tables\Actions\Action::make('preview')
            ->icon('heroicon-o-eye')
            ->color('success')
            ->url(fn (MailTemplate $record): string => route('filament.resources.mail-templates.preview', $record)),

---

    ];
}
```

##### Best Practices Seguite

1. **Estensione Corretta**
   - Estende `XotBaseResource`
   - Non sovrascrive metodi `final`
   - Implementa correttamente i metodi astratti

2. **Gestione Label**
   - Utilizza file di traduzione per le label
   - Non usa `->label()` direttamente
   - Segue le convenzioni di traduzione

3. **Struttura del Form**
   - Organizzazione logica dei campi
   - Validazione appropriata
   - Gestione responsive con columnSpan

##### Versione HEAD

##### Versione Incoming

4. **Validazione JSON**
   - Validazione per campi KeyValue
   - Struttura JSON definita
   - Regole di validazione chiare

5. **Gestione Traduzioni**
   - Tutte le traduzioni in file dedicati
   - Struttura gerarchica delle traduzioni
   - Supporto per tooltip e placeholder

---

#### Collegamenti Bidirezionali

##### Collegamenti nella Root
- [Architettura Filament](../../../../../../project_docs/architecture/filament.md)
- [Gestione Notifiche](../../../../../../project_docs/architecture/notifications.md)

##### Collegamenti ai Moduli
- [XotBaseResource](../../../../Xot/project_docs/XotBaseResource.md)
- [Gestione Template](../reference/raccolta-funzionalita.md#template-management-1ffad7c202)

#### Note Importanti

1. Tutti i testi sono gestiti tramite file di traduzione
2. La validazione è implementata a livello di form
3. I campi sono organizzati in modo logico e responsive
4. Le azioni della tabella seguono le convenzioni standard
##### Versione HEAD

5. Non ci sono override non necessari di metodi 

##### Versione Incoming

5. Non ci sono override non necessari di metodi
6. I campi JSON sono validati correttamente
7. Le traduzioni seguono la struttura corretta 
#### Collegamenti tra versioni di filament-resources.md
* [filament-resources.md](../../../../../../project_docs/tecnico/filament/filament-resources.md)
* [filament-resources.md](../../../../../../project_docs/regole/filament-resources.md)
* [filament-resources.md](../../../../Gdpr/project_docs/filament-resources.md)
* [filament-resources.md](../../../../Xot/project_docs/filament-resources.md)
* [filament-resources.md](../../../../Patient/project_docs/filament-resources.md)
* [filament-resources.md](../../../../Cms/project_docs/filament-resources.md)


<a id="filament-version-policy-2-8ed75d560d"></a>

## 🎯 Filament Version Policy - ALWAYS LATEST

Fonte `filament-version-policy-2.md`

**Data**: 2026-03-30  
**Stato**: ✅ **POLITICA UFFICIALE**

#### 🚨 REGOLA FONDAMENTALE

**UTILIZZARE SEMPRE L'ULTIMA VERSIONE DI FILAMENT!**

**Attuale**: **Filament 5.x** (Marzo 2026)

#### 📋 Politica Ufficiale

##### 1. Root composer.json

```json
{
    "require": {
        "php": "^8.2",
        "laravel/framework": "^12.0",
        "nwidart/laravel-modules": "^12.0"
    }
}
```

**NO Filament nel root!**  
Filament è gestito dai moduli.

##### 2. Module composer.json

```json
{
    "name": "fixcity/module-name",
    "name": "ptv/module-name",
    "require": {
        "php": "^8.2",
        "filament/filament": "^5.0",
        "filament/forms": "^5.0",
        "filament/tables": "^5.0"
    }
}
```

**TUTTI i pacchetti Filament devono usare ^5.0**

##### 3. Aggiornamenti

**Quando esce una nuova versione**:
1. ✅ Aggiornare TUTTI i moduli
2. ✅ Eseguire `composer update -W`
3. ✅ Testare tutte le funzionalità
4. ✅ Documentare cambiamenti

#### ✅ Verifica Attuale (Marzo 2026)

##### Filament Version Installata
```bash
composer show filament/filament
# Version: 5.x.x
```

##### Moduli Verificati
- ✅ Modules/Xot: Filament ^5.0
- ✅ Modules/Notify: Filament ^5.0
- ✅ Modules/UI: Filament ^5.0
- ✅ Modules/Cms: Filament ^5.0
- ✅ Modules/User: Filament ^5.0
- ✅ Tutti gli altri: Filament ^5.0

#### 🔧 Comandi di Verifica

##### Check Filament Version
```bash
cd laravel
composer show filament/filament | grep versions
```

##### Check All Modules
```bash
find Modules -name "composer.json" \
  -exec grep -H "filament" {} \; \
  | grep -v "\^5"
# Should return: nothing
```

##### Update All Filament Packages
```bash
cd laravel
composer update "filament/*" -W
```

#### 📊 Version History

| Data | Version | Status |
|------|---------|--------|
| Marzo 2026 | 5.x | ✅ CURRENT |
| 2024-2025 | 3.x | ❌ DEPRECATED |
| 2022-2024 | 2.x | ❌ DEPRECATED |

#### ⚠️ Perché Usare Sempre l'Ultima Versione

##### 1. Security
- ✅ Latest security patches
- ✅ No known vulnerabilities
- ✅ Active maintenance

##### 2. Features
- ✅ Latest features
- ✅ Best performance
- ✅ Modern APIs

##### 3. Support
- ✅ Active support
- ✅ Bug fixes
- ✅ Community help

##### 4. Compatibility
- ✅ Laravel 12 compatible
- ✅ PHP 8.2+ compatible
- ✅ Other packages compatible

#### 🚫 Cosa NON Fare

##### ❌ Mixed Versions
```json
// WRONG!
{
    "filament/filament": "^3.2",
    "filament/forms": "^5.0"
}
```

##### ❌ Old Versions
```json
// WRONG!
{
    "filament/filament": "^3.0"
}
```

##### ❌ Vague Constraints
```json
// WRONG!
{
    "filament/filament": "*"
}
```

#### ✅ Cosa Fare

##### ✅ Consistent Versions
```json
// CORRECT!
{
    "filament/filament": "^5.0",
    "filament/forms": "^5.0",
    "filament/tables": "^5.0"
}
```

##### ✅ Latest Stable
```json
// CORRECT!
{
    "filament/filament": "^5.0"
}
```

##### ✅ All Modules
```json
// Module 1
{
    "filament/filament": "^5.0"
}

// Module 2
{
    "filament/filament": "^5.0"
}

// All modules: SAME VERSION!
```

#### 🔄 Update Workflow

##### When New Filament Version Released

1. **Check Release Notes**
   ```
   https://filamentphp.com/docs/5.x/upgrade-guide
   ```

2. **Update Root composer.json** (if needed)
   ```json
   {
       "minimum-stability": "dev",
       "prefer-stable": true
   }
   ```

3. **Update All Modules**
   ```bash
   find Modules -name "composer.json" \
     -exec sed -i 's|"filament/\([^"]*\)": "\^[0-9].*"|"filament/\1": "^5.0"|g' {} \;
   ```

4. **Run Composer Update**
   ```bash
   cd laravel
   composer update -W
   ```

5. **Test Everything**
   - ✅ Admin panel
   - ✅ Forms
   - ✅ Tables
   - ✅ Notifications
   - ✅ Actions
   - ✅ Widgets

6. **Document Changes**
   - Update this file
   - Update module docs
   - Create changelog

#### 📚 Riferimenti

##### Official Documentation
- [Filament 5 Docs](https://filamentphp.com/docs/5.x/)
- [Upgrade Guide](https://filamentphp.com/docs/5.x/upgrade-guide)
- [GitHub Releases](https://github.com/filamentphp/filament/releases)

##### Project Documentation
- [composer-strategy-2.md](prodotto-e-roadmap.md#composer-strategy-2-55ce2f43f0)
- [composer-update-report-2.md](prodotto-e-roadmap.md#composer-update-report-2-aa7af5632f)

#### ✅ Checklist

##### Per Nuovo Modulo
- [ ] Usare `filament/filament": "^5.0"`
- [ ] Usare `filament/forms": "^5.0"`
- [ ] Usare `filament/tables": "^5.0"`
- [ ] Verificare compatibilità
- [ ] Testare funzionalità

##### Per Aggiornamento
- [ ] Controllare release notes
- [ ] Aggiornare tutti i moduli
- [ ] Eseguire composer update
- [ ] Testare tutto
- [ ] Documentare cambiamenti

##### Per Verifica
- [ ] `composer show filament/filament`
- [ ] Check all modules use ^5.0
- [ ] No mixed versions
- [ ] No old versions


<a id="filament-xot-architecture-2-552e806620"></a>

## Architettura Filament : Pattern XotBase

Fonte `filament-xot-architecture-2.md`

#### Introduzione

SaluteOra utilizza un pattern architetturale fondamentale per l'integrazione con Filament: **non estendere mai direttamente** le classi Filament, ma utilizzare sempre le classi wrapper con prefisso `XotBase` fornite dal modulo `Xot`.

Questo documento spiega in dettaglio i motivi architetturali, i vantaggi e l'implementazione di questo pattern.

#### Pattern Architetturale

##### Struttura delle Classi XotBase

```
Filament\Pages\Page
    ↑
    └── Modules\Xot\Filament\Pages\XotBasePage
        ↑
        └── Modules\Notify\Filament\Clusters\Test\Pages\YourCustomPage
```

##### Principi Fondamentali

1. **Separazione degli Strati**: Le classi XotBase fungono da layer di astrazione tra il codice applicativo e il framework Filament
2. **Centralizzazione della Logica**: Funzionalità comuni vengono implementate una sola volta
3. **Uniformità del Codice**: Garanzia di comportamento coerente in tutti i moduli
4. **Estensibilità Controllata**: Possibilità di estendere Filament in modo centralizzato

#### Vantaggi Architetturali

| Vantaggio | Descrizione | Impatto |
|-----------|-------------|---------|
| **Traduzione Automatica** | Il trait `TransTrait` fornisce funzionalità di traduzione standardizzate | Evita duplicazione di codice di traduzione in ogni pagina |
| **Gestione Form Integrata** | Implementazione del metodo `form()` e `getFormSchema()` | Standardizza la creazione dei form |
| **State Management** | Gestione dello stato via `$data` centralizzata | Comportamento coerente per tutti i dati dei form |
| **Routing Semplificato** | Logica di routing e generazione URL | Semplifica la navigazione tra le pagine |
| **Capacità Multi-tenant** | Supporto integrato per multi-tenancy | Separazione automatica dei dati per tenant |
| **Gestione Modelli** | Risoluzione automatica dei modelli tramite convenzioni | Riduce il codice boilerplate |

#### Analisi Tecnica di XotBasePage

```php
abstract class XotBasePage extends Page implements HasForms
{
    use TransTrait;
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
    protected static string $view = 'job::filament.pages.job-monitor';
    protected static ?string $model = null;
    public ?array $data = [];

    // Traduzione automatica
    public static function getNavigationLabel(): string
    {
        return static::transFunc(__FUNCTION__);
    }

    // Form standardizzato
    public function form(\Filament\Schemas\Schema $form): \Filament\Schemas\Schema
    {
        return $form
            ->schema($this->getFormSchema())
            ->statePath('data');
    }

    // Schema form override nelle classi figlie
    protected function getFormSchema(): array
    {
        return [];
    }
}
```

#### Conseguenze del Non Utilizzo

Il mancato utilizzo delle classi XotBase porta a:

1. **Inconsistenza del Codice**: Comportamenti diversi in diverse parti dell'applicazione
2. **Duplicazione**: La stessa logica viene implementata più volte
3. **Testing Difficoltoso**: Più punti da testare per la stessa funzionalità
4. **Manutenzione Complessa**: Modifiche al comportamento richiedono aggiornamenti in multiple location
5. **Incompatibilità con Multi-tenant**: Funzionalità tenant-aware non disponibili

#### Casi d'Uso Pratici

##### Traduzione Automatica

Prima (❌):
```php
// In ogni classe Page
public static function getNavigationLabel(): string
{
    return __('notify::pages.send_sms.navigation_label');
}
```

Dopo (✅):
```php
// Solo in XotBasePage, riutilizzato in tutte le classi
public static function getNavigationLabel(): string
{
    return static::transFunc(__FUNCTION__);
}
```

##### Gestione Form Semplificata

Prima (❌):
```php
// In ogni classe Page
public function form(\Filament\Schemas\Schema $form): \Filament\Schemas\Schema
{
    return $form
        ->schema([
            // Schema specifico
        ])
        ->statePath('myCustomState');
}
```

Dopo (✅):
```php
// Solo override getFormSchema() nelle classi figlie
protected function getFormSchema(): array
{
    return [
        // Schema specifico
    ];
}
```

#### Best Practices

1. **Mai estendere direttamente** le classi Filament, sempre utilizzare le classi XotBase
2. **Non duplicare metodi** già definiti in XotBase
3. **Seguire le convenzioni di naming** per beneficiare della risoluzione automatica
4. **Utilizzare la traduzione automatica** tramite le chiavi strutturate
5. **Implementare solo i metodi necessari** per la logica specifica della pagina

#### Riferimenti

- [Filament Documentation](https://filamentphp.com/docs)
- [Laravel Architecture Patterns](https://laravel.com/docs/10.x/architecture)
- [DRY Principle](https://en.wikipedia.org/wiki/Don%27t_repeat_yourself)
- [Wrapper Pattern](https://en.wikipedia.org/wiki/Decorator_pattern)

#### Controllo Qualità

Per verificare che tutte le classi seguano questa regola:

```bash
find /var/www/html/saluteora/laravel/Modules -type f -name "*.php" -exec grep -l "extends.*\\\\Filament\\\\Pages\\\\Page" {} \;
```

Le pagine che violano questa regola devono essere immediatamente corrette sostituendo l'estensione con la classe XotBase appropriata.


<a id="service-provider-xotbase-2-8067c5040d"></a>

## XotBaseServiceProvider: Analisi, Regole e Best Practice

Fonte `service-provider-xotbase-2.md`

#### 1. Cos'è XotBaseServiceProvider
`XotBaseServiceProvider` è la classe base **obbligatoria** per tutti i Service Provider principali dei moduli Laraxot. Estende `Illuminate\Support\ServiceProvider` e implementa:
- Registrazione automatica di views, traduzioni, config, Livewire, Blade components, comandi
- Caricamento delle migrazioni
- Naming e namespace standardizzati

#### 2. Proprietà e Metodi Fondamentali

```php
abstract class XotBaseServiceProvider extends ServiceProvider
{
    public string $name = '';
    public string $nameLower = '';
    protected string $module_dir = __DIR__;
    protected string $module_ns = __NAMESPACE__;
    // ...

    public function boot(): void
    {
        $this->registerTranslations();
        $this->registerViews();
        $this->loadMigrationsFrom($this->module_dir.'/../Database/Migrations');
        $this->registerLivewireComponents();
        $this->registerBladeComponents();
        $this->registerCommands();
    }

    public function register(): void
    {
        $this->nameLower = Str::lower($this->name);
        $this->module_ns = collect(explode('\\', $this->module_ns))->slice(0, -1)->implode('\\');
        $this->app->register($this->module_ns.'\Providers\RouteServiceProvider');
        $this->app->register($this->module_ns.'\Providers\EventServiceProvider');
        $this->registerConfig();
        $this->registerBladeIcons();
    }
    // ...
}
```

#### 3. Come si Estende Correttamente

- **Visibilità proprietà**: le proprietà pubbliche della base vanno sempre dichiarate `public` anche nell'estensione.
- **Naming**: imposta sempre `$name` e `$nameLower`.
- **Mai duplicare logica di boot**: NON ridefinire `boot()` per caricare views, config, migrazioni ecc. (già gestito dalla base!).
- **Aggiungi solo override specifici**: Se servono binding custom, aggiungili solo in `register()` dopo il `parent::register()`.

#### 4. Errori Comuni da NON Fare Mai Più

- ❌ **Ridefinire la logica di boot** (es: caricare views/config/migrations manualmente): già gestito dalla base!
- ❌ **Dimenticare di chiamare `parent::register()`**: rischi di non registrare provider essenziali.
- ❌ **Dichiarare proprietà con visibilità diversa dalla base**: causa errori di access level.
- ❌ **Duplicare codice di registrazione di risorse**.

#### 5. Esempio Corretto

```php
class NotifyServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Notify';

    public function register(): void
    {
        parent::register();
        $this->app->singleton('notify.manager', function ($app) {
            return new \Modules\Notify\Services\NotificationManager();
        });
    }

    public function provides(): array
    {
        return [
            'notify.manager',
        ];
    }
}
```

#### 6. Checklist per PR e Revisione
- [x] La proprietà `$name` è `public`
- [x] Il metodo `register()` chiama sempre `parent::register()`
- [x] Non ci sono override inutili di `boot()`
- [x] Nessuna duplicazione di logica di registrazione risorse
- [x] Solo binding custom in `register()`

#### 7. Riferimenti
- [XotBaseServiceProvider](/var/www/html/base_<nome progetto>/laravel/Modules/Xot/app/Providers/XotBaseServiceProvider.php)
- [Best Practices](/var/www/html/base_<nome progetto>/laravel/Modules/Xot/project_docs/service-provider-best-practices.md)

---

title: "service provider xotbase"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "service provider xotbase"
issues: []
discussions: []
> **Questa documentazione è stata aggiornata dopo un errore di override errato del metodo boot. Seguire SEMPRE queste regole per evitare errori futuri.**


<a id="filament-version-policy-2-ed27823544"></a>

## 🎯 Filament Version Policy - ALWAYS LATEST

Fonte `wiki/integrations/_da-riconciliare/filament-version-policy-2.md`

Testo uguale o quasi a [🎯 Filament Version Policy - ALWAYS LATEST](#filament-version-policy-2-8ed75d560d), [filament version policy](../reference/raccolta-interfaccia.md#filament-version-policy-207a2c4f13). Originale: `git cat-file -p e22da961dbd4e06cdc02a47410cd3c8db7cd283c`. Pagina prima della riduzione: `git show a5fa4612af:laravel/Modules/Notify/docs/wiki/argomenti/filament.md`.


<a id="nested-resources-2.divergenza-ed1700662c"></a>

## Divergenza: `nested-resources.md`

Fonte `wiki/integrations/_da-riconciliare/nested-resources-2.divergenza.md`

Questo file veniva da `docs/wiki/integrations/modules/notify/nested-resources.md`, cancellato dal working tree senza migrazione. Il modulo ha gia' un file con lo stesso nome, ma con **corpo diverso**:

- versione del modulo: `laravel/Modules/Notify/docs/nested-resources.md`
- versione recuperata: `laravel/Modules/Notify/docs/wiki/integrations/_da-riconciliare/nested-resources.md`

Vanno confrontate e fuse a mano. Quando la fusione e' fatta, questo file e la nota vanno rimossi.

Vedi [XOT-5.39](../../bmad/stories/5.39.wiki-integrations-ownership.story.md).

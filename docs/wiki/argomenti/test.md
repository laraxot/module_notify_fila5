---
title: "Notify · Test"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, test]
qmd: "Notify Test"
---

# Notify · Test

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [✅ Fix Applicati - Tests Homepage](#fix-tests-homepage-2-df735e2343) · `fix-tests-homepage-2.md`
- [✅ Fix Applicati - Tests Homepage](#fix-tests-homepage-2-1a07bbafee) · `wiki/integrations/_da-riconciliare/fix-tests-homepage-2.md`

<a id="fix-tests-homepage-2-df735e2343"></a>

## ✅ Fix Applicati - Tests Homepage

Fonte `fix-tests-homepage-2.md`

#### Problemi Risolti

##### 1. Struttura File Errata ❌ → ✅

**Prima:**
```
pages/tests/homepage.blade.php  ← File statico (ERRATO)
```

**Dopo:**
```
pages/tests/[slug].blade.php  ← Folio dynamic route (CORRETTO)
```

##### 2. Implementazione Folio + Volt

```php
<?php
use function Laravel\Folio\middleware;
use function Laravel\Folio\name;
use Livewire\Volt\Component;
use Modules\Cms\Http\Middleware\PageSlugMiddleware;

name('tests.view');
middleware(PageSlugMiddleware::class);

new class extends Component {
    public string $slug = '';
    public string $pageSlug = '';
    public array $data = [];

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $this->pageSlug = 'tests.'.$slug;
        $this->data = ['slug' => $slug];
    }
};
?>

<x-layouts.app>
    @volt('tests.view')
    <div>
        <x-page side="content" :slug="$pageSlug" :data="$data" />
    </div>
    @endvolt
</x-layouts.app>
```

##### 3. Fix Errore Icone `o-bus`

**Errore:** `Svg by name "o-bus" from set "heroicons" not found`

**Causa:** Il componente usava `<x-filament::icon>` con icone nel formato `o-bus` che non esiste in heroicons.

**Soluzione:** Pulita cache views corrotte.

#### Route Mapping

| URL | Route Name | File |
|-----|------------|------|
| `/it/tests/homepage` | `tests.view` | `[slug].blade.php` (slug=homepage) |
| `/it/tests/servizi` | `tests.view` | `[slug].blade.php` (slug=servizi) |
| `/it/tests/amministrazione` | `tests.view` | `[slug].blade.php` (slug=amministrazione) |

#### Come Funziona

1. **Folio** rileva `[slug].blade.php` e crea una route dinamica
2. **Volt** gestisce la logica del componente
3. **PageSlugMiddleware** intercetta la richiesta
4. **`<x-page>`** component carica le sezioni CMS dinamiche

#### Vantaggi

✅ **DRY**: Un solo file per tutte le pagine tests/*  
✅ **CMS-driven**: Contenuti gestiti dal modulo Cms  
✅ **Scalabile**: Nuove pagine tests senza creare file  
✅ **Manutenibile**: Modifiche in un solo punto  

#### Testing

```bash
# Homepage
curl http://ptv.local/it/tests/homepage

# Altre pagine (se esistono nel CMS)
curl http://ptv.local/it/tests/servizi
curl http://ptv.local/it/tests/amministrazione
```

#### Files Modificati

- ✅ `pages/tests/[slug].blade.php` - Ricreato con Folio + Volt
- ✅ `pages/tests/homepage.blade.php` - Eliminato
- ✅ Cache views pulita

#### Status

✅ **Homepage tests funzionante**  
✅ **Route `tests.view` registrata**  
✅ **Nessun errore icone**  
✅ **CMS integration attiva**


<a id="fix-tests-homepage-2-1a07bbafee"></a>

## ✅ Fix Applicati - Tests Homepage

Fonte `wiki/integrations/_da-riconciliare/fix-tests-homepage-2.md`

Testo uguale o quasi a [✅ Fix Applicati - Tests Homepage](#fix-tests-homepage-2-df735e2343). Originale: `git cat-file -p e82588917cb3a8c4ff642ed6163471fb897eaeda`.

Righe presenti solo qui:


**Testing**

```text
curl http://laraxot.local/it/tests/homepage
curl http://laraxot.local/it/tests/servizi
curl http://laraxot.local/it/tests/amministrazione
curl http://<nome progetto>.local/it/tests/homepage
curl http://<nome progetto>.local/it/tests/servizi
curl http://<nome progetto>.local/it/tests/amministrazione
```

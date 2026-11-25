---
title: "mixed type ultima spiaggia"
type: note
tags: [documentation, phpstan, mixed]
created: 2026-09-26
<<<<<<< HEAD
updated: 2026-11-24
qmd: "mixed type ultima spiaggia notify puntatore adr xot 0014 narrowing Safe cast"
=======
<<<<<<< .merge_file_11jIy5
updated: 2026-11-23
=======
<<<<<<< HEAD
updated: 2026-09-26
=======
updated: 2026-11-23
>>>>>>> laraxot/dev
>>>>>>> .merge_file_nr0MZU
qmd: "mixed type ultima spiaggia"
>>>>>>> laraxot/dev
issues: []
discussions: []
---

<<<<<<< HEAD
# Mixed — solo come ultima spiaggia (puntatore Notify)

**SSoT della decisione:** [Xot ADR 0014 — mixed solo come ultima spiaggia](../../Xot/docs/adr/0014-mixed-last-resort.md).

Questa nota non ridichiara la policy: tiene esempi e contesto **Notify** (template,
rate-limit, Filament config). Se contraddice l'ADR, vince l'ADR.

## Preferenze (in ordine, allineate all'ADR)

1. Proprietà già tipizzate
2. Union types (`string|int|null`)
3. Generics (`Collection<int, User>`)
4. Interfacce / classi
5. Bordo opaco: `Safe*CastAction` / `Webmozart\Assert` (modulo Xot)
6. `mixed` — solo API/JSON senza contratto, documentato in story BMAD

`@var mixed` inline è sempre rumore. `selectOne()` / `pluck('id')` restano `mixed` alla
fonte: narrowing al call site (`is_int || is_string`), non cast nudo.
=======
# Mixed (tipo di dato) - Solo come Ultima Spiaggia
>>>>>>> laraxot/dev

## Esempi locali Notify

<<<<<<< HEAD
- Identificatore rate-limit notifiche: `int|string`.
- Helper che fanno solo `is_string` (es. maschere): firma `string`, non `mixed`.
- `Collection::map()` aspetta `callable(mixed)`: non passare `Closure(array)` troppo stretta.
=======
## Perché

PHPStan a livello max non ragiona su `mixed`: ogni `(int)` / `->email` a valle è errore o bug silenzioso. In questo host i numeri (job, voti, importi) sono il Job dell'operatore. Dichiarare `mixed` sposta l'incertezza sull'utente.

## Preferenze (in ordine)

1. **Proprietà già tipizzate** — `$this->total_jobs`, non `$this->attributes['total_jobs']`
2. **Union types** - `string|int|null`
3. **Generics** - `Collection<int, User>`, `array<string, Component>`
4. **Interfacce / classi** - `ArrayAccess`, `Model`
5. **Bordo opaco** - `SafeStringCastAction` / `SafeIntCastAction` (modulo Xot)
6. **`mixed`** - solo API/JSON senza contratto, e documentato

`@var mixed` inline è sempre rumore: se serve narrowing, `is_*` o la firma a monte.
`TransCollectionAction` stringhifica la collection *prima* di tradurre, così `trans()` è `string`.
Helper che nel corpo fanno solo `is_string` (es. `isMasked`) vanno firmati `string`; proprietà DTO già tipizzate non servono `toString(mixed)` né `toBoolean(mixed)` (`ResolveFilamentUserConfigurationAction`, come il gemello SuperAdmin). Identificatore rate-limit notifiche è `int|string`.
`selectOne()` resta `mixed` alla fonte: si restringe **al call site** (`is_object || is_array`) e l'helper prende `object|array`. `@var int` su `$record->anno` è rumore: `is_int || is_string`, come `pluck('id')`.

`TValue` di `LazyCollection` / `Collection` è **invariante**: `mixed` lì non è il
caso generale, è un tipo diverso da `Model`. Allineare proprietà, costruttore e
`@return`. Una promoted property perde il generic del `@param`.
`pluck('id')` resta `mixed` sul valore: `is_int || is_string`, non `(string) $id`.
`Collection::map()` si aspetta `callable(mixed)`: una `Closure(array)` è troppo stretta.
Si itera il modello, non `collect($models->toArray())->map(array $item)`.
`Collection::toArray()` è di nuovo `mixed`: non si allarga la proprietà di destinazione
(`CedDiffImport::$columns` resta scalare|null, si filtra la cella).
Dettaglio export: [Xot export lazy](../../Xot/docs/export-xls-by-lazy-collection.md).
>>>>>>> laraxot/dev

## Collegamenti

- [ADR Xot 0014](../../Xot/docs/adr/0014-mixed-last-resort.md)
- [Indice ADR Xot](../../Xot/docs/adr/INDEX.md)
- [Story ADR](../../Xot/docs/bmad/stories/xot-adr-mixed-ultima-spiaggia.story.md)
- [Prompt 37-phpstan](../../../../bashscripts/docs/prompts/37-phpstan.md)

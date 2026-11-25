---
title: "mixed type ultima spiaggia"
type: note
tags: [documentation, phpstan, mixed]
created: 2026-09-26
updated: 2026-11-24
qmd: "mixed type ultima spiaggia notify puntatore adr xot 0014 narrowing Safe cast"
issues: []
discussions: []
---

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

## Esempi locali Notify

- Identificatore rate-limit notifiche: `int|string`.
- Helper che fanno solo `is_string` (es. maschere): firma `string`, non `mixed`.
- `Collection::map()` aspetta `callable(mixed)`: non passare `Closure(array)` troppo stretta.

## Collegamenti

- [ADR Xot 0014](../../Xot/docs/adr/0014-mixed-last-resort.md)
- [Indice ADR Xot](../../Xot/docs/adr/INDEX.md)
- [Story ADR](../../Xot/docs/bmad/stories/xot-adr-mixed-ultima-spiaggia.story.md)
- [Prompt 37-phpstan](../../../../bashscripts/docs/prompts/quality-gates.md)

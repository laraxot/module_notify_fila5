---
title: PHPStan wave lane — Notify (con User/Job)
type: story
module: Notify
phase: quality gate
status: done
created: 2026-10-20
updated: 2026-10-20
related:
  - 4.32.notify-phpstan-swarm-internal-errors.story.md
  - 01.notify-phpstan-fix.story.md
  - ../../../User/docs/stories/phpstan-wave-lane.story.md
  - ../../../Job/docs/stories/phpstan-wave-lane.story.md
---

# PHPStan wave lane — Notify

Lane disgiunta su TSV `.cursor-scratch/phpstan-wave/Notify.tsv` (34 errori / 25 file).

## Scopo

Stesso focus Job: niente ignore; assert di comportamento al posto di tautologie (`assertInstanceOf` su tipo già noto, `assertNotEmpty` dopo `assertArrayHasKey`, `new` senza lettura). Corretti anche:

- `phpunit.assertCount` su `$result->errors`
- `generateSlugFrom` tipato `array|Closure` → `assertSame(['subject'], …)`
- foreach vuoti / `$case` vs `$enumCase` corrotti da race parallele
- smoke factory/channel con `assertStringStartsWith('Modules\\Notify\\', …)` o bind container

## Misura

| Momento | Errori |
|---|---|
| Baseline TSV | **34** in 25 file |
| Dopo (clear-result-cache + flock path TSV) | **0** |

## Nota operativa

Durante la lane c'è stata race su file test condivisi (altri agenti riscrivevano gli stessi assert). Verifica finale con `phpstan clear-result-cache` + analyse solo path TSV.

## Verifica

Artefatto `.cursor-scratch/phpstan-wave/Notify.verify.raw` — exit 0.
Nessun ignore/neon. Nessun commit.

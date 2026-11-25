---
title: "Notify — marker conflitto PHP e bootstrap PHPStan"
type: story
status: done
module: Notify
epic: quality
story_id: phpstan-conflict-markers-bootstrap
created: 2026-11-16
updated: 2026-11-24
tags: [notify, phpstan, git-conflict, bootstrap]
qmd: "notify conflict markers php MailTemplateVersion lang phpstan bootstrap parse-bad"
related:
  - ./netfun-conflict-markers.story.md
  - ./git-status-fleet-merge-markers-notify.story.md
  - ../../../Xot/docs/bmad/stories/phpstan-conflict-markers-bootstrap.story.md
  - ../../../Xot/docs/bmad/stories/phpstan-modules-zero-swarm.story.md
  - ../../../Job/docs/bmad/stories/phpstan-conflict-markers-bootstrap.story.md
---
# phpstan-conflict-markers-bootstrap (Notify)

## Context and Problem Statement

Problema e obiettivo sono descritti nel Decision Outcome (migrazione automatica a MADR).

## Decision Drivers

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

## Considered Options

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

## Decision Outcome

Scelta: **implementare**, perché i driver sopra.

## Scopo / perché

Marker Git nei PHP di Notify (modelli template mail, lang, tests) bloccano il
parser e il bootstrap PHPStan. `MailTemplateVersion` è dominio versioning
template: un conflitto irrisolto lì rompe analisi e runtime se il file è
caricato.

## Lock

`bashscripts/lock/lock.sh notify-conflict-markers`

## Ambito

- `app/**/*.php`, `tests/**/*.php`, `lang/**/*.php` se presenti
- File noto: `MailTemplateVersion.php`

Fuori scope primario: massa di `.md` wiki/project con marker (debito docs).

## Acceptance criteria

1. [x] Zero marker `<<<<<<<` in app/tests/lang PHP.
2. [x] `php -l` verde (incluso MailTemplateVersion).
3. [x] PHPStan `Modules/Notify` documentato.
4. [x] Story BMAD + sprint-status.

## Esito scansione 2026-11-16

| Area | Marker | php -l |
|------|--------|--------|
| app/ | 0 | OK |
| tests/ | 0 | OK |
| lang/ | 0 | OK |

Marker PHP/lang già assenti. Fix PHPStan collaterali:
- `MailTemplateVersion`: aggiunto `use SoftDeletes` (era importato ma non usato)
- `railsware/mailtrap-php` installato in root (dichiarato in Notify composer, mancava in vendor)
- `TestMailtrap` + test inbound/mailtrap tipizzati senza cast ciechi
- `config/notify.php`: `Env::get` al posto di `env()` (Larastan whitelista solo `laravel/config`)

Debito docs: ~53 `.md` con marker + duplicati UPPER/kebab (`ARCHITECTURE_ANALYSIS` vs
`architecture-analysis`, ecc.) — fuori scope PHP; consolidare in story docs dedicata.

## PHPStan

- Comando: `php -d memory_limit=2G ./vendor/bin/phpstan analyse Modules/Notify`
- Exit: **0** — errori: **0**

## Diario 2026-11-24e (parse-bad bootstrap)

**Perché.** Marker `<<<<<<<` nested HEAD/laraxot/dev nei PHP Notify facevano
fallire il parser durante `discoverClusters` → bootstrap PHPStan FAIL
(`unexpected token "<<"`). Lista operativa: `/tmp/ptvx-phpstan/parse-bad.txt`.

**Scelta.** Source-first: preservare funzionalità runtime (docblock `@see`,
trait usati, array lang espansi una chiave/riga). Per `lang/en/template.php`:
mirror struttura `lang/it/template.php` + stringhe EN + campi modello
`body_text`/`body_html`/`preview_data`. Activity tests già senza marker.

**Gate**

| Check | Esito |
|-------|--------|
| marker `<<<<<<<` in Notify/Activity `*.php` | 0 |
| `token_get_all` / `php -l` su parse-bad | tutti OK |
| bootstrap Kernel | **BOOT_OK** |
| cold5 `/tmp/ptvx-phpstan/modules-cold5.json` | `errors=0`, `file_errors=9` (Tenant/User fuori scope; Notify assente) |

Lock: `bashscripts/lock/lock.sh laravel/Modules/Notify` → unlock a chiusura.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).

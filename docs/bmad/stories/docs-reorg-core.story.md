---
title: "Riorganizzazione docs core Notify"
type: story
tags: [docs, bmad, notify, reorganization]
qmd: "riorganizzazione docs core Notify"
created: 2026-11-23
updated: 2026-11-23
---
# Story — riorganizzazione docs core: Notify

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

- **ID:** `2026-10-09-docs-reorg-core-notify`
- **Status:** done
- **Scope:** sola documentazione del modulo Notify.

## Acceptance criteria

- [x] Esiste l'indice canonico [docs/bmad/index.md](../index.md).
- [x] Sono indicate directory canoniche e legacy con link relativi.
- [x] Inventario marker eseguito: nessun marker di merge nei `docs/` posseduti.
- [x] Nessun file di codice modificato.

## Inventario

Canoniche: [`docs/bmad/architecture`](../architecture/), [`brainstorming`](../brainstorming/), [`epics`](../epics/), [`stories`](../stories/), [`docs/wiki`](../../wiki/).

Legacy: [`docs/integrations`](../../integrations/), [`docs/project_docs`](../../project_docs/), [`docs/raw`](../../raw/), [`docs/roadmap`](../../roadmap/), [`docs/chat`](../../chat/), [`docs/wiki`](../../wiki/).

## Esito

Le raccolte duplicate e i README con varianti di casing non sono stati accorpati: il contenuto prevalente non è determinabile in modo sicuro dal solo inventario.


### Consequences

- Buono, perché chiude il gap descritto nel Context
- Cattivo, perché richiede write-back docs, lock e quality gate

### Confirmation

Aggiungere prova ripetibile (Pest exit code + conteggio, PHPStan, o skip host documentato).

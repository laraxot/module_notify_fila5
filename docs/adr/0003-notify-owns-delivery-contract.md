---
title: "ADR — Notify possiede il contratto di delivery"
type: decision
status: accepted
created: 2026-11-24
updated: 2026-11-26
module: Notify
qmd: "notify adr delivery contract contratto consegna eventi stati notification provider"
---

# ADR — Notify possiede il contratto di delivery

## Contesto

Il modulo Notify pubblica contratti riusabili agli altri moduli per la consegna di notifiche. Il framework condivide la gestione degli eventi e degli stati di consegna.

## Decisione

Notify possiede il contratto di delivery: la logica applicativa vive in Actions del modulo; gli altri moduli devono usare i contratti Notify senza riimplementare la consegna.

## Alternative scartate

- Far possedere il delivery l'app ospite o singoli provider.
- Duplicare la logica di delivery in ogni modulo.

## Conseguenze

Buono: unificazione e riuso. Debito: da migrazioni future per i vecchi contratti duplicati.

## Verifica

- `cd laravel && vendor/bin/pest Modules/Notify/tests/Unit/Actions/NotificationManagerTest.php`: verifica che le Actions rispettino il contratto.

## Stato attuale

Il codice segue la decisione dal 2026-11-26; la verifica Pest è in corso di completamento.

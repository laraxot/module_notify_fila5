---
title: "M7 · Dipendenze Composer dei provider messaggistica: come lo affrontiamo?"
category: Ideas
milestone: 7
---

**Milestone:** [M7 · Telegram, WhatsApp e Push](https://github.com/laraxot/module_notify_fila5/milestone/7) · **Issue:** #824

## Contesto

composer.json richiede irazasyed/telegram-bot-sdk e laravel-notification-channels/telegram oltre a Botman/Nutgram.

## Proposta di partenza

Tenere solo le librerie del provider scelto.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

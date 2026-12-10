---
title: "M6 · SmsChannel: notifica senza `toSms()`: come lo affrontiamo?"
category: Ideas
milestone: 6
---

**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #795

## Contesto

app/Channels/SmsChannel.php lancia Exception generica.

## Proposta di partenza

Eccezione dedicata con nome della notifica.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

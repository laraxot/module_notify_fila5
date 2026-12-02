---
title: "M6 · SmsDriverEnum ha un solo caso su dodici driver: come lo affrontiamo?"
category: Ideas
milestone: 6
---

**Milestone:** [M6 · Canale SMS](https://github.com/laraxot/module_notify_fila5/milestone/6) · **Issue:** #775

## Contesto

app/Enums/SmsDriverEnum.php contiene solo SMSFACTOR, mentre app/Actions/SMS ha 12 azioni.

## Proposta di partenza

Enum allineato ai driver supportati, usato per scegliere l'azione.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

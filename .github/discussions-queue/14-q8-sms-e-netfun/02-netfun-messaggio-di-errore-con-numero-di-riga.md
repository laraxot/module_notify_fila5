---
title: "Q8 · Netfun: messaggio di errore con numero di riga: come lo affrontiamo?"
category: Ideas
milestone: 14
---

**Milestone:** [Q8 · SMS e Netfun](https://github.com/laraxot/module_notify_fila5/milestone/14) · **Issue:** #963

## Contesto

SendNetfunSMSAction:106 compone il messaggio con `__LINE__` e nome classe.

## Proposta di partenza

Messaggio utente pulito; dettagli tecnici nel log.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

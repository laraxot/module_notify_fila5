---
title: "Q10 · Mail per tenant: NotifyServiceProvider legge la config al boot: come lo affrontiamo?"
category: Ideas
milestone: 16
---

**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1022

## Contesto

NotifyServiceProvider.php:38 legge `mail` del tenant all'avvio.

## Proposta di partenza

Lettura per richiesta/job, non al boot (code e Octane).

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

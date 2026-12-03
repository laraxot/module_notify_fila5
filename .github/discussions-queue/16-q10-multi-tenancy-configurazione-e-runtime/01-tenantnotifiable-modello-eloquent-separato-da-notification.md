---
title: "Q10 · TenantNotifiable: modello Eloquent separato da Notification: come lo affrontiamo?"
category: Ideas
milestone: 16
---

**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1015

## Contesto

app/Models/TenantNotifiable.php con relazioni notifications/read/unread proprie.

## Proposta di partenza

Chiarire il ruolo rispetto alle notifiche database standard.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

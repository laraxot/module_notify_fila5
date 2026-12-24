---
title: "Q10 · Configurazione provider per tenant: un solo punto d'accesso: come lo affrontiamo?"
category: Ideas
milestone: 16
---

**Milestone:** [Q10 · Multi-tenancy, configurazione e runtime](https://github.com/laraxot/module_notify_fila5/milestone/16) · **Issue:** #1019

## Contesto

Oggi config globale, ConfigHelper, MergesNotifyConfigFromEnv e azione Tenant.

## Proposta di partenza

Un'azione `GetNotifyProviderConfigAction(tenant, canale)` tipizzata.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

---
title: "M5 · Mailjet: credenziali del webhook nel percorso: come lo affrontiamo?"
category: Ideas
milestone: 5
---

**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #772

## Contesto

routes: `/notify/mailjet/events/{token}` e `/inbound/{provider}/{token}`: il token finisce nei log di accesso dei server.

## Proposta di partenza

Token in header o firma; rotazione documentata.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

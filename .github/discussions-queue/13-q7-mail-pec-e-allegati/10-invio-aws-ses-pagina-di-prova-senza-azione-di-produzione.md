---
title: "Q7 · Invio AWS SES: pagina di prova senza azione di produzione: come lo affrontiamo?"
category: Ideas
milestone: 13
---

**Milestone:** [Q7 · Mail, PEC e allegati](https://github.com/laraxot/module_notify_fila5/milestone/13) · **Issue:** #960

## Contesto

Clusters/Test/Pages/SendAwsEmailPage.php esiste, ma nessuna azione SES usata dai flussi reali.

## Proposta di partenza

Decidere: trasporto SES supportato (config + test) o pagina tolta.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

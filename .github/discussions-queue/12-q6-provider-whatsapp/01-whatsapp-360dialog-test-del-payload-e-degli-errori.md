---
title: "Q6 · WhatsApp 360dialog: test del payload e degli errori: come lo affrontiamo?"
category: Ideas
milestone: 12
---

**Milestone:** [Q6 · Provider WhatsApp](https://github.com/laraxot/module_notify_fila5/milestone/12) · **Issue:** #930

## Contesto

app/Actions/WhatsApp/Send360dialogWhatsAppAction.php (183 righe, 8 mixed).

## Proposta di partenza

Test con Http::fake su successo, numero non valido, template non approvato.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

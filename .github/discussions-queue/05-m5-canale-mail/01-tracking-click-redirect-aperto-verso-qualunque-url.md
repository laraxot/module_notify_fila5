---
title: "M5 · Tracking click: redirect aperto verso qualunque URL: come lo affrontiamo?"
category: Ideas
milestone: 5
---

**Milestone:** [M5 · Canale Mail](https://github.com/laraxot/module_notify_fila5/milestone/5) · **Issue:** #748

## Contesto

app/Http/Controllers/NotificationTrackingController.php::trackClick fa `redirect()->away($request->input('url'))` senza controllo: chiunque puo' usare il dominio del cliente per rimandare a siti di phishing.

## Proposta di partenza

Firmare i link (URL::signedRoute) o accettare solo URL salvati nel log della notifica.

## Domanda

La proposta va bene per tutti gli host che usano Notify? Ci sono vincoli, alternative più semplici o casi che rompe? La decisione finale va scritta nella issue.

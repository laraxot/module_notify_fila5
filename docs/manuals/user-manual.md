---
title: "Manuale utente Notify"
type: user-manual
status: active
module: Notify
updated: 2026-11-30
---

# Manuale utente Notify

Sintesi rapida. Il dettaglio con le fonti verificabili è nel
[manuale utente](manuale-utente.md) e nel [manuale actor-oriented](../manuale-uso-attori.md).
Notify centralizza template, canali e provider.

## Attori e uso

| Attore | Uso verificato |
|---|---|
| Ospite | Nessuno; i webhook API sono endpoint tecnici per i provider. |
| Utente autenticato/gruppo | Riceve comunicazioni previste dal flusso e dal consenso. |
| `notify::admin` | Supera le policy Notify e gestisce template, contatti, log e temi nel pannello. |
| Super-admin | Supera le policy Notify e governa la configurazione dei canali. |

Prima dell'invio verificare destinatario, consenso, canale e idempotenza.

## Evidenza visuale

![Pagina di test SMTP, dalla documentazione del modulo Notify](../test-smtp-page.jpg)

Pagina di test SMTP, dalla documentazione del modulo Notify.

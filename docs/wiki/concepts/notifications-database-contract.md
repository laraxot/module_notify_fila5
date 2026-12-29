---
title: "Destinatari delle notifiche del pannello e degli utenti"
type: concept
module: Notify
created: 2026-12-22
updated: 2026-12-22
tags: [notify, database, tenancy]
qmd: "notifications notifiable_id uuid pannello user"
issues:
  - "https://github.com/laraxot/module_quaeris_fila5/issues/163"
  - "https://github.com/laraxot/module_quaeris_fila5/issues/72"
discussions:
  - "https://github.com/laraxot/module_notify_fila5/discussions/57"
---

# Destinatari delle notifiche

Il modulo Notify mantiene due migrazioni per due modelli che leggono la stessa
tabella `notifications`, sulla connessione `user`.

| Uso | Modello | Connessione | Migrazione |
|---|---|---|---|
| Pannello Notify | [Notify Notification](../../../app/Models/Notification.php) | `user` | [Schema pannello](../../../database/migrations/2026_12_22_221100_create_notifications_table.php) |
| Notifiche utente | [User Notification](../../../../User/app/Models/Notification.php) | `user` | [Schema utente](../../../database/migrations/2026_06_10_134000_create_notifications_table.php) |

## Contratto

[NotificationResource](../../../app/Filament/Resources/NotificationResource.php)
filtra per `notifiable_id`. L'identificativo deve conservare l'intero UUID.
In MariaDB, una colonna intera può troncarlo e far coincidere destinatari
di gestori diversi. Il [test di segregazione](../../../../Quaeris/tests/Feature/Gara/Issue16372ServicePanelSegregationTest.php)
verifica il valore riletto e la visibilità per due gestori.

## Contraddizioni e aggiornamento

Fino al 24 dicembre 2026 questa pagina indicava `xot` per il pannello. Il modello dichiara `user`:
prima ereditava `xot` e leggeva un doppione della tabella.

La nota sulla migrazione unica del 10 giugno riguarda la connessione `user`.
La precedente migrazione del pannello del 2022 generava un intero con
`morphs`. La migrazione del pannello ora crea `uuidMorphs` e converte
in stringhe le colonne intere esistenti, preservando il valore registrato.
Un UUID già troncato resta irrecuperabile dalla sola colonna. Prima di
riattribuire dati storici serve una fonte attendibile del destinatario.

Verifica su [MariaDB sintetico](../../../../../../docs/agenti-e-operazioni/rules/eseguire-i-test-rule.md#3-mariadb)
con schema nuovo e con aggiornamento di una riga numerica preesistente.

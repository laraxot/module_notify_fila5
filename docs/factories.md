---
title: "Notify: factory dei modelli"
type: guide
updated: 2026-12-27
issue: laraxot/laravelpizza.com#623
---
# Notify: factory dei modelli

Ogni factory crea un record che si rilegge dal database con le colonne delle migrazioni. Test di guardia:
`tests/Feature/Factories/NotificationFactoryTest.php`.

## `Notification`

Qui il modello segue lo schema standard delle database notification di Laravel (`type`, `notifiable_*` con UUID,
`data`, `read_at`) e `SendNotificationAction` salva il canale `database` passando da Laravel: la factory scrive solo
quelle colonne.

In LaravelPizza (laraxot/laravelpizza.com#623) la copia del modulo era più vecchia: modello con il trait
`HasTenantNotifications` e `SendNotificationAction` che scriveva `tenant_id`, `message`, `channels`, `status`… su una
tabella che non li aveva (ogni insert falliva con `Unknown column 'tenant_id'`). Lì è stata aggiunta una migrazione
additiva con quelle colonne; allineando il progetto a questa versione del modulo diventa superflua (innocua). Qui non
serve e non è stata portata.

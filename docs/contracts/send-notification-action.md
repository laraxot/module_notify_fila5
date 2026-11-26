---
title: "Contratto — SendNotificationAction"
type: contract
action: "Modules\\Notify\\Actions\\SendNotificationAction"
module: Notify
status: accepted
updated: 2026-11-26
---

# SendNotificationAction

Classe: `Modules\\Notify\\Actions\\SendNotificationAction` · metodo `handle()` · `@contract docs/contracts/send-notification-action.md`

## Input

- `Model $recipient`, `string $templateCode`, `array $data`, `array $channels` (opz.), `array $options`.

## Output

- `?NotificationModel` — prima notifica persistita riuscita, o `null` se il template decide di non inviare.

## Invarianti

| ID | Regola | Verifica |
|---|---|---|
| NOTIFY-SEND-INV-1 | Template assente/inattivo → `NotificationTemplateNotFoundException` (nessun invio parziale inventato). | `->group('NOTIFY-SEND-INV-1')` |
| NOTIFY-SEND-INV-2 | Se `shouldSend($data)` è falso, ritorna `null` senza inviare. | `->group('NOTIFY-SEND-INV-2')` |
| NOTIFY-SEND-INV-3 | Errore su un canale: log + continua sugli altri (non abortisce l'intero batch in silenzio totale). | `->group('NOTIFY-SEND-INV-3')` |

## Effetti collaterali

- Invio multi-canale; persistenza `Notification` dove applicabile.

## Errori

- `NotificationTemplateNotFoundException`; eccezioni per-canale loggate.

## Non fa

- Non sceglie il copy del template (lo compila il modello template).

---
title: "Contratti: push — modulo Notify"
type: contract-group
module: Notify
owner: Notify
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Notify Contratti: push contratto invarianti"
---

# Contratti: push

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [LogSimulatedPushDeliveryAction](#log-simulated-push-delivery-action-1520f3052e) · `contracts/log-simulated-push-delivery-action.md` · stato accepted
- [SchedulePushNotificationAction](#schedule-push-notification-action-57b177ece6) · `contracts/schedule-push-notification-action.md` · stato accepted
- [SendFirebasePushNowAction](#send-firebase-push-now-action-067c03417a) · `contracts/send-firebase-push-now-action.md` · stato accepted
- [SendPushToAllUsersAction](#send-push-to-all-users-action-c68e4386af) · `contracts/send-push-to-all-users-action.md` · stato accepted
- [SendPushToDeviceAction](#send-push-to-device-action-cc096a25bf) · `contracts/send-push-to-device-action.md` · stato accepted
- [SendPushToDevicesAction](#send-push-to-devices-action-6138c4dc9e) · `contracts/send-push-to-devices-action.md` · stato accepted
- [SendPushToPlatformAction](#send-push-to-platform-action-7c951827b5) · `contracts/send-push-to-platform-action.md` · stato accepted
- [SendPushToTopicAction](#send-push-to-topic-action-9f2a3f7fe4) · `contracts/send-push-to-topic-action.md` · stato accepted
- [SendPushWithTargetingAction](#send-push-with-targeting-action-8d6faeebfe) · `contracts/send-push-with-targeting-action.md` · stato accepted
- [SendPushWithTemplateAction](#send-push-with-template-action-73e34cd9f7) · `contracts/send-push-with-template-action.md` · stato accepted
- [SendScheduledPushNotificationAction](#send-scheduled-push-notification-action-715974b44b) · `contracts/send-scheduled-push-notification-action.md` · stato accepted

<a id="log-simulated-push-delivery-action-1520f3052e"></a>

## LogSimulatedPushDeliveryAction

Fonte `contracts/log-simulated-push-delivery-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — LogSimulatedPushDeliveryAction"
action: "Modules\\Notify\\Actions\\Push\\LogSimulatedPushDeliveryAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, simulazione, log]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/LogSimulatedPushDeliveryAction.php`. Traccia nel log l'invio
push simulato per `apns`/`webpush`, che non hanno transport reale.

### Input

- `string $platform`: `apns` o `webpush`.
- `string $target`: device token o nome topic (viene troncato a 12 caratteri: dato sensibile).
- `array<string, mixed> $payload`: payload che sarebbe stato consegnato.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SIMPUSH-INV-1 | Scrive sempre `Log::notice("Push {platform} simulato: transport non implementato, nessun invio reale.")` — mai un invio HTTP. Limite noto: il test prova `Log::notice` con `platform` nel contesto, non il testo del messaggio né l'assenza di richieste HTTP. | NOTIFY-SIMPUSH-INV-1 |
| NOTIFY-SIMPUSH-INV-2 | Il `target` nel log e' troncato a 12 caratteri (`Str::limit`): il token completo non finisce nei log. | — (non dimostrato) |
| NOTIFY-SIMPUSH-INV-3 | `payload` e' registrato per intero nel contesto del log. | — (non dimostrato) |

### Effetti collaterali

- Una riga `Log::notice` sul canale di default.

### Errori

- Nessuna eccezione prevista.

### Non fa

- Non consegna nulla: e' una simulazione dichiarata.
- Non valida platform/payload: accetta stringhe e array qualunque.
- Non e' il punto di ingresso per `fcm` (quello ha transport reale).

<a id="schedule-push-notification-action-57b177ece6"></a>

## SchedulePushNotificationAction

Fonte `contracts/schedule-push-notification-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SchedulePushNotificationAction"
action: "Modules\\Notify\\Actions\\Push\\SchedulePushNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, schedulazione, cache]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SchedulePushNotificationAction.php`. Programma un invio push
futuro: salva il payload in cache e accoda `SendScheduledPushNotificationAction` con delay.

### Input

- `array $tokens`: lista device token.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.
- `DateTime $scheduleTime`: istante di esecuzione.

### Output

- `string $jobId`: id univoco `push_{uniqid}` usato come chiave cache e argomento del job.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHSCHED-INV-1 | La cache `scheduled_push:{jobId}` contiene `tokens`, `notification->toArray()`, `data`, `schedule_time` (timestamp) e scade a `$scheduleTime`. | — (non dimostrato) |
| NOTIFY-PUSHSCHED-INV-2 | Il job e' `ActionJob(SendScheduledPushNotificationAction, [$jobId])` con `->delay($scheduleTime)`: stesso istante della cache. | — (non dimostrato) |
| NOTIFY-PUSHSCHED-INV-3 | `$jobId` e' univoco per chiamata (`uniqid('push_', true)`). | — (non dimostrato) |

### Effetti collaterali

- `Cache::put` con TTL = scheduleTime.
- Dispatch di un `ActionJob` in coda ritardata.

### Errori

- Errori di cache/dispatch propagano al chiamante.

### Non fa

- Non invia subito: il push parte solo quando il job esegue `SendScheduledPushNotificationAction`.
- Non valida `$scheduleTime`: un istante nel passato produce un job immediato e cache gia' scaduta.

<a id="send-firebase-push-now-action-067c03417a"></a>

## SendFirebasePushNowAction

Fonte `contracts/send-firebase-push-now-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendFirebasePushNowAction"
action: "Modules\\Notify\\Actions\\Push\\SendFirebasePushNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, test-cluster]
created: 2026-12-11
updated: 2026-12-11
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendFirebasePushNowAction.php`. Usata dalla pagina `SendPushNotification` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

### Input

- `string $token`: token FCM del dispositivo.
- `string $title`, `string $body`, `?string $imageUrl`.
- `array<string, mixed> $data`: payload `data` (valori convertiti in stringa, chiavi vuote scartate).
- `bool $highPriority`.

### Output

- `array{token: string, response: array<array-key, mixed>}`: risposta di Firebase (`name` del messaggio).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHNOW-INV-1 | Invio sincrono con `Kreait\Firebase\Contract\Messaging::send()` (FCM v1), non con la catena FCM legacy. | NOTIFY-PUSHNOW-INV-1 |
| NOTIFY-PUSHNOW-INV-2 | Token, titolo o testo vuoti → `InvalidArgumentException`. | NOTIFY-PUSHNOW-INV-2 |
| NOTIFY-PUSHNOW-INV-3 | Errori di Firebase (token non valido, progetto non configurato) risalgono al chiamante. | NOTIFY-PUSHNOW-INV-3 |

### Effetti collaterali

- Una richiesta a Firebase Cloud Messaging.

### Errori

- `InvalidArgumentException` (INV-2); eccezioni Kreait (`MessagingException`, `FirebaseException`).

### Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.

<a id="send-push-to-all-users-action-c68e4386af"></a>

## SendPushToAllUsersAction

Fonte `contracts/send-push-to-all-users-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPushToAllUsersAction"
action: "Modules\\Notify\\Actions\\Push\\SendPushToAllUsersAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, broadcast]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToAllUsersAction.php`. Prova a inviare a tutti i
token attivi registrati — ma `getAllActiveTokens()` e' uno stub che ritorna `[]`.

### Input

- `PushNotificationData $notification`: titolo, body, icon, ecc.
- `array<string, mixed> $data`: dati aggiuntivi del payload.

### Output

- `array{success: bool, message: string}` se non ci sono token: sempre
  `{success:false, message:'No active tokens found'}` oggi.
- Altrimenti la mappa per piattaforma di `SendPushToDevicesAction::execute()`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHALL-INV-1 | `getAllActiveTokens()` ritorna sempre `[]`: l'azione non puo' mai inviare, solo riportare "nessun token". | NOTIFY-PUSHALL-INV-1 |
| NOTIFY-PUSHALL-INV-2 | Con token (futuro), delega integralmente a `SendPushToDevicesAction`. | — (non dimostrato) |
| NOTIFY-PUSHALL-INV-3 | Nessun token attivo → `success=false` con messaggio esplicito, mai eccezione. | — (non dimostrato) |

### Effetti collaterali

- Nessuno oggi: lo stub non legge DB ne' invia.

### Errori

- Nessuna eccezione: il ramo "nessun token" e' un ritorno normale.

### Non fa

- Non registra token: non esiste uno store collegato.
- Non e' un broadcast reale: e' un wrapper pronto per quando `getAllActiveTokens()` sara' implementato.

<a id="send-push-to-device-action-cc096a25bf"></a>

## SendPushToDeviceAction

Fonte `contracts/send-push-to-device-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPushToDeviceAction"
action: "Modules\\Notify\\Actions\\Push\\SendPushToDeviceAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, token]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToDeviceAction.php`. Invia a un singolo token su
**tutte** le piattaforme (`fcm`, `apns`, `webpush`) — non deduce la piattaforma.

### Input

- `string $token`: device token.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

### Output

- `array<string, array>`: chiave = piattaforma; valore = esito di
  `SendPushToPlatformAction` o `{success:false, error}` su eccezione.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHDEV-INV-1 | Prova sempre tutte e 3 le piattaforme (`fcm`, `apns`, `webpush`): non c'e' rilevamento del token. | NOTIFY-PUSHDEV-INV-1 |
| NOTIFY-PUSHDEV-INV-2 | Eccezione su una piattaforma → `{success:false, error}` in quella chiave + `Log::error`; le altre proseguono. | — (non dimostrato) |
| NOTIFY-PUSHDEV-INV-3 | `apns`/`webpush` ritornano sempre `success:true` simulato (nessun transport reale). Limite noto: asserito `success: true` per apns e webpush, non la natura simulata. | NOTIFY-PUSHDEV-INV-3 |

### Effetti collaterali

- FCM: POST HTTP reale. APNs/WebPush: `Log::notice` simulato.
- `Log::error` per piattaforma fallita.

### Errori

- Eccezioni per-piattaforma catturate: non escono mai dall'Action.

### Non fa

- Non deduce la piattaforma dal token (lo fa `SendPushToDevicesAction`).
- Non restituisce un singolo esito: e' una mappa per piattaforma.

<a id="send-push-to-devices-action-6138c4dc9e"></a>

## SendPushToDevicesAction

Fonte `contracts/send-push-to-devices-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPushToDevicesAction"
action: "Modules\\Notify\\Actions\\Push\\SendPushToDevicesAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, batch]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToDevicesAction.php`. Invia a piu' token raggruppati
per piattaforma (rilevata dal formato del token) e li processa uno a uno.

### Input

- `array $tokens`: lista di device token.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

### Output

- `array<string, array>`: chiave = piattaforma; valore = `{success, sent, failed, total,
  results}` o `{success:false, error, sent:0, failed:N}` su eccezione batch.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHBATCH-INV-1 | Piattaforma dedotta da `detectPlatform`: 64 char hex → `apns`; >100 char con `:` → `fcm`; altrimenti `webpush`. | — (non dimostrato) |
| NOTIFY-PUSHBATCH-INV-2 | I token sono inviati **uno a uno** via `SendPushToPlatformAction` (non c'e' multicast HTTP): `sent`/`failed` contano i risultati. | — (non dimostrato) |
| NOTIFY-PUSHBATCH-INV-3 | `success` di piattaforma = `failed === 0`; un token fallito non ferma gli altri. | — (non dimostrato) |
| NOTIFY-PUSHBATCH-INV-4 | Eccezione a livello batch → `{success:false, sent:0, failed:count(tokens)}` + `Log::error`. | — (non dimostrato) |

### Effetti collaterali

- Chiamate HTTP FCM per ogni token `fcm`; log simulato per `apns`/`webpush`.
- `Log::error` su fallimenti.

### Errori

- Eccezioni per-token catturate in `results[]`; eccezione batch catturata in piattaforma.

### Non fa

- Non usa multicast FCM: e' N richieste HTTP.
- Non valida i token: un token malformato va a `webpush` di default.

<a id="send-push-to-platform-action-7c951827b5"></a>

## SendPushToPlatformAction

Fonte `contracts/send-push-to-platform-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPushToPlatformAction"
action: "Modules\\Notify\\Actions\\Push\\SendPushToPlatformAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, fcm, apns, webpush]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToPlatformAction.php`. Invio push su una piattaforma
(`fcm`, `apns`, `webpush`) per un singolo token.

### Input

- `string $platform`: `fcm` | `apns` | `webpush`.
- `string $token`: device token o topic.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

### Output

- `array`: FCM → `{success, message_id, response}`; APNs/WebPush → `{success, message, platform}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHPLAT-INV-1 | Piattaforma sconosciuta → `Exception("Unsupported platform")`. | — (non dimostrato) |
| NOTIFY-PUSHPLAT-INV-2 | FCM: POST a `NotifyConfigData->fcm_url` con `Authorization: key={notify.fcm.server_key}`; `to`, `notification{title,body,icon,sound,badge}`, `data`, `priority`, `ttl` (default `high`/3600). | — (non dimostrato) |
| NOTIFY-PUSHPLAT-INV-3 | FCM risponde 200 con `failure > 0` → `Exception` (il legacy API conferma l'invio anche se rifiutato): `success` e' vero solo se `failure` assente/0. | NOTIFY-PUSHPLAT-INV-3 |
| NOTIFY-PUSHPLAT-INV-4 | `PromiseInterface` in risposta → `->wait()`: mai un promise nudo. | — (non dimostrato) |
| NOTIFY-PUSHPLAT-INV-5 | `apns`/`webpush` non hanno transport: delegano a `LogSimulatedPushDeliveryAction` e ritornano `success:true` con messaggio "simulated". Limite noto: il test prova `success: true`, non il messaggio «simulated». | NOTIFY-PUSHPLAT-INV-5 |

### Effetti collaterali

- FCM: POST HTTP reale. APNs/WebPush: `Log::notice` simulato.

### Errori

- `Exception`: piattaforma sconosciuta, risposta FCM non-`Response`, HTTP non 2xx, `failure > 0`.

### Non fa

- Non aggrega: un solo token, una piattaforma.
- Non invia davvero ad APNs/WebPush: e' simulazione cosciente.

<a id="send-push-to-topic-action-9f2a3f7fe4"></a>

## SendPushToTopicAction

Fonte `contracts/send-push-to-topic-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPushToTopicAction"
action: "Modules\\Notify\\Actions\\Push\\SendPushToTopicAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, topic]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushToTopicAction.php`. Invia a un topic su tutte le
piattaforme; solo FCM ha topic reale, APNs/WebPush sono simulati.

### Input

- `string $topic`: nome del topic FCM.
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

### Output

- `array<string, array>`: chiave = piattaforma; FCM → `{success, message_id, topic}`;
  APNs/WebPush → `{success, message, topic, platform}` simulati.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHTOPIC-INV-1 | Prova sempre `fcm`, `apns`, `webpush`: eccezione su una → `{success:false, error}` + log, le altre proseguono. | — (non dimostrato) |
| NOTIFY-PUSHTOPIC-INV-2 | FCM usa `to: "/topics/{topic}"` sullo stesso endpoint/key di `SendPushToPlatformAction`. | — (non dimostrato) |
| NOTIFY-PUSHTOPIC-INV-3 | APNs/WebPush non hanno pub/sub: la consegna e' simulata via `LogSimulatedPushDeliveryAction` (nessuna tabella sottoscrizioni esiste). | NOTIFY-PUSHTOPIC-INV-3 |
| NOTIFY-PUSHTOPIC-INV-4 | Piattaforma sconosciuta nel match → `Exception` (mai raggiunta: lista fissa). | — (non dimostrato) |

### Effetti collaterali

- FCM: POST HTTP reale. APNs/WebPush: `Log::notice` simulato.
- `Log::error` su fallimento per piattaforma.

### Errori

- Eccezioni per-piattaforma catturate in `results[platform]`; HTTP FCM errato → eccezione gestita.

### Non fa

- Non gestisce sottoscrizioni: FCM topic e' solo un alias server-side.
- Non valida il nome del topic.

<a id="send-push-with-targeting-action-8d6faeebfe"></a>

## SendPushWithTargetingAction

Fonte `contracts/send-push-with-targeting-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPushWithTargetingAction"
action: "Modules\\Notify\\Actions\\Push\\SendPushWithTargetingAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, targeting, stub]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushWithTargetingAction.php`. Invio push ai token che
soddisfano `PushCriteriaData` — la risoluzione e' un **stub**: ritorna sempre `[]`.

### Input

- `PushCriteriaData $criteria`: criteri di targeting (`platform` ecc.).
- `PushNotificationData $notification`.
- `array<string, mixed> $data`.

### Output

- `array{success:false, message:'No tokens found matching criteria'}` sempre oggi.
- Altrimenti la mappa di `SendPushToDevicesAction` (se i criteri risolvessero token).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHTGT-INV-1 | `getTokensByCriteria()` ritorna sempre `[]`: nessun token viene mai risolto, nessun invio parte. | NOTIFY-PUSHTGT-INV-1 |
| NOTIFY-PUSHTGT-INV-2 | `platform` non in `fcm|apns|webpush` → `Log::warning` "piattaforma non supportata"; altrimenti `Log::notice` "nessuno store collegato". | NOTIFY-PUSHTGT-INV-2 |
| NOTIFY-PUSHTGT-INV-3 | Se un giorno risolvesse token, delega a `SendPushToDevicesAction` (raggruppamento per piattaforma). | — (non dimostrato) |

### Effetti collaterali

- Solo log (`warning`/`notice`): nessuna scrittura, nessun invio.

### Errori

- Nessuna eccezione: il ramo "nessun token" e' un ritorno normale.

### Non fa

- Non esiste uno store device-token collegato: e' un placeholder dichiarato.
- Non distingue i due motivi di insuccesso per il chiamante (solo per il log).

<a id="send-push-with-template-action-73e34cd9f7"></a>

## SendPushWithTemplateAction

Fonte `contracts/send-push-with-template-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPushWithTemplateAction"
action: "Modules\\Notify\\Actions\\Push\\SendPushWithTemplateAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, template]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendPushWithTemplateAction.php`. Invia push da template
predefiniti (`ticket_created`, `ticket_updated`, `ticket_resolved`) con sostituzione
`{{variabile}}` in title/body.

### Input

- `string $templateId`: id del template (tre hardcoded).
- `array $tokens`: lista device token.
- `array<string, mixed> $variables`: valori per `{{key}}` in title/body.

### Output

- Mappa per piattaforma di `SendPushToDevicesAction`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PUSHTPL-INV-1 | Template sconosciuto → `Exception("Template {id} not found")`, nessun invio. Limite noto: il test controlla `Exception`, non il messaggio. | NOTIFY-PUSHTPL-INV-1 |
| NOTIFY-PUSHTPL-INV-2 | Solo 3 template esistono (`ticket_created`, `ticket_updated`, `ticket_resolved`): sono hardcoded nel metodo, non in DB. | — (non dimostrato) |
| NOTIFY-PUSHTPL-INV-3 | Le variabili sostituiscono `{{key}}` (con doppie graffe) solo in `title` e `body`, non in `data`/`icon`. | NOTIFY-PUSHTPL-INV-3 |
| NOTIFY-PUSHTPL-INV-4 | `data.type` del payload e' il nome del template (`ticket_created` ecc.). | — (non dimostrato) |

### Effetti collaterali

- Quelli di `SendPushToDevicesAction` (HTTP FCM, log simulato APNs/WebPush).

### Errori

- `Exception`: template sconosciuto.

### Non fa

- Non legge template dal DB: e' una tabella interna fissa.
- Non valida `$variables`: un placeholder non sostituito resta `{{key}}` nel testo.

<a id="send-scheduled-push-notification-action-715974b44b"></a>

## SendScheduledPushNotificationAction

Fonte `contracts/send-scheduled-push-notification-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendScheduledPushNotificationAction"
action: "Modules\\Notify\\Actions\\Push\\SendScheduledPushNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, push, schedulazione]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Push/SendScheduledPushNotificationAction.php`. Esegue l'invio di un
push schedulato: legge `scheduled_push:{jobId}` dalla cache e delega a
`SendPushToDevicesAction`. Coppia di `SchedulePushNotificationAction`.

### Input

- `string $jobId`: chiave della entry cache scritta dallo scheduler.

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SCHEDSEND-INV-1 | Cache mancante → `Log::warning('Scheduled push notification not found')` e ritorno normale, nessun invio. | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-2 | Payload malformato (non array, `tokens`/`notification`/`data` non array) → `Assert` fallisce → `Log::error` + `Cache::forget` + rilancio. | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-3 | La cache `scheduled_push:{jobId}` e' **sempre** cancellata dopo l'esecuzione, sia in successo sia in errore (una sola esecuzione). | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-4 | `tokens` e' filtrato a sole stringhe prima dell'invio; `notification` e' ricostruita via `PushNotificationData::from`. | — (non dimostrato) |
| NOTIFY-SCHEDSEND-INV-5 | `failed()` (hook QueueableAction su fallimento definitivo) logga `Log::error` senza toccare la cache (gia' pulita). | — (non dimostrato) |

### Effetti collaterali

- `Cache::get`/`Cache::forget` su `scheduled_push:{jobId}`.
- Invio push reale via `SendPushToDevicesAction`.
- `Log::debug`/`warning`/`error`.

### Errori

- Eccezione su payload o invio → loggata, cache pulita, eccezione rilanciata
  (il job puo' ritentare secondo la configurazione coda).

### Non fa

- Non schedula: e' solo l'esecutore.
- Non ritenta su cache mancante: un job senza payload e' solo un warning.

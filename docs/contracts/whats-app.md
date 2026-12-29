---
title: "Contratti: whats app — modulo Notify"
type: contract-group
module: Notify
owner: Notify
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Notify Contratti: whats app contratto invarianti"
---

# Contratti: whats app

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [Send360dialogWhatsAppAction](#send-360dialog-whatsapp-action-f92f206a5a) · `contracts/send-360dialog-whatsapp-action.md` · stato accepted
- [SendFacebookWhatsAppAction](#send-facebook-whatsapp-action-46ad7fd547) · `contracts/send-facebook-whatsapp-action.md` · stato accepted
- [SendTwilioWhatsAppAction](#send-twilio-whatsapp-action-92a1f5eb63) · `contracts/send-twilio-whatsapp-action.md` · stato accepted
- [SendVonageWhatsAppAction](#send-vonage-whatsapp-action-a2f9c186a8) · `contracts/send-vonage-whatsapp-action.md` · stato accepted
- [SendWhatsAppNowAction](#send-whats-app-now-action-fee920f2f1) · `contracts/send-whats-app-now-action.md` · stato accepted

<a id="send-360dialog-whatsapp-action-f92f206a5a"></a>

## Send360dialogWhatsAppAction

Fonte `contracts/send-360dialog-whatsapp-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — Send360dialogWhatsAppAction"
action: "Modules\\Notify\\Actions\\WhatsApp\\Send360dialogWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, 360dialog]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/Send360dialogWhatsAppAction.php`. Invio WhatsApp via
360dialog (`waba.360dialog.io/v1/messages`), header `D360-API-KEY`.

### Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `from` (non usato), `type`
  (`text`, `template`, `media`), `template`, `media`.
- Costruttore richiede `services.360dialog.api_key`.

### Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WA360-INV-1 | `api_key` mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WA360-INV-2 | Payload: `to=recipient`; `text`→`{type:'text', text:{body}}`; `template`→`{type:'template', template}`; `media`→tipo dedotto dall'estensione (`image`/`video`/`audio`/`document`) con `link`+`caption`. | — (non dimostrato) |
| NOTIFY-WA360-INV-3 | `success` = HTTP 2xx; `message_id` da `messages[0].id`. | — (non dimostrato) |
| NOTIFY-WA360-INV-4 | `ClientException` → `success=false`, `error` da `errors[0].message`, log warning. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso `waba.360dialog.io/v1/messages`.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

### Errori

- `Exception`: api_key mancante nel costruttore.
- HTTP errori → `success=false` (non rilanciati).

### Non fa

- Non usa `whatsapp.from`: il sender e' configurato lato provider.
- Non gestisce `type` ignoti: il payload resta `{to}` soltanto.

<a id="send-facebook-whatsapp-action-46ad7fd547"></a>

## SendFacebookWhatsAppAction

Fonte `contracts/send-facebook-whatsapp-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendFacebookWhatsAppAction"
action: "Modules\\Notify\\Actions\\WhatsApp\\SendFacebookWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, facebook, meta]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendFacebookWhatsAppAction.php`. Invio WhatsApp via Meta
Cloud API (`graph.facebook.com/v17.0/{phone_number_id}/messages`), Bearer token.

### Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `type` (`text`, `template`, `media`).
- Costruttore richiede `services.facebook.access_token` e `phone_number_id`.

### Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WAFB-INV-1 | `access_token` o `phone_number_id` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WAFB-INV-2 | Payload fisso `messaging_product='whatsapp'`, `recipient_type='individual'`, `to=recipient`; `text`→`preview_url=false`+`body`; `template`→`template`; `media`→sempre `type='image'` con `image.link` (non deduce video/audio/doc). | — (non dimostrato) |
| NOTIFY-WAFB-INV-3 | `success` = HTTP 2xx; `message_id` da `messages[0].id`. | — (non dimostrato) |
| NOTIFY-WAFB-INV-4 | `ClientException` → `success=false`, `error` da `error.message`, log warning. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso graph.facebook.com.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

### Errori

- `Exception`: credenziali mancanti nel costruttore.
- HTTP errori → `success=false`.

### Non fa

- Non deduce il tipo media: tutto `media` va come `image`.
- Non usa `whatsapp.from`: il numero mittente e' `phone_number_id` della configurazione.

<a id="send-twilio-whatsapp-action-92a1f5eb63"></a>

## SendTwilioWhatsAppAction

Fonte `contracts/send-twilio-whatsapp-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendTwilioWhatsAppAction"
action: "Modules\\Notify\\Actions\\WhatsApp\\SendTwilioWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, twilio]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendTwilioWhatsAppAction.php`. Invio WhatsApp via Twilio
(`Messages.json`) con prefisso `whatsapp:` su `To`/`From` e Basic Auth.

### Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `from` opzionale, `media`.
- Costruttore richiede `services.twilio.account_sid` e `auth_token`; `whatsapp.from` opzionale.

### Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WATW-INV-1 | `account_sid` o `auth_token` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WATW-INV-2 | `To`/`From` sono sempre `'whatsapp:'.$numero`: il prefisso e' aggiunto qui, non nel Data. | — (non dimostrato) |
| NOTIFY-WATW-INV-3 | Payload form: `To`, `From`, `Body`, `MediaUrl` (solo `media[0]` se presente). | — (non dimostrato) |
| NOTIFY-WATW-INV-4 | `message_id` = `responseData['sid']`; `ClientException` → `success=false` con `error` da `message`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso api.twilio.com.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

### Errori

- `Exception`: credenziali mancanti.
- HTTP errori → `success=false`.

### Non fa

- Non supporta template WhatsApp: solo `Body`/`MediaUrl`.
- Non normalizza il numero: si affida al formato `whatsapp:+...` del chiamante.

<a id="send-vonage-whatsapp-action-a2f9c186a8"></a>

## SendVonageWhatsAppAction

Fonte `contracts/send-vonage-whatsapp-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendVonageWhatsAppAction"
action: "Modules\\Notify\\Actions\\WhatsApp\\SendVonageWhatsAppAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, vonage]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendVonageWhatsAppAction.php`. Invio WhatsApp via Vonage
Messages API (`api.nexmo.com/v1/messages`) con Basic Auth `api_key`/`api_secret`.

### Input

- `WhatsAppData $whatsAppData`: `recipient`, `body`, `from` opzionale, `type`
  (`text`, `media`, `template`), `template`, `media`.
- Costruttore richiede `services.vonage.api_key` e `api_secret`.

### Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `status_code`+`vars`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WAVON-INV-1 | `api_key` o `api_secret` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-WAVON-INV-2 | `from`/`to` sono oggetti `{type:'whatsapp', number}`; default `text` con `content:{type:'text', text:body}`. | — (non dimostrato) |
| NOTIFY-WAVON-INV-3 | `media` → `content:{type:<image|video|audio|file>, <type>:{url, caption}}` con tipo dedotto dall'estensione; `template` → `content:{type:'template', template}`. | — (non dimostrato) |
| NOTIFY-WAVON-INV-4 | `message_id` = `message_uuid`; `ClientException` → `success=false` con `error` da `title`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso api.nexmo.com.
- `Log::debug`/`Log::warning`; `$this->vars` mutato.

### Errori

- `Exception`: credenziali mancanti.
- HTTP errori → `success=false`.

### Non fa

- Non antepone `whatsapp:` ai numeri: il `type` e' nel payload JSON.
- Non valida la `template`: la passa cosi' com'e' al provider.

<a id="send-whats-app-now-action-fee920f2f1"></a>

## SendWhatsAppNowAction

Fonte `contracts/send-whats-app-now-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendWhatsAppNowAction"
action: "Modules\\Notify\\Actions\\WhatsApp\\SendWhatsAppNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, whatsapp, test-cluster]
created: 2026-12-11
updated: 2026-12-11
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/WhatsApp/SendWhatsAppNowAction.php`. Usata dalla pagina `SendWhatsApp` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

### Input

- `string $recipient`, `string $body`: destinatario e testo.
- `?WhatsAppDriverEnum $driver`: `null` = `WhatsAppDriverEnum::getDefault()` (`notify.whatsapp.default`).
- `?string $from`: mittente.

### Output

- `array{driver: string, recipient: string, response: array<string, mixed>}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-WHATSAPPNOW-INV-1 | Invio sincrono con l'Action di `WhatsAppDriverEnum::actionClass()`: nessun job. | NOTIFY-WHATSAPPNOW-INV-1 |
| NOTIFY-WHATSAPPNOW-INV-2 | Destinatario o testo vuoti → `InvalidArgumentException`. | NOTIFY-WHATSAPPNOW-INV-2 |
| NOTIFY-WHATSAPPNOW-INV-3 | Driver `null` → default da `notify.whatsapp.default`. | NOTIFY-WHATSAPPNOW-INV-3 |

### Effetti collaterali

- Chiamata HTTP all'API del provider WhatsApp scelto.

### Errori

- `InvalidArgumentException` (INV-2); eccezioni del provider risalgono.

### Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.

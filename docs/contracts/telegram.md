---
title: "Contratti: telegram — modulo Notify"
type: contract-group
module: Notify
owner: Notify
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Notify Contratti: telegram contratto invarianti"
---

# Contratti: telegram

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [SendBotmanTelegramAction](#send-botman-telegram-action-cebee1e3e7) · `contracts/send-botman-telegram-action.md` · stato accepted
- [SendNutgramTelegramAction](#send-nutgram-telegram-action-b6a3ab6821) · `contracts/send-nutgram-telegram-action.md` · stato accepted
- [SendOfficialTelegramAction](#send-official-telegram-action-9e6b2c1911) · `contracts/send-official-telegram-action.md` · stato accepted
- [SendTelegramNowAction](#send-telegram-now-action-a4913cf214) · `contracts/send-telegram-now-action.md` · stato accepted

<a id="send-botman-telegram-action-cebee1e3e7"></a>

## SendBotmanTelegramAction

Fonte `contracts/send-botman-telegram-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendBotmanTelegramAction"
action: "Modules\\Notify\\Actions\\Telegram\\SendBotmanTelegramAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram, botman]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendBotmanTelegramAction.php`. Invio Telegram via Guzzle
diretto alla Bot API — **non** usa la libreria BotMan, nonostante il nome.

### Input

- `TelegramData $telegramData`: stessi campi di `SendOfficialTelegramAction`.
- Stessa config: `services.telegram.token`, `api_url`, `telegram.*`.

### Output

- `array`: come `SendOfficialTelegramAction` — `success`+`message_id`+`response`+`vars`
  oppure `success=false`+`error`+`error_code`+`status_code`+`vars`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TGBOT-INV-1 | Token mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TGBOT-INV-2 | Stessa mappatura endpoint/payload di Official (`sendMessage` default, media → `sendPhoto`/`sendVideo`/`sendDocument`/`sendAudio`/`sendAnimation`). | — (non dimostrato) |
| NOTIFY-TGBOT-INV-3 | `success = responseData['ok'] === true`; `ClientException` → array `success=false` + warning log. | — (non dimostrato) |
| NOTIFY-TGBOT-INV-4 | Differenza dal gemello: `json_decode` con fallback `?: []` e `??`/`isset` piu' difensivi sui campi `result.message_id`/`description`/`error_code`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso la Bot API.
- `Log::debug('Telegram BotMan inviato con successo')` / `Log::warning('Errore invio Telegram BotMan')`.
- `$this->vars` mutato.

### Errori

- `Exception`: token mancante.
- Errori 4xx → `success=false` (non rilanciati).
- Rete assente o 5xx → `RuntimeException` senza il token (`HidesTelegramToken`, `tests/Feature/ProviderSendDetailsTest.php`).

### Non fa

- Non usa BotMan framework: e' una chiamata REST identica alle altre due Action Telegram.
- Non ha logica di retry o code.

<a id="send-nutgram-telegram-action-b6a3ab6821"></a>

## SendNutgramTelegramAction

Fonte `contracts/send-nutgram-telegram-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendNutgramTelegramAction"
action: "Modules\\Notify\\Actions\\Telegram\\SendNutgramTelegramAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram, nutgram]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendNutgramTelegramAction.php`. Invio Telegram via Guzzle
diretto alla Bot API — **non** usa la libreria Nutgram, nonostante il nome.

### Input

- `TelegramData $telegramData`: stessi campi di `SendOfficialTelegramAction`.
- Stessa config: `services.telegram.token`, `api_url`, `telegram.*`.

### Output

- `array`: `success`+`message_id`+`response`+`vars` oppure `success=false`+`error`+
  `error_code`+`status_code`+`vars`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TGNUT-INV-1 | Token mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TGNUT-INV-2 | Stessa mappatura endpoint/payload di Official e Botman. | — (non dimostrato) |
| NOTIFY-TGNUT-INV-3 | `json_decode` senza fallback `?: []`: se la risposta non e' JSON, `responseData` resta `mixed`/non-array e `['ok']` non c'e' — `success` sara' `false` di fatto. | — (non dimostrato) |
| NOTIFY-TGNUT-INV-4 | `ClientException` → `success=false` con `description`/`error_code` default grezzi (meno cast difensivi di Botman). | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso la Bot API.
- `Log::debug('Telegram Nutgram inviato con successo')` / `Log::warning('Errore invio Telegram Nutgram')`.
- `$this->vars` mutato.

### Errori

- `Exception`: token mancante.
- Errori 4xx → `success=false` (non rilanciati).
- Rete assente o 5xx → `RuntimeException` senza il token (`HidesTelegramToken`, `tests/Feature/ProviderSendDetailsTest.php`).

### Non fa

- Non usa Nutgram framework: e' una chiamata REST identica alle altre due Action Telegram.
- Non valida il JSON di risposta oltre a `json_decode`.

<a id="send-official-telegram-action-9e6b2c1911"></a>

## SendOfficialTelegramAction

Fonte `contracts/send-official-telegram-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendOfficialTelegramAction"
action: "Modules\\Notify\\Actions\\Telegram\\SendOfficialTelegramAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendOfficialTelegramAction.php`. Invio messaggi Telegram
Bot API ufficiale (`api.telegram.org`), implementa `TelegramProviderActionContract`.

### Input

- `TelegramData $telegramData`: `chatId`, `type` (`text` default, `photo`, `video`,
  `document`, `audio`, `animation`), `text`, `media`, `parseMode`, `replyToMessageId`,
  `replyMarkup`, `disableNotification`, `disableWebPagePreview`.
- Costruttore richiede `services.telegram.token` e opzionali `api_url`, `telegram.parse_mode`,
  `telegram.timeout`. Non legge `telegram.debug`: la proprieta' `$debug` e' stata
  rimossa nella #800 perche' nessun ramo la consultava.

### Output

- `array`: `success`+`message_id`+`response`+`vars` su 2xx; `success=false`+`error`+
  `error_code`+`status_code`+`vars` su `ClientException`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TG-INV-1 | Token mancante in config → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TG-INV-2 | L'endpoint e' `/bot{token}/send{Method}`: `sendMessage` per default e per type ignoti, `sendPhoto`/`sendVideo`/`sendDocument`/`sendAudio`/`sendAnimation` per i media. | — (non dimostrato) |
| NOTIFY-TG-INV-3 | Per `text`: `text`, `parse_mode` (data o config), `disable_web_page_preview`. Per media: `$payload[type] = media[0]`, `caption=text`, `parse_mode`. | — (non dimostrato) |
| NOTIFY-TG-INV-4 | `reply_markup` e' sempre `json_encode` della structure; `reply_to_message_id` solo se non nullo. | — (non dimostrato) |
| NOTIFY-TG-INV-5 | `success` e' `responseData['ok'] === true`, non il solo HTTP 2xx. | — (non dimostrato) |
| NOTIFY-TG-INV-6 | `ClientException` non propaga: ritorna `success=false` con `error`/`error_code`/`status_code` e logga `Log::warning`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso `api.telegram.org` (o `api_url` configurato).
- `Log::debug` su successo, `Log::warning` su errore HTTP.
- `$this->vars` mutato (status_code, status_txt, response_data o error_*).

### Errori

- `Exception`: token mancante nel costruttore.
- Errori HTTP tradotti in array `success=false` (non rilanciati).

### Non fa

- Non usa SDK: Guzzle diretto.
- Non gestisce webhook in ingresso (quello e' `Console\Commands\TelegramWebhook`).
- Non e' diverso da Botman/Nutgram nel protocollo: le tre classi chiamano la stessa Bot API.

<a id="send-telegram-now-action-a4913cf214"></a>

## SendTelegramNowAction

Fonte `contracts/send-telegram-now-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendTelegramNowAction"
action: "Modules\\Notify\\Actions\\Telegram\\SendTelegramNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, telegram, test-cluster]
created: 2026-12-11
updated: 2026-12-11
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Telegram/SendTelegramNowAction.php`. Usata dalla pagina `SendTelegram` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

### Input

- `string $chatId`, `string $text`: chat e testo.
- `?TelegramDriverEnum $driver`: `null` = `TelegramDriverEnum::getDefault()` (`notify.telegram.default`).
- `?string $parseMode`, `bool $disableWebPagePreview`, `bool $disableNotification`.

### Output

- `array{driver: string, chat_id: string, response: array<string, mixed>}`: `response` e' il ritorno del provider.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TELEGRAMNOW-INV-1 | Invio sincrono con l'Action di `TelegramDriverEnum::actionClass()`: nessun job. | NOTIFY-TELEGRAMNOW-INV-1 |
| NOTIFY-TELEGRAMNOW-INV-2 | Chat ID o testo vuoti → `InvalidArgumentException` prima del provider. | NOTIFY-TELEGRAMNOW-INV-2 |
| NOTIFY-TELEGRAMNOW-INV-3 | Driver `null` → default da `notify.telegram.default` (mai `telegram.default` dell'SDK). | NOTIFY-TELEGRAMNOW-INV-3 |

### Effetti collaterali

- Chiamata HTTP all'API Telegram del driver scelto.

### Errori

- `InvalidArgumentException` (INV-2); eccezioni del provider (token, chat inesistente) risalgono.

### Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.

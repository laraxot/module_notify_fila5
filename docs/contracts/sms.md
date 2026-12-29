---
title: "Contratti: sms — modulo Notify"
type: contract-group
module: Notify
owner: Notify
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Notify Contratti: sms contratto invarianti"
---

# Contratti: sms

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [FormatSmsMessageAction](#format-sms-message-action-50edeca255) · `contracts/format-sms-message-action.md` · stato accepted
- [SendAgiletelecomSMSAction](#send-agiletelecom-sms-action-dd809df23b) · `contracts/send-agiletelecom-sms-action.md` · stato accepted
- [SendAgiletelecomSMSv1Action](#send-agiletelecom-sms-v1-action-a925fda080) · `contracts/send-agiletelecom-sms-v1-action.md` · stato accepted
- [SendAgiletelecomSMSv2Action](#send-agiletelecom-sms-v2-action-5f3471c91e) · `contracts/send-agiletelecom-sms-v2-action.md` · stato accepted
- [SendGammuSMSAction](#send-gammu-sms-action-a2724470b5) · `contracts/send-gammu-sms-action.md` · stato accepted
- [SendNetfunSMSAction](#send-netfun-sms-action-df4eb3e2a7) · `contracts/send-netfun-sms-action.md` · stato accepted
- [SendNexmoSMSAction](#send-nexmo-sms-action-5268de3890) · `contracts/send-nexmo-sms-action.md` · stato accepted
- [SendPlivoSMSAction](#send-plivo-sms-action-153a32db16) · `contracts/send-plivo-sms-action.md` · stato accepted
- [SendSmsAction](#send-sms-action-5e06528ce4) · `contracts/send-sms-action.md` · stato accepted
- [SendSmsFactorSMSAction](#send-sms-factor-sms-action-3d77e60172) · `contracts/send-sms-factor-sms-action.md` · stato accepted
- [SendSmsNowAction](#send-sms-now-action-1de64ceca7) · `contracts/send-sms-now-action.md` · stato accepted
- [SendTwilioSMSAction](#send-twilio-sms-action-e6c0429560) · `contracts/send-twilio-sms-action.md` · stato accepted
- [SMS\NormalizePhoneNumberAction](#sms-normalize-phone-number-action-c021a3936f) · `contracts/sms-normalize-phone-number-action.md` · stato accepted

<a id="format-sms-message-action-50edeca255"></a>

## FormatSmsMessageAction

Fonte `contracts/format-sms-message-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — FormatSmsMessageAction"
action: "Modules\\Notify\\Actions\\SMS\\FormatSmsMessageAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, formato, sanitizzazione]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/FormatSmsMessageAction.php`. Sanitizza gli accenti e calcola
conteggio caratteri e numero di SMS per un messaggio.

### Input

- `string $message`: testo grezzo.

### Output

- `[0] string`: messaggio formattato (accents sostituiti).
- `[1] int`: conteggio caratteri con i caratteri speciali contati doppio.
- `[2] int`: numero di SMS (`1` se <=160 caratteri, altrimenti `ceil(count/153)`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-FORMAT-INV-1 | Gli accenti (`àèéìòù`, maiuscoli e `€`) sono sempre sostituiti con le varianti ASCII (`a'`, `EUR`, ...). Limite noto: asserita la sola sostituzione `à` → `a'`. | NOTIFY-FORMAT-INV-1 |
| NOTIFY-FORMAT-INV-2 | I caratteri `^ { } [ ] ~ \ |` contano doppio nel conteggio (costo GSM). | — (non dimostrato) |
| NOTIFY-FORMAT-INV-3 | Soglia SMS singolo: `<=160` → 1 SMS; oltre → concatenati da 153 con `ceil`. Limite noto: asserito 1 SMS per 13 caratteri e più di uno per 200; la soglia esatta e il calcolo con 153 non sono asserite. | NOTIFY-FORMAT-INV-3 |
| NOTIFY-FORMAT-INV-4 | È una funzione pura: nessun effetto collaterale, stesso input → stesso output. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuna eccezione prevista: `preg_split` su stringa qualunque.

### Non fa

- Non tronca il messaggio: restituisce conteggio e SMS, non il testo tagliato.
- Non invia: e' un utility di formattazione.
- Non gestisce encoding non-UTF8: lavora su stringhe PHP.

<a id="send-agiletelecom-sms-action-dd809df23b"></a>

## SendAgiletelecomSMSAction

Fonte `contracts/send-agiletelecom-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendAgiletelecomSMSAction"
action: "Modules\\Notify\\Actions\\SMS\\SendAgiletelecomSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, agiletelecom]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendAgiletelecomSMSAction.php`. Implementa `SmsActionContract`:
delega integralmente a `SendAgiletelecomSMSv2Action` (API JSON).

### Input

- `SmsData $data`: `recipient`, `body`, `from` opzionale.

### Output

- `array<string, mixed>`: identico a quello di `SendAgiletelecomSMSv2Action`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-AGILE-INV-1 | L'esecuzione e' sempre quella di `SendAgiletelecomSMSv2Action`: nessuna logica propria. | — (non dimostrato) |
| NOTIFY-AGILE-INV-2 | Implementa `Modules\Notify\Models\Contracts\SmsActionContract` (firma `execute(SmsData): array`). | — (non dimostrato) |
| NOTIFY-AGILE-INV-3 | Queueable (`QueueableAction`). | — (non dimostrato) |

### Effetti collaterali

- Quelli di `SendAgiletelecomSMSv2Action` (POST HTTPS a `secure.agiletelecom.com`).

### Errori

- Quelle dell'engine v2 (Http client errors propagano).

### Non fa

- Non usa l'API v1: e' solo un alias verso v2.
- Non valida `SmsData`: lo fa il chiamante o il Data object.

<a id="send-agiletelecom-sms-v1-action-a925fda080"></a>

## SendAgiletelecomSMSv1Action

Fonte `contracts/send-agiletelecom-sms-v1-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendAgiletelecomSMSv1Action"
action: "Modules\\Notify\\Actions\\SMS\\SendAgiletelecomSMSv1Action"
module: Notify
status: accepted
tags: [contract, action, notify, sms, agiletelecom, legacy]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendAgiletelecomSMSv1Action.php`. Invio SMS Agile Telecom API v1
(`securesend_v1.aspx`, form POST) — variante legacy.

### Input

- `SmsData $data`: `recipient` (normalizzato), `body`.
- Credenziali da `AgiletelecomData::make()` (`username`, `password`, `sender`).

### Output

- `array{status_code: int, status_txt: string}`: stato e corpo della risposta, come gli altri fornitori SMS.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-AGILEV1-INV-1 | Endpoint fisso `https://secure.agiletelecom.com/securesend_v1.aspx`, POST `form_params`. | — (non dimostrato) |
| NOTIFY-AGILEV1-INV-2 | `smsGATEWAY` e' fisso `'H'` (qualita' alta); `smsNUMBER` e' normalizzato da `SMS\NormalizePhoneNumberAction`. | — (non dimostrato) |
| NOTIFY-AGILEV1-INV-3 | Il client Guzzle ha `timeout=2.0` e header gzip/no-cache/keep-alive. | — (non dimostrato) |
| NOTIFY-AGILEV1-INV-4 | Il ritorno riporta stato e corpo della risposta; un 2xx con errore applicativo non viene interpretato. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso secure.agiletelecom.com.

### Errori

- Eccezioni Guzzle (`ClientException`) propagano; nessuna eccezione applicativa.

### Non fa

- Non interpreta il corpo della risposta.
- Non e' il default: `SendAgiletelecomSMSAction` usa v2.

<a id="send-agiletelecom-sms-v2-action-5f3471c91e"></a>

## SendAgiletelecomSMSv2Action

Fonte `contracts/send-agiletelecom-sms-v2-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendAgiletelecomSMSv2Action"
action: "Modules\\Notify\\Actions\\SMS\\SendAgiletelecomSMSv2Action"
module: Notify
status: accepted
tags: [contract, action, notify, sms, agiletelecom]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendAgiletelecomSMSv2Action.php`. Invio SMS Agile Telecom API
JSON (`/services/sms/send`) — variante corrente, usata da `SendAgiletelecomSMSAction`.

### Input

- `SmsData $data`: `recipient` (normalizzato), `body`.
- `AgiletelecomData::make()` per `sender` e `getAuthHeaders()`.

### Output

- `array{status_code: int, status_txt: string}`: stato e corpo della risposta. Uno stato non 2xx finisce nel log, senza
  numero ne' testo.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-AGILEV2-INV-1 | Endpoint da `sms.drivers.agiletelecom.endpoint` (`AGILETELECOM_API_URL`), POST JSON via `Http` facade. | `tests/Feature/ProviderSendDetailsTest.php` |
| NOTIFY-AGILEV2-INV-2 | Payload: `messages[0].destinations=[normalized]`, `sender` da config, `body` = `SmsData->body`. | — (non dimostrato) |
| NOTIFY-AGILEV2-INV-3 | `smsNUMBER` normalizzato da `SMS\NormalizePhoneNumberAction` prima dell'invio. | — (non dimostrato) |
| NOTIFY-AGILEV2-INV-4 | Header auth e timeout vengono da `AgiletelecomData` (`getAuthHeaders()`, `timeout`). | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso secure.agiletelecom.com.

### Errori

- Eccezioni `Http` propagano; nessuna gestione dell'esito applicativo.

### Non fa

- Non interpreta il corpo: `credit`/`processedMessages` della API sono riportati ma non letti.
- Non e' l'unico punto di invio Agile: `SendAgiletelecomSMSAction` e' l'alias pubblico.

<a id="send-gammu-sms-action-a2724470b5"></a>

## SendGammuSMSAction

Fonte `contracts/send-gammu-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendGammuSMSAction"
action: "Modules\\Notify\\Actions\\SMS\\SendGammuSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, gammu, process]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendGammuSMSAction.php`. Invio SMS via Gammu CLI
(`gammu-smsd-inject`-style: `sendsms TEXT`) eseguito come `Process` locale.

### Input

- `SmsData $smsData`: `recipient`, `body`.
- Costruttore richiede `GammuData::make()` con `path` e `config` configurati
  (`sms.php`), piu' `sms.from`, `sms.timeout`. Non legge `sms.debug`: la proprieta'
  `$debug` e' stata rimossa nella #800 perche' nessun ramo la consultava.

### Output

- `array{status_code: int|null, status_txt: string, success: bool}`: exit code del processo (0 = riuscito), output ed esito.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-GAMMU-INV-1 | `path` o `config` Gammu mancanti → `Exception` nel costruttore (l'Action non si costruisce). | — (non dimostrato) |
| NOTIFY-GAMMU-INV-2 | Il numero e' normalizzato a `+39...`/`+...` (stessa regola di NetfunSendAction: `00`→`+39`, senza `+`→`+39`). | — (non dimostrato) |
| NOTIFY-GAMMU-INV-3 | Il body passa dallo standard input, mai sulla riga di comando: `-text` vuole il testo e con un file inviava il suo percorso. | `tests/Feature/ProviderSendDetailsTest.php` |
| NOTIFY-GAMMU-INV-4 | `-autolen <byte del testo>` divide i testi lunghi in piu' SMS e sceglie la codifica; `LC_ALL=C.UTF-8` conserva gli accenti. | `tests/Feature/ProviderSendDetailsTest.php` |
| NOTIFY-GAMMU-INV-5 | `Process::isSuccessful()` falso → `Exception('Gammu error: ...')` con stderr. | `tests/Feature/ProviderSendDetailsTest.php` |

### Effetti collaterali

- Processo OS `gammu` con `-c <config> sendsms TEXT <numero> -autolen <n>`, testo su standard input.
- Invio SMS reale tramite il modem Gammu configurato.

### Errori

- `Exception`: config mancante, processo fallito, eccezione interna.

### Non fa

- Non usa HTTP: e' l'unico provider "locale" (SIM/modem).
- Non valida il contenuto oltre a scriverlo nel file.

<a id="send-netfun-sms-action-df4eb3e2a7"></a>

## SendNetfunSMSAction

Fonte `contracts/send-netfun-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendNetfunSMSAction"
action: "Modules\\Notify\\Actions\\SMS\\SendNetfunSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, netfun]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendNetfunSMSAction.php`. Invio SMS Netfun via
`smsviainternet.it` con `NormalizePhoneNumberAction`, log dei fallimenti e
detezione dell'esito nel campo `error` del body JSON.

### Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `sms.drivers.netfun.token` (stringa), `api_url` opzionale,
  `sms.from`, `sms.timeout`. Non legge `sms.debug`: la proprieta' `$debug` e' stata
  rimossa nella #800 perche' nessun ramo la consultava.

### Output

- `array{status_code: int, status_txt: string, success: bool}`: HTTP status, body grezzo ed esito letto dal campo `error` del body (Netfun rifiuta anche con HTTP 200).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NETFUNSMS-INV-1 | `token` mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-NETFUNSMS-INV-2 | `recipient` passa sempre da `SMS\NormalizePhoneNumberAction` (prefisso 39 se non internazionale). | — (non dimostrato) |
| NOTIFY-NETFUNSMS-INV-3 | Body JSON: `api_token`, `sender`, `text_template` (body senza HTML, UTF-8), `async=true`, `utf8_enabled=true`, `destinations[0].number`. | — (non dimostrato) |
| NOTIFY-NETFUNSMS-INV-4 | Netfun risponde HTTP 200 anche su errore applicativo: l'esito e' `error` assente/`0`/`'0'`/`false` nel body; se diverso → `Log::channel('daily')->error` con request redacted (`api_token` → `***redacted***`). Limite noto: provata la classificazione dell'esito (`error` 0 → ok; `error` diverso, HTTP 500, corpo non JSON → fallimento); il log con `api_token` oscurato e `error` assente non sono asserite. | NOTIFY-NETFUNSMS-INV-4 |
| NOTIFY-NETFUNSMS-INV-5 | `ClientException` Guzzle → `Exception` con suffisso `[line][class]`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso l'endpoint Netfun.
- `Log::channel('daily')->error` sulle risposte non riuscite.
- `$this->vars` mutato.

### Errori

- `Exception`: token mancante, errore HTTP client.

### Non fa

- Non implementa `SmsData->reference`/`placeholders`: la API batch e' usata per un solo destinatario.
- Non e' `NetfunSendAction` (quello e' la variante in `Actions/` senza log e con normalizzazione `+39` interna).

<a id="send-nexmo-sms-action-5268de3890"></a>

## SendNexmoSMSAction

Fonte `contracts/send-nexmo-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendNexmoSMSAction"
action: "Modules\\Notify\\Actions\\SMS\\SendNexmoSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, nexmo]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendNexmoSMSAction.php`. Invio SMS Nexmo (`/sms/json`,
Vonage API) con chiavi `NexmoData`.

### Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `NexmoData` con `key` e `secret` configurati.

### Output

- `array{status_code: int, status_txt: string}`: HTTP status e body grezzo.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NEXMO-INV-1 | `key` o `secret` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-NEXMO-INV-2 | `to`: `00`→`+39...`, senza `+`→`+39...` (prefisso italiano hardcoded). | — (non dimostrato) |
| NOTIFY-NEXMO-INV-3 | POST form a `{baseUrl}/sms/json` con `api_key`, `api_secret`, `to`, `from` (o `sms.from` default), `text`, `type='unicode'`. | — (non dimostrato) |
| NOTIFY-NEXMO-INV-4 | Timeout da `NexmoData::getTimeout()`; `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso l'API Nexmo.
- `$this->vars` mutato.

### Errori

- `Exception`: credenziali mancanti, errore HTTP client.

### Non fa

- Non usa `NormalizePhoneNumberAction`: la regola `+39` e' duplicata nel metodo.
- Non interpreta il body JSON di risposta (Nexmo risponde 200 anche con errori applicativi).

<a id="send-plivo-sms-action-153a32db16"></a>

## SendPlivoSMSAction

Fonte `contracts/send-plivo-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendPlivoSMSAction"
action: "Modules\\Notify\\Actions\\SMS\\SendPlivoSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, plivo]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendPlivoSMSAction.php`. Invio SMS Plivo con Basic Auth
(`auth_id`/`auth_token`).

### Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `PlivoData` con `auth_id` e `auth_token`.

### Output

- `array{status_code: int, status_txt: string}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-PLIVO-INV-1 | `auth_id` o `auth_token` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-PLIVO-INV-2 | `to`: `00`→`+39`, senza `+`→`+39`; `from` = `SmsData->from` o `sms.from` default. | — (non dimostrato) |
| NOTIFY-PLIVO-INV-3 | POST JSON a `{baseUrl}/v1/Account/{auth_id}/Message/` con `src`, `dst`, `text`; auth Basic. | — (non dimostrato) |
| NOTIFY-PLIVO-INV-4 | `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso api.plivo.com.
- `$this->vars` mutato.

### Errori

- `Exception`: credenziali mancanti, errore HTTP.

### Non fa

- Non usa `NormalizePhoneNumberAction`: regola `+39` duplicata.
- Non interpreta la risposta applicativa.

<a id="send-sms-action-5e06528ce4"></a>

## SendSmsAction

Fonte `contracts/send-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendSmsAction"
action: "Modules\\Notify\\Actions\\SMS\\SendSmsAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, dispatcher, engine]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendSmsAction.php`. Dispatcher legacy (ex `SmsService`) verso
`Actions\SMS\SmsEngines\{Driver}Engine` via reflection: `make()` → `setLocalVars()` →
`send()` → `getVars()`.

### Input

- `array<string, mixed> $vars`: variabili; `to`, `from`, `body` (stringhe) diventano le
  proprieta' pubbliche omonime e sono mergeate in `$this->vars`.
- `string $driver = 'netfun'`: nome del motore.

### Output

- `array<string, mixed>`: `$this->vars` dopo l'invio (incluse le chiavi stringa del
  `getVars()` dell'engine).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSDISP-INV-1 | Il nome engine e' `\\Modules\\Notify\\Actions\\SMS\\SmsEngines\\{Studly}Engine`: namespace senza engine popolati → `RuntimeException` su `class_exists`. Limite noto: il test prova la `RuntimeException` senza engine, non il nome dell'engine costruito. | NOTIFY-SMSDISP-INV-1 |
| NOTIFY-SMSDISP-INV-2 | L'engine deve avere `make()` statico e i metodi `setLocalVars`, `send`, `getVars`: altrimenti `RuntimeException`. | — (non dimostrato) |
| NOTIFY-SMSDISP-INV-3 | La chiamata e' per reflection (`ReflectionClass::getMethod()->invoke`), non per interfaccia: il docblock dichiara che il comportamento e' preservato as-is dal Service. | — (non dimostrato) |
| NOTIFY-SMSDISP-INV-4 | Solo chiavi stringa del risultato `getVars()` entrano in `$this->vars`. | — (non dimostrato) |

### Effetti collaterali

- Quelli dell'engine risolto (oggi nessuno: il namespace `SmsEngines` e' vuoto e l'azione
  lancia sempre `RuntimeException`).

### Errori

- `RuntimeException`: engine mancante, `make()` assente, metodi mancanti, `ReflectionException`.

### Non fa

- Non implementa motori: e' solo il dispatcher.
- Non usa `SmsActionContract`: i provider concreti (`Send*SMSAction`) implementano
  `SmsData`-based contract, non questo flusso a variabili.

<a id="send-sms-factor-sms-action-3d77e60172"></a>

## SendSmsFactorSMSAction

Fonte `contracts/send-sms-factor-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendSmsFactorSMSAction"
action: "Modules\\Notify\\Actions\\SMS\\SendSmsFactorSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, smsfactor]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendSmsFactorSMSAction.php`. Invio SMS SMSFactor con token
auth (`SmsFactorData::getAuthHeaders()`).

### Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `SmsFactorData` con `token` configurato.

### Output

- `array{status_code: int, status_txt: string}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSFACTOR-INV-1 | `token` mancante → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-SMSFACTOR-INV-2 | `to`: `00`→`+39`, senza `+`→`+39`; `sender` = `SmsData->from` o `sms.from`. | — (non dimostrato) |
| NOTIFY-SMSFACTOR-INV-3 | POST JSON a `{baseUrl}/messages` con `text`, `sender`, `recipients[0].phone`, `type='sms'`; header da `getAuthHeaders()`. | — (non dimostrato) |
| NOTIFY-SMSFACTOR-INV-4 | `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso l'API SMSFactor.
- `$this->vars` mutato.

### Errori

- `Exception`: token mancante, errore HTTP.

### Non fa

- Non usa `NormalizePhoneNumberAction`: regola `+39` duplicata.
- Non interpreta la risposta.

<a id="send-sms-now-action-1de64ceca7"></a>

## SendSmsNowAction

Fonte `contracts/send-sms-now-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendSmsNowAction"
action: "Modules\\Notify\\Actions\\SMS\\SendSmsNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, test-cluster]
created: 2026-12-11
updated: 2026-12-11
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendSmsNowAction.php`. Usata dalla pagina `SendSms` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

### Input

- `string $recipient`: numero destinatario.
- `?SmsDriverEnum $driver`: driver; `null` = `SmsDriverEnum::getDefault()` (`config('sms.default')`).
- `string $body`: testo libero (ignorato se c'e' un template).
- `?string $from`: mittente; con template vuoto = `SpatieEmail::buildSmsFrom()`.
- `?Model $record`, `?string $templateSlug`, `array<string, mixed> $data`: template `sms_template`
  di un MailTemplate e dati per i placeholder.

### Output

- `array{driver: string, recipient: string, body: string, response: array<string, mixed>}`:
  `response` e' il ritorno di `SmsActionContract::execute()` del provider.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSNOW-INV-1 | Invio sincrono tramite `SmsActionFactory::create($driver->value)`: nessun job in coda; driver `null` = `SmsDriverEnum::getDefault()`. | NOTIFY-SMSNOW-INV-1 |
| NOTIFY-SMSNOW-INV-2 | Destinatario o testo vuoti → `InvalidArgumentException`. | NOTIFY-SMSNOW-INV-2 |
| NOTIFY-SMSNOW-INV-3 | Con template il testo e' `SpatieEmail::buildSms()`; template senza `sms_template` → `InvalidArgumentException` che nomina lo slug. | NOTIFY-SMSNOW-INV-3 |
| NOTIFY-SMSNOW-INV-4 | Errori del provider risalgono al chiamante. | — (sorgente: nessun catch) |

### Effetti collaterali

- Invio reale tramite il provider; quelli di `SpatieEmail` per i template (`firstOrCreate`, `counter`).

### Errori

- `InvalidArgumentException` (INV-2, INV-3); eccezioni del provider e di `SmsActionFactory` (driver fuori enum).

### Non fa

- Non normalizza il numero e non ritenta: e' pensata per le prove.

<a id="send-twilio-sms-action-e6c0429560"></a>

## SendTwilioSMSAction

Fonte `contracts/send-twilio-sms-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendTwilioSMSAction"
action: "Modules\\Notify\\Actions\\SMS\\SendTwilioSMSAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, twilio]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/SendTwilioSMSAction.php`. Invio SMS Twilio (`Messages.json`,
REST 2010-04-01) con Basic Auth `account_sid`/`auth_token`.

### Input

- `SmsData $smsData`: `recipient`, `body`, `from` opzionale.
- Costruttore richiede `TwilioData` con `account_sid` e `auth_token`.

### Output

- `array{status_code: int, status_txt: string}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TWILIO-INV-1 | `account_sid` o `auth_token` mancanti → `Exception` nel costruttore. | — (non dimostrato) |
| NOTIFY-TWILIO-INV-2 | `to`: `00`→`+39` (via `mb_substr`), senza `+`→`+39`; `From` = `SmsData->from` o `sms.from`. | — (non dimostrato) |
| NOTIFY-TWILIO-INV-3 | POST form a `{baseUrl}/2010-04-01/Accounts/{sid}/Messages.json` con `To`, `From`, `Body`. | — (non dimostrato) |
| NOTIFY-TWILIO-INV-4 | `ClientException` → `Exception` con `[line][class]`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso api.twilio.com.
- `$this->vars` mutato.

### Errori

- `Exception`: credenziali mancanti, errore HTTP.

### Non fa

- Non usa `NormalizePhoneNumberAction`: regola `+39` duplicata.
- Non interpreta la risposta (il `sid` del messaggio resta nel body).

<a id="sms-normalize-phone-number-action-c021a3936f"></a>

## SMS\NormalizePhoneNumberAction

Fonte `contracts/sms-normalize-phone-number-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SMS\\NormalizePhoneNumberAction"
action: "Modules\\Notify\\Actions\\SMS\\NormalizePhoneNumberAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, telefono, normalizzazione]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SMS/NormalizePhoneNumberAction.php`. Normalizza un numero per gli
SMS provider: riconosce il formato internazionale e applica il prefisso `39` altrimenti.

### Input

- `string $phoneNumber`: numero grezzo (string, non nullable).

### Output

- `string`: `+<cifre>` internazionale.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMSNORM-INV-1 | Inizio con `+` o `00` → internazionale: le parentesre e i non-digits sono rimossi, i `+`/`00` iniziali non contano come zeri. Limite noto: coperti `+39…` e `+1…`; parentesi e prefisso `00` non sono asserite. | NOTIFY-SMSNORM-INV-1 |
| NOTIFY-SMSNORM-INV-2 | Numero senza prefisso internazionale → `39` anteposto se non c'e' gia', poi `+`. | NOTIFY-SMSNORM-INV-2 |
| NOTIFY-SMSNORM-INV-3 | `ltrim(..., '0')` dopo la pulizia: gli zeri iniziali sono sempre tolti. | — (non dimostrato) |
| NOTIFY-SMSNORM-INV-4 | Numero senza cifre dopo la pulizia → `Assert::notEmpty` fallisce (eccezione). | NOTIFY-SMSNORM-INV-4 |
| NOTIFY-SMSNORM-INV-5 | Funzione pura: nessun effetto collaterale. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `AssertionFailedException`: numero senza cifre residue.
- `preg_replace`/`preg_match` falliti → `Assert::string`.

### Non fa

- Non valida il numero: solo format.
- Non e' la variante generica: `Actions\NormalizePhoneNumberAction` (prefix `+39` su `0...`)
  ha regole diverse — usare quella per contesti non-SMS.

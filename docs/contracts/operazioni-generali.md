---
title: "Contratti: operazioni generali — modulo Notify"
type: contract-group
module: Notify
owner: Notify
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Notify Contratti: operazioni generali contratto invarianti"
---

# Contratti: operazioni generali

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [<operazione> — contratto comportamentale](_template.md) · `contracts/_template.md` · stato proposed
- [BuildMailMessageAction](#build-mail-message-action-0c85ddd87f) · `contracts/build-mail-message-action.md` · stato accepted
- [DetermineSeasonalContentViewPathAction](#determine-seasonal-content-view-path-action-433b8c8bdc) · `contracts/determine-seasonal-content-view-path-action.md` · stato accepted
- [EsendexSendAction](#esendex-send-action-f4ebdc8b26) · `contracts/esendex-send-action.md` · stato accepted
- [NetfunSendAction](#netfun-send-action-ac627fd5c6) · `contracts/netfun-send-action.md` · stato accepted
- [NormalizePhoneNumberAction](#normalize-phone-number-action-588653f429) · `contracts/normalize-phone-number-action.md` · stato accepted
- [NotificationManager](#notification-manager-3fc72d1c2a) · `contracts/notification-manager.md` · stato accepted
- [RenderNotificationTemplateStringAction](#render-notification-template-string-action-9f85d2dbbd) · `contracts/render-notification-template-string-action.md` · stato accepted
- [SendAppointmentNotificationAction](#send-appointment-notification-action-359cd1b1bd) · `contracts/send-appointment-notification-action.md` · stato accepted
- [SendNotificationAction](#send-notification-action-e9fe2738ed) · `contracts/send-notification-action.md` · stato accepted
- [SendNotificationToRecipientAction](#send-notification-to-recipient-action-ec2fe8628d) · `contracts/send-notification-to-recipient-action.md` · stato accepted
- [SendRecordNotificationAction](#send-record-notification-action-51561ec436) · `contracts/send-record-notification-action.md` · stato accepted
- [SendRecordsNotificationAction](#send-records-notification-action-8d420014f6) · `contracts/send-records-notification-action.md` · stato accepted
- [SendSlackNowAction](#send-slack-now-action-5f2db61290) · `contracts/send-slack-now-action.md` · stato accepted
- [SmtpMailSendAction](#smtp-mail-send-action-94aca4b5ef) · `contracts/smtp-mail-send-action.md` · stato accepted

<a id="build-mail-message-action-0c85ddd87f"></a>

## BuildMailMessageAction

Fonte `contracts/build-mail-message-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — BuildMailMessageAction"
action: "Modules\\Notify\\Actions\\BuildMailMessageAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, message, theme]
created: 2026-11-26
updated: 2026-12-03
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/BuildMailMessageAction.php`. Costruisce il `MailMessage` Laravel
da un `NotifyTheme` (via `NotifyTheme\Get`) con from/subject/view e allegati opzionali.

### Input

- `string $name`: `post_type` del tema (`email`).
- `Model $model`: model i cui attributi sono mergiati in `view_params` (prima fonte).
- `array<string, mixed> $view_params`: parametri extra (sovrascrivono quelli del model).
- `?array<int, AttachmentData> $attachments`: allegati (`path`, `as`, `mime`).

### Output

- `Illuminate\Notifications\Messages\MailMessage` con `from`, `subject`, `view('notify::email', $viewParams)` e `attach` per ogni allegato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILMSG-INV-1 | `view_params` = `array_merge($model->toArray(), $view_params)`: i parametri espliciti vincono sugli attributi del model. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-2 | Il tema si risolve con `type='email'` via `NotifyTheme\Get`: subject/body escono con i segnaposto `##chiave##` gia' interpolati. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-3 | `subject` esplicito in `view_params` vince su `$theme->subject`. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-4 | `body_html` e `subject` passano da `decodeRichText`: entita' HTML decodificate e fix ISO-8859-1 → UTF-8 (rilevato da `Ã`/`Â` o `mb_check_encoding`). | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-5 | La view e' sempre `notify::email`; gli allegati sono attaccati in ordine con `as`/`mime` da `AttachmentData`. | — (non dimostrato) |
| NOTIFY-MAILMSG-INV-6 | Il mittente si risolve nell'ordine `view_params['from_email']`, `$theme->from_email`, `config('mail.from.address')`; il primo valore che e' una stringa non vuota vince. `MailMessage::from()` non riceve mai `null`. | `NOTIFY-MAILMSG-INV-6` |

### Effetti collaterali

- `NotifyTheme\Get` puo' scrivere `notify_themes` (creazione lazy).
- Nessun invio: l'`MailMessage` e' solo il payload per la Notification.

### Errori

- Errori di `Get` (DB) propagano; `html_entity_decode`/`mb_convert_encoding` non lanciano.
- `Exception` se nessuna delle tre fonti del mittente da' una stringa non vuota: e' un errore di
  configurazione (tema senza `from_email` e `mail.from.address` vuoto) e il messaggio nomina il
  tema. Prima di #728 questo caso arrivava a `MailMessage::from(null)` come `TypeError`.

### Non fa

- Non invia la mail: produce il messaggio per `GenericNotification`/`MailMessage`.
- Non valida gli allegati: `AttachmentData` e' assunta integra.


<a id="determine-seasonal-content-view-path-action-433b8c8bdc"></a>

## DetermineSeasonalContentViewPathAction

Fonte `contracts/determine-seasonal-content-view-path-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — DetermineSeasonalContentViewPathAction"
action: "Modules\\Notify\\Actions\\DetermineSeasonalContentViewPathAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, stagionale, view]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/DetermineSeasonalContentViewPathAction.php`. Sceglie il nome del
contenuto stagionale e lo converte in path di vista Blade (`sixteen::emails.*`).

### Input

- `string $defaultViewName = 'base-content'`: file name di fallback (senza estensione).

### Output

- `string`: path vista `sixteen::emails.{name}` dove `{name}` e' il file stagionale
  senza `.blade.php` (es. `christmas-content`, `easter-content`, `summer-content`,
  `halloween-content`) o `$defaultViewName`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SEASON-INV-1 | Christmas: 1 dicembre → 10 gennaio → `christmas-content`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-2 | Pasqua: da Venerdi' Santo a Pasquetta (computus) → `easter-content`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-3 | Estate: 15 luglio → 31 agosto → `summer-content`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-4 | Halloween: 25 ottobre → 1 novembre → `halloween-content`. Fuori da tutti i periodi → `$defaultViewName`. | — (non dimostrato) |
| NOTIFY-SEASON-INV-5 | L'output e' sempre `sixteen::emails.` + filename senza estensione: il namespace `sixteen` e' hardcoded. | — (non dimostrato) |

### Effetti collaterali

- Nessuno: calcolo puro su `Carbon::now()`.

### Errori

- Nessuna eccezione: `getEasterDate` e' un computus deterministico.

### Non fa

- Non verifica che la vista esista: il path e' restituito anche se il file manca.
- Non e' testabile a orologio fisso senza mockare `Carbon::now()` (nessun parametro data).
- Non copre tutte le festivita': solo i 4 periodi hardcoded.


<a id="esendex-send-action-f4ebdc8b26"></a>

## EsendexSendAction

Fonte `contracts/esendex-send-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — EsendexSendAction"
action: "Modules\\Notify\\Actions\\EsendexSendAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, esendex, http]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/EsendexSendAction.php`. Invio SMS via API REST Esendex
(`app.messaggissima.it`) con login preventivo per `user_key`/`Session_key`.

### Input

- `SmsData $smsData`: `recipient`, `body` (`from` non e' usato nel payload: il sender
  viene da `config('esendex.sender')`).

### Output

- `array<string, mixed>`: body JSON della risposta Esendex decodificato.
- `[]` se la POST sms risponde con HTTP diverso da 201.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-ESENDEX-INV-1 | Prima dell'invio esegue sempre `login()` su `.../login?username=...&password=...`: senza `user_key`/`Session_key` non c'e' send. | — (non dimostrato) |
| NOTIFY-ESENDEX-INV-2 | Login HTTP != 200 → `login()` ritorna `null` e `execute()` lancia `Exception`. | — (non dimostrato) |
| NOTIFY-ESENDEX-INV-3 | `message_type` e' fisso `'N'`, `returnCredits=false`, `recipient` e' sempre un array con un solo numero. | — (non dimostrato) |
| NOTIFY-ESENDEX-INV-4 | HTTP != 201 sul send → ritorna `[]` (non lancia): il chiamante vede una lista vuota. | — (non dimostrato) |

### Effetti collaterali

- Due chiamate HTTPS (login + send) verso `app.messaggissima.it`.
- `CURLOPT_SSL_VERIFYPEER=false`: il certificato non e' verificato.

### Errori

- `Exception`: login fallito o risposta send non-JSON.
- `JsonException` se il body non e' JSON valido.
- `Assert` fallisce se `esendex.username`/`password` non sono stringhe.

### Non fa

- Non usa `SmsData->from`: il sender e' solo `config('esendex.sender')`.
- Non normalizza il numero: usa `recipient` così com'e'.
- Non tiene la sessione: ogni `execute()` fa un login nuovo.


<a id="netfun-send-action-ac627fd5c6"></a>

## NetfunSendAction

Fonte `contracts/netfun-send-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — NetfunSendAction"
action: "Modules\\Notify\\Actions\\NetfunSendAction"
module: Notify
status: accepted
tags: [contract, action, notify, sms, netfun, http]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NetfunSendAction.php`. Invio SMS Netfun via `smsviainternet.it`
(Guzzle), con normalizzazione del destinatario a `+39...`.

### Input

- `SmsData $smsData`: `recipient`, `body`, `from` (sender).
- Costruttore richiede `services.netfun.token` stringa.

### Output

- `array{status_code: int, status_txt: string}`: HTTP status e body grezzo della risposta.
- `$this->vars` e' riempito con le stesse chiavi.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NETFUN-INV-1 | `token` mancante o non-stringa in config → `Exception` nel costruttore (l'Action non si costruisce). | — (non dimostrato) |
| NOTIFY-NETFUN-INV-2 | Il destinatario e' normalizzato: `00...` → `+39...`, senza `+` → anteposto `+39`; il payload usa `api_token`, `async=true`, `utf8_enabled=true`. | — (non dimostrato) |
| NOTIFY-NETFUN-INV-3 | Endpoint fisso `https://v2.smsviainternet.it/api/rest/v1/sms-batch.json`, POST JSON. | — (non dimostrato) |
| NOTIFY-NETFUN-INV-4 | `ClientException` Guzzle → `Exception` con messaggio concatenato a `[line][class]`. | — (non dimostrato) |

### Effetti collaterali

- POST HTTPS verso smsviainternet.it.
- `$this->vars` mutato (status_code, status_txt).

### Errori

- `Exception`: token mancante, errore HTTP client.

### Non fa

- Non controlla il campo `error` del body JSON: a differenza di `SendNetfunSMSAction`,
  qui lo status e' solo HTTP (l'esito applicativo resta nel body).
- Non logga: nessun `Log` in questa classe.
- Non e' l'unico invio Netfun: `SMS\SendNetfunSMSAction` e' la variante con `NormalizePhoneNumberAction` e log.


<a id="normalize-phone-number-action-588653f429"></a>

## NormalizePhoneNumberAction

Fonte `contracts/normalize-phone-number-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — NormalizePhoneNumberAction"
action: "Modules\\Notify\\Actions\\NormalizePhoneNumberAction"
module: Notify
status: accepted
tags: [contract, action, notify, telefono, normalizzazione]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NormalizePhoneNumberAction.php`. Normalizza un numero di telefono
in formato E.164 grezzo, con prefisso `+39` di default per i numeri locali.

### Input

- `?string $phoneNumber`: numero grezzo.

### Output

- `string`: numero normalizzato, o `''` se input `null`/vuoto o `preg_replace` fallisce.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-NORMPHONE-INV-1 | `null` o `''` → sempre `''`, mai eccezione. | — (non dimostrato) |
| NOTIFY-NORMPHONE-INV-2 | Solo cifre e `+` sopravvivono: tutti gli altri caratteri sono rimossi. | — (non dimostrato) |
| NOTIFY-NORMPHONE-INV-3 | `00...` → `+...` (senza prefisso 39); `0...` → `+39...` (prefisso italiano hardcoded); qualunque altro senza `+` → anteposto `+`. | — (non dimostrato) |
| NOTIFY-NORMPHONE-INV-4 | Funzione pura: nessun effetto collaterale. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- Nessuna eccezione: input non valido → `''`.

### Non fa

- Non valida che il numero esista o sia raggiungibile: solo formato.
- Non usa `libphonenumber`: il prefisso `+39` e' hardcoded (progetto Italia).
- Non e' la variante SMS: `Actions\SMS\NormalizePhoneNumberAction` ha regole diverse
  (rimuove zeri iniziali, prefisso 39 se non internazionale).


<a id="notification-manager-3fc72d1c2a"></a>

## NotificationManager

Fonte `contracts/notification-manager.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — NotificationManager"
action: "Modules\\Notify\\Actions\\NotificationManager"
module: Notify
status: accepted
tags: [contract, action, notify, orchestrazione, template]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/NotificationManager.php`. Facade di convenienza sopra
`SendNotificationAction`: non risolve piu' il template da se' (una sola query, nell'Action).

### Input

- `Model $recipient`: destinatario Eloquent.
- `string $templateCode`: `code` di un `NotificationTemplate` attivo.
- `array $data`: dati per il template.
- `list<string> $channels`: canali; vuoto = quelli del template.
- `array $options`: opzioni di invio.

`sendMultiple()` accetta `array<int, Model> $recipients` oltre agli stessi parametri.

### Output

- `send()`/`execute()`: il `Notification` persistito dal canale `database` o `null`
  (template soppresso da `shouldSend` o nessun record).
- `sendMultiple()`: `list<Notification>` coi soli invii che hanno prodotto un record;
  i non-`Model` in input sono ignorati in silenzio.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MANAGER-INV-1 | La risoluzione del template avviene una volta sola, dentro `SendNotificationAction`: `NotificationManager` non esegue query sul template. | — (non dimostrato) |
| NOTIFY-MANAGER-INV-2 | `execute()` e' delega esatta di `send()` con gli stessi argomenti (entry point QueueableAction). | — (non dimostrato) |
| NOTIFY-MANAGER-INV-3 | `sendMultiple()` non si ferma su un destinatario fallito: continua con i restanti e raccoglie solo i `Notification` prodotti. | — (non dimostrato) |
| NOTIFY-MANAGER-INV-4 | I metodi di sola lettura (`getTemplate`, `getTemplatesByCategory`, `getTemplatesByChannel`) filtrano sempre `is_active = true`. | — (non dimostrato) |

### Effetti collaterali

- Quelli di `SendNotificationAction` per ogni destinatario (invii, insert `notifications`, log).

### Errori

- `NotificationTemplateNotFoundException` (da `SendNotificationAction`) se il template manca o e' inattivo.
- Le eccezioni per-canale restano dentro `SendNotificationAction` (loggate, non rilanciate).

### Non fa

- Non invia da solo: orchestra `SendNotificationAction`.
- Non aggrega statistiche: `getTemplateStats()`/`getRecipientStats()` sono stati rimossi.
- Non valida i destinatari di `sendMultiple()` oltre al check `instanceof Model`.


<a id="render-notification-template-string-action-9f85d2dbbd"></a>

## RenderNotificationTemplateStringAction

Fonte `contracts/render-notification-template-string-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — RenderNotificationTemplateStringAction"
action: "Modules\\Notify\\Actions\\RenderNotificationTemplateStringAction"
module: Notify
status: accepted
tags: [contract, action, notify, template, placeholder, sicurezza]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/RenderNotificationTemplateStringAction.php`. Sostituzione sicura
dei segnaposto `{{ ... }}` nei template di notifica da database: niente `Blade::render`,
quindi niente esecuzione di PHP (DCP-283).

### Input

- `string $template`: testo del template.
- `array<string, mixed> $data`: valori per i segnaposto.

### Output

- `string`: template con i placeholder risolti (scalar/`Stringable` → `e()` escaped);
  tutto il resto resta testo invariato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TPL-INV-1 | Solo `{{ nome }}`, `{{ $nome }}` e percorsi con punti (`user.address.city`) sono sostituiti: niente chiamate, operatori, indici, `->`, virgolette. | NOTIFY-TPL-INV-1 |
| NOTIFY-TPL-INV-2 | Un'espressione non ammessa resta **come testo** nel risultato e logga `Log::warning`; non viene eseguita. Limite noto: i test provano che non si esegue nulla; il `Log::warning` è asserito solo per variabili mancanti o non stampabili (INV-3, INV-4). | NOTIFY-TPL-INV-2 |
| NOTIFY-TPL-INV-3 | Variabile mancante in `$data` → stringa vuota + warning; `null` → stringa vuota senza warning. Limite noto: «`null` senza warning» non è asserito. | NOTIFY-TPL-INV-3 |
| NOTIFY-TPL-INV-4 | Valori non stampabili (array, oggetto non `Stringable`) → vuoto + warning. Limite noto: coperto l'array; l'oggetto non `Stringable` no. | NOTIFY-TPL-INV-4 |
| NOTIFY-TPL-INV-5 | `{{{ }}}`, `{!! !!}`, direttive `@php/@if/@include` e triple graffe non sono toccate. Limite noto: «non toccate» è asserito per `@php`; per le altre forme il test prova solo che non si esegue codice. | NOTIFY-TPL-INV-5 |
| NOTIFY-TPL-INV-6 | I valori scalar sono escapati con `e()`: stesso escaping di `{{ }}` Blade. | — (non dimostrato) |

### Effetti collaterali

- `Log::warning` su espressione non ammessa, variabile mancante o non stampabile.

### Errori

- Nessuna eccezione: `preg_replace_callback` fallita ritorna il template originale.

### Non fa

- Non esegue Blade: e' la ragione di esistere (anti `{{ system('id') }}`).
- Non supporta `{{!! !!}}` unescaped o espressioni complesse.
- Non valida il template: un placeholder errato resta testo.


<a id="send-appointment-notification-action-359cd1b1bd"></a>

## SendAppointmentNotificationAction

Fonte `contracts/send-appointment-notification-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendAppointmentNotificationAction"
action: "Modules\\Notify\\Actions\\SendAppointmentNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, appointment, stub]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendAppointmentNotificationAction.php`. Action **non implementata**:
i modelli del dominio appuntamenti (`Patient`, `Appointment` del progetto ospite) non esistono
in questo modulo, quindi non invia nulla.

### Input

- `Model $appointment`: il record appuntamento (generico `Model`, nessun tipo specifico).
- `string $type`: tipo di notifica (`confermato`, `annullato`, `promemoria`, ...).
- `array<string, mixed> $additionalData`: dati aggiuntivi.

### Output

- `false` sempre: il metodo esce presto perche' i modelli paziente non sono disponibili.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-APPT-INV-1 | Nessun invio parte da questa Action: il corpo prova a risolvere `Patient::with('user')` (commentato) e ritorna `false` dopo un `Log::debug`. | NOTIFY-APPT-INV-1 |
| NOTIFY-APPT-INV-2 | `$tries = 3` e' dichiarato per la coda, ma senza invio non ha effetto osservabile. | — (non dimostrato) |
| NOTIFY-APPT-INV-3 | Un'eccezione interna non propaga: e' catturata, loggata come `error` e il metodo ritorna `false`. | — (non dimostrato) |

### Effetti collaterali

- `Log::debug('Notification service not fully implemented ...')` a ogni chiamata.
- `Log::error` se l'esecuzione lancia.

### Errori

- Nessuna eccezione esce: tutti gli errori diventano `false` + log.

### Non fa

- Non invia notifiche: e' uno stub dichiarato in attesa dei modelli del progetto ospite.
- Non scrive dati.
- Non e' il punto di invio degli appuntamenti: chi deve notificare usa le Action di `SendNotification*`.


<a id="send-notification-action-e9fe2738ed"></a>

## SendNotificationAction

Fonte `contracts/send-notification-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendNotificationAction"
action: "Modules\\Notify\\Actions\\SendNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, template, canali]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendNotificationAction.php`. Unico orchestratore di invio da template su piu'
canali (`mail`, `database`, `sms`); `NotificationManager` e i consumer lo delegano a lui.

### Input

- `Model $recipient`: destinatario Eloquent; deve esporre i metodi di routing del canale
  (`routeNotificationForMail`, `routeNotificationForSms`) per `mail`/`sms`.
- `string $templateCode`: `code` di un `NotificationTemplate` attivo.
- `array $data`: dati per compilare il template.
- `array $channels`: canali da usare; se vuoto si usano quelli del template.
- `array $options`: opzioni passate alla `GenericNotification` (per `mail` si fondono con `text_view`).

### Output

- Il primo `Notification` (modello) persistito dal canale `database`, oppure `null` se il template
  non va inviato o nessun canale ha prodotto un record.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SEND-INV-1 | Il template si risolve per `code` + `is_active = true`; se assente o inattivo parte `NotificationTemplateNotFoundException` e non si invia nulla. Limite noto: provato il template assente (`NotificationManagerTest`, classe e messaggio); il caso `is_active = false` non è coperto. | NOTIFY-SEND-INV-1 |
| NOTIFY-SEND-INV-2 | Se `NotificationTemplate::shouldSend($data)` e' falso l'Action ritorna `null` senza toccare nessun canale. Limite noto: `SendNotificationActionTest` («returns false when template should not send») si aspetta `false` ma l'Action ritorna `null`: il test è obsoleto e non prova la regola. | — (non dimostrato) |
| NOTIFY-SEND-INV-3 | Un canale che fallisce non interrompe gli altri: l'eccezione e' loggata (`Log::error`) e il ciclo continua. | — (non dimostrato) |
| NOTIFY-SEND-INV-4 | Canale sconosciuto: `sendViaChannel` lancia `Exception("Canale X non supportato")`, catturata e loggata come INV-3. | — (non dimostrato) |
| NOTIFY-SEND-INV-5 | Il canale `database` scrive subito (senza coda) una riga nella tabella standard `notifications` tramite `GenericNotification::toDatabase()`: `data` contiene `title`, `message`, `created_at` e un `data` interno con `body_html`, `body_text`, `template_code`, `template_id`, `template_type`, `payload`, `options`. Canali, stato e data di invio non vengono salvati. Limite noto: `SendNotificationActionTest` («dispatches database notification») si aspetta `true` e `GenericNotification`, ma il canale `database` ritorna il modello salvato: il test è obsoleto e non prova la regola. | — (non dimostrato) |

### Effetti collaterali

- Canale `mail`: `GenericNotification` via `Notification` facade (o `$recipient->notify()` se esiste).
- Canale `sms`: idem con messaggio testuale (max 320 caratteri, troncato a 317 + `...`).
- Canale `database`: `INSERT` su `notifications`.
- `Log::error` per ogni canale fallito.

### Errori

- `NotificationTemplateNotFoundException`: template mancante o inattivo (prima di ogni invio).
- Eccezioni per canale (destinatario senza routing, email/telefono vuoto, canale non supportato):
  catturate e loggate, non rilanciate.

### Non fa

- Non risolve il destinatario: il chiamante passa il model.
- Non supporta `whatsapp`, `telegram`, `push`: solo `mail`, `database`, `sms`.
- Non e' idempotente: una seconda chiamata invia di nuovo.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/SendNotificationAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).


<a id="send-notification-to-recipient-action-ec2fe8628d"></a>

## SendNotificationToRecipientAction

Fonte `contracts/send-notification-to-recipient-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendNotificationToRecipientAction"
action: "Modules\\Notify\\Actions\\SendNotificationToRecipientAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendNotificationToRecipientAction.php`. Inoltra una `Notification` Laravel a un indirizzo email
nudo (destinatario anonimo), per i moduli che non hanno un modello destinatario.

### Input

- `string $recipient`: indirizzo email del destinatario (non un modello Eloquent).
- `Illuminate\Notifications\Notification $notification`: la notifica da inoltrare.
- `?string $locale`: accettato ma non usato (vedi INV-4).

### Output

- `true` dopo l'inoltro al dispatcher Laravel. Non dice se la mail sia stata consegnata: la consegna dipende dal canale
  della notifica e dalla coda.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-RECIPIENT-INV-1 | L'indirizzo è validato con `Assert::email` prima di ogni invio: un indirizzo non valido lancia `InvalidArgumentException` e non parte nessuna notifica. | NOTIFY-RECIPIENT-INV-1 |
| NOTIFY-RECIPIENT-INV-2 | La notifica va a un destinatario anonimo con rotta `mail` uguale a `$recipient` (`Notification::route('mail', $recipient)->notify($notification)`). | NOTIFY-RECIPIENT-INV-2 |
| NOTIFY-RECIPIENT-INV-3 | Se l'inoltro non solleva eccezioni, l'Action ritorna sempre `true`. | NOTIFY-RECIPIENT-INV-3 |
| NOTIFY-RECIPIENT-INV-4 | `$locale` non ha effetto: l'Action non imposta nessuna lingua (commento nel codice: «AnonymousNotifiable non supporta ->locale()»); la lingua dipende dalla `Notification`. Limite noto: il parametro è nella firma ma è morto. | — (non dimostrato) |

### Effetti collaterali

- Inoltra la `Notification` tramite la facade `Notification` sul canale `mail`: dispatch immediato, oppure in coda se la
  notifica implementa `ShouldQueue`.
- Tratta un dato personale (l'indirizzo email) ma non lo salva: nessuna riga in `notifications`.

### Errori

- `InvalidArgumentException` (da `Webmozart\Assert`) con messaggio «Recipient must be valid email address» per un
  indirizzo non valido.
- Le eccezioni del dispatcher o del mailer risalgono al chiamante: l'Action non le cattura.

### Non fa

- Non risolve modelli destinatario né altri canali oltre a `mail`.
- Non persiste un `Notification` Eloquent, non fa retry propri e non verifica la consegna.
- Non applica il locale richiesto.


<a id="send-record-notification-action-51561ec436"></a>

## SendRecordNotificationAction

Fonte `contracts/send-record-notification-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendRecordNotificationAction"
action: "Modules\\Notify\\Actions\\SendRecordNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, record, canali]
created: 2026-11-26
updated: 2026-12-20
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendRecordNotificationAction.php`. Invia `RecordNotification`
a un singolo record su piu' canali, risolvendo il destinatario da `ChannelEnum`.

### Input

- `Model $record`: il record da notificare (es. cliente); deve esporre i campi che
  `ChannelEnum::getRecipient()` legge.
- `string $mailTemplateSlug`: slug del mail template usato da `RecordNotification`.
- `array<int, ChannelEnum|string> $channels`: canali; valori che non sono `ChannelEnum` sono saltati.
- `array<string, mixed> $data = []`: segnaposti extra del template (Mustache), fusi con gli
  attributi del record via `RecordNotification::mergeData()`; es. `privacy_disclaimer`
  dell'invito Quaeris (module_quaeris_fila5#192). Vuoto = comportamento invariato.
- `array<string, string> $mailHeaders = []`: header aggiuntivi del solo messaggio mail, via
  `RecordNotification::withMailHeaders()` → `SpatieEmail::headers()`. Ammessi solo nomi `X-...` e valori
  di una riga (≤ 255 caratteri); il resto e' scartato (`RecordNotification::sanitizeMailHeaders()`).
  Uso: `X-MJ-CustomID` degli inviti CAWI, che Mailjet restituisce nel webhook
  (quaeris-tv/base_quaeris_fila5#607). Vuoto = comportamento invariato.

### Output

- `list<ChannelEnum>`: i canali messi davvero in coda (con destinatario). Un canale scelto ma assente dalla lista
  e' stato saltato perche' il record non ha quel recapito (story 0058).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-RECORD-INV-1 | La chiave di routing e' `$channelEnum->value` (es. `mail`, `sms`), mai la FQCN del canale custom: `via()` e `SmsChannel::send()` cercano il destinatario sotto quel nome. Limite noto: il test prova solo il canale `mail`. | NOTIFY-RECORD-INV-1 |
| NOTIFY-RECORD-INV-2 | Destinatario assente o vuoto per un canale: quel canale e' saltato, gli altri proseguono. | — (non dimostrato) |
| NOTIFY-RECORD-INV-3 | Elementi di `$channels` che non sono `ChannelEnum` sono ignorati (nessun dispatch). | NOTIFY-RECORD-INV-3 |
| NOTIFY-RECORD-INV-5 | Gli header `$mailHeaders` arrivano sulla notifica solo se `X-...` e di una riga: CR/LF, header standard e valori vuoti sono scartati. | test «gli header mail X-...» in `SendRecordNotificationActionTest` |
| NOTIFY-RECORD-INV-4 | Una sola istanza di `RecordNotification` per record, riusata su tutti i canali validi. | — (non dimostrato) |

### Effetti collaterali

- `Notification::route($canale, $to)->notify($notification)` per ogni canale con destinatario.
- Invii reali verso mail/SMS/etc. secondo i driver configurati.

### Errori

- Nessuna eccezione prevista per input non validi: canali e destinatari non validi sono saltati.
- Errori dei provider propagano dalla facade `Notification` (dipende dal canale).

### Non fa

- Non itera su piu' record: e' il compito di `SendRecordsNotificationAction`.
- Non risolve il mail template: lo fa `RecordNotification` a partire dallo slug.
- Non sa se il provider accetta l'invio: `RecordNotification` e' in coda (`ShouldQueue`), l'esito reale e' nel worker
  (job falliti in Job › Jobs Falliti).


<a id="send-records-notification-action-8d420014f6"></a>

## SendRecordsNotificationAction

Fonte `contracts/send-records-notification-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendRecordsNotificationAction"
action: "Modules\\Notify\\Actions\\SendRecordsNotificationAction"
module: Notify
status: accepted
tags: [contract, action, notify, bulk, record]
created: 2026-11-26
updated: 2026-12-14
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SendRecordsNotificationAction.php`. Versione bulk di
`SendRecordNotificationAction`: compone l'Action singola per ogni record della collection.

### Input

- `Collection<int, Model> $records`: record da notificare (es. clienti selezionati).
- `string $templateSlug`: slug del mail template.
- `array<int, string> $channels`: canali (`mail`, `sms`, `whatsapp`, ...).

### Output

- `SendNotificationBulkResultData` con `successCount` (canali messi davvero in coda), `errorCount`, `errors`
  (`{record, channel, error}`), `totalProcessed = count($records) * count($channels)`, `skippedByChannel`
  (record saltati per canale perche' senza recapito, es. `['mail' => 7]`), `recordsReached` (record con almeno un canale
  in coda). I canali stringa sono convertiti in `ChannelEnum` (quelli sconosciuti scartati) prima dell'invio (story 0058).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-BULK-INV-1 | Ogni record passa da `SendRecordNotificationAction`: nessun invio duplicato o bypass della logica per-canale. | NOTIFY-BULK-INV-1 |
| NOTIFY-BULK-INV-2 | Un record che lancia non ferma il batch: i suoi canali contano tutti come falliti e si prosegue col successivo. | NOTIFY-BULK-INV-2 |
| NOTIFY-BULK-INV-3 | `successCount` cresce dei canali che l'Action singola ha messo in coda; i canali scelti ma non in coda crescono `skippedByChannel`; `errorCount` cresce di `count($channels)` per record fallito. | NOTIFY-BULK-INV-3 |
| NOTIFY-BULK-INV-4 | Il nome del record nei messaggi di errore viene da `name`, poi `company_name`, poi `title`, poi la chiave primaria. Limite noto: i test coprono `name` e la chiave primaria, non `company_name` e `title`. | NOTIFY-BULK-INV-4 |
| NOTIFY-BULK-INV-5 | E' possibile accodarla con `->onQueue(...)`: usa `QueueableAction`. | — (non dimostrato) |

### Effetti collaterali

- Un round di `Notification::route()->notify()` per record e canale con destinatario.
- Invii reali verso i provider configurati.

### Errori

- Eccezione di `SendRecordNotificationAction::execute()` su un record: conteggiata per tutti i
  canali del record, registrata in `errors`, non rilanciata.

### Non fa

- Non mostra nulla: la notifica Filament con i numeri la manda `SendRecordsNotificationBulkAction::resultNotification()`.
- Non deduplica record: la collection e' iterata cosi' com'e'.
- Non e' atomica: i record precedenti a un fallimento restano inviati.


<a id="send-slack-now-action-5f2db61290"></a>

## SendSlackNowAction

Fonte `contracts/send-slack-now-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendSlackNowAction"
action: "Modules\\Notify\\Actions\\Slack\\SendSlackNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, slack, test-cluster]
created: 2026-12-11
updated: 2026-12-11
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Slack/SendSlackNowAction.php`. Usata dalla pagina `SendSlack` del cluster Test.
ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

### Input

- `string $text`: testo.
- `?string $webhookUrl`: Incoming Webhook; se vuoto si usa il bot token.
- `?string $channel`: canale per il bot token; vuoto = `services.slack.notifications.channel`.

### Output

- `array{transport: 'webhook'|'chat.postMessage', channel: string|null, response: array<string, mixed>|string}`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SLACKNOW-INV-1 | Webhook se presente, altrimenti `chat.postMessage` con `Bearer` = `services.slack.notifications.bot_user_oauth_token`. | NOTIFY-SLACKNOW-INV-1 |
| NOTIFY-SLACKNOW-INV-2 | HTTP non 2xx o `ok: false` → `RuntimeException` con lo stato o l'errore Slack. | NOTIFY-SLACKNOW-INV-2 |
| NOTIFY-SLACKNOW-INV-3 | Testo vuoto, oppure ne' webhook ne' token+canale → `InvalidArgumentException` che lo dice. | NOTIFY-SLACKNOW-INV-3 |

### Effetti collaterali

- Una POST HTTP a Slack (timeout 15 s).

### Errori

- `InvalidArgumentException` (INV-3), `RuntimeException` (INV-2).

### Non fa

- Non accoda e non ritenta: serve alle prove, dove l'errore va mostrato subito.


<a id="smtp-mail-send-action-94aca4b5ef"></a>

## SmtpMailSendAction

Fonte `contracts/smtp-mail-send-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SmtpMailSendAction"
action: "Modules\\Notify\\Actions\\SmtpMailSendAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, smtp, rimosso]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/SmtpMailSendAction.php`. Action **disabilitata**: il corpo e'
rimpiazzato da un `RuntimeException` dopo la rimozione di un debug `dddx`.

### Input

- `string $_to`, `string $_subject`, `string $_body`: parametri mantenuti per firma,
  non usati.

### Output

- Nessuno: lancia sempre.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-SMTP-INV-1 | `execute()` lancia sempre `RuntimeException('Removed debug dddx')`: nessun invio SMTP parte da qui. | — (non dimostrato) |
| NOTIFY-SMTP-INV-2 | Il codice SMTP originale (transport `SmtpData`, `Mailer`, `Email`) e' commentato, non cancellato: e' il riferimento per un eventuale ripristino. | — (non dimostrato) |

### Effetti collaterali

- Nessuno.

### Errori

- `RuntimeException` sempre.

### Non fa

- Non invia email: e' un tombstone, non un'invio SMTP.
- Non sostituisce `SendMailAction`/`SendMailtrapMailAction`: chi deve inviare usa quelli.

---
title: "Contratti: mail — modulo Notify"
type: contract-group
module: Notify
owner: Notify
status: accepted
created: 2026-12-24
updated: 2026-12-24
qmd: "Notify Contratti: mail contratto invarianti"
---

# Contratti: mail

Contratti di comportamento delle operazioni di questo dominio, uno per sezione, a testo integrale. Il docblock di ogni classe rimanda qui con `@contract`.

- [CheckMailDnsAction](#check-mail-dns-action-3b870a3f59) · `contracts/check-mail-dns-action.md` · stato accepted
- [CreateMailjetTransportAction](#create-mailjet-transport-action-47dde8cbd7) · `contracts/create-mailjet-transport-action.md` · stato accepted
- [GetMailLayoutAction](#get-mail-layout-action-20c938f78b) · `contracts/get-mail-layout-action.md` · stato accepted
- [HandleMailjetEventsAction](#handle-mailjet-events-action-8817a91d39) · `contracts/handle-mailjet-events-action.md` · stato accepted
- [ProcessInboundMailAction](#process-inbound-mail-action-364469f561) · `contracts/process-inbound-mail-action.md` · stato accepted
- [SendDuocircleMailAction](#send-duocircle-mail-action-dd9c5409e5) · `contracts/send-duocircle-mail-action.md` · stato accepted
- [SendMailAction](#send-mail-action-63333b0d15) · `contracts/send-mail-action.md` · stato accepted
- [SendMailTemplateNowAction](#send-mail-template-now-action-0ae8366101) · `contracts/send-mail-template-now-action.md` · stato accepted
- [SendMailtrapMailAction](#send-mailtrap-mail-action-b500f7349b) · `contracts/send-mailtrap-mail-action.md` · stato accepted
- [TryDuocircleMailAction](#try-duocircle-mail-action-3ffa7a299e) · `contracts/try-duocircle-mail-action.md` · stato accepted
- [TryMailAction](#try-mail-action-6803a1d231) · `contracts/try-mail-action.md` · stato accepted

<a id="check-mail-dns-action-3b870a3f59"></a>

## CheckMailDnsAction

Fonte `contracts/check-mail-dns-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — CheckMailDnsAction"
action: "Modules\\Notify\\Actions\\Mail\\CheckMailDnsAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, dns, verifica]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/CheckMailDnsAction.php`. Verifica read-only dei record DNS
che un provider email chiede (CNAME per SPF/DKIM/tracking + DMARC TXT). Cattura il caso
classico del target CNAME senza punto finale.

### Input

- `string $domain`: dominio da controllare.
- `array<string, string> $expectedCnames`: `label.rispetto-al-dominio => target atteso`.
- `?Closure $resolver`: `(name, 'CNAME'|'TXT') => list<string>`; `null` = DNS di sistema.

### Output

- `list<DnsResult>`: una riga per CNAME in ordine di input, poi la riga DMARC. Ogni riga ha
  `record`, `expected`, `found`, `ok`, `hint` (`missing|missing-trailing-dot|wrong-target|null`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-DNS-INV-1 | Confronto case-insensitive e senza punto finale (`normalize` su entrambi i lati). | NOTIFY-DNS-INV-1 |
| NOTIFY-DNS-INV-2 | `hint = missing-trailing-dot` quando il target atteso risulta `<target>.<zone>`: e' il bug del punto finale mancante. | NOTIFY-DNS-INV-2 |
| NOTIFY-DNS-INV-3 | La riga DMARC (`_dmarc.<domain>`, TXT con prefisso `v=dmarc1`) e' sempre l'ultima, con `expected='v=DMARC1'` e `hint='missing'` se assente. Limite noto: il test non verifica il campo `expected`. | NOTIFY-DNS-INV-3 |
| NOTIFY-DNS-INV-4 | Errori di risoluzione DNS (`NetworkException`) diventano lista vuota → `found=null`, mai eccezione. | — (non dimostrato) |

### Effetti collaterali

- Query DNS verso il resolver di sistema (o il closure iniettato). Nessuna scrittura.

### Errori

- Nessuna eccezione: i fallimenti di rete sono normalizzati a "non trovato".

### Non fa

- Non crea/modifica record DNS: e' solo verifica.
- Non testa la deliverability: controlla solo i record dichiarati in input.

<a id="create-mailjet-transport-action-47dde8cbd7"></a>

## CreateMailjetTransportAction

Fonte `contracts/create-mailjet-transport-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — CreateMailjetTransportAction"
action: "Modules\\Notify\\Actions\\Mail\\Mailjet\\CreateMailjetTransportAction"
module: Notify
status: accepted
tags: [contract, action, notify, mailjet, transport, mailer]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Mailjet/CreateMailjetTransportAction.php`. Costruisce il
`TransportInterface` Mailjet (bridge `symfony/mailjet-mailer`) per `Mail::extend('mailjet')`.

### Input

- `string $key`: API key pubblica Mailjet (`services.mailjet.key`).
- `string $secret`: API key privata (`services.mailjet.secret`).
- `bool $sandbox = false`: modalita' sandbox Mailjet (valida senza consegnare).
- `string $scheme = 'api'`: `api` (Send API v3.1) oppure `smtp`; altro → eccezione.
- `?HttpClientInterface $client`: client HTTP iniettabile (default `HttpClient::create()`).

### Output

- `TransportInterface` pronto per il mailer `mailjet`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILJET-TR-INV-1 | `key`/`secret` vuoti o spazi → `InvalidArgumentException` prima di costruire il DSN. Limite noto: il test prova solo la chiave pubblica vuota; secret vuoto o fatto di soli spazi non sono coperti. | NOTIFY-MAILJET-TR-INV-1 |
| NOTIFY-MAILJET-TR-INV-2 | `$scheme` accetta solo `api` e `smtp`; qualunque altro valore → `InvalidArgumentException`. | NOTIFY-MAILJET-TR-INV-2 |
| NOTIFY-MAILJET-TR-INV-3 | Con `scheme=api` il DSN e' `mailjet+api` con opzione `sandbox=true|false`; con `smtp` nessuna opzione sandbox. Limite noto: provati `sandbox=true` con `api` e un DSN `smtp` con `in-v3.mailjet.com`; `sandbox=false` e l'assenza dell'opzione con `smtp` non sono asserite. | NOTIFY-MAILJET-TR-INV-3 |
| NOTIFY-MAILJET-TR-INV-4 | L'API scheme abilita gli header `X-MJ-CustomID`/`X-MJ-EventPayload` che tornano nei webhook (ADR 0001): e' il motivo per cui si preferisce `api` a `smtp`. | — (non dimostrato) |

### Effetti collaterali

- Nessuno: costruisce un oggetto, non invia nulla.

### Errori

- `Symfony\Component\Mailer\Exception\InvalidArgumentException`: credenziali vuote o scheme non valido.

### Non fa

- Non invia email: solo prepara il transport.
- Non legge la config: le credenziali arrivano dal chiamante (`NotifyServiceProvider`).

<a id="get-mail-layout-action-20c938f78b"></a>

## GetMailLayoutAction

Fonte `contracts/get-mail-layout-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — GetMailLayoutAction"
action: "Modules\\Notify\\Actions\\Mail\\GetMailLayoutAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, layout, tema]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/GetMailLayoutAction.php`. Risolve e legge il layout HTML
dell'email dal tema corrente (`Themes/{pub_theme}/resources/mail-layouts/`).

### Input

- `string $baseName = 'base'`: nome base del layout (`welcome`, ...).

### Output

- `string`: contenuto HTML del layout risolto; `'{{{ body }}}'` come fallback minimo se
  nemmeno `base.html` esiste.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-LAYOUT-INV-1 | Priorita' dei candidati: `{base}_{context}.html`, poi `{base}.html` (solo se `baseName != 'base'`), poi `christmas-professional.html` (solo se context `christmas`), poi `{context}.html`, poi `base.html`. | — (non dimostrato) |
| NOTIFY-LAYOUT-INV-2 | Il context viene da `GetThemeContextAction` (stagione corrente); il tema da `XotData::pub_theme` (default `theme`). | — (non dimostrato) |
| NOTIFY-LAYOUT-INV-3 | Se il file risolto non esiste il ritorno e' esattamente `'{{{ body }}}'`, mai una stringa vuota o eccezione. | — (non dimostrato) |

### Effetti collaterali

- Lettura file su filesystem (nessuna scrittura).

### Errori

- Nessuna eccezione prevista: i file mancanti degradano al fallback.

### Non fa

- Non compila placeholder: restituisce il file cosi' com'e' (con `{{{ body }}}` inclusa).
- Non usa `DetermineSeasonalContentViewPathAction`: il context e' di `GetThemeContextAction` (Xot).
- Non verifica permessi o dimensione del file.

<a id="handle-mailjet-events-action-8817a91d39"></a>

## HandleMailjetEventsAction

Fonte `contracts/handle-mailjet-events-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — HandleMailjetEventsAction"
action: "Modules\\Notify\\Actions\\Mail\\Mailjet\\HandleMailjetEventsAction"
module: Notify
status: accepted
tags: [contract, action, notify, mailjet, webhook, eventi]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0001-mail-delivery-outcomes-are-events.md
  - ../adr/0004-webhooks-authenticate-with-a-token-in-the-path.md
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Mailjet/HandleMailjetEventsAction.php`. Webhook degli esiti Mailjet
(`POST /api/notify/mailjet/events/{token}`): traduce ogni evento in `MailDeliveryEventData` e
lancia `MailDeliveryEventReceived`; non scrive nulla.

### Input

- `Request $request`: body JSON, un evento singolo oppure una lista (raggruppamento Mailjet).
- `string $token`: segmento del percorso, confrontato con `notify.notify.mailjet_webhook_token`.

### Output

- `JsonResponse`: `401 {"error":"unauthorized"}` se il token non coincide o non e' configurato;
  `200 {"handled": N}` altrimenti, con `N` = eventi validi gestiti (quelli ignoti non contano).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILJET-INV-1 | Token errato, mancante o non configurato → 401 per tutti (`hash_equals`, niente fallback). | NOTIFY-MAILJET-INV-1 |
| NOTIFY-MAILJET-INV-2 | Ogni evento con `event` in `sent,delivered,open,click,bounce,blocked,spam,unsub` e `email` non vuota produce esattamente un `MailDeliveryEventReceived` con `provider='mailjet'`. | NOTIFY-MAILJET-INV-2 |
| NOTIFY-MAILJET-INV-3 | `permanent` e' vero solo per `blocked`, `spam`, `unsub` e per `bounce` con `hard_bounce === true`; i permanenti finiscono anche in `Log::warning('notify.mailjet.permanent_failure')`. | NOTIFY-MAILJET-INV-3 |
| NOTIFY-MAILJET-INV-4 | Eventi sconosciuti, malformati o non-array → 200 lo stesso: Mailjet sospende l'URL se riceve errori. | NOTIFY-MAILJET-INV-4 |

### Effetti collaterali

- `MailDeliveryEventReceived::dispatch($event)` per evento valido (il progetto ascolta).
- `Log::warning` per gli esiti permanenti.
- Nessuna scrittura su database.

### Errori

- `401` — token assente/invalido o `mailjet_webhook_token` non configurato.
- Nessun altro errore HTTP: i payload non interpretabili sono saltati.

### Non fa

- Non scrive tabelle: il modulo e' agnostico (vedi ADR 0001).
- Non deduplica eventi ritrasmessi da Mailjet.
- Non valida la firma del fornitore: l'autenticazione e' il token nel percorso (ADR 0004).

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Mail/Mailjet/HandleMailjetEventsAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

<a id="process-inbound-mail-action-364469f561"></a>

## ProcessInboundMailAction

Fonte `contracts/process-inbound-mail-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — ProcessInboundMailAction"
action: "Modules\\Notify\\Actions\\Mail\\ProcessInboundMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, inbound, webhook]
created: 2026-11-26
updated: 2026-11-26
related:
  - ../adr/0004-webhooks-authenticate-with-a-token-in-the-path.md
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/ProcessInboundMailAction.php`. Webhook della posta in arrivo
(`POST /api/inbound/{provider}/{token}`): salva in `inbound_emails` il messaggio e il raw `.eml`.

### Input

- `Request $request`: payload Postmark (JSON), Mailgun (form) oppure MIME grezzo
  (`Content-Type: message/rfc822` o body che inizia con `From:`).
- `string $provider`: segmento del percorso (`postmark`, `mailgun`, ...), usato come chiave di dedup.
- Token nel percorso confrontato con `notify.notify.inbound_token`.

### Output

- `401` se il token non coincide o non e' configurato.
- `422 {"error":"unparseable"}` se il payload non e' riconosciuto da nessun parser.
- `200 {"ok":true}` dopo `updateOrCreate` su `inbound_emails`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-INBOUND-INV-1 | Token assente o errato → 401, nessuna scrittura. | NOTIFY-INBOUND-INV-1 |
| NOTIFY-INBOUND-INV-2 | Dedup per `(provider, message_id)` via `updateOrCreate`: un reinvio aggiorna la stessa riga e `received_at`/`status='received'`. Limite noto: il test prova una sola riga dopo due invii, non l'aggiornamento di `received_at` e `status`. | NOTIFY-INBOUND-INV-2 |
| NOTIFY-INBOUND-INV-3 | Il raw MIME e' salvato su `Storage::disk('local')` in `inbound/{provider}/Y/m/d/{uuid}.eml` e il path finisce in `raw_path`; body vuoto → `raw_path` null. | — (non dimostrato) |
| NOTIFY-INBOUND-INV-4 | Payload non riconosciuto (non Postmark/Mailgun/MIME) → 422 e nessuna riga creata. | — (non dimostrato) |
| NOTIFY-INBOUND-INV-5 | Senza `Message-ID` non c'e' dedup: ogni invio crea una riga nuova e non tocca le email gia' salvate. | NOTIFY-INBOUND-INV-5 |

### Effetti collaterali

- `INSERT`/`UPDATE` su `inbound_emails`.
- Scrittura file su disco locale (`inbound/...`).
- `Log::warning('notify.inbound.parse_failed')` sui payload non parsabili.

### Errori

- `401` — token errato o `inbound_token` non configurato.
- `422` — payload non interpretabile.

### Non fa

- Non instrada la posta verso altri moduli: salva e basta (l'eventuale smistamento e' del progetto).
- Non pulisce gli `.eml`: la retention e' una policy esterna.
- Non invia email: e' solo il lato in ingresso.

### Riconciliazione documentale (2026-11-27)

Questo file aveva un conflitto Git irrisolto. La base è la variante più recente del contratto, con il riferimento a `app/Actions/Mail/ProcessInboundMailAction.php` **esistente su `dev`**; la sua semantica, i group Pest citati e gli eventuali effetti non sono stati rieseguiti in questa sessione. Il confronto con il codice e i test resta il gate ECC della story owner. [Tracciamento root #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

<a id="send-duocircle-mail-action-dd9c5409e5"></a>

## SendDuocircleMailAction

Fonte `contracts/send-duocircle-mail-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendDuocircleMailAction"
action: "Modules\\Notify\\Actions\\Mail\\Engines\\Duocircle\\SendDuocircleMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, duocircle, stub]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Engines/Duocircle/SendDuocircleMailAction.php`. Engine mail
Duocircle **non implementato** (WIP): usato dal dispatcher `SendMailAction` con driver `duocircle`.

### Input

- `array<string, mixed> $vars`: le chiavi stringa diventano proprieta' pubbliche
  (`from`, `to`, `body`, `vars` unite a `$this->vars`).

### Output

- Nessuno: il metodo non ritorna mai un valore utile.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-DUOCIRCLE-INV-1 | L'esecuzione finisce sempre con `RuntimeException('WIP ...')`: nessuna email parte da questo engine. | — (non dimostrato) |
| NOTIFY-DUOCIRCLE-INV-2 | Le proprieta' pubbliche vengono popolate da `$vars` prima del throw (stessa convenzione degli altri engine). | — (non dimostrato) |

### Effetti collaterali

- Nessuno: nessuna chiamata di rete, nessuna scrittura.

### Errori

- `RuntimeException` sempre: e' il comportamento attuale del WIP.

### Non fa

- Non invia email: e' un segnaposto in attesa dell'implementazione Duocircle.
- Non usa la configurazione SMTP: nessun transport viene costruito.

<a id="send-mail-action-63333b0d15"></a>

## SendMailAction

Fonte `contracts/send-mail-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendMailAction"
action: "Modules\\Notify\\Actions\\Mail\\SendMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, engine]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/SendMailAction.php`. Dispatcher verso l'engine email
`Engines\{Driver}\Send{Driver}MailAction` (default `duocircle`, WIP).

### Input

- `string $to`: destinatario.
- `?string $body`: corpo.
- `array<string, mixed> $vars`: variabili; le chiavi stringa diventano anche proprieta' pubbliche
  dell'Action (e sono unite a `$this->vars`).
- `?string $from`, `string $driver`: mittente e driver (`duocircle`, ...).

### Output

- `void`: l'esito e' quello dell'engine delegato.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAIL-INV-1 | Il nome della classe engine e' derivato da `$driver` (`Str::studly`) nel namespace `Modules\Notify\Actions\Mail\Engines\<Driver>\Send<Driver>MailAction`. | — (non dimostrato) |
| NOTIFY-MAIL-INV-2 | Driver senza engine o engine senza `execute()` → `Assert::classExists` fallisce oppure `RuntimeException`. | — (non dimostrato) |
| NOTIFY-MAIL-INV-3 | Le chiavi stringa di `$vars` sovrascrivono le proprieta' pubbliche omonime prima del dispatch. | — (non dimostrato) |

### Effetti collaterali

- Quelli dell'engine risolto (oggi `SendDuocircleMailAction` lancia sempre `RuntimeException`).

### Errori

- `RuntimeException`/`AssertionFailedException`: engine mancante, privo di `execute()`, o il WIP
  dell'engine Duocircle.

### Non fa

- Non compone il messaggio: solo instrada al driver.
- Non ha fallback: senza engine l'invio fallisce.
- Non e' il percorso principale: `SendNotificationAction` (canale `mail`) usa la Notification facade.

<a id="send-mail-template-now-action-0ae8366101"></a>

## SendMailTemplateNowAction

Fonte `contracts/send-mail-template-now-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendMailTemplateNowAction"
action: "Modules\\Notify\\Actions\\Mail\\SendMailTemplateNowAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, spatie, mail-template, test-cluster]
created: 2026-12-11
updated: 2026-12-11
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/SendMailTemplateNowAction.php`. Usata dalla pagina unica di prova email
del cluster Test (`SendEmail`). ADR: `docs/adr/0006-test-cluster-sends-synchronously-from-enums.md`.

### Input

- `Model $record`: modello i cui attributi riempiono i placeholder Mustache del template.
- `string $slug`: slug del `MailTemplate` (spatie/laravel-database-mail-templates).
- `string $recipient`: destinatario.
- `?MailerEnum $mailer`: mailer; `null` = `MailerEnum::fromDefault()` (`config('mail.default')`).
- `array<string, mixed> $data`: dati extra uniti ai placeholder.
- `array{host?, port?, username?, password?, encryption?} $smtp`: solo per `MailerEnum::CUSTOM_SMTP`.
- `?string $from`: mittente al posto di `config('mail.from')` (vuoto = config).

### Output

- `array{mailer: string, recipient: string, from: string|null, message_id: string|null}`: esito dell'invio accettato
  dal trasporto.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILNOW-INV-1 | L'invio e' sincrono: nessun job in coda, anche se `RecordNotification` e' `ShouldQueue`. | NOTIFY-MAILNOW-INV-1 |
| NOTIFY-MAILNOW-INV-2 | Mailer non configurato → `InvalidArgumentException` con i **nomi ufficiali delle variabili `.env`** mancanti (`MailerEnum::missingConfiguration()`, es. `RESEND_API_KEY`), mai i valori (ADR 0007); default fuori da `MailerEnum` → `InvalidArgumentException`. | NOTIFY-MAILNOW-INV-2 |
| NOTIFY-MAILNOW-INV-3 | Destinatario vuoto → `InvalidArgumentException`. | NOTIFY-MAILNOW-INV-3 |
| NOTIFY-MAILNOW-INV-4 | Un errore del trasporto (SMTP 535, SES, ...) risale al chiamante, non viene inghiottito. | NOTIFY-MAILNOW-INV-4 |
| NOTIFY-MAILNOW-INV-5 | Il messaggio e' costruito da `RecordNotification::toMail()` (stesso codice del percorso di produzione). | — (sorgente: `execute()`) |
| NOTIFY-MAILNOW-INV-6 | `CUSTOM_SMTP`: host obbligatorio; il mailer `custom-smtp` e' registrato a runtime (`ssl` → `smtps`) e la password non e' salvata altrove. | NOTIFY-MAILNOW-INV-6 |
| NOTIFY-MAILNOW-INV-7 | `$from` non vuoto sostituisce il mittente di config. | NOTIFY-MAILNOW-INV-7 |

### Effetti collaterali

- Invio reale tramite il mailer scelto.
- Quelli di `SpatieEmail`: `MailTemplate::firstOrCreate()` per uno slug nuovo, `counter + 1`,
  aggiornamento della colonna `params`.

### Errori

- `InvalidArgumentException` (INV-2, INV-3); eccezioni del trasporto Symfony Mailer (INV-4).

### Non fa

- Non accoda e non ritenta: e' pensata per le prove, dove l'errore va mostrato subito.
- Non sostituisce `SendRecordNotificationAction`, che resta il percorso (in coda) di produzione.

<a id="send-mailtrap-mail-action-b500f7349b"></a>

## SendMailtrapMailAction

Fonte `contracts/send-mailtrap-mail-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — SendMailtrapMailAction"
action: "Modules\\Notify\\Actions\\Mail\\SendMailtrapMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, raw, test]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/SendMailtrapMailAction.php`. Invio email **raw** (`Mail::raw`)
tramite il mailer/driver configurato (es. Mailtrap in sandbox).

### Input

- `string $to`: destinatario; deve essere non vuoto.
- `string $body`: corpo testuale (verificato `Assert::string`, non vuoto).
- `array<string, mixed> $vars`: chiavi stringa → proprieta' pubbliche (include `$from` se passato).
- `?string $from`: mittente (assegnato alla proprieta', non applicato al `Message`).

### Output

- `void`.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-MAILTRAP-INV-1 | Ogni invio ha subject fisso `'Test Email'`: non e' un template, e' un test/manuale. | — (non dimostrato) |
| NOTIFY-MAILTRAP-INV-2 | `$to` vuoto dentro la closure `Mail::raw` lancia `InvalidArgumentException` prima del send. | — (non dimostrato) |
| NOTIFY-MAILTRAP-INV-3 | `$body` deve essere stringa non vuota: `Assert::string` fallisce altrimenti. | — (non dimostrato) |

### Effetti collaterali

- `Mail::raw` → invio reale sul driver `mail.default` configurato (in test: Mailtrap/sandbox).

### Errori

- `InvalidArgumentException`: destinatario vuoto.
- `AssertionFailedException`: `$body` non stringa.
- Eccezioni del transport SMTP propagano.

### Non fa

- Non usa template ne' HTML: solo testo raw.
- Non imposta `From`: il mittente resta quello del mailer configurato.
- Non e' per produzione: e' lo strumento di verifica (cluster Filament `Test`).

<a id="try-duocircle-mail-action-3ffa7a299e"></a>

## TryDuocircleMailAction

Fonte `contracts/try-duocircle-mail-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TryDuocircleMailAction"
action: "Modules\\Notify\\Actions\\Mail\\Engines\\Duocircle\\TryDuocircleMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, duocircle, imap]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/Engines/Duocircle/TryDuocircleMailAction.php`. Engine di lettura
IMAP Duocircle via Webklex PHPIMAP: scarica i messaggi e li sposta in `INBOX.read`.

### Input

- `array<string, mixed> $vars`: chiavi stringa → proprieta' pubbliche (stessa convenzione
  di `SendMailAction`/`SendDuocircleMailAction`).

### Output

- `list<{subject: string, attachments: int, body: string, moved: bool}>`: una riga per
  messaggio, in ordine di scansione delle cartelle IMAP.

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TRYDUOCIRCLE-INV-1 | Ogni messaggio viene spostato in `INBOX.read` (`moved=true`): la lettura consuma la casella, non e' una preview. | — (non dimostrato) |
| NOTIFY-TRYDUOCIRCLE-INV-2 | `webklex/php-imap` assente → `Exception('Webklex PHPIMAP is not installed')`. | — (non dimostrato) |
| NOTIFY-TRYDUOCIRCLE-INV-3 | Ogni oggetto Webklex che non ha il tipo atteso (client, folders, query, message) → `UnexpectedValueException`, mai un `mixed` silenzioso. | — (non dimostrato) |
| NOTIFY-TRYDUOCIRCLE-INV-4 | La scansione copre **tutte** le cartelle dell'account `default`, non solo `INBOX`. | — (non dimostrato) |

### Effetti collaterali

- Connessione IMAP e `MOVE` dei messaggi verso `INBOX.read` sul server di posta.

### Errori

- `Exception`: libreria IMAP mancante.
- `UnexpectedValueException`: risposte Webklex non conforme alle attese.

### Non fa

- Non invia email.
- Non filtra per mittente/data: restituisce tutto.
- Non conserva il raw MIME: solo subject, numero allegati, body HTML e flag `moved`.

<a id="try-mail-action-6803a1d231"></a>

## TryMailAction

Fonte `contracts/try-mail-action.md` · stato accepted

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Contratto — TryMailAction"
action: "Modules\\Notify\\Actions\\Mail\\TryMailAction"
module: Notify
status: accepted
tags: [contract, action, notify, mail, engine, imap]
created: 2026-11-26
updated: 2026-11-26
~~~

</details>

Contratto di comportamento (regola: `Modules/Xot/docs/adr/rules/action-behavioral-contract.md`).
Sorgente: `app/Actions/Mail/TryMailAction.php`. Gemello di `SendMailAction` per gli engine
`Engines\{Driver}\Try{Driver}MailAction` (lettura IMAP dei messaggi).

### Input

- `string $to = ''`: filtri/variabili per l'engine.
- `?string $body`, `array<string, mixed> $vars`, `?string $from`, `string $driver = 'duocircle'`.
- Le chiavi stringa di `$vars` diventano proprieta' pubbliche dell'Action.

### Output

- `void` a livello di dispatcher: l'array dei messaggi letto e' prodotto dall'engine
  (`TryDuocircleMailAction::execute` ritorna `list<{subject, attachments, body, moved}>`).

### Invarianti

| ID | Regola | Group Pest |
|---|---|---|
| NOTIFY-TRYMAIL-INV-1 | Stessa derivazione del nome engine di `SendMailAction`, con prefisso `Try`. | — (non dimostrato) |
| NOTIFY-TRYMAIL-INV-2 | Engine mancante o senza `execute()` → `Assert::classExists` / `RuntimeException`. | — (non dimostrato) |
| NOTIFY-TRYMAIL-INV-3 | `TryDuocircleMailAction` muove ogni messaggio in `INBOX.read`: e' una lettura con side effect, non una sola consultazione. | — (non dimostrato) |

### Effetti collaterali

- Connessione IMAP via Webklex PHPIMAP e spostamento messaggi in `INBOX.read` (engine Duocircle).

### Errori

- `RuntimeException` se l'engine non esiste o non ha `execute()`.
- `Exception` se `webklex/php-imap` non e' installato; `UnexpectedValueException` se le API
  Webklex non rispondono coi tipi attesi.

### Non fa

- Non invia email: e' il lato di lettura/verifica.
- Non filtra i messaggi: ritorna tutto cio' che trova nelle cartelle.

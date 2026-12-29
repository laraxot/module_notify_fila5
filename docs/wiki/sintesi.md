---
created: 2026-12-24
title: "Notify in breve: decisioni, regole e contratti"
document_type: synthesis
module: Notify
status: active
updated: 2026-12-24
qmd: "notify sintesi decisioni regole contratti canali driver webhook configurazione"
issues:
  - "https://github.com/quaeris-tv/base_quaeris_fila5/issues/1290"
---

# Notify in breve

Da leggere per prima. Riassume ciò che vale oggi, controllato sul codice il 24 dicembre 2026.
I dettagli stanno nei contratti e negli ADR collegati. Se questa pagina e il codice divergono, vale il codice.

## Che cosa fa

Notify possiede l'invio: trova il modello di messaggio, lo compila, sceglie il canale, consegna e registra l'esito.
Gli altri moduli lo chiamano e non parlano con i fornitori ([ADR 0003](../adr/0003-notify-owns-delivery-contract.md)).
Non conosce i modelli di dominio di chi lo usa ([ADR 0001](../adr/0001-mail-delivery-outcomes-are-events.md)).

| Serve | Punto di ingresso |
|---|---|
| Notifica da modello, anche su più canali | `SendNotificationAction::handle()`: canali `mail` e `database` (per `sms` vedi le trappole) |
| Messaggio legato a un record | `SendRecordNotificationAction`, `SendRecordsNotificationAction` |
| Email da modello, subito e con l'errore vero | `SendMailTemplateNowAction` |
| SMS, WhatsApp, Telegram, push, Slack subito | le Action `Send…NowAction` del canale |

Come si riconosce un invio fallito:

- `SendNotificationAction` lancia un'eccezione se il modello non esiste. Se un canale non è utilizzabile lo scrive con
  `Log::error` e prosegue con gli altri. Il canale `database` scrive subito; le email vanno in coda, e il rifiuto del
  fornitore finisce nei job falliti.
- Le Action `Now` di email, push e Slack rilanciano l'errore del fornitore.
- WhatsApp e Telegram di solito non lanciano: restituiscono `success: false`. Chi chiama deve guardare quel valore.
- Agile Telecom non segnala i rifiuti: la risposta del fornitore non viene letta.

## Canali e fornitori

| Canale | Driver | Da dove viene il predefinito | Contratti |
|---|---|---|---|
| Email | `MailerEnum`: smtp, mailtrap, mailjet, mailgun, ses, postmark, resend, sendmail, log, custom-smtp | configurazione mail di Laravel | [mail](../contracts/mail.md) |
| SMS | `SmsDriverEnum`: smsfactor, netfun, twilio, nexmo, plivo, gammu, agiletelecom | `sms.default` (`SMS_DRIVER`) | [sms](../contracts/sms.md) |
| WhatsApp | `WhatsAppDriverEnum`: twilio, vonage, facebook, 360dialog, ycloud | `notify.whatsapp.default` | [whatsapp](../contracts/whats-app.md) |
| Telegram | `TelegramDriverEnum`: official, nutgram, botman | `notify.telegram.default`, mai `telegram.default` | [telegram](../contracts/telegram.md) |
| Push | Firebase | nessun driver alternativo reale | [push](../contracts/push.md) |

L'enum è l'unico elenco dei driver: un driver nuovo è un `case` con la sua Action, non una stringa in un form
([ADR 0006](../adr/0006-test-cluster-sends-synchronously-from-enums.md)).

## Regole

1. `env()` non compare fuori da `config/`; i segreti non diventano mai un'impostazione modificabile dal pannello
   ([ADR 0002](../adr/0002-notify-config-is-centralized.md)).
2. I nomi delle variabili dei fornitori sono quelli della loro documentazione ufficiale, per esempio `RESEND_API_KEY`.
   La diagnostica mostra i nomi mancanti, mai i valori ([ADR 0007](../adr/0007-mailer-env-names-from-official-docs.md)).
   La configurazione di Quaeris non è ancora allineata: vedi le trappole.
3. Un contratto si chiama `…Contract`, mai `…Interface` ([ADR 0005](../adr/0005-contracts-use-contract-suffix-not-interface.md)).
4. Ogni webhook rifiuta tutto finché il suo segreto non è configurato:

   | Rotta | Prova di autenticità | Rifiuto |
   |---|---|---|
   | `POST /api/inbound/{provider}/{token}` | token nel percorso, `MAIL_INBOUND_TOKEN` | 401 |
   | `POST /api/notify/mailjet/events/{token}` | token nel percorso, `MAILJET_WEBHOOK_TOKEN` | 401 |
   | `GET /api/webhooks/whatsapp/meta` | token di verifica, `notify.whatsapp.inbound.verify_token` | 403 |
   | `POST /api/webhooks/whatsapp/meta` | firma, `notify.whatsapp.drivers.facebook.app_secret` | 403 |
   | `POST /api/webhooks/whatsapp/ycloud` | firma, `notify.whatsapp.drivers.ycloud.webhook_secret` | 403 |
   | `POST /api/webhooks/email-ai/inbound` | firma, `notify.channel_inbox.email_inbound_secret` | 403 |

   Un contenuto che non si sa leggere riceve 422. Solo il gruppo `webhooks` ha un limite, 120 richieste al minuto.
   Superato il token, Mailjet riceve 200 anche per eventi sconosciuti: una serie di errori gli fa sospendere l'URL
   ([ADR 0004](../adr/0004-webhooks-authenticate-with-a-token-in-the-path.md)). L'ADR scarta la verifica della firma, che
   però i webhook più recenti usano: la scelta non è ancora registrata in un ADR.
5. Gli esiti delle email sono l'evento `MailDeliveryEventReceived`. Senza un listener nel progetto si perdono.
6. Una pagina di prova invia subito e mostra la risposta vera del fornitore, senza coda
   ([ADR 0006](../adr/0006-test-cluster-sends-synchronously-from-enums.md)).
7. I layout email devono reggere in Gmail, Outlook e Apple Mail; una versione nuova migliora la precedente
   Nei layout stagionali la sola variabile è `{{{ body }}}` ([ADR 0008](../adr/0008-seasonal-mail-layouts-are-email-safe.md), [ADR 0009](../adr/0009-new-mail-layout-versions-improve-not-reuse.md)).

## Dati

- I modelli usano la connessione `notify`. Fa eccezione `Notification`, che legge la tabella `notifications` sulla
  connessione `user`, la stessa della campanella ([contratto dello schema](concepts/notifications-database-contract.md)).
- La chiave di `notifications` è un UUID; titolo e messaggio stanno nella colonna `data`; canali e stato non vengono salvati.
- `notification_logs` segue gli stati di `NotificationLogStatusEnum`: pending, processing, sent, delivered, failed,
  opened, clicked ([decisione sulla migrazione](decisions/notification-logs-migration-consolidation.md)).
- I log vecchi si tolgono con `notify:cleanup-logs`, che di suo è spento (`cleanup_enabled`). Acceso, tiene 30 giorni e
  conserva sempre gli invii falliti.
- `notification_logs` lo riempie `WriteNotificationLogListener` dagli eventi degli invii: una riga per notifica e canale,
  aggiornata dai tentativi della coda. Contiene tipo e id del modello, mai recapiti, testi o messaggi d'errore dei
  fornitori (#1344). Un errore di scrittura non ferma l'invio. Restano fuori gli invii a un recapito senza modello
  (avvisi allo staff, OTP) e quelli che non passano dalle notifiche Laravel (pagine di prova, `Mail::raw`).
- Il gestore della riga arriva dal modello, se implementa `NotificationLogTenantContract` (in Quaeris `Contact`). Senza,
  la riga la vede solo il super-admin.
- Gli stati consegnata, aperta e cliccata non li scrive ancora nessuno: `MailDeliveryEventReceived` non tocca il registro.
- Dal pannello il registro `notification_logs` si legge soltanto, anche da super-admin (`get…AuthorizationResponse()` di
  `NotificationLogResource`).
- `notification_logs.channel` è una stringa libera: per l'etichetta usare `ChannelEnum::tryFrom()`, perché `from()` manda
  la scheda in errore 500 su un canale fuori dall'enum (`NotificationLogViewPageTest`).

## Trappole

- `SendSmsAction` lancia sempre `RuntimeException`: cerca motori che non esistono. Usare `SendSmsNowAction` o `SmsChannel`.
- APNs e WebPush sono simulati: rispondono `success: true` e scrivono solo un log. L'invio reale è `SendFirebasePushNowAction`.
- `SendPushToAllUsersAction` e `SendPushWithTargetingAction` non trovano mai destinatari: la ricerca dei token è vuota.
- Il motore `SendDuocircleMailAction` è incompiuto e termina con un'eccezione; `TryDuocircleMailAction` sposta
  in `INBOX.read` tutti i messaggi di tutte le cartelle.
- Il canale `sms` di `SendNotificationAction` non consegna: `GenericNotification` non ha un testo SMS e nessuno registra
  quel canale. Per un SMS usare `SendRecordNotificationAction` o `SendSmsNowAction`.
- `SendRecordNotificationAction` con WhatsApp non invia nulla: `RecordNotification` gestisce solo email e SMS.
- `MAIL_FALLBACK_TO` devia tutte le email verso un solo indirizzo. `SMS_FALLBACK_TO` vale solo per `RecordNotification`:
  `SendSmsNowAction` scrive al numero vero anche fuori produzione.
- Il file `config/notify.php` del modulo si legge con il prefisso doppio, `notify.notify.inbound_token`. Con la chiave
  sbagliata il valore è nullo e il webhook risponde 401 a tutti.
- `laravel/config/notify-env.php`, citato dall'ADR 0002, in Quaeris non esiste. Restano perciò vuoti i segreti dei webhook
  WhatsApp ed email, che rispondono sempre 403, e la chiave YCloud. Gli altri fornitori WhatsApp e Telegram leggono
  `services.*`: le voci stanno in `laravel/config/services.php`, le variabili `.env` sono quelle nominate dall'errore.
- Telegram e Slack portano il segreto nell'indirizzo, e Guzzle scrive l'indirizzo negli errori: va tolto prima di mostrarli.
- I due modi di scrivere un segnaposto non sono intercambiabili: `##chiave##` nei temi, `{{ chiave }}` nei modelli di email.

Molte invarianti dei contratti portano la dicitura «non dimostrato»: descrivono il codice, ma nessun test le prova.

## Dove cercare il resto

- [Contratti delle operazioni](../contracts/index.md) (mancano quelli di `ChannelInbox`) e [decisioni](../adr/index.md).
- [Story aperte](argomenti/storie-aperte.md) e [indice per argomento](index.md).
- Le pagine `reference/raccolta-*.md` sono materiale storico: note di lavoro, spesso superate o nate in altri progetti.
  Vanno usate per ricostruire un perché, non come regola.

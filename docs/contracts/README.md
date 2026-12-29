---
title: "Contratti del modulo Notify"
type: index
module: Notify
status: active
tags: [contracts, actions, interfaces, notify]
created: 2026-11-18
updated: 2026-12-08
qmd: "notify contracts readme azioni invarianti pest group notifiche invio"
---

# Contratti del modulo Notify

Cosa promette la superficie pubblica di Notify: le Action che scrivono dati, chiamano servizi esterni o hanno effetti collaterali,
e le interfacce (`app/Contracts`). In concreto: orchestrazione da template, webhook dei provider email (esiti Mailjet, posta
in arrivo), invio mail/SMS/push/Telegram/WhatsApp verso i gateway configurati, con dati personali dei destinatari (email,
telefono) e scrittura dello stato delle notifiche. Un contratto descrive una singola operazione pubblica e il suo comportamento
osservabile, inclusi errori e non-goals, senza trasformare ogni metodo interno in un contratto.
Regola e governance: `Modules/Xot/docs/adr/0012-behavioral-contract-governance.md` e
`Modules/Xot/docs/adr/0011-contract-docblock-reference.md`; standard: `Modules/Xot/docs/contracts/README.md`.

Ogni invariante ha un ID stabile; il test Pest corrispondente usa lo stesso ID come group. Le Action usano
`NOTIFY-<OPERAZIONE>-INV-<N>`; il formato breve `NOTIFY-INV-N` resta nella tabella di [index](index.md).
La classe implementatrice contiene `@contract docs/contracts/<file>.md` (e `@see`); contratto, codice e test cambiano nello stesso commit.
Con un group Pest si lancia `vendor/bin/pest Modules/Notify/tests --group=<ID>`; una cella «— (non dimostrato)» nella colonna
Group Pest del contratto è debito dichiarato.

Quando leggerli: prima di chiamare, modificare o imitare una di queste Action, e prima di aggiungere un fornitore o un canale.
Le interfacce di `app/Contracts` (SMS, Telegram, WhatsApp, push) non hanno ancora un documento qui.

## File per dominio

- [Contratti: mail](mail.md): 11 contratti
- [Contratti: notify theme](notify-theme.md): 2 contratti
- [Contratti: operazioni generali](operazioni-generali.md): 14 contratti
- [Contratti: push](push.md): 11 contratti
- [Contratti: sms](sms.md): 13 contratti
- [Contratti: telegram](telegram.md): 4 contratti
- [Contratti: whats app](whats-app.md): 5 contratti

## Contratto di comportamento di un'Action

Le Action sono riunite in un file per dominio, `type: contract-group`, con una sezione per Action: nei metadati della sezione c'è `action: <FQCN>` e i sei titoli sono di terzo livello. Un contratto può anche restare da solo, nome in kebab-case della classe (`create-ticket-action.md`), frontmatter `type: contract` e
`action: <FQCN>` (es. `Modules\Notify\Actions\...`), e queste sei sezioni nell'ordine:

```markdown
## Input
## Output
## Invarianti
## Effetti collaterali
## Errori
## Non fa
```

Il docblock dell'Action rimanda al file con il marker `@contract docs/contracts/<file>.md`, quello verificato dai test; la
riga legacy `Contratto di comportamento: docs/contracts/<file>.md` può restare. Chi cambia il comportamento aggiorna il
contratto nello stesso commit.

## Contratti

54 contratti, uno per Action referenziata da un docblock `@contract`. L'inventario completo con classe e invarianti
e' in [index.md](index.md). Riepilogo per area:

- **Orchestrazione e template** (11): `SendNotificationAction`, `SendNotificationToRecipientAction`, `NotificationManager`,
  `SendRecordNotificationAction`, `SendRecordsNotificationAction`, `SendAppointmentNotificationAction` (stub),
  `RenderNotificationTemplateStringAction`, `BuildMailMessageAction`, `DetermineSeasonalContentViewPathAction`,
  `NotifyTheme\Get`, `NotifyTheme\Attachment\Pdf`.
- **Mail** (11): [`HandleMailjetEventsAction`](mail.md#handle-mailjet-events-action-8817a91d39), `ProcessInboundMailAction`, `SendMailAction`, `TryMailAction`,
  `SendMailtrapMailAction`, `GetMailLayoutAction`, `CheckMailDnsAction`, `CreateMailjetTransportAction`,
  `SendDuocircleMailAction` (WIP), `TryDuocircleMailAction` (IMAP), `SmtpMailSendAction` (tombstone).
- **SMS** (15): dispatcher `SendSmsAction`, `FormatSmsMessageAction`, due `NormalizePhoneNumberAction`,
  provider Agile Telecom (alias + v1 + v2), Gammu, Netfun (due varianti), Esendex, Nexmo, Plivo, SMSFactor, Twilio.
- **Push** (10): `SendPushToAllUsers`/`ToDevice`/`ToDevices`/`ToPlatform`/`ToTopic`, `SendPushWithTargeting`
  (stub) e `SendPushWithTemplate`, `Schedule`/`SendScheduledPushNotification`, `LogSimulatedPushDelivery`.
- **Telegram** (3): `SendOfficialTelegramAction`, `SendBotmanTelegramAction`, `SendNutgramTelegramAction`.
- **WhatsApp** (4): `Send360dialogWhatsAppAction`, `SendFacebookWhatsAppAction`, `SendTwilioWhatsAppAction`,
  `SendVonageWhatsAppAction`.
- **Note**: [modelwithstatuscontract.md](modelwithstatuscontract.md) — rinvio all'interfaccia di Xot
  `Modules\Xot\Contracts\ModelWithStatusContract`; `type: note`, non un contratto di comportamento.
- **Note sui trait** (non sono contratti di Action): [generic-notification-traits](generic-notification-traits.md),
  [has-notification-rate-limiting](has-notification-rate-limiting.md), [has-notification-tracking](has-notification-tracking.md),
  [has-tenant-notifications](has-tenant-notifications.md).

## Stato di copertura

Contratti: 54 (uno per Action di `app/Actions` referenziata da un docblock `@contract`). Invarianti: 215, dimostrate da un test `->group('<ID>')`: 45 (alcune solo in parte, con «Limite noto» nella regola). Le altre 170 portano «— (non dimostrato)» nella colonna Group Pest.

Prima del 2026-11-26 la colonna si chiamava «Verifica» e citava un file di test anche quando quel test controllava solo la struttura della classe (reflection: trait, namespace, firma); quei test non provano le regole, perciò le righe sono tornate «non dimostrato» e sono segnate con † nel Backlog test.

## Backlog contract

Nessuna Action di `app/Actions` è senza contratto. Restano fuori, perché non sono Action, queste classi che inviano comunicazioni:

- `app/Channels/SmsChannel.php`, `TelegramChannel.php`, `WhatsAppChannel.php`, `NetfunChannel.php`: canali Laravel che chiamano le Action dei fornitori.
- `app/Filament/Actions/SendRecordsNotificationBulkAction.php`: azione Filament che delega a `SendRecordsNotificationAction` (contratto già presente).
- Le interfacce di `app/Contracts` (SMS, Telegram, WhatsApp, push) non hanno un documento.

## Backlog test

Invarianti senza test con group (da scrivere, o da annotare con `->group('<ID>')` quando un test esistente le prova davvero). † = il contratto citava un test solo strutturale.

- [build-mail-message-action](operazioni-generali.md#build-mail-message-action-0c85ddd87f): `NOTIFY-MAILMSG-INV-1` †, `NOTIFY-MAILMSG-INV-2` †, `NOTIFY-MAILMSG-INV-3` †, `NOTIFY-MAILMSG-INV-4`, `NOTIFY-MAILMSG-INV-5`
- [check-mail-dns-action](mail.md#check-mail-dns-action-3b870a3f59): `NOTIFY-DNS-INV-4`
- [create-mailjet-transport-action](mail.md#create-mailjet-transport-action-47dde8cbd7): `NOTIFY-MAILJET-TR-INV-4` †
- [determine-seasonal-content-view-path-action](operazioni-generali.md#determine-seasonal-content-view-path-action-433b8c8bdc): `NOTIFY-SEASON-INV-1` †, `NOTIFY-SEASON-INV-2` †, `NOTIFY-SEASON-INV-3` †, `NOTIFY-SEASON-INV-4` †, `NOTIFY-SEASON-INV-5`
- [esendex-send-action](operazioni-generali.md#esendex-send-action-f4ebdc8b26): `NOTIFY-ESENDEX-INV-1` †, `NOTIFY-ESENDEX-INV-2` †, `NOTIFY-ESENDEX-INV-3` †, `NOTIFY-ESENDEX-INV-4`
- [format-sms-message-action](sms.md#format-sms-message-action-50edeca255): `NOTIFY-FORMAT-INV-2` †, `NOTIFY-FORMAT-INV-4`
- [get-mail-layout-action](mail.md#get-mail-layout-action-20c938f78b): `NOTIFY-LAYOUT-INV-1` †, `NOTIFY-LAYOUT-INV-2`, `NOTIFY-LAYOUT-INV-3`
- [log-simulated-push-delivery-action](push.md#log-simulated-push-delivery-action-1520f3052e): `NOTIFY-SIMPUSH-INV-2`, `NOTIFY-SIMPUSH-INV-3`
- [netfun-send-action](operazioni-generali.md#netfun-send-action-ac627fd5c6): `NOTIFY-NETFUN-INV-1` †, `NOTIFY-NETFUN-INV-2` †, `NOTIFY-NETFUN-INV-3` †, `NOTIFY-NETFUN-INV-4`
- [normalize-phone-number-action](operazioni-generali.md#normalize-phone-number-action-588653f429): `NOTIFY-NORMPHONE-INV-1` †, `NOTIFY-NORMPHONE-INV-2` †, `NOTIFY-NORMPHONE-INV-3` †, `NOTIFY-NORMPHONE-INV-4`
- [notification-manager](operazioni-generali.md#notification-manager-3fc72d1c2a): `NOTIFY-MANAGER-INV-1` †, `NOTIFY-MANAGER-INV-2`, `NOTIFY-MANAGER-INV-3`, `NOTIFY-MANAGER-INV-4`
- [notify-theme-attachment-pdf](notify-theme.md#notify-theme-attachment-pdf-d36cdbae21): `NOTIFY-THEME-PDF-INV-1` †, `NOTIFY-THEME-PDF-INV-2`, `NOTIFY-THEME-PDF-INV-3`, `NOTIFY-THEME-PDF-INV-4`
- [notify-theme-get](notify-theme.md#notify-theme-get-95f90ee0d5): `NOTIFY-THEME-INV-1` †, `NOTIFY-THEME-INV-2` †, `NOTIFY-THEME-INV-3` †, `NOTIFY-THEME-INV-4`, `NOTIFY-THEME-INV-5`
- [process-inbound-mail-action](mail.md#process-inbound-mail-action-364469f561): `NOTIFY-INBOUND-INV-3`, `NOTIFY-INBOUND-INV-4`
- [render-notification-template-string-action](operazioni-generali.md#render-notification-template-string-action-9f85d2dbbd): `NOTIFY-TPL-INV-6`
- [schedule-push-notification-action](push.md#schedule-push-notification-action-57b177ece6): `NOTIFY-PUSHSCHED-INV-1` †, `NOTIFY-PUSHSCHED-INV-2` †, `NOTIFY-PUSHSCHED-INV-3`
- [send-360dialog-whatsapp-action](whats-app.md#send-360dialog-whatsapp-action-f92f206a5a): `NOTIFY-WA360-INV-1` †, `NOTIFY-WA360-INV-2` †, `NOTIFY-WA360-INV-3`, `NOTIFY-WA360-INV-4` †
- [send-agiletelecom-sms-action](sms.md#send-agiletelecom-sms-action-dd809df23b): `NOTIFY-AGILE-INV-1` †, `NOTIFY-AGILE-INV-2` †, `NOTIFY-AGILE-INV-3`
- [send-agiletelecom-sms-v1-action](sms.md#send-agiletelecom-sms-v1-action-a925fda080): `NOTIFY-AGILEV1-INV-1` †, `NOTIFY-AGILEV1-INV-2` †, `NOTIFY-AGILEV1-INV-3` †, `NOTIFY-AGILEV1-INV-4`
- [send-agiletelecom-sms-v2-action](sms.md#send-agiletelecom-sms-v2-action-5f3471c91e): `NOTIFY-AGILEV2-INV-1` †, `NOTIFY-AGILEV2-INV-2` †, `NOTIFY-AGILEV2-INV-3` †, `NOTIFY-AGILEV2-INV-4`
- [send-appointment-notification-action](operazioni-generali.md#send-appointment-notification-action-359cd1b1bd): `NOTIFY-APPT-INV-2`, `NOTIFY-APPT-INV-3`
- [send-botman-telegram-action](telegram.md#send-botman-telegram-action-cebee1e3e7): `NOTIFY-TGBOT-INV-1` †, `NOTIFY-TGBOT-INV-2` †, `NOTIFY-TGBOT-INV-3`, `NOTIFY-TGBOT-INV-4`
- [send-duocircle-mail-action](mail.md#send-duocircle-mail-action-dd9c5409e5): `NOTIFY-DUOCIRCLE-INV-1` †, `NOTIFY-DUOCIRCLE-INV-2`
- [send-facebook-whatsapp-action](whats-app.md#send-facebook-whatsapp-action-46ad7fd547): `NOTIFY-WAFB-INV-1` †, `NOTIFY-WAFB-INV-2` †, `NOTIFY-WAFB-INV-3`, `NOTIFY-WAFB-INV-4` †
- [send-gammu-sms-action](sms.md#send-gammu-sms-action-a2724470b5): `NOTIFY-GAMMU-INV-1` †, `NOTIFY-GAMMU-INV-2` †, `NOTIFY-GAMMU-INV-3` †, `NOTIFY-GAMMU-INV-4`, `NOTIFY-GAMMU-INV-5`
- [send-mail-action](mail.md#send-mail-action-63333b0d15): `NOTIFY-MAIL-INV-1`, `NOTIFY-MAIL-INV-2`, `NOTIFY-MAIL-INV-3`
- [send-mailtrap-mail-action](mail.md#send-mailtrap-mail-action-b500f7349b): `NOTIFY-MAILTRAP-INV-1`, `NOTIFY-MAILTRAP-INV-2`, `NOTIFY-MAILTRAP-INV-3`
- [send-mail-template-now-action](mail.md#send-mail-template-now-action-0ae8366101): `NOTIFY-MAILNOW-INV-1`…`NOTIFY-MAILNOW-INV-7`
- [send-sms-now-action](sms.md#send-sms-now-action-1de64ceca7): `NOTIFY-SMSNOW-INV-1`…`NOTIFY-SMSNOW-INV-4`
- [send-telegram-now-action](telegram.md#send-telegram-now-action-a4913cf214): `SendTelegramNowAction`, invio sincrono dal cluster Test
- [send-whats-app-now-action](whats-app.md#send-whats-app-now-action-fee920f2f1): `SendWhatsAppNowAction`, invio sincrono dal cluster Test
- [send-slack-now-action](operazioni-generali.md#send-slack-now-action-5f2db61290): `SendSlackNowAction`, invio sincrono dal cluster Test
- [send-firebase-push-now-action](push.md#send-firebase-push-now-action-067c03417a): `SendFirebasePushNowAction`, invio sincrono dal cluster Test
- [send-netfun-sms-action](sms.md#send-netfun-sms-action-df4eb3e2a7): `NOTIFY-NETFUNSMS-INV-1` †, `NOTIFY-NETFUNSMS-INV-2` †, `NOTIFY-NETFUNSMS-INV-3` †, `NOTIFY-NETFUNSMS-INV-5`
- [send-nexmo-sms-action](sms.md#send-nexmo-sms-action-5268de3890): `NOTIFY-NEXMO-INV-1` †, `NOTIFY-NEXMO-INV-2` †, `NOTIFY-NEXMO-INV-3` †, `NOTIFY-NEXMO-INV-4`
- [send-notification-action](operazioni-generali.md#send-notification-action-e9fe2738ed): `NOTIFY-SEND-INV-2`, `NOTIFY-SEND-INV-3`, `NOTIFY-SEND-INV-4`, `NOTIFY-SEND-INV-5`
- [send-notification-to-recipient-action](operazioni-generali.md#send-notification-to-recipient-action-ec2fe8628d): `NOTIFY-RECIPIENT-INV-4`
- [send-nutgram-telegram-action](telegram.md#send-nutgram-telegram-action-b6a3ab6821): `NOTIFY-TGNUT-INV-1` †, `NOTIFY-TGNUT-INV-2` †, `NOTIFY-TGNUT-INV-3`, `NOTIFY-TGNUT-INV-4`
- [send-official-telegram-action](telegram.md#send-official-telegram-action-9e6b2c1911): `NOTIFY-TG-INV-1` †, `NOTIFY-TG-INV-2` †, `NOTIFY-TG-INV-3` †, `NOTIFY-TG-INV-4` †, `NOTIFY-TG-INV-5`, `NOTIFY-TG-INV-6` †
- [send-plivo-sms-action](sms.md#send-plivo-sms-action-153a32db16): `NOTIFY-PLIVO-INV-1` †, `NOTIFY-PLIVO-INV-2` †, `NOTIFY-PLIVO-INV-3` †, `NOTIFY-PLIVO-INV-4`
- [send-push-to-all-users-action](push.md#send-push-to-all-users-action-c68e4386af): `NOTIFY-PUSHALL-INV-2`, `NOTIFY-PUSHALL-INV-3`
- [send-push-to-device-action](push.md#send-push-to-device-action-cc096a25bf): `NOTIFY-PUSHDEV-INV-2` †
- [send-push-to-devices-action](push.md#send-push-to-devices-action-6138c4dc9e): `NOTIFY-PUSHBATCH-INV-1` †, `NOTIFY-PUSHBATCH-INV-2` †, `NOTIFY-PUSHBATCH-INV-3`, `NOTIFY-PUSHBATCH-INV-4`
- [send-push-to-platform-action](push.md#send-push-to-platform-action-7c951827b5): `NOTIFY-PUSHPLAT-INV-1` †, `NOTIFY-PUSHPLAT-INV-2` †, `NOTIFY-PUSHPLAT-INV-4`
- [send-push-to-topic-action](push.md#send-push-to-topic-action-9f2a3f7fe4): `NOTIFY-PUSHTOPIC-INV-1` †, `NOTIFY-PUSHTOPIC-INV-2` †, `NOTIFY-PUSHTOPIC-INV-4`
- [send-push-with-targeting-action](push.md#send-push-with-targeting-action-8d6faeebfe): `NOTIFY-PUSHTGT-INV-3`
- [send-push-with-template-action](push.md#send-push-with-template-action-73e34cd9f7): `NOTIFY-PUSHTPL-INV-2` †, `NOTIFY-PUSHTPL-INV-3`, `NOTIFY-PUSHTPL-INV-4`
- [send-record-notification-action](operazioni-generali.md#send-record-notification-action-51561ec436): `NOTIFY-RECORD-INV-2`, `NOTIFY-RECORD-INV-4`
- [send-records-notification-action](operazioni-generali.md#send-records-notification-action-8d420014f6): `NOTIFY-BULK-INV-5`
- [send-scheduled-push-notification-action](push.md#send-scheduled-push-notification-action-715974b44b): `NOTIFY-SCHEDSEND-INV-1` †, `NOTIFY-SCHEDSEND-INV-2` †, `NOTIFY-SCHEDSEND-INV-3` †, `NOTIFY-SCHEDSEND-INV-4`, `NOTIFY-SCHEDSEND-INV-5`
- [send-sms-action](sms.md#send-sms-action-5e06528ce4): `NOTIFY-SMSDISP-INV-2` †, `NOTIFY-SMSDISP-INV-3` †, `NOTIFY-SMSDISP-INV-4`
- [send-sms-factor-sms-action](sms.md#send-sms-factor-sms-action-3d77e60172): `NOTIFY-SMSFACTOR-INV-1` †, `NOTIFY-SMSFACTOR-INV-2` †, `NOTIFY-SMSFACTOR-INV-3` †, `NOTIFY-SMSFACTOR-INV-4`
- [send-twilio-sms-action](sms.md#send-twilio-sms-action-e6c0429560): `NOTIFY-TWILIO-INV-1` †, `NOTIFY-TWILIO-INV-2` †, `NOTIFY-TWILIO-INV-3` †, `NOTIFY-TWILIO-INV-4`
- [send-twilio-whatsapp-action](whats-app.md#send-twilio-whatsapp-action-92a1f5eb63): `NOTIFY-WATW-INV-1` †, `NOTIFY-WATW-INV-2` †, `NOTIFY-WATW-INV-3` †, `NOTIFY-WATW-INV-4`
- [send-vonage-whatsapp-action](whats-app.md#send-vonage-whatsapp-action-a2f9c186a8): `NOTIFY-WAVON-INV-1` †, `NOTIFY-WAVON-INV-2` †, `NOTIFY-WAVON-INV-3` †, `NOTIFY-WAVON-INV-4`
- [sms-normalize-phone-number-action](sms.md#sms-normalize-phone-number-action-c021a3936f): `NOTIFY-SMSNORM-INV-3` †, `NOTIFY-SMSNORM-INV-5`
- [smtp-mail-send-action](operazioni-generali.md#smtp-mail-send-action-94aca4b5ef): `NOTIFY-SMTP-INV-1`, `NOTIFY-SMTP-INV-2`
- [try-duocircle-mail-action](mail.md#try-duocircle-mail-action-3ffa7a299e): `NOTIFY-TRYDUOCIRCLE-INV-1`, `NOTIFY-TRYDUOCIRCLE-INV-2`, `NOTIFY-TRYDUOCIRCLE-INV-3`, `NOTIFY-TRYDUOCIRCLE-INV-4`
- [try-mail-action](mail.md#try-mail-action-6803a1d231): `NOTIFY-TRYMAIL-INV-1`, `NOTIFY-TRYMAIL-INV-2`, `NOTIFY-TRYMAIL-INV-3`

## Indice e template

- [index.md](index.md) — inventario dei file di contratto, con operazione, classe e invarianti.
- [Template di contratto](_template.md) — scheletro con le sei sezioni e la tabella degli invarianti, da copiare per una nuova Action.

<!-- harness:owner-map:v1 -->

## Harness: ownership, evidenza e recupero (2026-11-27)

Owner: **Modules/Notify** (repository Git `module_notify_fila5`, potenzialmente indipendente). I contratti restano accanto alle Action, interfacce o superfici di questo package: root e Xot definiscono lo standard, non copiano le promesse. Il formato dei contratti è quello descritto sopra. Ogni ID di invariante è stabile e punta a un `->group('<ID>')` Pest effettivo, oppure è segnato `non dimostrata`; senza classe PHP non si inventano Action o contratti. Ogni promessa nuova richiede riscontro nel codice owner e prova Pest o browser. Un contratto comportamentale esplicita **Input, Output, Invarianti, Effetti collaterali, Errori, Non fa**.

Riferimenti: [decisione harness del progetto](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [esecuzione dell'harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/.harness/README.md) · [Xot ADR 0018, harness](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot ADR 0012, governance dei contratti](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [standard di authoring Xot](https://github.com/laraxot/module_xot_fila5/blob/dev/docs/contracts/contract-authoring-standard.md) · [issue #95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [ADR del package](../adr/README.md) · [ownership root](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/adr/0001-harness-minimo-e-ownership.md) · [runbook ECC/Second Brain](https://github.com/laraxot/base_ptvx_fila5/blob/dev/docs/harness/README.md) · [rollout #15](https://github.com/laraxot/base_ptvx_fila5/issues/15).

- **BMAD**: la Story dell'owner è il Task Contract; prima di cambiare una decisione o una promessa fissa `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi.
- **Verifica**: `php .harness/bin/verify` dalla root controlla solo la struttura; la prova funzionale (Pest dell'owner, browser E2E) è separata. Senza group Pest o con suite non eseguita lo stato è **NON DIMOSTRATO**, mai PASS presunto.
- **ECC**: un indice con marker di merge è invalido; citare una suite non significa averla eseguita (`pass`, `fail`, `non eseguito`).
- **Second Brain**: QMD/Graphify e `.harness/memory/{facts,lessons}.md` sono puntatori a evidenza datata, non copie dei contratti.

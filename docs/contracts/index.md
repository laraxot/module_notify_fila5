---
title: "INDEX — Notify"
type: index
status: active
module: Notify
created: 2026-11-26
updated: 2026-12-24
qmd: "notify index contracts"
---

<!-- File: docs/contracts/index.md · inventario dei contratti comportamentali di Notify. -->

# Indice dei contratti — Notify

Elenco operativo delle operazioni coperte da un contratto in `docs/contracts/`. Formato e
regole: [README.md](README.md); template: [_template.md](_template.md). Le invarianti hanno
ID `NOTIFY-<AREA>-INV-N`; i gruppi Pest esistono per 45 invarianti su 215
(vedi «Stato di copertura» e «Backlog test» in [README](README.md)); il resto e' debito dichiarato.

## Orchestrazione e template

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Invio da template multi-canale | [send-notification-action](operazioni-generali.md#send-notification-action-e9fe2738ed) | `Actions\SendNotificationAction` | NOTIFY-SEND-INV-1..5 |
| Invio a email arbitraria | [send-notification-to-recipient-action](operazioni-generali.md#send-notification-to-recipient-action-ec2fe8628d) | `Actions\SendNotificationToRecipientAction` | NOTIFY-RECIPIENT-INV-1..4 |
| Facade orchestrazione | [notification-manager](operazioni-generali.md#notification-manager-3fc72d1c2a) | `Actions\NotificationManager` | NOTIFY-MANAGER-INV-1..4 |
| Notifica a un record | [send-record-notification-action](operazioni-generali.md#send-record-notification-action-51561ec436) | `Actions\SendRecordNotificationAction` | NOTIFY-RECORD-INV-1..4 |
| Notifica bulk a record | [send-records-notification-action](operazioni-generali.md#send-records-notification-action-8d420014f6) | `Actions\SendRecordsNotificationAction` | NOTIFY-BULK-INV-1..5 |
| Notifica appuntamento (stub) | [send-appointment-notification-action](operazioni-generali.md#send-appointment-notification-action-359cd1b1bd) | `Actions\SendAppointmentNotificationAction` | NOTIFY-APPT-INV-1..3 |
| Substitution placeholder | [render-notification-template-string-action](operazioni-generali.md#render-notification-template-string-action-9f85d2dbbd) | `Actions\RenderNotificationTemplateStringAction` | NOTIFY-TPL-INV-1..6 |

## Mail

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Webhook esiti Mailjet | [handle-mailjet-events-action](mail.md#handle-mailjet-events-action-8817a91d39) | `Actions\Mail\Mailjet\HandleMailjetEventsAction` | NOTIFY-MAILJET-INV-1..4 |
| Webhook posta in arrivo | [process-inbound-mail-action](mail.md#process-inbound-mail-action-364469f561) | `Actions\Mail\ProcessInboundMailAction` | NOTIFY-INBOUND-INV-1..4 |
| Invio via engine | [send-mail-action](mail.md#send-mail-action-63333b0d15) | `Actions\Mail\SendMailAction` | NOTIFY-MAIL-INV-1..3 |
| Lettura via engine | [try-mail-action](mail.md#try-mail-action-6803a1d231) | `Actions\Mail\TryMailAction` | NOTIFY-TRYMAIL-INV-1..3 |
| Invio raw (test) | [send-mailtrap-mail-action](mail.md#send-mailtrap-mail-action-b500f7349b) | `Actions\Mail\SendMailtrapMailAction` | NOTIFY-MAILTRAP-INV-1..3 |
| Layout stagionale tema | [get-mail-layout-action](mail.md#get-mail-layout-action-20c938f78b) | `Actions\Mail\GetMailLayoutAction` | NOTIFY-LAYOUT-INV-1..3 |
| Verifica DNS provider | [check-mail-dns-action](mail.md#check-mail-dns-action-3b870a3f59) | `Actions\Mail\CheckMailDnsAction` | NOTIFY-DNS-INV-1..4 |
| Transport Mailjet | [create-mailjet-transport-action](mail.md#create-mailjet-transport-action-47dde8cbd7) | `Actions\Mail\Mailjet\CreateMailjetTransportAction` | NOTIFY-MAILJET-TR-INV-1..4 |
| Engine Duocircle send (WIP) | [send-duocircle-mail-action](mail.md#send-duocircle-mail-action-dd9c5409e5) | `Actions\Mail\Engines\Duocircle\SendDuocircleMailAction` | NOTIFY-DUOCIRCLE-INV-1..2 |
| Engine Duocircle try (IMAP) | [try-duocircle-mail-action](mail.md#try-duocircle-mail-action-3ffa7a299e) | `Actions\Mail\Engines\Duocircle\TryDuocircleMailAction` | NOTIFY-TRYDUOCIRCLE-INV-1..4 |
| SMTP tombstone | [smtp-mail-send-action](operazioni-generali.md#smtp-mail-send-action-94aca4b5ef) | `Actions\SmtpMailSendAction` | NOTIFY-SMTP-INV-1..2 |
| Build MailMessage da tema | [build-mail-message-action](operazioni-generali.md#build-mail-message-action-0c85ddd87f) | `Actions\BuildMailMessageAction` | NOTIFY-MAILMSG-INV-1..5 |
| View stagionale | [determine-seasonal-content-view-path-action](operazioni-generali.md#determine-seasonal-content-view-path-action-433b8c8bdc) | `Actions\DetermineSeasonalContentViewPathAction` | NOTIFY-SEASON-INV-1..5 |
| Risoluzione tema | [notify-theme-get](notify-theme.md#notify-theme-get-95f90ee0d5) | `Actions\NotifyTheme\Get` | NOTIFY-THEME-INV-1..5 |
| Allegato PDF tema | [notify-theme-attachment-pdf](notify-theme.md#notify-theme-attachment-pdf-d36cdbae21) | `Actions\NotifyTheme\Attachment\Pdf` | NOTIFY-THEME-PDF-INV-1..4 |

## SMS

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Dispatcher legacy engine | [send-sms-action](sms.md#send-sms-action-5e06528ce4) | `Actions\SMS\SendSmsAction` | NOTIFY-SMSDISP-INV-1..4 |
| Formattazione/conteggio | [format-sms-message-action](sms.md#format-sms-message-action-50edeca255) | `Actions\SMS\FormatSmsMessageAction` | NOTIFY-FORMAT-INV-1..4 |
| Normalizzazione (SMS) | [sms-normalize-phone-number-action](sms.md#sms-normalize-phone-number-action-c021a3936f) | `Actions\SMS\NormalizePhoneNumberAction` | NOTIFY-SMSNORM-INV-1..5 |
| Normalizzazione (generale) | [normalize-phone-number-action](operazioni-generali.md#normalize-phone-number-action-588653f429) | `Actions\NormalizePhoneNumberAction` | NOTIFY-NORMPHONE-INV-1..4 |
| Agile Telecom (alias) | [send-agiletelecom-sms-action](sms.md#send-agiletelecom-sms-action-dd809df23b) | `Actions\SMS\SendAgiletelecomSMSAction` | NOTIFY-AGILE-INV-1..3 |
| Agile Telecom v1 | [send-agiletelecom-sms-v1-action](sms.md#send-agiletelecom-sms-v1-action-a925fda080) | `Actions\SMS\SendAgiletelecomSMSv1Action` | NOTIFY-AGILEV1-INV-1..4 |
| Agile Telecom v2 | [send-agiletelecom-sms-v2-action](sms.md#send-agiletelecom-sms-v2-action-5f3471c91e) | `Actions\SMS\SendAgiletelecomSMSv2Action` | NOTIFY-AGILEV2-INV-1..4 |
| Gammu (SIM locale) | [send-gammu-sms-action](sms.md#send-gammu-sms-action-a2724470b5) | `Actions\SMS\SendGammuSMSAction` | NOTIFY-GAMMU-INV-1..5 |
| Netfun (SMS) | [send-netfun-sms-action](sms.md#send-netfun-sms-action-df4eb3e2a7) | `Actions\SMS\SendNetfunSMSAction` | NOTIFY-NETFUNSMS-INV-1..5 |
| Netfun (Actions/) | [netfun-send-action](operazioni-generali.md#netfun-send-action-ac627fd5c6) | `Actions\NetfunSendAction` | NOTIFY-NETFUN-INV-1..4 |
| Esendex | [esendex-send-action](operazioni-generali.md#esendex-send-action-f4ebdc8b26) | `Actions\EsendexSendAction` | NOTIFY-ESENDEX-INV-1..4 |
| Nexmo | [send-nexmo-sms-action](sms.md#send-nexmo-sms-action-5268de3890) | `Actions\SMS\SendNexmoSMSAction` | NOTIFY-NEXMO-INV-1..4 |
| Plivo | [send-plivo-sms-action](sms.md#send-plivo-sms-action-153a32db16) | `Actions\SMS\SendPlivoSMSAction` | NOTIFY-PLIVO-INV-1..4 |
| SMSFactor | [send-sms-factor-sms-action](sms.md#send-sms-factor-sms-action-3d77e60172) | `Actions\SMS\SendSmsFactorSMSAction` | NOTIFY-SMSFACTOR-INV-1..4 |
| Twilio SMS | [send-twilio-sms-action](sms.md#send-twilio-sms-action-e6c0429560) | `Actions\SMS\SendTwilioSMSAction` | NOTIFY-TWILIO-INV-1..4 |

## Push

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Tutti i token (stub) | [send-push-to-all-users-action](push.md#send-push-to-all-users-action-c68e4386af) | `Actions\Push\SendPushToAllUsersAction` | NOTIFY-PUSHALL-INV-1..3 |
| Singolo token | [send-push-to-device-action](push.md#send-push-to-device-action-cc096a25bf) | `Actions\Push\SendPushToDeviceAction` | NOTIFY-PUSHDEV-INV-1..3 |
| Batch token | [send-push-to-devices-action](push.md#send-push-to-devices-action-6138c4dc9e) | `Actions\Push\SendPushToDevicesAction` | NOTIFY-PUSHBATCH-INV-1..4 |
| Piattaforma | [send-push-to-platform-action](push.md#send-push-to-platform-action-7c951827b5) | `Actions\Push\SendPushToPlatformAction` | NOTIFY-PUSHPLAT-INV-1..5 |
| Topic | [send-push-to-topic-action](push.md#send-push-to-topic-action-9f2a3f7fe4) | `Actions\Push\SendPushToTopicAction` | NOTIFY-PUSHTOPIC-INV-1..4 |
| Targeting (stub) | [send-push-with-targeting-action](push.md#send-push-with-targeting-action-8d6faeebfe) | `Actions\Push\SendPushWithTargetingAction` | NOTIFY-PUSHTGT-INV-1..3 |
| Template | [send-push-with-template-action](push.md#send-push-with-template-action-73e34cd9f7) | `Actions\Push\SendPushWithTemplateAction` | NOTIFY-PUSHTPL-INV-1..4 |
| Scheduling | [schedule-push-notification-action](push.md#schedule-push-notification-action-57b177ece6) | `Actions\Push\SchedulePushNotificationAction` | NOTIFY-PUSHSCHED-INV-1..3 |
| Esecuzione schedulata | [send-scheduled-push-notification-action](push.md#send-scheduled-push-notification-action-715974b44b) | `Actions\Push\SendScheduledPushNotificationAction` | NOTIFY-SCHEDSEND-INV-1..5 |
| Consegna simulata | [log-simulated-push-delivery-action](push.md#log-simulated-push-delivery-action-1520f3052e) | `Actions\Push\LogSimulatedPushDeliveryAction` | NOTIFY-SIMPUSH-INV-1..3 |

## Telegram

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| Bot API ufficiale | [send-official-telegram-action](telegram.md#send-official-telegram-action-9e6b2c1911) | `Actions\Telegram\SendOfficialTelegramAction` | NOTIFY-TG-INV-1..6 |
| Botman (REST) | [send-botman-telegram-action](telegram.md#send-botman-telegram-action-cebee1e3e7) | `Actions\Telegram\SendBotmanTelegramAction` | NOTIFY-TGBOT-INV-1..4 |
| Nutgram (REST) | [send-nutgram-telegram-action](telegram.md#send-nutgram-telegram-action-b6a3ab6821) | `Actions\Telegram\SendNutgramTelegramAction` | NOTIFY-TGNUT-INV-1..4 |

## WhatsApp

| Operazione | Contratto | Classe | Invarianti |
|---|---|---|---|
| 360dialog | [send-360dialog-whatsapp-action](whats-app.md#send-360dialog-whatsapp-action-f92f206a5a) | `Actions\WhatsApp\Send360dialogWhatsAppAction` | NOTIFY-WA360-INV-1..4 |
| Facebook/Meta | [send-facebook-whatsapp-action](whats-app.md#send-facebook-whatsapp-action-46ad7fd547) | `Actions\WhatsApp\SendFacebookWhatsAppAction` | NOTIFY-WAFB-INV-1..4 |
| Twilio | [send-twilio-whatsapp-action](whats-app.md#send-twilio-whatsapp-action-92a1f5eb63) | `Actions\WhatsApp\SendTwilioWhatsAppAction` | NOTIFY-WATW-INV-1..4 |
| Vonage | [send-vonage-whatsapp-action](whats-app.md#send-vonage-whatsapp-action-a2f9c186a8) | `Actions\WhatsApp\SendVonageWhatsAppAction` | NOTIFY-WAVON-INV-1..4 |

## Note

- [ModelWithStatusContract](modelwithstatuscontract.md) — rinvio all'interfaccia Xot
  (`type: note`, non un contratto di comportamento).

## Altre voci

- [send-mail-template-now-action.md](mail.md#send-mail-template-now-action-0ae8366101)
- [send-sms-now-action.md](sms.md#send-sms-now-action-1de64ceca7)
- [send-telegram-now-action.md](telegram.md#send-telegram-now-action-a4913cf214)
- [send-whats-app-now-action.md](whats-app.md#send-whats-app-now-action-fee920f2f1)
- [send-slack-now-action.md](operazioni-generali.md#send-slack-now-action-5f2db61290)
- [send-firebase-push-now-action.md](push.md#send-firebase-push-now-action-067c03417a)

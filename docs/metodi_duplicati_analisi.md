---
title: "metodi duplicati analisi"
type: note
created: 2026-09-26
updated: 2026-09-26
qmd: "metodi duplicati analisi"
issues: []
discussions: []
module: Notify
topic: METODI_DUPLICATI_ANALISI
tags: [metodi-duplicati, refactoring]
canonical: ../../../Themes/One/docs/shared-components/METODI_DUPLICATI_ANALISI.md
---

# Metodi Duplicati — Analisi Notify

Elenco dei metodi duplicati (cross-file e cross-modulo) che coinvolgono il modulo **Notify**, estratti dal report globale generato da `/tmp/metodi_duplicati_domain_report.md`.

## Metodo: `via` (14 occorrenze)

**Moduli coinvolti:** Job, Notify, Progressioni, Ptv, User

**File in Notify:**

- `./laravel/Modules/Notify/app/Notifications/EmailDataNotification.php`
- `./laravel/Modules/Notify/app/Notifications/FirebaseAndroidNotification.php`
- `./laravel/Modules/Notify/app/Notifications/GenericNotification.php`
- `./laravel/Modules/Notify/app/Notifications/RecordNotification.php`
- `./laravel/Modules/Notify/app/Notifications/SmsNotification.php`
- `./laravel/Modules/Notify/app/Notifications/TelegramNotification.php`
- `./laravel/Modules/Notify/app/Notifications/ThemeNotification.php`
- `./laravel/Modules/Notify/app/Notifications/TicketAssignedNotification.php`
- `./laravel/Modules/Notify/app/Notifications/TicketStatusChangedNotification.php`
- `./laravel/Modules/Notify/app/Notifications/WhatsAppNotification.php`

[Riflessione: Presente in 5 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `getUser` (14 occorrenze)

**Moduli coinvolti:** Notify, User, Xot

- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendAwsEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendEmail.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendFirebasePushNotificationPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendNetfunSmsPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendPushNotification.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendPushNotificationPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendSmsPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendSpatieEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendTelegram.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendWhatsAppPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/TestSmtpPage.php`

[Riflessione: Metodo getter/setter — possibile trait o interfaccia condivisa]

---

## Metodo: `getModel` (13 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Media, Notify, Ptv, User, Xot

- `./laravel/Modules/Notify/app/Contracts/CanThemeNotificationContract.php`

---

## Metodo: `getHeaderWidgets` (13 occorrenze)

**Moduli coinvolti:** Job, Media, Notify, Ptv, UI, User, Xot

- `./laravel/Modules/Notify/app/Filament/Pages/SettingPage.php`

---

## Metodo: `getDescription` (12 occorrenze)

**Moduli coinvolti:** MobilitaVolontaria, Notify, Pdnd, Seo, UI, Xot

- `./laravel/Modules/Notify/app/Enums/SmsDriverEnum.php`

---

## Metodo: `get` (11 occorrenze)

**Moduli coinvolti:** Lang, Media, Notify, Seo, Xot

- `./laravel/Modules/Notify/app/Helpers/ConfigHelper.php`

---

## Metodo: `toMail` (10 occorrenze)

- `./laravel/Modules/Notify/app/Notifications/EmailDataNotification.php`
- `./laravel/Modules/Notify/app/Notifications/GenericNotification.php`
- `./laravel/Modules/Notify/app/Notifications/RecordNotification.php`
- `./laravel/Modules/Notify/app/Notifications/ThemeNotification.php`
- `./laravel/Modules/Notify/app/Notifications/TicketAssignedNotification.php`
- `./laravel/Modules/Notify/app/Notifications/TicketStatusChangedNotification.php`

---

## Metodo: `failed` (8 occorrenze)

**Moduli coinvolti:** DbForge, Job, Notify, Xot

- `./laravel/Modules/Notify/app/Jobs/SendNotificationJob.php`
- `./laravel/Modules/Notify/app/Jobs/SendScheduledPushNotification.php`

[Riflessione: Presente in 4 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `envelope` (8 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Notify, Performance, Progressioni, Ptv

- `./laravel/Modules/Notify/app/Emails/EmailDataEmail.php`
- `./laravel/Modules/Notify/app/Emails/SpatieEmail.php`
- `./laravel/Modules/Notify/app/Mail/AppointmentNotificationMail.php`
- `./laravel/Modules/Notify/app/Mail/ChristmasGreetingMailable.php`

---

## Metodo: `attachments` (8 occorrenze)

---

## Metodo: `sendEmail` (7 occorrenze)

**Moduli coinvolti:** Media, Notify

- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendAwsEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendEmail.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendSpatieEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendTelegram.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/TestSmtpPage.php`

[Riflessione: Presente in 2 moduli — valutare se la logica è identica (refactoring) o volutamente diversa (override)]

---

## Metodo: `options` (7 occorrenze)

**Moduli coinvolti:** Notify, Performance, UI, Xot

- `./laravel/Modules/Notify/app/Enums/MediaTypeEnum.php`
- `./laravel/Modules/Notify/app/Enums/TelegramDriverEnum.php`
- `./laravel/Modules/Notify/app/Enums/WhatsAppDriverEnum.php`

---

## Metodo: `content` (7 occorrenze)

- `./laravel/Modules/Notify/app/Emails/EmailDataEmail.php`
- `./laravel/Modules/Notify/app/Mail/AppointmentNotificationMail.php`
- `./laravel/Modules/Notify/app/Mail/ChristmasGreetingMailable.php`

---

## Metodo: `getSlug` (6 occorrenze)

**Moduli coinvolti:** Notify, Xot

- `./laravel/Modules/Notify/app/Emails/SpatieEmail.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendAwsEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendNetfunSmsPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendSmsPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendWhatsAppPage.php`

---

## Metodo: `getInstance` (6 occorrenze)

**Moduli coinvolti:** Media, Notify, Xot

- `./laravel/Modules/Notify/app/Services/MailEngines/MailtrapEngine.php`
- `./laravel/Modules/Notify/app/Services/SmsService.php`

---

## Metodo: `getEmailFormActions` (6 occorrenze)

**Moduli coinvolti:** Notify

---

## Metodo: `emailForm` (6 occorrenze)

[Riflessione: Duplicato interno al modulo Notify — valutare estrazione in trait di modulo o classe base]

---

## Metodo: `getTimeout` (5 occorrenze)

- `./laravel/Modules/Notify/app/Datas/SMS/GammuData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/NexmoData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/PlivoData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/SmsFactorData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/TwilioData.php`

---

## Metodo: `getAuthHeaders` (5 occorrenze)

- `./laravel/Modules/Notify/app/Datas/SMS/AgiletelecomData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/NexmoData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/PlivoData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/SmsFactorData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/TwilioData.php`

---

## Metodo: `forUser` (5 occorrenze)

**Moduli coinvolti:** Notify, User

- `./laravel/Modules/Notify/database/factories/NotifyThemeableFactory.php`

---

## Metodo: `template` (4 occorrenze)

- `./laravel/Modules/Notify/app/Models/MailTemplateLog.php`
- `./laravel/Modules/Notify/app/Models/MailTemplateVersion.php`
- `./laravel/Modules/Notify/app/Models/NotificationLog.php`
- `./laravel/Modules/Notify/app/Models/NotificationTemplateVersion.php`

---

## Metodo: `sendMail` (4 occorrenze)

**Moduli coinvolti:** IndennitaResponsabilita, Notify, Progressioni

- `./laravel/Modules/Notify/app/Actions/SendNotificationAction.php`

[Riflessione: Presente in 3 moduli diversi — forte candidato per refactoring in trait/modulo Xot o helper condiviso]

---

## Metodo: `scopeActive` (4 occorrenze)

**Moduli coinvolti:** Job, Notify, Sigma, Xot

- `./laravel/Modules/Notify/app/Models/NotificationTemplate.php`

---

## Metodo: `label` (4 occorrenze)

- `./laravel/Modules/Notify/app/Enums/NotificationLogStatusEnum.php`
- `./laravel/Modules/Notify/app/Enums/NotificationTypeEnum.php`

---

## Metodo: `icon` (4 occorrenze)

---

## Metodo: `getSubheading` (4 occorrenze)

**Moduli coinvolti:** Notify, Ptv, Sigma, User

- `./laravel/Modules/Notify/app/Filament/Resources/NotificationTemplateResource/Pages/PreviewNotificationTemplate.php`

---

## Metodo: `getSlugOptions` (4 occorrenze)

**Moduli coinvolti:** Lang, Notify, Rating, User

- `./laravel/Modules/Notify/app/Models/MailTemplate.php`

---

## Metodo: `getPath` (4 occorrenze)

- `./laravel/Modules/Notify/app/Datas/SMS/GammuData.php`

---

## Metodo: `getDefault` (4 occorrenze)

- `./laravel/Modules/Notify/app/Enums/MediaTypeEnum.php`
- `./laravel/Modules/Notify/app/Enums/SmsDriverEnum.php`
- `./laravel/Modules/Notify/app/Enums/TelegramDriverEnum.php`
- `./laravel/Modules/Notify/app/Enums/WhatsAppDriverEnum.php`

---

## Metodo: `getConfig` (4 occorrenze)

**Moduli coinvolti:** Notify, Tenant

- `./laravel/Modules/Notify/app/Datas/SMS/GammuData.php`
- `./laravel/Modules/Notify/app/Notifications/SmsNotification.php`
- `./laravel/Modules/Notify/app/Notifications/WhatsAppNotification.php`

---

## Metodo: `getBaseUrl` (4 occorrenze)

- `./laravel/Modules/Notify/app/Datas/SMS/NexmoData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/PlivoData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/SmsFactorData.php`
- `./laravel/Modules/Notify/app/Datas/SMS/TwilioData.php`

---

## Metodo: `color` (4 occorrenze)

---

## Metodo: `toSms` (3 occorrenze)

- `./laravel/Modules/Notify/app/Notifications/RecordNotification.php`
- `./laravel/Modules/Notify/app/Notifications/SmsNotification.php`
- `./laravel/Modules/Notify/app/Notifications/ThemeNotification.php`

---

## Metodo: `sendNotification` (3 occorrenze)

- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendPushNotification.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendPushNotificationPage.php`

---

## Metodo: `login` (3 occorrenze)

**Moduli coinvolti:** Activity, Notify, User

- `./laravel/Modules/Notify/app/Actions/EsendexSendAction.php`

---

## Metodo: `linkable` (3 occorrenze)

**Moduli coinvolti:** Incentivi, Lang, Notify

- `./laravel/Modules/Notify/app/Models/NotifyTheme.php`

---

## Metodo: `labels` (3 occorrenze)

---

## Metodo: `isSupported` (3 occorrenze)

---

## Metodo: `getEmailFormSchema` (3 occorrenze)

- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendAwsEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendEmailPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendSpatieEmailPage.php`

---

## Metodo: `getContent` (3 occorrenze)

- `./laravel/Modules/Notify/app/Datas/EmailAttachmentData.php`

---

## Metodo: `email` (3 occorrenze)

- `./laravel/Modules/Notify/database/factories/NotificationChannelFactory.php`

---

## Metodo: `try` (2 occorrenze)

**Moduli coinvolti:** Job, Notify

- `./laravel/Modules/Notify/app/Services/MailEngines/MailtrapEngine.php`

---

## Metodo: `toCloudMessage` (2 occorrenze)

- `./laravel/Modules/Notify/app/Contracts/MobilePushNotification.php`
- `./laravel/Modules/Notify/app/Notifications/FirebaseAndroidNotification.php`

---

## Metodo: `smsForm` (2 occorrenze)

- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendNetfunSmsPage.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendSmsPage.php`

---

## Metodo: `setLocalVars` (2 occorrenze)

---

## Metodo: `sendSms` (2 occorrenze)

- `./laravel/Modules/Notify/app/Actions/SendNotificationAction.php`
- `./laravel/Modules/Notify/app/Filament/Clusters/Test/Pages/SendNetfunSmsPage.php`

---

## Metodo: `sendEmailCallback` (2 occorrenze)

---

## Metodo: `scopeForChannel` (2 occorrenze)

- `./laravel/Modules/Notify/app/Models/NotificationLog.php`
- `./laravel/Modules/Notify/app/Models/NotificationTemplate.php`

---

## Metodo: `notifications` (2 occorrenze)

- `./laravel/Modules/Notify/app/Traits/HasTenantNotifications.php`

---

## Metodo: `notificationForm` (2 occorrenze)

---

## Metodo: `mergeData` (2 occorrenze)

- `./laravel/Modules/Notify/app/Emails/SpatieEmail.php`
- `./laravel/Modules/Notify/app/Notifications/RecordNotification.php`

---

## Metodo: `increase` (2 occorrenze)

---

## Metodo: `getTemplate` (2 occorrenze)

- `./laravel/Modules/Notify/app/Services/NotificationManager.php`
- `./laravel/Modules/Notify/app/Services/PushNotificationService.php`

---

## Metodo: `getSmsFormSchema` (2 occorrenze)

---

## Metodo: `getSmsFormActions` (2 occorrenze)

---

## Metodo: `getProvider` (2 occorrenze)

- `./laravel/Modules/Notify/app/Notifications/SmsNotification.php`
- `./laravel/Modules/Notify/app/Notifications/WhatsAppNotification.php`

---

## Metodo: `getNotificationFormActions` (2 occorrenze)

---

## Metodo: `getNotificationData` (2 occorrenze)

---

## Metodo: `getMobileDeviceTokens` (2 occorrenze)

- `./laravel/Modules/Notify/app/Contracts/CanReceivePushNotifications.php`

---

## Metodo: `getKey` (2 occorrenze)

---

## Metodo: `getEasterDate` (2 occorrenze)

- `./laravel/Modules/Notify/app/Actions/DetermineSeasonalContentViewPathAction.php`

---

## Metodo: `getColumnDefinitions` (2 occorrenze)

- `./laravel/Modules/Notify/app/Enums/ContactTypeEnum.php`

---

## Metodo: `from` (2 occorrenze)

- `./laravel/Modules/Notify/app/Datas/SmsData.php`

---

## Metodo: `fieldOptions` (2 occorrenze)

- `./laravel/Modules/Notify/app/Filament/Resources/NotifyThemeResource.php`
- `./laravel/Modules/Notify/app/Filament/Resources/NotifyThemeResource/Schemas/NotifyThemeForm.php`

---

## Metodo: `disabled` (2 occorrenze)

**Moduli coinvolti:** Notify, Ptv

---

## Metodo: `determineMediaType` (2 occorrenze)

- `./laravel/Modules/Notify/app/Actions/WhatsApp/Send360dialogWhatsAppAction.php`
- `./laravel/Modules/Notify/app/Actions/WhatsApp/SendVonageWhatsAppAction.php`

---

## Metodo: `addAttachments` (2 occorrenze)

---

## Riflessioni per Notify

- **Totale metodi duplicati che coinvolgono Notify:** 67
- **Di cui cross-modulo:** 41
- **Di cui interni al modulo:** 26

### Pattern di riflessione

- **refactoring in trait/classe base/helper:** 54 metodi
- **altro:** 13 metodi

### Moduli con maggiori duplicazioni incrociate

- **Xot:** 35 metodi in comune
- **User:** 20 metodi in comune
- **Ptv:** 11 metodi in comune
- **Media:** 10 metodi in comune
- **Job:** 8 metodi in comune
- **Progressioni:** 7 metodi in comune
- **IndennitaResponsabilita:** 5 metodi in comune
- **UI:** 5 metodi in comune
- **Seo:** 5 metodi in comune
- **Performance:** 5 metodi in comune

---
_Report generato automaticamente — fonte: `/tmp/metodi_duplicati_domain_report.md`_

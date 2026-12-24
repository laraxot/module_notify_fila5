# Manuali Notify — indice

Modulo: `laraxot/module_notify_fila5` (Notify, notifiche multi-canale
Laraxot). WhatsApp ed Email sono **canali dentro Notify**, mai moduli
top-level separati: non esiste un modulo WhatsApp o Email da montare
accanto a Notify.

## Cosa fa Notify (verificato)

Dalla README preparata e verificata del modulo e dalla struttura reale
del repository (`app/Channels`, `app/Emails`, `app/Mail`,
`app/Notifications`, `app/Filament`, `app/Models`, `config/`,
`routes/`, `lang/`, `docs/`):

- Canali email, SMS, WhatsApp, Telegram e push FCM, attivabili
  singolarmente (`WhatsAppChannel`, `SmsChannel`, `TelegramChannel` in
  `app/Channels/`; configurazioni `config/whatsapp.php`,
  `config/sms.php`, `config/telegram.php`, `config/notify.php`).
- Template di notifica ed email versionati (`NotificationTemplate`,
  `MailTemplate` e relative versioni), temi (`NotifyTheme`), contatti
  destinatari (`Contact`).
- Log invii ed email in entrata (`NotificationLog`, `InboundEmail`),
  tipi e canali modellati (`NotificationType`, `NotificationChannel`).
- Provider email multipli dichiarati in `composer.json` (tra gli altri
  Mailgun, Postmark, Mailjet, Resend, Mailtrap), template email su
  database via Spatie, pannello Filament di gestione e test invii.
- Non decide i contenuti di business, non gestisce identità/permessi
  (modulo User), file/documenti (modulo Media), tenant (modulo
  Tenant): li richiede, come dichiarato in `module.json`.

## Tipi di utente che interagiscono davvero, e perché

| Tipo | Interagisce? | Perché |
|---|---|---|
| Utente normale | **Solo come destinatario**, fuori dal pannello | Riceve email/SMS/WhatsApp/Telegram/push generati dai moduli di dominio. Nel repository non risulta un'interfaccia utente finale dedicata a Notify: le superfici reali sono il pannello Filament di gestione e i canali di consegna. Vedi [user.md](user.md). |
| Admin | **Sì, nel pannello Filament** | Gestisce template (`NotificationTemplate`, `MailTemplate`), temi (`NotifyTheme`), contatti (`Contact`), tipi/canali (`NotificationType`, `NotificationChannel`), consulta log (`NotificationLog`, `InboundEmail`) e fa test di invio. Vedi [admin.md](admin.md). |
| Superadmin | **Sì, a livello di applicazione ospite** | Attiva il modulo, configura provider e canali (`config/notify.php`, `config/whatsapp.php`, `config/sms.php`, `config/telegram.php`), credenziali nella configurazione dell'ospite (mai nel repository), permessi tramite modulo User. Vedi [superadmin.md](superadmin.md). |

### Limite di verifica sui ruoli (niente invenzioni)

Nella directory `app/` del repository **non esiste `app/Policies`**
(verificato dall'elenco reale: Actions, Channels, Console, Contracts,
Datas, Emails, Enums, Events, Exceptions, Factories, Filament,
Helpers, Http, Mail, Models, Notifications, Providers, Traits, View).
Quindi Notify, da solo, non definisce ruoli/permessi propri: chi vede
cosa nel pannello dipende dall'applicazione ospite e dal modulo User.
I manuali descrivono le operazioni per responsabilità, non permessi
inventati: se un'operazione non è visibile, è l'ospite a non averla
concessa.

Durante questa verifica GitHub ha risposto `429 too many requests`
dopo la lettura della root e di `app/`; l'elenco dettagliato di
`app/Filament` (Resources/Pages/Widgets), `lang/it`, `routes`,
`config`, `docs` non è stato completato. Perciò i manuali usano solo
nomi reali già verificati (modelli, canali, config sopra) e **non**
inventano nomi di Resource, Page, Widget, rotte o etichette di menu.
La verifica va completata quando il limite si libera (vedi errori).

## Manuali

- [user.md](user.md) — utente normale (destinatario).
- [admin.md](admin.md) — amministratore del pannello.
- [superadmin.md](superadmin.md) — superamministratore / ospite.

## Screenshot

Nessuno screenshot riutilizzabile è stato verificato nella root del
repository (è presente uno script `screenshot-group-b.js`, ma nessuna
cartella screenshot in root; `public/` e `resources/` non verificati
per il limite 429). Non si inventano immagini: ogni manuale contiene
la sezione «Screenshot da catturare» con schermata, ruolo e dati
esatti da usare quando l'applicazione gira.

## Errori noti (file, evidenza, correzione esatta proposta)

1. **Link documentazione inesistente** — File: `README.md` attuale
   del repository. Evidenza: il link punta a `docs/index.md`, che non
   esiste; l'indice vero è `docs/00-index.md` (come nella README
   preparata verificata). Correzione: sostituire `docs/index.md` con
   `docs/00-index.md` in ogni occorrenza.
2. **Versione PHP incoerente** — File: `README.md` attuale vs
   `module.json`. Evidenza: badge README `^8.4`, `module.json`
   dichiara PHP `^8.3`. Correzione: allineare il badge a `^8.3`
   oppure aggiornare `module.json`/`composer.json` se il minimo reale
   è 8.4, verificando `composer.json` (non letto per limite 429).
3. **Invii in coda non verificati end-to-end** — File: `README.md`
   attuale. Evidenza: dichiara invii in coda con gestione errori;
   la README preparata lo marca «da verificare» nell'applicazione
   ospite. Correzione: verificare con un invio reale in coda
   (worker attivo, log in `NotificationLog`) e poi confermare o
   correggere la frase.
4. **Nessuna Policy propria** — File: `app/` (assenza di
   `app/Policies`). Evidenza: elenco reale di `app/` sopra.
   Correzione: documentare in `docs/` quali permessi dell'ospite/
   modulo User governano le Resource Filament di Notify, oppure
   aggiungere Policy esplicite; finché manca, i manuali non possono
   mappare ruoli→permessi.
5. **Screenshot assenti/non verificati** — File: root del repository.
   Evidenza: presente `screenshot-group-b.js`, nessuna cartella
   screenshot in root. Correzione: catturare le schermate elencate
   nei manuali, salvarle in `docs/manuals/screenshots/` con nomi
   semantici e referenziarle; verificare prima `public/` e
   `resources/` per eventuali immagini già presenti.
6. **Verifica incompleta per rate limit** — Evidenza: GitHub MCP
   `HTTP 429` dopo root e `app/`. Correzione: rieseguire la lettura
   di `app/Filament`, `lang/it`, `routes`, `config`, `module.json`,
   `composer.json`, `docs` e aggiornare questi manuali con nomi
   reali di Resource/Page/Widget, etichette italiane e rotte.

Documentazione esistente da cui partire: indice `docs/00-index.md`,
canali `docs/notification-channels-implementation.md` e `docs/email/`,
decisioni `docs/adr/`, contratti `docs/contracts/`, second brain
`docs/wiki/` e `docs/bmad/` (dalla README preparata verificata).

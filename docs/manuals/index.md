---
title: "Manuale Notify"
type: manuals-index
status: active
module: Notify
audience: utente, amministratore, super-admin, agente AI
created: 2026-12-26
updated: 2026-12-29
issues: [1337, 1290]
qmd: "manuale notify indice ingresso pannello ruoli menu problemi"
---

# Manuale Notify

Notify **consegna le comunicazioni** decise dagli altri moduli: email, SMS, WhatsApp, Telegram e notifiche push. Tiene modelli, contatti e registro degli invii.

## In breve

- **Dove**: pannello `/notify/admin`, accesso da `/notify/admin/login`
- **Per chi**: chi cura modelli e invii; il destinatario non usa nessun pannello
- **Non fa**: non decide cosa inviare né a chi: lo decidono gli altri moduli. Email e WhatsApp sono canali di Notify, non moduli separati

## Cosa vuoi fare?

| Voglio… | Vai a |
|---|---|
| Modificare il testo di un'email | [Modificare un modello e provarlo](#modificare-un-modello-e-provarlo) |
| Capire perché un messaggio non è arrivato | [Se qualcosa non va](#se-qualcosa-non-va) |
| Collegare un fornitore email | [Configurare i provider email](configurazione-provider-email.md) |
| Usare Mailtrap | [Manuale Mailtrap](manuale-mailtrap.md) |
| Scegliere il layout degli auguri di Natale 2026 | [Layout Natale 2026](natale-2026-layout-email.md) |
| Vedere flussi e prerequisiti | [Manuale completo](manuale-utente.md) |

## Chi può fare cosa

| Chi sei | Cosa puoi fare |
|---|---|
| Visitatore senza accesso | Niente nel pannello: al massimo riceve le comunicazioni inviate a un suo recapito |
| Destinatario | Riceve i messaggi. Se qualcosa non arriva controlla spam, indirizzo o numero e permessi del dispositivo, poi scrive all'assistenza indicando canale, data e ora |
| `notify::admin` | Entra nel pannello: modelli, temi, contatti, notifiche e registro. Non vede le pagine di prova né le Impostazioni |
| `super-admin` | Tutto, comprese prove di invio e Impostazioni. Configura fornitori e credenziali sul server |

Se manca una voce di menu è un ruolo da assegnare nel modulo User, non un guasto.

## Voci del pannello

| Voce del menu | A cosa serve | Codice |
|---|---|---|
| Modelli email | Oggetto e corpo delle email | [MailTemplateResource](../../app/Filament/Resources/MailTemplateResource.php) |
| Modelli di notifica | Modelli delle notifiche | [NotificationTemplateResource](../../app/Filament/Resources/NotificationTemplateResource.php) |
| Temi di notifica | Aspetto grafico dei messaggi | [NotifyThemeResource](../../app/Filament/Resources/NotifyThemeResource.php) |
| Contatti | Indirizzi e numeri per canale | [ContactResource](../../app/Filament/Resources/ContactResource.php) |
| Notifiche | Notifiche registrate | [NotificationResource](../../app/Filament/Resources/NotificationResource.php) |
| Registro invii | Registro degli invii con esito | [NotificationLogResource](../../app/Filament/Resources/NotificationLogResource.php) |
| Prove di invio (cluster Test) | Invio di prova di email, SMS, WhatsApp, Telegram, push e Slack: solo super-admin | [cartella Test](../../app/Filament/Clusters/Test/Pages) |
| Impostazioni notifiche | Pulizia automatica dei log (giorni, dimensione del lotto, conserva i falliti) ed endpoint FCM: solo super-admin | [SettingPage](../../app/Filament/Pages/SettingPage.php) |

Tipi e canali di notifica ed email in entrata sono modelli senza schermata: non cercarli nel menu. Non esiste nemmeno una scelta della «versione» di un modello: nel codice il versionamento non è completato.

## Modificare un modello e provarlo

1. Entra in `/notify/admin/login` e apri il modello.
2. Modifica oggetto e corpo, poi salva.
3. Se usa un tema, controllalo in **Temi di notifica**.
4. Controlla che il contatto di prova abbia l'indirizzo o il numero per quel canale.
5. Chiedi al super-admin l'invio di prova. Mai usare un cliente vero.
6. Apri **Registro invii** e leggi l'esito.

## Compiti del super-admin

- **Credenziali** solo nella configurazione del server, mai nel repository, nei manuali o nelle immagini. Una credenziale esposta va sostituita.
- **Canali**: opzioni in `config/notify.php`, `sms.php`, `whatsapp.php` e `telegram.php` del modulo. Lascia spenti quelli senza fornitore.
- **Dopo una modifica a `.env` in produzione** rigenera la cache con `php artisan config:cache`, altrimenti restano i valori vecchi.
- **Comandi di verifica**: `notify:test-mail`, `notify:test-mailtrap`, `notify:check-dns`.
- **Endpoint tecnici** in `routes/api.php`: posta in entrata, esiti Mailjet, webhook WhatsApp (Meta e YCloud) ed email. Sono per i fornitori, non per gli utenti.

## Se qualcosa non va

| Cosa vedi | Perché | Cosa fare |
|---|---|---|
| Il messaggio non arriva e nel registro non c'è nulla | L'invio non è partito | Controlla il modulo che doveva inviarlo e il worker della coda |
| Nel registro c'è un errore | Il motivo è scritto lì | Correggi contatto o configurazione e ripeti la prova |
| Risulta inviato ma non arriva | Recapito, spam o reputazione del mittente | Super-admin: guida ai provider email |
| Arriva un testo diverso da quello modificato | Forse l'invio usa un altro modello o un'altra lingua | Controlla quale modello usa il modulo che invia |
| Arriva su un canale e non su un altro | Contatto incompleto o canale non attivo | Completa il contatto, poi verifica il canale |

## Limiti e stato delle prove

- Il registro prova l'invio, non il recapito: quello dipende dal fornitore.
- Le 16 schermate del manuale completo sono del 28 dicembre 2026, prese da super-admin su un'istanza di prova con dati sintetici; date, rotte e impronte in [screenshots.json](screenshots.json). Si rifanno con `node bin/capture-manuals.cjs Notify`. Le pagine di prova sono state aperte senza inviare messaggi.
- Le immagini in `assets/provider-email/` vengono dai siti dei fornitori, quelle in `assets/natale-2026/` mostrano i layout: non sono schermate del pannello.
- Prova per ruolo e prova di accessibilità non ancora eseguite.

## Dove guardare nel codice

Percorsi dalla radice del repository, utili anche agli agenti AI.

- `laravel/Modules/Notify/app/Actions/SendNotificationAction.php`: invio di una notifica
- `laravel/Modules/Notify/app/Channels`: classi dei canali
- `laravel/Modules/Notify/app/Enums/MailerEnum.php`: cosa serve a ogni fornitore email (`requirements()`)
- `laravel/Modules/Notify/routes/api.php`: endpoint per i fornitori
- `laravel/Modules/Notify/app/Models/Policies/NotifyBasePolicy.php`: permessi: eredita da `XotBasePolicy`

## PDF derivato

`manuale-utente.pdf` in questa cartella e' rigenerato il 2026-12-28 da `manuale-utente.md` con `bin/build-manuals-pdf.py` (base dev addbc54200, sha256 fonte: 76f4e3019dd8608eb66c2680567ea76b8919a4008449d03dc5372868fb154972); la fonte canonica resta il Markdown.

## Pagine confluite qui

Il 2026-12-28 (#1337) i contenuti ancora validi di `README.md`, `user.md`, `admin.md`, `superadmin.md`, `user-manual.md` sono stati riuniti in questa pagina. I testi originali si leggono con
`git show 6d27d611d0:<percorso del file>`.

Il 2026-12-29 (#1314) sono state tolte le pagine modello tornate con la sincronizzazione dei moduli (nessuna schermata, ruoli di altri progetti): elenco e testi in `docs/qualita/audits/documenti-consolidati-nelle-raccolte.csv`.

---

[Tutti i manuali](../../../../../docs/manuals/index.md) · [Regole dei file Markdown](../../../../../docs/agenti-e-operazioni/rules/convenzione-file-md-rule.md)

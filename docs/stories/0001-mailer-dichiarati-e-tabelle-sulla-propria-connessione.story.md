---
created: 2026-12-24
updated: 2026-12-24
title: "I mailer offerti esistono in configurazione, e NotificationType usa la connessione di Notify"
type: story
status: review
date: 2026-12-24
module: Notify
related:
  - ../adr/0007-mailer-env-names-from-official-docs.md
  - ../../../User/docs/stories/0525-la-pagina-di-accesso-folio-si-vede.story.md
qmd: "bmad story notify mailer mailgun mailjet mailtrap resend postmark config env notification_types connessione"
---

# I mailer offerti esistono in configurazione, e NotificationType usa la connessione di Notify

Issue: [#1310](https://github.com/quaeris-tv/base_quaeris_fila5/issues/1310) · corsia `claude-wsl-verifica`.

## Context and Problem Statement

`MailerEnum` offre Mailgun, Mailjet e Mailtrap nella scelta del mailer, ma `config/mail.php` non li dichiarava:
sceglierli dava errore. `config/services.php` leggeva i nomi vecchi delle variabili, mentre i messaggi del modulo
chiedono quelli ufficiali (ADR 0007). `NotificationType` cercava la sua tabella sulla connessione predefinita. Dove si
corregge: nel modulo o nella configurazione condivisa?

## Decision Drivers

- Chi ha gia' un ambiente con i nomi vecchi non deve accorgersi di nulla.
- Un'installazione senza mittente non deve spedire a nome di `example.com`.

## Considered Options

1. Togliere dall'enum i tre mailer.
2. Dichiararli in configurazione e leggere prima il nome ufficiale, poi quello vecchio.

## Decision Outcome

Scelta: **2**. I tre pacchetti sono gia' installati e il modulo registra gia' il trasporto Mailjet.

- `config/mail.php`: voci `mailgun`, `mailtrap`, `mailjet`; mittente senza valore d'esempio.
- `config/services.php`: `RESEND_API_KEY`, `POSTMARK_API_KEY`, `MJ_APIKEY_*`, `MAILGUN_*`, `MAILTRAP_*`.
- `NotificationType` estende `BaseModel` del modulo, quindi usa la connessione `notify`.
- La migrazione di `notification_types` rigira: dove `DB_DATABASE_NOTIFY` indica un database a parte la tabella va creata
  li'. Le righe gia' scritte nel database predefinito non vengono spostate.
- `GetDefaultSenderAction`: un solo punto legge il mittente e dice quale variabile manca.
- `MailTemplateVersionFactory` produce una riga valida (prima era vuota).

### Consequences

- Buono: ogni voce della scelta porta a un mailer che esiste.
- Cattivo: senza `MAIL_FROM_ADDRESS` l'invio si ferma. E' voluto, ma va controllato prima del rilascio.
- Neutro: i test dei layout natalizi si saltano se manca il tema `Two`, che e' di un altro progetto.

### Confirmation

`Notify/tests/Unit/Enums/MailerEnumTest.php`, `Notify/tests/Unit/Config/ConfigReadsOfficialMailerEnvTest.php`,
`Notify/tests/Feature/NotificationTypeBusinessLogicTest.php`.

## Esito

Suite Notify intera su MariaDB usa e getta, 2026-12-24: 1.031 test verdi, 24 saltati, 0 rossi (prima 45). PHPStan `max`
sui file PHP del modulo toccati: 0 errori. Nessuna mail e' stata spedita davvero con Mailgun, Mailjet o Mailtrap: servono le credenziali.

---
title: "Manuale utente — Notify"
document_type: guide
type: user-manual
status: active
module: Notify
created: 2026-11-23
updated: 2026-12-28
qmd: "manuale utente notify pannello modelli email contatti registro invii"
---

# Manuale utente — Notify

## Scopo

Notify prepara e consegna le comunicazioni decise dagli altri moduli: email, SMS, WhatsApp, Telegram, Slack e notifiche
push. Dal pannello si curano i testi (modelli e temi), si consultano contatti e notifiche e si controlla che cosa è
partito. Le notifiche partono di norma da eventi dell'applicazione, non da questo pannello.

Chi solo riceve i messaggi non ha un pannello: vedi [chi può fare cosa](index.md#chi-può-fare-cosa).

## Accesso

1. Apri `/notify/admin/login`.
2. Scrivi **Email** e **Password**; «Mostra password» fa vedere ciò che hai digitato.
3. Premi **Accedi**. Se hai perso la password usa «Hai smarrito la password?».

![Pagina di accesso con email, password e pulsante Accedi](assets/notify-login.webp)

*Figura: accesso al pannello — schermata reale del 28 dicembre 2026 (`/notify/admin/login`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Dopo l'accesso si apre la **Dashboard**: un riquadro per ogni sezione del pannello, le stesse del menu a sinistra.
Le voci che non vedi dipendono dai permessi del tuo account.

![Dashboard del pannello Notify con i riquadri delle sezioni](assets/notify-dashboard.webp)

*Figura: pagina iniziale del pannello Notify — schermata reale del 28 dicembre 2026 (`/notify/admin`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Che cosa c'è in ogni elenco

Tutti gli elenchi funzionano allo stesso modo: **Cerca** in alto, **Filtra** per restringere, l'icona a colonne per
mostrare quelle nascoste (identificativi e date tecniche). Le icone a inizio riga aprono, modificano o eliminano; passaci sopra
per leggerne il nome. L'eliminazione chiede sempre conferma.

## Modelli email

L'elenco mostra nome, codice, numero di invii e versione. In alto a destra la tendina sceglie la **lingua dei testi**.

![Elenco dei modelli email con nome, codice, invii e versione](assets/notify-mail-templates.webp)

*Figura: elenco dei modelli email — schermata reale del 28 dicembre 2026 (`/notify/admin/mail-templates`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Per cambiare un testo:

1. Premi l'icona di modifica sulla riga.
2. Scegli in alto la lingua da modificare.
3. Cambia **Oggetto**, **Modello HTML**, **Modello di solo testo** o **Testo SMS**. Le parole tra doppie graffe, come
   `{{ first_name }}`, sono variabili: vanno lasciate come sono.
4. Premi **Salva**.

I campi con l'asterisco sono obbligatori: se ne manca uno il salvataggio non avviene e l'errore compare sotto al campo.

![Modulo di modifica di un modello email con oggetto, testo HTML e testo SMS](assets/notify-mail-template-modifica.webp)

*Figura: modifica di un modello email — schermata reale del 28 dicembre 2026 (`/notify/admin/mail-templates/{record}/edit`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Contatti

Nome, tipo di recapito, valore e data di verifica dei destinatari. I contatti non si creano da qui: il pulsante non c'è
e l'indirizzo diretto risponde «Accesso non consentito».

![Elenco dei contatti con nome, tipo di contatto, valore e data di verifica](assets/notify-contatti.webp)

*Figura: elenco dei contatti — schermata reale del 28 dicembre 2026 (`/notify/admin/contacts`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Temi di notifica

Un tema stabilisce mittente, testi e aspetto dei messaggi per una lingua, un canale e un contenuto.

![Elenco dei temi di notifica con oggetto, canale, lingua e mittente](assets/notify-temi.webp)

*Figura: elenco dei temi — schermata reale del 28 dicembre 2026 (`/notify/admin/notify-themes`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Per crearne uno premi **Crea tema di notifica** e compila le tre sezioni: a cosa si applica, mittente e messaggio, aspetto.
Il tipo e il numero del contenuto **non si cambiano dopo la creazione**. Il logo può essere PNG, JPEG, GIF o WebP, al
massimo 2 MB.

![Modulo di creazione di un tema diviso in tre sezioni](assets/notify-tema-crea.webp)

*Figura: creazione di un tema — schermata reale del 28 dicembre 2026 (`/notify/admin/notify-themes/create`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Modelli di notifica

Testi che l'applicazione richiama per **codice**. L'elenco dice anche se il modello è attivo.

![Elenco dei modelli di notifica con codice, tipo, categoria e stato](assets/notify-modelli-notifica.webp)

*Figura: elenco dei modelli di notifica — schermata reale del 28 dicembre 2026 (`/notify/admin/notification-templates`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Per creare un modello:

1. Premi **Crea modello di notifica** e scegli la lingua in alto.
2. Scrivi nome e codice, scegli tipo e canali di invio.
3. Scrivi oggetto, testo semplice e testo in HTML; le variabili vanno tra doppie graffe.
4. In **Dati di anteprima** scrivi valori di esempio in JSON, per esempio `{"nome": "Giulia"}`. Un JSON scritto male
   viene rifiutato.
5. Premi **Salva**.

![Modulo di creazione di un modello di notifica con dati, messaggio e anteprima](assets/notify-modello-notifica-crea.webp)

*Figura: creazione di un modello di notifica — schermata reale del 28 dicembre 2026 (`/notify/admin/notification-templates/create`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Dalla pagina di modifica il pulsante **Anteprima** mostra i testi con i valori di esempio al posto delle variabili.
L'anteprima non manda nulla.

![Anteprima di un modello con oggetto, versione testo e versione HTML](assets/notify-modello-notifica-anteprima.webp)

*Figura: anteprima di un modello — schermata reale del 28 dicembre 2026 (`/notify/admin/notification-templates/{record}/preview`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Notifiche

Gli avvisi che compaiono nella campanella degli utenti: titolo, tipo, quando sono stati letti. Si consultano e si
eliminano, non si modificano.

![Elenco delle notifiche con titolo, tipo e data di lettura](assets/notify-notifiche.webp)

*Figura: elenco delle notifiche — schermata reale del 28 dicembre 2026 (`/notify/admin/notifications`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

![Dettaglio di una notifica con titolo, messaggio e contenuto completo](assets/notify-notifica-dettaglio.webp)

*Figura: dettaglio di una notifica — schermata reale del 28 dicembre 2026 (`/notify/admin/notifications/{record}`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Registro invii

È il primo posto dove guardare quando qualcuno dice «non mi è arrivato».

1. Apri **Registro invii** e filtra per canale o stato.
2. Leggi lo stato: in attesa, consegnata, aperta, fallita.
3. Se è fallita, **Messaggio di stato** riporta la risposta del fornitore.
4. Apri la riga per le date di invio, consegna, apertura e clic.

Il registro è di sola lettura per tutti: non si crea, non si modifica e non si cancella nulla da qui.

![Registro invii con canale, stato e messaggio di stato](assets/notify-registro-invii.webp)

*Figura: registro degli invii — schermata reale del 28 dicembre 2026 (`/notify/admin/notification-logs`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

![Dettaglio di un invio con canale, destinatario e date](assets/notify-registro-dettaglio.webp)

*Figura: dettaglio di un invio — schermata reale del 28 dicembre 2026 (`/notify/admin/notification-logs/{record}`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

## Prove di invio (solo super-admin)

**Strumenti → Prove di invio** ha una pagina per canale: email, SMS, Slack, Telegram, WhatsApp e notifiche push. Ogni
pagina manda **un solo messaggio vero** al destinatario indicato: usa sempre un indirizzo tuo, mai quello di un cliente.
Il riquadro in alto dice quale servizio è configurato. Per questo manuale le pagine sono state aperte ma nessun messaggio
è stato inviato.

![Pagina di prova email con destinatario, servizio di invio e modello](assets/notify-prova-email.webp)

*Figura: prova di invio email — schermata reale del 28 dicembre 2026 (`/notify/admin/test/send-email`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

![Pagina di prova SMS con destinatario, fornitore e testo](assets/notify-prova-sms.webp)

*Figura: prova di invio SMS — schermata reale del 28 dicembre 2026 (`/notify/admin/test/send-sms`), istanza di prova con dati sintetici; manifesto `screenshots.json`.*

Guide collegate: [configurare i provider email](configurazione-provider-email.md) · [Mailtrap](manuale-mailtrap.md) ·
[layout di Natale 2026](natale-2026-layout-email.md).

## Chi può fare cosa

Ricavato dal codice (`app/Models/Policies/`, `SuperAdminOnlyTrait`), non da un collaudo per ruolo.

| Chi | Che cosa |
|---|---|
| Ospite | Vede solo la pagina di accesso. |
| Admin del modulo (`notify::admin`) | Modelli, temi, contatti, notifiche e registro invii, limitati ai propri gestori. |
| Super-admin | Tutto, più **Impostazioni notifiche** e **Prove di invio**. |

## Se qualcosa non va

- **Il messaggio non arriva**: apri il **Registro invii**. Nessuna riga vuol dire che l'invio non è partito; se è fallito, il
  motivo è nella riga.
- **Arriva su un canale e non sull'altro**: al contatto manca il recapito per quel canale, per esempio il numero di telefono.
- **Risulta consegnato ma il cliente non lo trova**: può essere nella posta indesiderata. Vedi la
  [guida ai provider email](configurazione-provider-email.md).
- **Non vedi una voce di menu**: dipende dai permessi del tuo account.

## Tastiera, zoom e telefono

Il pannello deve potersi usare anche solo con **Tab** e **Invio** e con lo zoom del browser (Ctrl e +). Se un
pulsante non si raggiunge o non si legge, segnala pagina e passo: è un difetto da correggere, non un tuo errore.

## Limiti

- Un canale funziona solo se il suo fornitore è configurato sul server.
- Le impostazioni contengono chiavi e password: non sono fotografate in questo manuale.
- Gli indirizzi API ricevono esiti e risposte dai fornitori: non sono pagine per persone.

## Altri manuali e codice

[Ingresso del modulo](index.md) · [Compiti del super-admin](index.md#compiti-del-super-admin) ·
[Pannello](../../app/Providers/Filament/AdminPanelProvider.php) · [Policy](../../app/Models/Policies/NotifyBasePolicy.php) ·
[Invio notifiche](../../app/Actions/SendNotificationAction.php) · [API](../../routes/api.php)

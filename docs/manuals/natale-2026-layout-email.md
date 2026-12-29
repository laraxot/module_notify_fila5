---
title: "Manuale — Auguri di Natale 2026: scegliere il layout e provarlo"
type: user-manual
module: Notify
status: active
created: 2026-12-11
updated: 2026-12-25
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/427"
related:
  - ../adr/0008-seasonal-mail-layouts-are-email-safe.md
  - configurazione-provider-email.md
---

# Auguri di Natale 2026: scegliere il layout e provarlo

Ci sono sette layout pronti. Tutti dicono che lo studio è **chiuso da giovedì 24 dicembre 2026 a
giovedì 7 gennaio 2027** e **riapre venerdì 8 gennaio 2027**, e tutti mostrano contatti e firma.
Cambia lo stile (anteprime desktop dei sette layout, 11 dicembre 2026):

> Prerequisito: il template **buon-natale** e i file layout `natale-2026-*.html`
> devono essere presenti nell'installazione che invia. In questa base non
> risultano nel codice (verifica 25 dicembre 2026): se nel pannello non trovi
> il template, va prima importato da chi gestisce l'installazione; le
> anteprime qui sotto restano il riferimento per scegliere lo stile.

| Layout | Stile | Anteprima |
|---|---|---|
| `natale-2026-1-mascotte.html` | l'elefantino con cappello e sciarpa sotto la neve (animato) | ![Anteprima desktop layout 1 mascotte](assets/natale-2026/natale-2026-1-mascotte-desktop.jpeg) |

*Figura — Anteprima desktop layout 1 mascotte. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*
| `natale-2026-2-biglietto.html` | biglietto d'auguri verde e oro con corona | ![Anteprima desktop layout 2 biglietto](assets/natale-2026/natale-2026-2-biglietto-desktop.jpeg) |

*Figura — Anteprima desktop layout 2 biglietto. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*
| `natale-2026-3-lettera.html` | lettera personale di Marco, chiusura nel P.S. | ![Anteprima desktop layout 3 lettera](assets/natale-2026/natale-2026-3-lettera-desktop.jpeg) |

*Figura — Anteprima desktop layout 3 lettera. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*
| `natale-2026-4-calendario.html` | avviso con dicembre e gennaio e i giorni di chiusura evidenziati | ![Anteprima desktop layout 4 calendario](assets/natale-2026/natale-2026-4-calendario-desktop.jpeg) |

*Figura — Anteprima desktop layout 4 calendario. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*
| `natale-2026-5-essenziale.html` | minimal, icone a tratto | ![Anteprima desktop layout 5 essenziale](assets/natale-2026/natale-2026-5-essenziale-desktop.jpeg) |

*Figura — Anteprima desktop layout 5 essenziale. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*
| `natale-2026-6-mascotte-chiusura.html` | l'elefantino gira la chiave nello studio; timeline, «segna le date», checklist di radioprotezione prima delle ferie, «Prenota i controlli di gennaio» | ![Anteprima desktop layout 6 mascotte chiusura](assets/natale-2026/natale-2026-6-mascotte-chiusura-desktop.jpeg) |

*Figura — Anteprima desktop layout 6 mascotte chiusura. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*
| `natale-2026-7-mascotte-raggi-x.html` | l'elefantino controlla i regali ai raggi X; quiz di 3 domande con soluzioni, «Rispondi con il tuo punteggio», timeline e calendario | ![Anteprima desktop layout 7 mascotte raggi X](assets/natale-2026/natale-2026-7-mascotte-raggi-x-desktop.jpeg) |

*Figura — Anteprima desktop layout 7 mascotte raggi X. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*

Su telefono e in modalità scura ci sono le anteprime
`assets/natale-2026/*-mobile-scuro.jpeg`, per esempio:

![Anteprima mobile scura del layout mascotte](assets/natale-2026/natale-2026-1-mascotte-mobile-scuro.jpeg)

*Figura — Anteprima mobile scura del layout mascotte. Provenienza non registrata: data, rotta e stato non provati in screenshots.json, da ricatturare con dati sintetici (verifica 2026-12-27, base dev 99eb2d4714).*

*Figura 1. Layout 1 su telefono in modalità scura; anteprime dei layout
prodotte l'11 dicembre 2026, nessun dato personale.*

Le anteprime nella tabella sono immagini dei layout, non schermate del
pannello: prima di inviare, fai sempre la prova email qui sotto.

## 1. Scegli il layout

1. Apri **Notify → Template email** (`/notify/admin/mail-templates`) e apri il
   template **buon-natale** dall'elenco (l'indirizzo contiene il suo numero,
   che cambia da installazione a installazione: non usare un numero copiato
   da un'altra base).
2. Nel campo **Html layout path** scegli uno dei file `natale-2026-*.html`.
3. Il campo **Html template** è il testo personale che compare dentro il layout. Date, contatti e
   firma sono già nel layout, quindi qui bastano due righe di saluto.
4. Controlla anche **Text template**: è la versione senza grafica che leggono alcuni client e i filtri
   antispam. È già compilata con date e contatti.

## 2. Prova l'email

1. Apri **Notify → Prove di invio → Email** (`/notify/admin/test/send-email`):
   pagina riservata al super-admin.
2. Destinatario: il tuo indirizzo. Template: **buon-natale**. Mailer: quello
   configurato per la produzione in quell'installazione.
3. Premi **Invia**. La pagina invia subito e mostra il Message-ID oppure l'errore del provider.
4. Apri la mail su più client se puoi (Gmail web, Gmail app, Outlook, iPhone):
   - in Outlook desktop l'elefante è fermo: è normale, Outlook mostra solo il primo fotogramma;
   - con le immagini bloccate, date e contatti si leggono comunque.

## 3. Prova l'SMS

1. Apri **Notify → Prove di invio → SMS** (`/notify/admin/test/send-sms`), anche
   questa riservata al super-admin.
2. Template **buon-natale**: usa il testo SMS del template (132 caratteri, un solo SMS):
   «Sottana Service: buone feste! Lo studio è chiuso dal 24/12 al 07/01, riapriamo venerdì 08/01/2027. Per scriverci: studio@sottana.com».

## Modificare date o testi del layout

I layout sono generati insieme: non correggere a mano un solo file,
altrimenti gli altri sei restano diversi. La sorgente di generazione sta
nell'installazione che contiene i layout, non in questa base.

## Le versioni 6 e 7: cosa trova il cliente

- **Segna le date:** tre link aggiungono la chiusura al calendario.
  - Google e Outlook aprono l'evento già compilato.
  - «Apple e altri» scarica il file `.ics`; su iPhone potrebbe aprirsi come semplice download.
- **Email già scritta:**
  - in v6, «Prenota i controlli di gennaio» apre una email a studio@sottana.com con oggetto e testo pronti;
  - in v7, «Rispondi con il tuo punteggio» fa lo stesso con il risultato del quiz.
  Le risposte arrivano nella casella dello studio: ricordati di leggerle dall'8 gennaio.

---
title: "Notify · Story concluse"
type: reference
status: active
created: 2026-12-24
updated: 2026-12-24
tags: [wiki, notify, storie-concluse]
qmd: "Notify Story concluse"
---

# Notify · Story concluse

Note del modulo su questo argomento. Ogni sezione vale alla data scritta nei metadati della sua fonte: prima di applicarla va confrontata con il codice, le decisioni in `docs/adr/` e i contratti.

- [Story 4.24 — Nomi file .md agnostici](#0045-agnostic-md-filenames-3c519bb4d0) · `stories/0045-agnostic-md-filenames.story.md` · stato done
- [Cluster Test: un'unica pagina email Spatie che invia subito e mostra l'errore](#0053-unify-test-email-pages-e6e8a254ae) · `stories/0053-unify-test-email-pages.story.md` · stato done
- [Cluster Test: una pagina Send Email, una Send Sms, scelte da enum](#0055-unify-test-cluster-channels-6c6d53714a) · `stories/0055-unify-test-cluster-channels.story.md` · stato done
- [Invia notifiche: dopo l'invio l'utente vede cosa è successo](#0058-esito-invio-notifiche-in-blocco-46e3656700) · `stories/0058-esito-invio-notifiche-in-blocco.story.md` · stato done
- [Risolto conflitto merge *Interface vs *Contract su contratti provider Notify](#0110-resolve-conflict-interface-conflict-ba7b079337) · `stories/0110-resolve-conflict-interface-conflict.story.md` · stato done
- [Risolto conflitto merge *Interface vs *Contract su contratti provider Notify](#0111-resolve-contract-interface-conflict-f944d89d3f) · `stories/0111-resolve-contract-interface-conflict.story.md` · stato done
- [git-status-fleet-merge-markers-notify](#0120-git-status-fleet-merge-markers-notify-6bc8080523) · `stories/0120-git-status-fleet-merge-markers-notify.story.md` · stato done
- [Risolto conflitto merge *Interface vs *Contract su contratti provider Notify](#0124-resolve-contract-interface-conflict-1f8427e0a0) · `stories/0124-resolve-contract-interface-conflict.story.md` · stato done
- [Risolto conflitto merge *Interface vs *Contract su contratti provider Notify](#0134-resolve-contract-interface-conflict-e9c47a55a1) · `stories/0134-resolve-contract-interface-conflict.story.md` · stato done

<a id="0045-agnostic-md-filenames-3c519bb4d0"></a>

## Story 4.24 — Nomi file .md agnostici

Fonte `stories/0045-agnostic-md-filenames.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-11-23
qmd: "4.24.agnostic md filenames.story"
issues: []
discussions: []
title: Nomi file .md agnostici (rimozione token di progetto)
epic: 4
story: 24
status: done
module: Notify
date: 2026-08-26
~~~

</details>

#### Fase BMAD
Build + Measure (esecuzione + verifica). Nessun codice applicativo toccato: solo documentazione.

#### Contesto
I moduli (`laravel/Modules/*`) sono riusati in piu' progetti. Un nome file che cita un progetto
specifico (`fixcity`) rende il modulo non agnostico: qui il progetto e' `base_ptvx_fila5` (ptvx).

#### Regola
Nessun file `.md` del repository puo' contenere il nome di un progetto nel filename.

Mappatura applicata (deterministica, in ordine):

| Pattern | Sostituzione | Esempio |
|---|---|---|
| `^<progetto>-` | rimosso | `fixcity-competitor-census.md` → `competitor-census.md` |
| `[-_]of[-_]<progetto>` | rimosso | `ZEN_OF_FIXCITY.md` → `ZEN.md` |
| `<PROGETTO>_` | `APP_` | `fixcity-improvement-progress-1.md` → `APP_IMPROVEMENT_PROGRESS_1.md` |
| `<progetto>-` / `-<progetto>` | `app-` / `-app` | `zen-of-fixcity.md` → `zen.md` |

Collisione con file gia' esistente: se il contenuto e' identico dopo normalizzazione
(`sed 's/<progetto>/app/gI'`) il sorgente si elimina, altrimenti si segnala e si decide a mano.

#### Esecuzione (2026-08-26)
- 5 rename (`git mv`): `Notify/docs/ZEN.md`, `_da-riconciliare/{ZEN,zen}[.DIVERGENZA].md`
- 1 eliminazione duplicato: `../reports/fixcity-improvement-progress-1.md`
  (near-duplicate di `APP_IMPROVEMENT_PROGRESS_1.md`: 42 righe di diff, tutte nomi/URL di progetto)
- 2 file con link aggiornati: `../wiki/integrations/_da-riconciliare/zen-2.divergenza.md`,
  `Xot/docs/wiki/concepts/laraxot-religion-phpstan-fixes.md`
- Il resto del set (24 file, censiti a inizio sessione) risultava gia' rinominato da sessioni precedenti.

#### Verifica reale
```bash
find . -type f -iname '*fixcity*' -name '*.md' \
  -not -path '*/node_modules/*' -not -path '*/vendor/*' -not -path '*/.git/*' | wc -l   # 0
grep -rl --include='*.md' -e 'ZEN_OF_FIXCITY' -e 'zen-of-fixcity' . | wc -l              # 0
```

#### Debito residuo (fuori scope della richiesta)
Nomi non-`.md` ancora con token di progetto:
`bashscripts/tools/cleanup-fixcity-names.sh`, `bashscripts/git/conflict-resolution/fix_git_conflicts_fixcity.sh`,
`bashscripts/ai/.devcontainer/fixcity-vhost.conf`, 3 `fixcity-module-basemodel.mdc`,
2 `*.md.bak` in `Xot/docs/wiki/raw/`.

Collegate: [[markdown-naming-convention]], [[module_independence]].


<a id="0053-unify-test-email-pages-e6e8a254ae"></a>

## Cluster Test: un'unica pagina email Spatie che invia subito e mostra l'errore

Fonte `stories/0053-unify-test-email-pages.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "STORY — Cluster Test: email che non arriva senza errori → pagina email unica Spatie, invio sincrono, diagnostica"
type: story
status: done
date: 2026-12-11
module: Notify
decision-makers: Marco Sottana
qmd: "notify cluster test send spatie email page queue worker sincrono unificazione SendEmail SendEmailPage SendAwsEmailPage mail templates diagnostica"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/423"
related:
  - ../contracts/send-mail-template-now-action.md
  - ../adr/0003-notify-owns-delivery-contract.md
  - ../adr/0006-test-cluster-sends-synchronously-from-enums.md
~~~

</details>

#### Context and Problem Statement

Da `/notify/admin/test/send-spatie-email-page` l'invio a un indirizzo reale mostrava «check your
email client» ma l'email non arrivava, senza alcun errore. Causa: `RecordNotification` e'
`ShouldQueue`, `QUEUE_CONNECTION=database` e **nessun queue worker** e' attivo (verificato
2026-12-11: 2 job `RecordNotification` in `jobs`, attempts=0, nessun processo `queue:work`).
In piu' il cluster aveva quattro pagine email sovrapposte (`SendEmail`, `SendEmailPage` — stesso
contratto, codice quasi identico —, `SendAwsEmailPage`, `SendSpatieEmailPage`), tre delle quali
senza gestione errori. Il cluster Test serve a provare i canali: come lo rendiamo onesto?

#### Decision Drivers

- Reclamo utente: nessun errore visibile quando l'invio fallisce o non parte.
- Decisione di progetto: i contenuti email passano da spatie/laravel-database-mail-templates.
- Una pagina di prova deve esercitare lo stesso codice della produzione (`RecordNotification::toMail()`).
- Non rompere URL esistenti; niente cancellazione di file.

#### Considered Options

- Status quo (pagine separate, invio in coda).
- Avviare un worker / `schedule:run` (infrastruttura di produzione: decisione dell'utente).
- **Action sincrona + pagina unica con selettore mailer e diagnostica; vecchie pagine → redirect.**

#### Decision Outcome

Scelta: **Action sincrona + pagina unica**, perche' rende l'esito verificabile subito e unifica
i tre form senza perdere funzioni (il «AWS» diventa `?mailer=ses`).

- `SendMailTemplateNowAction` (contratto `NOTIFY-MAILNOW-INV-1..5`): costruisce il messaggio con
  `RecordNotification::toMail()` e lo spedisce con `Mail::mailer($mailer)->send()` senza coda.
- `SendSpatieEmailPage`: destinatario precompilato con l'email dell'utente, select **mailer**
  (chiavi di `config('mail.mailers')`), template, corpo opzionale come dato extra; callout
  «Configurazione email» con mailer di default, mittente, coda e avvisi (mailer di default non
  definito, notifiche ferme in coda); errore persistente `Classe: messaggio` + `report()`;
  successo con mailer e Message-ID.
- `SendEmail`, `SendEmailPage`, `SendAwsEmailPage`: estendono la pagina unica, fuori dalla
  navigazione, `mount()` reindirizza (AWS con `mailer=ses`).
- `TestSmtpPage`: stesso trattamento errori (prima eccezione grezza / falso successo).

##### Consequences

- Buono: l'utente vede subito se il server ha accettato il messaggio o perche' no.
- Buono: una sola pagina email; l'avviso in coda rende visibile il problema di produzione.
- Cattivo: la pagina non prova il percorso *in coda*; quello dipende dal worker (vedi Aperti).

#### Confirmation

- `tests/Feature/Actions/Mail/SendMailTemplateNowActionTest.php` (5 test) +
  `tests/Unit/Architecture/TestClusterAuthorizationTest.php` (33): 38 passed.
- PHPStan (livello progetto) sui file toccati: 0 errori. Render Livewire reale della pagina e
  redirect di `SendAwsEmailPage` verificati via tinker con la config di produzione.

#### Aperti ([ATTESA-UMANO])

1. **Nessun queue worker in produzione**: tutte le `RecordNotification` (inviti, registrazioni…)
   restano in `jobs`. Serve un daemon `php artisan queue:work` (Ploi → Queue) o `schedule:run`
   in crontab. Decisione infrastrutturale.
2. **`.env` vs config cache**: `.env` ha `MAIL_MAILER="mailtrap"` (mailer non definito in
   `config/mail.php`) e `MAIL_FROM_ADDRESS=amministrazione@...`, mentre la cache attiva usa `smtp`
   e `marco@...`. Un `config:clear`/`config:cache` (anche `composer test`!) rompe l'invio di
   tutte le email. Correggere `.env` prima di rigenerare la cache.
3. I 2 job fermi in coda: eliminarli o elaborarli (`queue:work --once`) — partono email reali.

#### Seguito

Estesa da [unify-test-cluster-channels](#0055-unify-test-cluster-channels-6c6d53714a) (#424): la pagina canonica ora e' `SendEmail`, `SendSpatieEmailPage` e' un redirect.


<a id="0055-unify-test-cluster-channels-6c6d53714a"></a>

## Cluster Test: una pagina Send Email, una Send Sms, scelte da enum

Fonte `stories/0055-unify-test-cluster-channels.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "STORY — Cluster Test: Send Email e Send Sms unici, MailerEnum con Mailtrap, SMS sincroni"
type: story
status: done
date: 2026-12-11
module: Notify
decision-makers: Marco Sottana
qmd: "notify cluster test send email send sms MailerEnum SmsDriverEnum mailtrap custom smtp netfun redirect unificazione sincrono"
issues:
  - "https://github.com/laraxot/base_techplanner_fila5/issues/424"
related:
  - ./0053-unify-test-email-pages.story.md
  - ../adr/0006-test-cluster-sends-synchronously-from-enums.md
  - ../contracts/send-mail-template-now-action.md
  - ../contracts/send-sms-now-action.md
  - ./0050-mailtrap-sdk-bridge-study.story.md
~~~

</details>

#### Context and Problem Statement

Dopo #423 la pagina email era unica ma si chiamava ancora `SendSpatieEmailPage`, `TestSmtpPage`
restava separata, gli SMS avevano due pagine (`SendSmsPage`, `SendNetfunSmsPage`) con lo stesso
falso «inviato» dovuto alla coda, e la select mailer elencava le chiavi di config: Mailtrap
mancava perche' `config/mail.php` non aveva il mailer `mailtrap` (story 0027 completata solo a
meta'). Come rendiamo il cluster Test coerente, tipizzato e capace di provare Mailtrap?

#### Decision Drivers

- Richiesta utente: «Send Email» e «Send Sms» come uniche pagine; select mailer basata su enum, con Mailtrap.
- La pagina deve dire perche' un canale non funziona (chiavi mancanti, coda, cache).
- Una sola lista di driver SMS: la factory aveva una mappa propria, l'enum un solo case.

#### Brainstorming (sintesi)

| Idea | Esito |
|---|---|
| Select dalle chiavi di `config('mail.mailers')` | scartata: non tipizzata, nasconde i mailer mancanti (Mailtrap) |
| `MailerEnum` + `missingConfiguration()` | **scelta**: il mailer mancante si vede, l'errore nomina le chiavi |
| Disabilitare le opzioni non configurate | scartata: l'utente non capirebbe perche'; meglio selezionabile + errore preciso |
| Test SMTP come pagina a parte | scartata: diventa il mailer `custom-smtp` con sezione condizionale |
| Mittente modificabile | **scelta**: Mailtrap richiede un dominio verificato |
| SMS da template o testo libero | **scelta**: `sms_template` del MailTemplate, come la produzione |
| Cancellare le pagine legacy | scartata (regola: niente cancellazioni): stub con trait `RedirectsToCanonicalPage` |
| Avviso «.env piu' recente della config cache» | **scelta**: e' la causa reale per cui Mailtrap risultava non configurato |
| `config:cache` da parte dell'agente | scartata: `.env` ha `MAIL_MAILER=resend` senza `RESEND_KEY` → romperebbe tutte le email |

#### Considered Options

- Rinominare soltanto le pagine.
- **Enum come unica fonte + Action sincrone + pagine canoniche `SendEmail` / `SendSms`.**

#### Decision Outcome

Scelta: **enum + Action sincrone + pagine canoniche** (ADR 0006).

- `config/mail.php`: mailer `mailtrap` (transport `mailtrap-sdk` di railsware/mailtrap-php) e `mailjet`.
- `MailerEnum`, `SmsDriverEnum` (7 driver, `actionClass()`); `SmsActionFactory` usa l'enum.
- `SendMailTemplateNowAction`: `MailerEnum`, SMTP personalizzato, mittente; `SendSmsNowAction` nuova.
- `SendEmail` e `SendSms` canoniche con callout di diagnostica; `SendSpatieEmailPage`,
  `SendEmailPage`, `SendAwsEmailPage`, `TestSmtpPage`, `SendSmsPage`, `SendNetfunSmsPage` → redirect.
- Traduzioni it/en (`mailer_enum`, `send_email`, `send_sms`).

##### Consequences

- Buono: Mailtrap selezionabile e verificato dal vivo (invio accettato, Message-ID
  `941d6850-f575-11f1-0000-f11143f705dc`, config letta da `.env` senza cache).
- Buono: un provider in piu' = un case.
- Cattivo: finche' la config cache e' vecchia, in produzione Mailtrap risulta «non configurato».

#### Confirmation

- Pest: suite Notify; nuovi `MailerEnumTest`, `SmsDriverEnumTest`, `SendSmsNowActionTest`,
  `TestClusterCanonicalPagesTest`; aggiornati `SendMailTemplateNowActionTest`,
  `TestSmtpPagePasswordNotPrefilledTest` (ora su `SendEmail`), `NotifyEnumsCoverageTest`.
- PHPStan sui file toccati: 0 errori.

#### Aperti ([ATTESA-UMANO])

1. `.env`: `MAIL_MAILER=resend` ma `RESEND_KEY` assente. Scegliere `mailtrap` (verificato) o
   `smtp`, poi `php artisan config:cache`. Fino ad allora la cache usa `smtp`.
2. Queue worker in produzione (da #423).
3. Template con slug `-2` in `mail_templates`: dato sporco da rinominare.
4. Duplicato: `tests/Unit/Filament/TestSmtpPagePasswordNotPrefilledTest.php` e
   `tests/Unit/Filament/Pages/…` sono lo stesso test (pulizia da story dedicata).

#### Seguito

Estesa a tutti i canali da [test-cluster-one-page-per-channel](storie-aperte.md#0054-test-cluster-one-page-per-channel-af6cfd2fa5) (#425).


<a id="0058-esito-invio-notifiche-in-blocco-46e3656700"></a>

## Invia notifiche: dopo l'invio l'utente vede cosa è successo

Fonte `stories/0058-esito-invio-notifiche-in-blocco.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
title: "Invia notifiche: l'esito in una notifica Filament (messe in coda, saltati per canale, errori)"
type: story
module: Notify
status: done
updated: 2026-12-14
issue: 440
related:
  - 0057-invio-in-blocco-quota-resend.story.md
~~~

</details>

#### Segnalazione (Marco, 14/12/2026)

«Quando faccio invia notifiche deve apparire il solito Filament notification che ti mostra quante notifiche sono state
mandate, forse anche altri strumenti che potresti suggerire.»

#### Causa

- `SendRecordsNotificationBulkAction` chiamava l'Action e scartava il risultato: nessuna notifica Filament.
- Il risultato stesso mentiva: `SendRecordNotificationAction` era `void` e saltava in silenzio i record senza recapito,
  quindi `successCount` contava `count($channels)` per ogni record, anche per chi non aveva email o cellulare.
- Le traduzioni `notify::actions.send_notification_bulk.notifications.*` esistevano ma nessun codice le usava.
- In HEAD l'Action singola conteneva un `dddx($to)` di debug (già tolto nella copia di lavoro in produzione).

#### Fatto

- `SendRecordNotificationAction` ritorna i canali messi davvero in coda (contratto aggiornato).
- `SendRecordsNotificationAction` converte i canali in `ChannelEnum`, conta `successCount` sui canali in coda,
  `skippedByChannel` e `recordsReached` (`SendNotificationBulkResultData`, campi con default: compatibile).
- `SendRecordsNotificationBulkAction::resultNotification()`: notifica persistente; titolo «N notifiche messe in coda per
  l'invio», righe «Destinatari raggiunti», «Canale: N saltati perché senza recapito», errori col primo messaggio, rimando a
  Job › Jobs Falliti. Verde se tutto è partito, giallo se qualcuno è saltato o fallito, rosso se nulla è partito.
- «Messe in coda», non «inviate»: `RecordNotification` è `ShouldQueue`; il rifiuto del provider (quota Resend, story 0057)
  arriva dopo, nel worker.

#### Verifica

- Test: `SendRecordsNotificationActionTest` (saltati per canale), `SendRecordsNotificationBulkActionTest` (titolo, righe,
  colori). PHPStan 0 sui file toccati.
- Flusso reale su clienti veri (`Notification::fake()`, transazione annullata, nulla inviato): azione montata su
  `ListClients`, 8 clienti, Email+SMS → notifica gialla «15 notifiche messe in coda per l'invio», «Destinatari raggiunti:
  8 su 8», «Mail: 1 saltato»; le notifiche finte registrate erano 15.

#### Proposte (non fatte, da decidere)

- Anteprima nel modal prima di inviare: «Stai per inviare a N destinatari: X hanno email, Y no» (+ quota giornaliera
  del provider, vedi 0057).
- Storico degli invii in blocco (chi, quando, template, numeri) per poter rimandare ai soli saltati o falliti.
- Azione «Rimanda ai falliti» che rimette in coda i job falliti di quel template.


<a id="0110-resolve-conflict-interface-conflict-ba7b079337"></a>

## Risolto conflitto merge *Interface vs *Contract su contratti provider Notify

Fonte `stories/0110-resolve-conflict-interface-conflict.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
type: story
module: Notify
title: "Risolto conflitto merge *Interface vs *Contract su contratti provider Notify"
status: done
decision: tutti i contratti Notify usano il suffisso `Contract` (mai `Interface`)
date: 2026-12-02
references:
  - ADR Xot/0046-contracts-suffix-contract-not-interface.md
  - BMAD story 0019-merge-laraxot-dev-contract-not-interface.story.md
~~~

</details>

Risolvere i marker di conflitto lasciati dal merge `laraxot/dev` sui contratti provider Notify: su `SendBotmanTelegramAction`, `SendNutgramTelegramAction`, `SendOfficialTelegramAction`, `Send360dialogWhatsAppAction` (e relativi `use` / `implements`) il lato HEAD usava `TelegramProviderActionInterface` / `WhatsAppProviderActionInterface`, il lato dev usava `TelegramProviderActionContract` / `WhatsAppProviderActionContract`.

### Decisione

Risolto a favore del suffisso `Contract` (convenzione consolidata nel modulo Notify e in tutto il codebase Laraxot: `UserContract`, `ModelContract`, `SchedaContract`, ...). I file `*Interface` duplicati sono stati eliminati (`NotificationDispatcherInterface`, `TelegramProviderActionInterface`, `WhatsAppProviderActionInterface`). Non esiste alias tra i due tipi in PHP: tenere entrambi rompe i type-hint e le factory.

### File modificati

- `app/Actions/Telegram/SendBotmanTelegramAction.php` — `use` + `implements` da `TelegramProviderActionInterface` a `TelegramProviderActionContract`
- `app/Actions/Telegram/SendNutgramTelegramAction.php` — idem
- `app/Actions/Telegram/SendOfficialTelegramAction.php` — idem
- `app/Actions/WhatsApp/Send360dialogWhatsAppAction.php` — `use` + `implements` da `WhatsAppProviderActionInterface` a `WhatsAppProviderActionContract`
- `app/Contracts/TelegramProviderActionInterface.php` — eliminato
- `app/Contracts/WhatsAppProviderActionInterface.php` — eliminato
- `app/Contracts/NotificationDispatcherInterface.php` — eliminato
- `app/Factories/TelegramActionFactory.php` — già `*Contract`, verificato coerente
- `app/Factories/WhatsAppActionFactory.php` — già `*Contract`, verificato coerente

### Gate eseguiti (da `laravel/`)

- `php -l` su tutti e 4 i file modificati: **OK**, nessun errore di sintassi
- `./vendor/bin/phpstan analyse` sui 4 file modificati: **OK**, 0 errori
- `./vendor/bin/pest ... Modules/Notify/tests/Unit/Contracts/ContractsUseContractSuffixTest.php`: **1 passed**, 5 assertion — verifica che nessun `*Interface` esista e che le factory restituiscano i tipi `*Contract`

### Rischi residui

- I restanti moduli (`Activity`, `Job`, `Pdnd`, ...) potrebbero ancora dichiarare `*Interface` duplicati — da verificare e migrare nelle rispettive story BMAD.
- I 172 file con marker di conflitto (documentazione, prompt, script bash) devono essere risolti singolarmente: nessun PHP ha più marker, ma docs e tool devono essere puliti prima del commit finale.


<a id="0111-resolve-contract-interface-conflict-f944d89d3f"></a>

## Risolto conflitto merge *Interface vs *Contract su contratti provider Notify

Fonte `stories/0111-resolve-contract-interface-conflict.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
type: story
module: Notify
title: "Risolto conflitto merge *Interface vs *Contract su contratti provider Notify"
status: done
decision: tutti i contratti Notify usano il suffisso `Contract` (mai `Interface`)
date: 2026-12-02
references:
  - ADR Xot/0046-contracts-suffix-contract-not-interface.md
  - BMAD story 0019-merge-laraxot-dev-contract-not-interface.story.md
~~~

</details>

Testo uguale o quasi a [Risolto conflitto merge *Interface vs *Contract su contratti provider Notify](#0110-resolve-conflict-interface-conflict-ba7b079337). Originale: `git cat-file -p 9bf7f908eadb28d9380422945b3317702048f276`.


<a id="0120-git-status-fleet-merge-markers-notify-6bc8080523"></a>

## git-status-fleet-merge-markers-notify

Fonte `stories/0120-git-status-fleet-merge-markers-notify.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
tags: [documentation]
created: 2026-09-26
qmd: "git status fleet merge markers notify.story"
issues: []
discussions: []
title: "Bonifica marker merge committati — Notify"
type: story
module: Notify
epic: quality
story_id: "git-status-fleet-merge-markers-notify"
status: done
track: quality/fleet
related:
  - ../../../Xot/docs/bmad/stories/merge-marker-fleet-residue.story.md
updated: 2026-09-26
~~~

</details>

#### Contesto

Il processo automatico "laraxot" ha committato marker di merge conflict non
risolti in file docs. Strategia canonica (story Xot
`merge-marker-fleet-residue`): HEAD pulito → `git checkout HEAD -- file`;
HEAD sporco → restore blob ultimo commit pulito in history.
Tool: `bashscripts/tools/resolve-merge-markers.sh`.

#### Git status iniziale

- Branch: `dev`, up to date con `laraxot/dev`, working tree clean.
- `.gitattributes`: nessun marker.

#### Risultati

| Metrica | Valore |
|---|---|
| File candidati (script, marker `<<<`/`>>>`) | 2 |
| RESTORE_HEAD | 0 |
| RESTORE_HIST (script) | 2 |
| RESTORE_HIST (extra: `=======` orfani) | 11 |
| MANUAL / MANUAL_UNTRACKED | 0 |
| `git status --porcelain` post-apply | 13 |

Dettaglio:
- Script: `../../wiki/agents-2.md`, `docs/wiki/session-summary.md` ← `13ced713` (commits_reverted=1).
- Extra: 11 file con separatore `=======` orfano (cleanup parziale precedente:
  i marker `<<<`/`>>>` erano già stati rimossi, residuando il separatore tra le
  due alternative). Non rilevati dal grep candidati dello script; trovati in
  verifica con detection estesa (`=`, `|` inclusi). Tutti ripristinati dal
  blob pulito `604a432b` (commits_reverted=1 ciascuno):
  `docs/phpstan-fixes.md`, `docs/correzioni-phpstan-completate-3.md`,
  `../../email-backup-2.md`, `docs/rendicontazione/reports/{FINAL_DOCUMENTATION_REPORT,
  FINAL_SUCCESS_REPORT, DOCUMENTATION_UPDATE_COMPLETE,
  DOCUMENT_ROOT_UPDATE_SUMMARY, THEME_UPDATE_FINAL_REPORT,
  MULTI_AGENT_FINAL_REPORT, TRANSLATION_AUDIT_SUMMARY,
  THEME_DOCUMENTATION_UPDATE_COMPLETE}.md`.

Nota per lo script: il detection dei candidati cerca solo `^(<{7,8}|>{7,8})`;
residui con solo `=======`/`|||||||` orfani sfuggono. Valutare estensione
del grep iniziale.

#### MANUAL irrisolti

Nessuno.

#### Verifica finale

- Zero marker `<<<<<<<`/`=======`/`>>>>>>>`/`|||||||` fuori dai code fence
  (detection estesa su tutti i 4 tipi di marker).
- Nessun commit effettuato.

#### Pest

Skip: intervento solo su file documentazione (`.md`).


<a id="0124-resolve-contract-interface-conflict-1f8427e0a0"></a>

## Risolto conflitto merge *Interface vs *Contract su contratti provider Notify

Fonte `stories/0124-resolve-contract-interface-conflict.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
updated: 2026-12-16
type: story
module: Notify
title: "Risolto conflitto merge *Interface vs *Contract su contratti provider Notify"
status: done
decision: tutti i contratti Notify usano il suffisso `Contract` (mai `Interface`)
date: 2026-12-02
references:
  - ADR Xot/0046-contracts-suffix-contract-not-interface.md
  - BMAD story 0019-merge-laraxot-dev-contract-not-interface.story.md
~~~

</details>

Testo uguale o quasi a [Risolto conflitto merge *Interface vs *Contract su contratti provider Notify](#0110-resolve-conflict-interface-conflict-ba7b079337). Originale: `git cat-file -p 9bf7f908eadb28d9380422945b3317702048f276`.


<a id="0134-resolve-contract-interface-conflict-e9c47a55a1"></a>

## Risolto conflitto merge *Interface vs *Contract su contratti provider Notify

Fonte `stories/0134-resolve-contract-interface-conflict.story.md` · stato done

<details><summary>Metadati della fonte</summary>

~~~yaml
type: story
module: Notify
title: "Risolto conflitto merge *Interface vs *Contract su contratti provider Notify"
status: done
decision: tutti i contratti Notify usano il suffisso `Contract` (mai `Interface`)
date: 2026-12-02
references:
  - ADR Xot/0046-contracts-suffix-contract-not-interface.md
  - BMAD story 0019-merge-laraxot-dev-contract-not-interface.story.md
~~~

</details>

Testo uguale o quasi a [Risolto conflitto merge *Interface vs *Contract su contratti provider Notify](#0110-resolve-conflict-interface-conflict-ba7b079337). Originale: `git cat-file -p 33c89ac5d9a4a3f2bbb59289d4be044b1d84a901`.

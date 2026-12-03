---
title: "ADR — Configurazione Notify centralizzata"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-26
module: Notify
qmd: "notify adr configurazione centralizzata contesto driver decisione alternative scartate conseguenze conferma"
decision-makers: [team back office]
---

# ADR — Configurazione Notify centralizzata

## Contesto

Notify carica la configurazione tramite il suo adapter centralizzato e lascia ai provider solo il comportamento di consegna. Le configurazioni sensibili e variabili per ambiente devono essere gestite centralmente per evitare `env()` sparsi e configurazioni divergenti.

## Driver della decisione

- Evitare `env()` sparsi e configurazioni divergenti.
- Le tre origini di configurazione sono: il file del modulo `Modules/Notify/config/notify.php` (es. `notify.notify.inbound_token`, `notify.notify.mailjet_webhook_token`), il file `laravel/config/notify-env.php` (con `env()`), e le impostazioni per installazione lette da `Datas/NotifyConfigData` (file tenant `notify` in `laravel/config/local/fixcity/notify.php`).
- Le credenziali dei fornitori sono lette dalle Action con `config()` da `services.*` (telegram, twilio, vonage, facebook, 360dialog, netfun), `esendex.*` e `sms.drivers.*`, e da `notify.*` per i valori specifici del modulo.

## Decisione

Notify carica la configurazione tramite il suo adapter centralizzato e lascia ai provider solo il comportamento di consegna. La configurazione è cacheabile e verificabile; ogni nuovo canale deve passare dal contratto Notify.

## Alternative scartate

- Leggere segreti direttamente da provider o view.
- Configurare singolarmente ogni provider con `env()` sparsi nel codice.

## Conseguenze

La configurazione è cacheabile e verificabile; ogni nuovo canale deve passare dal contratto Notify. Il codice segue la decisione dal 2026-11-26.

## Conferma

- `cd laravel && vendor/bin/pest Modules/Notify/tests/Unit/Datas/NotifyConfigDataTest.php`: fallisce se i default di `NotifyConfigData` cambiano, se il file tenant `notify` non li sovrascrive o se un segreto diventa una proprietà.
- Review ripetibile: `cd laravel && rg -n 'env\(' Modules/Notify/app Modules/Notify/config --glob '*.php'` deve trovare solo commenti (il 2026-11-26: `config/notify.php:10` e `Providers/Concerns/MergesNotifyConfigFromEnv.php:12`).

## Verifica

- `vendor/bin/pest Modules/Notify/tests/Unit/Datas/NotifyConfigDataTest.php`: fallisce se i valori di `NotifyConfigData` non arrivano dal file di configurazione del tenant o se i default cambiano.
- `cd laravel && rg -n 'env\(' Modules/Notify/app Modules/Notify/config --glob '*.php'` deve trovare solo commenti (il 2026-11-26: `config/notify.php:10` e `Providers/Concerns/MergesNotifyConfigFromEnv.php:12`).

## Stato attuale

Il codice segue la decisione solo in parte (lettura del 2026-11-26, Pest non eseguito):

- Telegram ha il token definito due volte: `laravel/config/notify-env.php:143` (`notify.telegram.drivers.official.token`, fuso in `notify.telegram.*`) e `laravel/config/local/fixcity/services.php:33` (`services.telegram.token`); le tre Action Telegram leggono solo `services.telegram.token` (`Actions/Telegram/Send*TelegramAction.php:48`).
- Il default dell'indirizzo mittente è contraddetto: `Modules/Notify/config/notify.php:52` ha `noreply@localhost` (il commento dice che il vecchio `noreply@fixcity.eu` è stato tolto), ma `laravel/config/notify-env.php:18` lo ripropone e `mergeNotifyCompanyConfig` lo scrive sempre su `notify.notify.email.default_from_address`: in pratica vince `noreply@fixcity.eu`.
- La regola `larastan.noEnvCallsOutsideOfConfig` è commentata in `laravel/phpstan.neon:27` e non compare in `laravel/phpstan-strict.neon`: la versione precedente di questo ADR la dava per attiva.

## Conclusione

La configurazione centralizzata è la base solida per la scalabilità del modulo Notify. Il debito residuo (letture multiple di chiavi di configurazione) deve essere risolto con refactoring mirato nei prossimi sprint.
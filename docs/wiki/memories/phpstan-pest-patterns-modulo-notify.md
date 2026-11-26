---
issues: []
discussions: []
title: "PHPStan + Pest — pattern risolti nel modulo Notify"
type: memory
module: Notify
created: 2026-07-06
updated: 2026-10-20
tags: [phpstan, pest, testing, patterns, sms-actions, bmad, second-brain]
qmd: "phpstan pest HigherOrderExpectation Internal error Assert BusinessLogic modulo notify"
status: active
related:
  - ../../regole-critiche/phpstan-test-mai-escludere.md
  - ../concepts/phpstan-pest-test-doubles.md
  - ../../../../Geo/docs/testing.md
  - ../../../../Cms/docs/testing.md
  - ../../../../User/docs/wiki/concepts/usercontract-boundary.md
---

# PHPStan + Pest — pattern risolti (Notify)

SSoT del modulo Notify per la **campagna condivisa** Pest + PHPStan (famiglia
`HigherOrderExpectationTypeExtension` → `Internal error` che blocca
`phpstan analyse Modules/<Modulo>`). Stesso fix in Geo, Cms e User: correggere
i test, **mai** escludere `tests/` dalla config.

Regola assoluta: [phpstan test mai escludere](../../regole-critiche/phpstan-test-mai-escludere.md).

## 1. `$this->property` in `beforeEach` — undefined property

**Errore:** `Access to an undefined property Pest\PendingCalls\TestCall::$action`

**Causa:** PHPStan vede `$this` nei closure di `beforeEach`/`it()` come
`Pest\PendingCalls\TestCall`, non come l'istanza del test. Qualsiasi
`$this->xxx = ...` in `beforeEach` risulta una property non dichiarata su
quella classe.

**Fix:** Non usare `$this->property` in `beforeEach`. Instanziare localmente
in ogni `it()`:
```php
// PRIMA (sbagliato per PHPStan)
beforeEach(function () {
    $this->action = new SendAgiletelecomSMSAction;
});
it('can be instantiated', function () {
    expect($this->action)->toBeInstanceOf(...);
});

// DOPO (corretto)
it('can be instantiated', function () {
    $action = new SendAgiletelecomSMSAction;
    /** @phpstan-ignore method.internalClass */
    expect($action)->toBeInstanceOf(SendAgiletelecomSMSAction::class);
});
```

## 2. `method.internalClass` su `expect()` — file senza namespace

**Errore:** `Call to method toBeTrue() of internal class Pest\Mixins\Expectation<TValue> from outside its root namespace Pest.`

**Causa:** File Pest senza `namespace` dichiarato sono nel namespace globale.
PHPStan non vede il bridge Pest e tratta `Expectation` come internal.

**Fix:** Aggiungere `/** @phpstan-ignore method.internalClass */` prima di
ogni riga che inizia una chain `expect()` o `it()->with()`.

Nota: i file Notify come `emailtemplatestest.php`, `jsoncomponentstest.php`,
e i test SMS sono tutti senza namespace per design — il `@phpstan-ignore`
inline è la soluzione corretta (non aggiungere namespace, non modificare
`phpstan.neon`).

## 3. `use function Safe\xxx` duplicato con `Pest.php` bootstrap

**Errore:** `Cannot use function Safe\class_uses as class_uses because the name is already in use`

**Causa:** `Modules/Notify/tests/Pest.php` importa già `use function Safe\file_get_contents`.
Se un test file aggiunge la stessa import, PHPStan processa entrambi nel
medesimo scope e vede un duplicato.

**Fix:** Usare FQCN diretto invece di import:
```php
// SBAGLIATO
use function Safe\class_uses;
$traits = class_uses($action);

// CORRETTO
$traits = \Safe\class_uses($action);
```

## 4. File SMS action tests — struttura finale corretta

I test dei file `Send*SMSActionTest.php` devono seguire questo pattern:
- No `namespace` declaration
- No `use function Safe\file_get_contents` (già in Pest.php)
- No `use function Safe\class_uses` (già in Pest.php)
- No `beforeEach` con `$this->property`
- `\Safe\file_get_contents($filename)` (FQCN)
- `\Safe\class_uses($action)` (FQCN)
- `/** @phpstan-ignore method.internalClass */` prima di ogni `expect()`

## 5. `assertReflectionTypeName()` non disponibile senza `uses()`

Funzione definita in `Pest.php` ma **non caricata** per file test senza
`uses(TestCase::class)`. Causa: Pest bootstrapping condizionale.

Fix: sostituire con inline equivalente:
```php
// INVECE DI:
assertReflectionTypeName($params[0]->getType(), SmsData::class);

// USARE:
$type = $params[0]->getType();
/** @phpstan-ignore method.internalClass */
expect($type)->toBeInstanceOf(\ReflectionNamedType::class);
/** @phpstan-ignore method.internalClass */
expect($type instanceof \ReflectionNamedType ? $type->getName() : '')->toBe(SmsData::class);
```

## 6. `namespace` + `uses(TestCase::class)` = PDOException su test reflection

Qualsiasi `uses(TestCase::class)` carica il bootstrapping completo del
framework, compreso il tentativo di connessione al database. Per file
che fanno solo reflection (no DB, no modelli), rimuovere sia il `namespace`
che il `uses()`. Se il file ha il namespace, Pest non mappa correttamente
il TestCase dal bootstrap.

## 7. `pest-plugin-phpstan` — Internal error su higher-order Pest

**Errore:** `Internal error` durante `phpstan analyse Modules` (analisi abortita sull'intero modulo).

**Causa:** `HigherOrderExpectationTypeExtension` di `pest-plugin-phpstan` va in crash su chain come
`expect(SomeClass::class)->toBeSubclassOf(...)`, `expect($value)->toContain(...)` su array, e in generale
sui mixin higher-order di Pest (`->not`, `->toEqual` su tipi complessi).

**Perché non escludere i test:** un `Internal error` mascherato da `excludePaths`
lascia il modulo fuori dal gate PHPStan; la campagna zero-errori richiede fix
nel sorgente del test, non config.

**Fix (preferito):** Nei test *Business Logic* dei modelli usare **solo**
`PHPUnit\Framework\Assert` (`assertSame`, `assertIsArray`, `assertContains`, …)
senza chain `expect()->…`. Per l'ereditarietà: `Assert::assertSame(BaseModel::class, get_parent_class(Contact::class))`
(non `assertInstanceOf` su `new Contact` — tautologico → `alreadyNarrowedType`).
Per i trait: `\Safe\class_uses(FQCN::class)` + `assertArrayHasKey`.

**File di riferimento Notify:** `tests/Unit/Models/*BusinessLogicTest.php` (Contact, Notification, NotificationType, MailTemplate).

**Allineamento moduli:** [Geo testing](../../../../Geo/docs/testing.md), [Cms testing](../../../../Cms/docs/testing.md).

## 8. `alreadyNarrowedType` / `pest.test.emptyClosure` (wave 2026-10-20)

| Sintomo | Causa | Fix alla sorgente |
|---------|-------|-------------------|
| `assertInstanceOf(Enum::class, $case)` dopo `cases()` | PHPStan sa già il tipo | `assertSame($case->value, …)` o `assertCount` |
| `assertInstanceOf(HasLabel::class, Enum::CASE)` | enum dichiara `implements` | `assertArrayHasKey(HasLabel::class, class_implements(...) ?: [])` |
| `assertInstanceOf(BaseModel::class, new Contact)` | parent noto | `assertSame(BaseModel::class, get_parent_class(Contact::class))` |
| `method_exists($action, 'execute')` | metodo pubblico tipizzato | assert sul return di `execute(...)` / reflection return type |
| `pest.test.emptyClosure` | body vuoto | assert extends/implements reali (sopra), mai `->todo()` per chiudere PHPStan |
| `assertInstanceOf(Channel::class, $channel)` dopo `new Channel` | tipo letterale | `assertSame($channel, app(Channel::class))` dopo `instance()` |

**Verifica lane (path TSV Notify+Job+Cms+Xot):** `file_errors=0`, exit 0, flock + `laravel/phpstan.neon` unico.

**Vietato:** `@phpstan-ignore-file`, baseline giganti, `excludePaths` su `tests/`, modifiche a `phpstan.neon`.

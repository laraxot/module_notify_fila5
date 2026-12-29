<?php

declare(strict_types=1);

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Modules\Notify\Actions\Slack\SendSlackNowAction;
use Modules\Notify\Actions\SMS\SendAgiletelecomSMSv2Action;
use Modules\Notify\Actions\SMS\SendGammuSMSAction;
use Modules\Notify\Actions\Telegram\SendTelegramNowAction;
use Modules\Notify\Datas\SMS\AgiletelecomData;
use Modules\Notify\Datas\SMS\GammuData;
use Modules\Notify\Datas\SmsData;
use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\chmod;
use function Safe\file_get_contents;
use function Safe\file_put_contents;
use function Safe\tempnam;
use function Safe\unlink;

uses(TestCase::class);

/*
 * Difetti visti premendo «Invia» nelle pagine di prova con fornitori finti (#1314).
 */
/**
 * @param  class-string  $class
 */
function resetSmsData(string $class): void
{
    // `make()` tiene la configurazione del primo test che la chiede.
    (new ReflectionProperty($class, 'instance'))->setValue(null, null);
}

test('Gammu riceve il testo, non il percorso di un file, e fuori dalla riga di comando', function (): void {
    $script = tempnam(sys_get_temp_dir(), 'gammu');
    file_put_contents($script, "#!/bin/sh\necho \"\$*\" > '{$script}.args'\ncat > '{$script}.text'\n");
    chmod($script, 0o755);
    config(['sms.drivers.gammu' => ['path' => $script, 'config' => '/dev/null']]);
    resetSmsData(GammuData::class);

    $result = (new SendGammuSMSAction)->execute(SmsData::from(['recipient' => '3331234567', 'body' => 'Perché no? 😀']));

    Assert::assertTrue($result['success']);
    Assert::assertSame('Perché no? 😀', file_get_contents($script.'.text'));
    Assert::assertSame("-c /dev/null sendsms TEXT +393331234567 -autolen 16\n", file_get_contents($script.'.args'));

    file_put_contents($script, "#!/bin/sh\necho 'modem assente' >&2\nexit 2\n");
    try {
        expect(fn (): array => (new SendGammuSMSAction)->execute(SmsData::from(['recipient' => '3331234567', 'body' => 'x'])))
            ->toThrow(Exception::class, 'modem assente');
    } finally {
        resetSmsData(GammuData::class);
        array_map(static fn (string $file) => unlink($file), [$script, $script.'.args', $script.'.text']);
    }
})->group('NOTIFY-GAMMU-INV-3', 'NOTIFY-GAMMU-INV-4', 'NOTIFY-GAMMU-INV-5');

test('Agile Telecom usa l\'indirizzo della configurazione', function (): void {
    config(['sms.drivers.agiletelecom' => [
        'username' => 'u', 'password' => 'p', 'sender' => 'Prova', 'endpoint' => 'https://agile.example.test/invio',
    ]]);
    resetSmsData(AgiletelecomData::class);
    Http::fake(['agile.example.test/*' => Http::response(['credit' => 1])]);

    app(SendAgiletelecomSMSv2Action::class)->execute(SmsData::from(['recipient' => '3331234567', 'body' => 'x']));
    resetSmsData(AgiletelecomData::class);

    Http::assertSentCount(1);
})->group('NOTIFY-AGILEV2-INV-1');

test('il token di Telegram non compare negli errori', function (TelegramDriverEnum $driver): void {
    // Porta 9 locale: connessione rifiutata, l'errore di Guzzle contiene l'indirizzo.
    config(['services.telegram' => ['token' => '123:SEGRETO', 'api_url' => 'http://127.0.0.1:9']]);

    try {
        app(SendTelegramNowAction::class)->execute('1', 'x', $driver);
        Assert::fail('La connessione doveva fallire.');
    } catch (RuntimeException $e) {
        Assert::assertStringNotContainsString('SEGRETO', (string) $e);
        Assert::assertStringContainsString('127.0.0.1', $e->getMessage());
    }
})->with(TelegramDriverEnum::cases());

test('l\'indirizzo del webhook Slack non compare negli errori', function (string $webhook): void {
    Http::fake(fn () => throw new ConnectionException('cURL error 7 for https://hooks.example.test/SEGRETO'));

    try {
        app(SendSlackNowAction::class)->execute('x', $webhook);
        Assert::fail('La connessione doveva fallire.');
    } catch (RuntimeException $e) {
        Assert::assertStringNotContainsString('SEGRETO', $e->getMessage());
    }
})->with(['https://hooks.example.test/SEGRETO', 'https://hooks.example.test:99999/SEGRETO']);

test('le variabili chieste dai messaggi di errore hanno una voce in config/services.php', function (string $key): void {
    $services = require config_path('services.php');

    Assert::assertIsArray($services);
    Assert::assertTrue(Arr::has($services, $key), $key);
})->with([
    'telegram.token', 'twilio.account_sid', 'twilio.auth_token', 'vonage.api_key', 'vonage.api_secret',
    'facebook.access_token', 'facebook.phone_number_id', '360dialog.api_key',
]);

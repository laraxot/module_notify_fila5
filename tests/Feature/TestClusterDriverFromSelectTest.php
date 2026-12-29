<?php

declare(strict_types=1);

use Filament\Notifications\Notification;
use Modules\Notify\Actions\Telegram\SendTelegramNowAction;
use Modules\Notify\Actions\WhatsApp\SendWhatsAppNowAction;
use Modules\Notify\Enums\TelegramDriverEnum;
use Modules\Notify\Enums\WhatsAppDriverEnum;
use Modules\Notify\Filament\Clusters\Test\Pages\SendTelegram;
use Modules\Notify\Filament\Clusters\Test\Pages\SendWhatsApp;
use Modules\Notify\Tests\TestCase;

uses(TestCase::class);

/*
 * Con `->options(XxxEnum::class)` lo stato del campo e' l'istanza dell'enum, non la stringa. Letto solo come stringa,
 * il driver scelto andava perso e partiva quello predefinito, senza alcun errore.
 */

it('invia con il driver WhatsApp scelto nella select', function (): void {
    $used = null;
    $action = Mockery::mock(SendWhatsAppNowAction::class);
    $action->shouldReceive('execute')->once()->andReturnUsing(function (string $to, string $body, ?WhatsAppDriverEnum $driver) use (&$used): never {
        $used = $driver;
        throw new RuntimeException('nessun invio reale nel test');
    });
    app()->instance(SendWhatsAppNowAction::class, $action);

    $page = new class extends SendWhatsApp
    {
        public static function canAccess(): bool
        {
            return true;
        }
    };
    $page->whatsappData = [
        'recipient' => '+393331234567',
        'body' => 'prova',
        'driver' => 'ycloud',
    ];
    $page->sendWhatsApp();

    expect($used)->toBe(WhatsAppDriverEnum::YCLOUD);
});

it('invia con il driver Telegram scelto nella select', function (): void {
    $used = null;
    $action = Mockery::mock(SendTelegramNowAction::class);
    $action->shouldReceive('execute')->once()->andReturnUsing(function (string $chatId, string $text, ?TelegramDriverEnum $driver) use (&$used): never {
        $used = $driver;
        throw new RuntimeException('nessun invio reale nel test');
    });
    app()->instance(SendTelegramNowAction::class, $action);

    $page = new class extends SendTelegram
    {
        public static function canAccess(): bool
        {
            return true;
        }
    };
    $page->telegramData = [
        'chat_id' => '1',
        'text' => 'prova',
        'driver' => 'botman',
    ];
    $page->sendTelegram();

    expect($used)->toBe(TelegramDriverEnum::BOTMAN);
});

/*
 * Le Action di WhatsApp e Telegram non lanciano se il fornitore rifiuta: rispondono `success: false`.
 * La pagina mostrava comunque l'avviso verde (#1314).
 */
it('mostra l esito dato dal fornitore, non «inviato» in ogni caso', function (bool $success, string $outcome): void {
    $action = Mockery::mock(SendWhatsAppNowAction::class);
    $action->shouldReceive('execute')->once()->andReturn([
        'driver' => 'ycloud',
        'recipient' => '+393331234567',
        'response' => ['success' => $success, 'status_code' => $success ? 200 : 401],
    ]);
    app()->instance(SendWhatsAppNowAction::class, $action);

    $page = new class extends SendWhatsApp
    {
        public static function canAccess(): bool
        {
            return true;
        }
    };
    $page->whatsappData = ['recipient' => '+393331234567', 'body' => 'prova', 'driver' => 'ycloud'];
    $page->sendWhatsApp();

    Notification::assertNotified(__('notify::test_cluster.notifications.'.$outcome.'.title'));
})->with([
    'accettato' => [true, 'sent'],
    'rifiutato' => [false, 'error'],
]);

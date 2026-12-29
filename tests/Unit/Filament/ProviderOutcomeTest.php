<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Filament;

use Filament\Notifications\Notification;
use Modules\Notify\Tests\Fixtures\SendOutcomeReporter;
use Modules\Notify\Tests\TestCase;

uses(TestCase::class);

test('la pagina di prova mostra l esito vero di ogni fornitore', function (int $status, ?bool $success, string $title): void {
    $response = ['status_code' => $status, 'status_txt' => ''];
    if ($success !== null) {
        $response['success'] = $success;
    }

    (new SendOutcomeReporter)->report($response);

    Notification::assertNotified($title);
})->with([
    'Gammu riuscito: codice di uscita 0' => [0, true, 'Accettato'],
    'Netfun rifiuta con HTTP 200' => [200, false, 'Rifiutato'],
    'HTTP 401 senza esito esplicito' => [401, null, 'Rifiutato'],
    'HTTP 201 senza esito esplicito' => [201, null, 'Accettato'],
]);

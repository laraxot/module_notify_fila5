<?php

declare(strict_types=1);
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
it('does not contain the legacy notification tracking controller', function (): void {
    // dirname(..., 3): tests/Unit/Architecture -> radice del modulo Notify.
    // Con 4 il percorso puntava a Modules/app/... (inesistente) e il test
    // passava a vuoto mentre il controller legacy con open redirect
    // (`redirect()->away($request->input('url'))`, nessuna rotta) restava.
    $controllerPath = dirname(__DIR__, 3)
        .'/app/Http/Controllers/NotificationTrackingController.php';

    Assert::assertFileDoesNotExist($controllerPath);
});

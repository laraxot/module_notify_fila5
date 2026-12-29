<?php

declare(strict_types=1);

use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;
use Modules\Notify\Actions\Mail\Mailjet\HandleMailjetEventsAction;
use Modules\Notify\Actions\NetfunSendAction;
use Modules\Notify\Actions\SMS\SendNetfunSMSAction;
use Modules\Notify\Notifications\RecordNotification;
use Modules\Notify\Tests\TestCase;

use function Safe\file_get_contents;

uses(TestCase::class);

/*
 * Audit del 26/12/2026 (quaeris-tv/base_quaeris_fila5#1315, story 6216): OWASP API Top 10,
 * affidabilita' delle code, minimizzazione GDPR.
 */

test('i due webhook col token nell\'URL hanno un limite di richieste (API2, API4)', function (): void {
    foreach (['notify.inbound', 'notify.mailjet.events'] as $name) {
        $route = RouteFacade::getRoutes()->getByName($name);
        expect($route)->toBeInstanceOf(Route::class, $name);
        /** @var Route $route */
        $throttles = array_filter($route->gatherMiddleware(), static fn (mixed $m): bool => is_string($m) && str_starts_with($m, 'throttle:'));
        expect($throttles)->not->toBe([], $name);
    }
});

test('i client Guzzle di Netfun mandano le intestazioni come intestazioni e hanno un timeout (API10)', function (string $class): void {
    /** @var class-string<object> $class */
    $source = file_get_contents((string) (new ReflectionClass($class))->getFileName());

    expect($source)->not->toContain('new Client($headers)')
        ->and($source)->toContain("'headers' => \$headers")
        ->and($source)->toContain("'timeout' =>")
        ->and($source)->toContain("'connect_timeout' =>");
})->with([NetfunSendAction::class, SendNetfunSMSAction::class]);

test('gli inviti in coda hanno un tentativo piu\' le tre attese, senza dipendere dal worker', function (): void {
    $defaults = (new ReflectionClass(RecordNotification::class))->getDefaultProperties();
    $backoff = (new ReflectionMethod(RecordNotification::class, 'backoff'))->invoke(new class extends RecordNotification
    {
        public function __construct()
        {
        }
    });

    expect($defaults['tries'] ?? null)->toBe(4)
        ->and($backoff)->toHaveCount(3);
});

test('il log degli esiti permanenti di Mailjet non scrive l\'indirizzo email (GDPR art. 5.1.c)', function (): void {
    $source = file_get_contents((string) (new ReflectionClass(HandleMailjetEventsAction::class))->getFileName());

    expect($source)->not->toContain("'email' => \$event->email")
        ->and($source)->toContain("'email_domain' =>");
});

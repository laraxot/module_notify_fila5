<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Providers;

use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Events\NotificationSent;
use Modules\Notify\Events\RecordNotificationFailed;
use Modules\Notify\Listeners\WriteNotificationLogListener;
use Modules\Notify\Providers\EventServiceProvider;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);
test('gli eventi di invio riempiono il registro delle notifiche', function () {
    $provider = new EventServiceProvider(app());

    $reflection = new \ReflectionClass($provider);
    $property = $reflection->getProperty('listen');
    $property->setAccessible(true);

    Assert::assertSame([
        NotificationSent::class => [WriteNotificationLogListener::class.'@handleSent'],
        NotificationFailed::class => [WriteNotificationLogListener::class.'@handleAttemptFailed'],
        RecordNotificationFailed::class => [WriteNotificationLogListener::class.'@handleFailed'],
    ], $property->getValue($provider));
});

test('event discovery is enabled', function () {
    $reflection = new \ReflectionClass(EventServiceProvider::class);
    $property = $reflection->getProperty('shouldDiscoverEvents');
    $property->setAccessible(true);

    Assert::assertTrue($property->getValue());
});

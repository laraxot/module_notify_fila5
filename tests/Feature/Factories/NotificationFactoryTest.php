<?php

declare(strict_types=1);

use Modules\Notify\Models\Notification;
use Modules\Notify\Tests\TestCase;

/*
 * La factory crea una database notification di Laravel (schema standard) che si rilegge.
 * Doc: Modules/Notify/docs/factories.md
 */
uses(TestCase::class);

it('crea una notifica con la factory e la rilegge dal database', function (): void {
    $notification = Notification::factory()->create();

    $stored = Notification::query()->whereKey($notification->getKey())->first();

    expect($stored)->toBeInstanceOf(Notification::class)
        ->and($stored?->id)->toBe($notification->id)
        ->and($stored?->notifiable_id)->toBe($notification->notifiable_id)
        ->and($stored?->data)->toHaveKey('message');
});

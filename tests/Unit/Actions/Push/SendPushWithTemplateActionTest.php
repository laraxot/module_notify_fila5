<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Unit\Actions\Push;

use Modules\Notify\Actions\Push\SendPushToDevicesAction;
use Modules\Notify\Actions\Push\SendPushWithTemplateAction;
use Modules\Notify\Datas\PushNotificationData;
use Modules\Notify\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

test('il titolo del ticket prende il posto del segnaposto', function (string $template): void {
    $devices = new class extends SendPushToDevicesAction
    {
        public ?PushNotificationData $sent = null;

        public function execute(array $tokens, PushNotificationData $notification, array $data = []): array
        {
            $this->sent = $notification;

            return [];
        }
    };
    app()->instance(SendPushToDevicesAction::class, $devices);

    app(SendPushWithTemplateAction::class)->execute($template, ['token'], ['ticket_title' => 'Perdita in via Roma']);

    $body = $devices->sent->body ?? '';
    Assert::assertStringContainsString('Perdita in via Roma', $body);
    Assert::assertStringNotContainsString('{', $body);
})->with(['ticket_created', 'ticket_updated', 'ticket_resolved'])->group('NOTIFY-PUSHTPL-INV-3');

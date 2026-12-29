<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Livewire\Livewire;
use Modules\Notify\Database\Factories\NotificationLogFactory;
use Modules\Notify\Filament\Resources\NotificationLogResource\Pages\CreateNotificationLog;
use Modules\Notify\Filament\Resources\NotificationLogResource\Pages\EditNotificationLog;
use Modules\Notify\Filament\Resources\NotificationLogResource\Pages\ListNotificationLogs;
use Modules\Notify\Filament\Resources\NotificationLogResource\Pages\ViewNotificationLog;
use Modules\Notify\Tests\TestCase;
use Modules\User\Database\Factories\UserFactory;
use Modules\User\Models\Role;

uses(TestCase::class);

beforeEach(function (): void {
    $user = UserFactory::new()->createOne();
    $user->assignRole(Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']));
    $this->actingAs($user);
    Filament::setCurrentPanel(Filament::getPanel('notify::admin'));
});

test('un log con un canale fuori da ChannelEnum si apre e mostra il canale grezzo', function (): void {
    $log = NotificationLogFactory::new()->createOne(['channel' => 'telegram']);

    Livewire::test(ViewNotificationLog::class, ['record' => $log->getKey()])
        ->assertOk()
        ->assertSee('telegram');
});

test('dati e metadati del log si leggono con le chiavi', function (): void {
    $log = NotificationLogFactory::new()->createOne([
        'data' => ['message' => '<b>ciao</b>', 'link' => ['a', 'b']],
        'metadata' => ['provider' => 'smtp'],
    ]);

    Livewire::test(ViewNotificationLog::class, ['record' => $log->getKey()])
        ->assertOk()
        ->assertSee('"message": "<b>ciao</b>"')
        ->assertSee('"provider": "smtp"');
});

test('il registro e di sola lettura anche per il super-admin', function (): void {
    $log = NotificationLogFactory::new()->createOne();

    Livewire::test(CreateNotificationLog::class)->assertForbidden();
    Livewire::test(EditNotificationLog::class, ['record' => $log->getKey()])->assertForbidden();
    Livewire::test(ListNotificationLogs::class)
        ->assertOk()
        ->assertActionHidden('create')
        ->assertTableActionVisible('view', $log)
        ->assertTableActionHidden('edit', $log)
        ->assertTableActionHidden('delete', $log)
        ->assertTableBulkActionHidden('delete');
});

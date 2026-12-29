<?php

declare(strict_types=1);

use Modules\Notify\Actions\Mail\GetDefaultSenderAction;
use Modules\Notify\Datas\EmailData;
use Modules\Notify\Tests\TestCase;

uses(TestCase::class);

it('returns the sender of the installation', function (): void {
    config(['mail.from' => ['address' => 'mittente@example.test', 'name' => 'Mittente']]);

    $sender = app(GetDefaultSenderAction::class)->execute();

    expect($sender->getAddress())->toBe('mittente@example.test')
        ->and($sender->getName())->toBe('Mittente');
});

it('stops and names the missing variable instead of borrowing another sender', function (?string $address): void {
    config(['mail.from' => ['address' => $address, 'name' => 'Mittente']]);

    expect(fn (): EmailData => new EmailData('destinatario@example.test', 'Oggetto', '<p>Testo</p>'))
        ->toThrow(RuntimeException::class, 'MAIL_FROM_ADDRESS');
})->with([
    'null' => null,
    'vuoto' => '',
]);

it('does not need the default sender when the message has its own', function (): void {
    config(['mail.from' => ['address' => null, 'name' => null]]);

    $email = new EmailData('destinatario@example.test', 'Oggetto', '<p>Testo</p>', [], 'Suo', 'suo@example.test');

    expect($email->getFrom()->getAddress())->toBe('suo@example.test');
});

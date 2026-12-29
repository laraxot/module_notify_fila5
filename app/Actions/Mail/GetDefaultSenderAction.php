<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Mail;

use RuntimeException;
use Spatie\QueueableAction\QueueableAction;
use Symfony\Component\Mime\Address;

/**
 * Il mittente dell'installazione (`mail.from`), per chi spedisce senza averne uno suo.
 *
 * Se manca si ferma qui e dice quale variabile valorizzare: i ripieghi sparsi nel modulo spedivano a nome di
 * `noreply@fixcity.eu`, un altro prodotto.
 */
final class GetDefaultSenderAction
{
    use QueueableAction;

    public function execute(): Address
    {
        $address = config('mail.from.address');
        if (! is_string($address) || $address === '') {
            throw new RuntimeException('Mittente email assente: valorizzare MAIL_FROM_ADDRESS (config mail.from.address).');
        }

        $name = config('mail.from.name');

        return new Address($address, is_string($name) ? $name : '');
    }
}

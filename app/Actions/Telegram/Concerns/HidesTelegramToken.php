<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\Telegram\Concerns;

/**
 * Telegram vuole il token nell'indirizzo (`/bot<token>/sendMessage`) e Guzzle scrive l'indirizzo in ogni messaggio
 * d'errore: senza questo il token finiva nell'avviso del pannello e nel log.
 */
trait HidesTelegramToken
{
    private function withoutToken(string $message): string
    {
        return str_replace($this->token, '***', $message);
    }
}

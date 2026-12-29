<?php

declare(strict_types=1);

namespace Modules\Notify\Tests\Fixtures;

use Modules\Notify\Filament\Clusters\Test\Concerns\ReportsSendOutcome;

/**
 * Espone l'esito delle pagine di prova senza montarle.
 *
 * @internal
 */
final class SendOutcomeReporter
{
    use ReportsSendOutcome;

    /**
     * @param  array<string, mixed>  $response
     */
    public function report(array $response): void
    {
        $this->notifyProviderOutcome($response, 'risposta', 'Accettato', 'Rifiutato');
    }
}

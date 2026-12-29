<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Clusters\Test\Concerns;

use Exception;
use Filament\Facades\Filament;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use JsonException;
use Throwable;

use function Safe\json_encode;

/**
 * Esito di un invio di prova: successo con la risposta del provider, oppure l'errore vero
 * (`Classe: messaggio`) in una notifica persistente. Mai un "inviato" senza invio (ADR 0006).
 */
trait ReportsSendOutcome
{
    protected function notifySent(string $body, ?string $title = null): void
    {
        FilamentNotification::make()
            ->success()
            ->title($title ?? __('notify::test_cluster.notifications.sent.title'))
            ->body($body)
            ->send();
    }

    /**
     * Esito letto dalla risposta del fornitore: le Action di WhatsApp e Telegram non lanciano quando l'invio e'
     * rifiutato, restituiscono `success: false`; quelle degli SMS riportano lo status HTTP. Se c'e', `success`
     * decide da solo: Netfun rifiuta con HTTP 200 e Gammu riesce con `status_code` 0.
     *
     * @param  array<string, mixed>  $response
     */
    protected function notifyProviderOutcome(array $response, string $body, ?string $sentTitle = null, ?string $errorTitle = null): void
    {
        $status = $response['status_code'] ?? null;
        $sent = $response['success'] ?? (! is_int($status) || ($status >= 200 && $status < 300));

        if ($sent !== false) {
            $this->notifySent($body, $sentTitle);

            return;
        }

        FilamentNotification::make()
            ->danger()
            ->persistent()
            ->title($errorTitle ?? __('notify::test_cluster.notifications.error.title'))
            ->body($body)
            ->send();
    }

    protected function notifySendFailed(Throwable $e, ?string $title = null): void
    {
        report($e);

        FilamentNotification::make()
            ->danger()
            ->persistent()
            ->title($title ?? __('notify::test_cluster.notifications.error.title'))
            ->body(class_basename($e).': '.$e->getMessage())
            ->send();
    }

    protected function describeProviderResponse(mixed $response): string
    {
        try {
            $encoded = is_string($response) ? $response : json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (JsonException) {
            $encoded = get_debug_type($response);
        }

        return Str::limit($encoded, 500);
    }

    protected function getUser(): Authenticatable&Model
    {
        $user = Filament::auth()->user();

        if (! ($user instanceof Model)) {
            throw new Exception('The authenticated user object must be an Eloquent model.');
        }

        return $user;
    }
}

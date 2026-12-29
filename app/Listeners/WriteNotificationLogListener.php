<?php

declare(strict_types=1);

namespace Modules\Notify\Listeners;

use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Modules\Notify\Actions\NotificationLog\RecordNotificationOutcomeAction;
use Modules\Notify\Enums\NotificationLogStatusEnum;
use Modules\Notify\Events\RecordNotificationFailed;
use Modules\Notify\Notifications\RecordNotification;

/**
 * Riempie il registro «Log notifiche» dagli eventi degli invii.
 *
 * Un errore di scrittura non esce mai da qui: il messaggio e' gia' partito, e un'eccezione farebbe rispedire il job.
 */
final class WriteNotificationLogListener
{
    public function handleSent(NotificationSent $event): void
    {
        $response = $event->response;
        // I canali di Notify rispondono null quando non c'era niente da inviare (nessun recapito, testo vuoto).
        if ($response === null && $event->channel !== 'mail') {
            return;
        }

        $statusCode = null;
        $accepted = true;
        if (\is_array($response)) {
            $statusCode = $response['status_code'] ?? null;
            // Se c'e', `success` decide da solo: Netfun rifiuta con HTTP 200 e Gammu riesce con codice 0.
            $accepted = $response['success'] ?? (! \is_int($statusCode) || ($statusCode >= 200 && $statusCode < 300));
        }

        if ($accepted === false) {
            $message = \is_int($statusCode) ? 'Rifiutata dal fornitore (codice '.$statusCode.')' : 'Rifiutata dal fornitore';
            $this->write($event->notifiable, $event->notification, $event->channel, NotificationLogStatusEnum::FAILED, $message);

            return;
        }

        $this->write($event->notifiable, $event->notification, $event->channel, NotificationLogStatusEnum::SENT);
    }

    /** Un tentativo fallito. Una `RecordNotification` la coda la riprova: e' fallita solo con `RecordNotificationFailed`. */
    public function handleAttemptFailed(NotificationFailed $event): void
    {
        $exception = $event->data['exception'] ?? null;
        $status = $event->notification instanceof RecordNotification
            ? NotificationLogStatusEnum::PROCESSING
            : NotificationLogStatusEnum::FAILED;

        $this->write(
            $event->notifiable,
            $event->notification,
            $event->channel,
            $status,
            $exception instanceof \Throwable ? class_basename($exception) : null,
        );
    }

    public function handleFailed(RecordNotificationFailed $event): void
    {
        $this->write(null, $event->notification, null, NotificationLogStatusEnum::FAILED, class_basename($event->exception));
    }

    private function write(
        mixed $notifiable,
        mixed $notification,
        ?string $channel,
        NotificationLogStatusEnum $status,
        ?string $message = null,
    ): void {
        if (! $notification instanceof Notification) {
            return;
        }

        try {
            app(RecordNotificationOutcomeAction::class)->execute(
                \is_object($notifiable) ? $notifiable : null,
                $notification,
                $channel,
                $status,
                $message,
            );
        } catch (\Throwable $exception) {
            Log::error('notification_log_not_written', [
                'notification' => $notification::class,
                'status' => $status->value,
                'error' => $exception::class,
            ]);
        }
    }
}

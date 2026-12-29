<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\NotificationLog;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notification;
use Modules\Notify\Channels\NetfunChannel;
use Modules\Notify\Channels\SmsChannel;
use Modules\Notify\Channels\TelegramChannel;
use Modules\Notify\Channels\WhatsAppChannel;
use Modules\Notify\Contracts\NotificationLogTenantContract;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Enums\NotificationLogStatusEnum;
use Modules\Notify\Models\NotificationLog;
use Modules\Notify\Notifications\RecordNotification;
use Spatie\QueueableAction\QueueableAction;

/**
 * Scrive in `notification_logs` l'esito di un invio: una riga per notifica e canale, aggiornata dai tentativi successivi.
 *
 * Niente dati personali (#1344): il destinatario e' il modello (tipo e id), mai email, telefono o testo del messaggio.
 * Dell'errore resta il solo tipo, perche' i messaggi dei fornitori riportano spesso l'indirizzo.
 * Un invio senza modello (`Notification::route()` verso un recapito libero, es. gli avvisi allo staff) non si registra:
 * l'unico modo di dire a chi era diretto sarebbe scriverne il recapito.
 */
final class RecordNotificationOutcomeAction
{
    use QueueableAction;

    /** Canale di una riga nata da un job scaduto prima di dire su quale canale stava inviando. */
    public const string UNKNOWN_CHANNEL = 'unknown';

    public function execute(
        ?object $notifiable,
        Notification $notification,
        ?string $laravelChannel,
        NotificationLogStatusEnum $status,
        ?string $statusMessage = null,
    ): ?NotificationLog {
        $recipient = $notification instanceof RecordNotification ? $notification->getRecord() : $notifiable;
        if (! $recipient instanceof Model || $recipient->getKey() === null) {
            return null;
        }

        $channel = $laravelChannel === null ? null : self::channelName($laravelChannel);
        if ($laravelChannel !== null && $channel === null) {
            return null;
        }

        $log = $this->findOrNew($recipient, $notification, $channel);
        $log->status = $status;
        $log->status_message = $statusMessage;
        if ($status === NotificationLogStatusEnum::SENT) {
            $log->sent_at = now();
            $log->failed_at = null;
        }
        if ($status === NotificationLogStatusEnum::FAILED) {
            $log->failed_at = now();
        }
        $log->save();

        return $log;
    }

    /** Nome breve del canale, o null per i canali che non raggiungono nessuno fuori dall'applicazione (es. `database`). */
    private static function channelName(string $laravelChannel): ?string
    {
        return match ($laravelChannel) {
            'mail' => ChannelEnum::Mail->value,
            SmsChannel::class, NetfunChannel::class => ChannelEnum::Sms->value,
            WhatsAppChannel::class => ChannelEnum::WhatsApp->value,
            TelegramChannel::class => 'telegram',
            default => null,
        };
    }

    private function findOrNew(Model $recipient, Notification $notification, ?string $channel): NotificationLog
    {
        // L'id nasce quando la notifica parte e resta lo stesso in tutti i tentativi della coda.
        $notificationId = filled($notification->id) ? $notification->id : null;

        if ($notificationId !== null) {
            $query = NotificationLog::query()
                ->forNotifiable($recipient)
                ->where('metadata->notification_id', $notificationId);
            if ($channel !== null) {
                $query->forChannel($channel);
            }
            $existing = $query->first();
            if ($existing instanceof NotificationLog) {
                return $existing;
            }
        }

        $metadata = ['notification' => class_basename($notification), 'notification_id' => $notificationId];
        if ($notification instanceof RecordNotification) {
            $metadata['template'] = $notification->getSlug();
        }

        $log = new NotificationLog;
        $log->fill([
            'notifiable_type' => $recipient::class,
            'notifiable_id' => $recipient->getKey(),
            'channel' => $channel ?? self::UNKNOWN_CHANNEL,
            'metadata' => array_filter($metadata, static fn (?string $value): bool => $value !== null),
            'tenant_id' => $recipient instanceof NotificationLogTenantContract ? $recipient->getNotificationLogTenantId() : null,
        ]);

        return $log;
    }
}

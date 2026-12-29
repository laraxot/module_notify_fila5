<?php

declare(strict_types=1);

namespace Modules\Notify\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Modules\Notify\Notifications\RecordNotification;

/**
 * Una `RecordNotification` in coda ha esaurito i tentativi: non partira' piu' (#1343).
 *
 * Diverso da `Illuminate\Notifications\Events\NotificationFailed`, che Laravel manda a ogni tentativo fallito,
 * anche a quelli che la coda riprovera'. Questo arriva una volta sola, dal `failed()` della notifica.
 *
 * Come per `MailDeliveryEventReceived`, Notify non decide cosa farne: lo ascolta il modulo del progetto
 * (es. Quaeris segna sul contatto l'invito come fallito). Il modello si legge da `$notification->getRecord()`.
 */
final class RecordNotificationFailed
{
    use Dispatchable;

    public function __construct(
        public readonly RecordNotification $notification,
        public readonly \Throwable $exception,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace Modules\Notify\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as BaseEventServiceProvider;
use Illuminate\Notifications\Events\NotificationFailed;
use Illuminate\Notifications\Events\NotificationSent;
use Modules\Notify\Events\RecordNotificationFailed;
use Modules\Notify\Listeners\WriteNotificationLogListener;

class EventServiceProvider extends BaseEventServiceProvider
{
    /**
     * The event handler mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        // Registro degli invii (`notification_logs`, schermata «Log notifiche»).
        NotificationSent::class => [
            WriteNotificationLogListener::class.'@handleSent',
        ],
        NotificationFailed::class => [
            WriteNotificationLogListener::class.'@handleAttemptFailed',
        ],
        RecordNotificationFailed::class => [
            WriteNotificationLogListener::class.'@handleFailed',
        ],
    ];

    /**
     * Indicates if events should be discovered.
     */
    protected static $shouldDiscoverEvents = true;

    /**
     * Configure the proper event listeners for email verification.
     */
    protected function configureEmailVerification(): void
    {
        // Email verification configuration if needed
    }
}

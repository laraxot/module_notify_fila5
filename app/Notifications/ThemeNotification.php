<?php

declare(strict_types=1);

namespace Modules\Notify\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\Notify\Actions\BuildMailMessageAction;
use Modules\Notify\Contracts\CanThemeNotificationContract;
use Modules\Notify\Datas\SmsData;

class ThemeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Un solo tentativo in coda (#1343): `toMail()`/`toSms()` chiamano `sendEmailCallback()`/`sendSmsCallback()`
     * prima di spedire (es. `Contact`: `mail_count + 1`), e un secondo tentativo conterebbe due volte lo stesso invio.
     */
    public int $tries = 1;

    /** Secondi per tentativo: sotto il `retry_after` (90) della connessione `database`. */
    public int $timeout = 60;

    /** @var list<string> */
    public array $attachments;

    /**
     * @param  array<string, mixed>  $view_params
     * @return void
     */
    public function __construct(
        public string $name,
        public array $view_params,
    ) {
    }

    /**
     * @return list<string>
     */
    public function via(CanThemeNotificationContract $notifiable): array
    {
        $notificationData = $notifiable->getNotificationData($this->name, $this->view_params);

        return $notificationData->channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(CanThemeNotificationContract $notifiable): MailMessage
    {
        $attachments = $notifiable->getNotificationData($this->name, $this->view_params)->attachments;

        $mail_message = app(BuildMailMessageAction::class)
            ->execute(
                $this->name,
                $notifiable->getModel(),
                $this->view_params,
                $attachments?->toCollection()->all(),
            );

        $notifiable->sendEmailCallback();

        return $mail_message;
    }

    // public function toEssendex($notifiable)
    // {
    //    dddx($notifiable);
    // }
    /**
     * Undocumented function.
     */
    public function toSms(CanThemeNotificationContract $notifiable): SmsData
    {
        $smsData = $notifiable->getNotificationData($this->name, $this->view_params)->getSmsData();
        $notifiable->sendSmsCallback();

        return $smsData;
    }

    /**
     * Get the array representation of the notification.
     */
    /**
     * @return array<string, mixed>
     */
    public function toArray(CanThemeNotificationContract $notifiable): array
    {
        $res = $this->view_params;
        $res['_name'] = $this->name;

        return $res;
    }
}

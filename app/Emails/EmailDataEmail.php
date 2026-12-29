<?php

declare(strict_types=1);

namespace Modules\Notify\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Modules\Notify\Actions\Mail\GetDefaultSenderAction;
use Modules\Notify\Datas\EmailData;

class EmailDataEmail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public EmailData $email_data,
    ) {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        if ($this->email_data->from === null) {
            $this->email_data->from = app(GetDefaultSenderAction::class)->execute()->getName();
        }
        if ($this->email_data->from_email === null) {
            $this->email_data->from_email = app(GetDefaultSenderAction::class)->execute()->getAddress();
        }

        return new Envelope(
            from: new Address($this->email_data->from_email, $this->email_data->from),
            subject: $this->email_data->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        /** @var view-string $htmlView */
        $htmlView = 'notify::emails.html';
        /** @var view-string $textView */
        $textView = 'notify::emails.text';

        return new Content(
            html: $htmlView,
            text: $textView,
            with: [
                'email_data' => $this->email_data,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            // Attachment::fromPath('/path/to/file'),
        ];
    }
}

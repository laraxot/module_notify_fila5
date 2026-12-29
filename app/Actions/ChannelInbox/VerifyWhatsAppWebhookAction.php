<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\ChannelInbox;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\QueueableAction\QueueableAction;

/**
 * Verifica iniziale di Meta per il webhook WhatsApp (hub.challenge).
 *
 * Endpoint: GET /api/webhooks/whatsapp/meta
 */
final class VerifyWhatsAppWebhookAction
{
    use QueueableAction;

    public function __invoke(Request $request): Response
    {
        $mode = $this->hubParameter($request, 'mode');
        $token = $this->hubParameter($request, 'verify_token');
        $challenge = $this->hubParameter($request, 'challenge');

        $expected = config('notify.whatsapp.inbound.verify_token');
        if ($mode === 'subscribe'
            && is_string($expected) && $expected !== ''
            && $token !== '' && hash_equals($expected, $token)) {
            return response($challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403)->header('Content-Type', 'text/plain');
    }

    /** Un parametro ripetuto come array (`hub_mode[]=1`) non e' una stringa: vale come assente, non come errore 500 (#1310). */
    private function hubParameter(Request $request, string $name): string
    {
        $value = $request->query('hub_'.$name, $request->query('hub.'.$name));

        return is_string($value) ? $value : '';
    }
}

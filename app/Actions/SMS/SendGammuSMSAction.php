<?php

declare(strict_types=1);

namespace Modules\Notify\Actions\SMS;

use Exception;
use Illuminate\Support\Str;
use Modules\Notify\Datas\SMS\GammuData;
use Modules\Notify\Datas\SmsData;
use Modules\Notify\Models\Contracts\SmsActionContract;
use Spatie\QueueableAction\QueueableAction;
use Symfony\Component\Process\Process;

/**
 * @see docs/contracts/sms.md
 *
 * @contract docs/contracts/sms.md
 */
final class SendGammuSMSAction implements SmsActionContract
{
    use QueueableAction;

    protected ?string $defaultSender = null;

    private GammuData $gammuData;

    /** @var array{status_code?: int|null, status_txt?: string, success?: bool} */
    private array $vars = [];

    /**
     * Create a new action instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->gammuData = GammuData::make();

        if (! $this->gammuData->path) {
            throw new Exception('Path Gammu non configurato in sms.php');
        }

        if (! $this->gammuData->config) {
            throw new Exception('Config Gammu non configurato in sms.php');
        }

        // Parametri a livello di root
        $sender = config('sms.from');
        $this->defaultSender = is_string($sender) ? $sender : null;
    }

    /**
     * Execute the action.
     *
     * @param  SmsData  $smsData  I dati del messaggio SMS
     * @return array{status_code: int|null, status_txt: string, success: bool} Risultato dell'operazione
     *
     * @throws Exception In caso di errore durante l'invio
     */
    public function execute(SmsData $smsData): array
    {
        // Normalizza il numero di telefono
        $to = (string) $smsData->recipient;
        if (Str::startsWith($to, '00')) {
            $to = '+'.mb_substr($to, 2);
        }

        if (! Str::startsWith($to, '+')) {
            $to = '+39'.$to;
        }

        // Il testo passa dallo standard input: `-text` vuole il testo, non un file, e ogni SMS arrivava con scritto
        // `/tmp/sms_...`. Sulla riga di comando lo leggerebbe chiunque veda i processi della macchina.
        // `-autolen` divide i testi lunghi in piu' SMS e sceglie da solo la codifica. Il numero e' un tetto in unita'
        // UTF-16, dove un'emoji vale due: i byte non sono mai meno, i caratteri si' e il testo perdeva la fine.
        $process = new Process([
            $this->gammuData->getPath(),
            '-c',
            $this->gammuData->getConfig(),
            'sendsms',
            'TEXT',
            $to,
            '-autolen',
            (string) max(1, strlen($smsData->body)),
        ], null, ['LC_ALL' => 'C.UTF-8'], $smsData->body);

        $process->setTimeout($this->gammuData->getTimeout());

        try {
            $process->run();

            if (! $process->isSuccessful()) {
                throw new Exception('Gammu error: '.$process->getErrorOutput());
            }

            $this->vars['status_code'] = $process->getExitCode();
            $this->vars['status_txt'] = $process->getOutput();
            // `status_code` qui e' il codice di uscita del comando (0 = riuscito), non uno status HTTP.
            $this->vars['success'] = true;

            return $this->vars;
        } catch (Exception $exception) {
            throw new Exception(
                $exception->getMessage().'['.__LINE__.']['.class_basename($this).']',
                $exception->getCode(),
                $exception,
            );
        }
    }
}

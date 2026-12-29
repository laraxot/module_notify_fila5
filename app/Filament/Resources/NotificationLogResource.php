<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources;

use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Notify\Models\NotificationLog;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

/**
 * Resource per la consultazione dei log di invio delle notifiche
 * (email, sms, whatsapp): stato di consegna, apertura, click, errori.
 */
class NotificationLogResource extends XotBaseResource
{
    protected static ?string $model = NotificationLog::class;

    /**
     * Il pannello del modulo non ha tenancy e il ruolo admin bypassa le
     * policy: senza questa restrizione la lista mostrava le righe di ogni
     * gestore (laraxot/module_quaeris_fila5#163, #72, REQ-17).
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(parent::getEloquentQuery(), tenantIdColumns: ['tenant_id']);
    }

    /**
     * Registro di sola lettura, anche per super-admin e `notify::admin` che saltano la policy: un log che chi lo legge
     * puo' riscrivere non prova niente. Le righe vecchie le toglie `notify:cleanup-logs`.
     */
    #[\Override]
    public static function getCreateAuthorizationResponse(): Response
    {
        return Response::deny();
    }

    #[\Override]
    public static function getEditAuthorizationResponse(Model $record): Response
    {
        return Response::deny();
    }

    #[\Override]
    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return Response::deny();
    }

    #[\Override]
    public static function getDeleteAnyAuthorizationResponse(): Response
    {
        return Response::deny();
    }

    #[\Override]
    public static function getReplicateAuthorizationResponse(Model $record): Response
    {
        return Response::deny();
    }
}

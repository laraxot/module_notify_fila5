<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Filament\Actions\Action;
use Modules\Lang\Filament\Resources\Pages\LangBaseEditRecord;
use Modules\Notify\Filament\Resources\NotificationTemplateResource;

/** Modifica di un modello di notifica, nella lingua scelta in testata, con il rimando all'anteprima. */
class EditNotificationTemplate extends LangBaseEditRecord
{
    protected static string $resource = NotificationTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...parent::getHeaderActions(),
            // La pagina di anteprima esisteva ma nessun pulsante ci portava.
            'preview' => Action::make('preview')
                ->label(__('notify::template.actions.preview.label'))
                ->icon('heroicon-o-eye')
                ->color('gray')
                ->url(fn (): string => NotificationTemplateResource::getUrl('preview', ['record' => $this->getRecord()])),
        ];
    }
}

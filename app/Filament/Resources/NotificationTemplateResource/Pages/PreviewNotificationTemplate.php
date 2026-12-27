<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Modules\Notify\Filament\Resources\NotificationTemplateResource;
use Modules\Xot\Filament\Resources\Pages\XotBaseResourcePage;

/**
 * Preview page for a Notify notification template.
 *
 * @see docs/wiki/reference/raccolta-funzionalita.md#notification-channels-implementation-b940b0b8cc
 *
 * @see Modules/Notify/docs/admin-panel-pages.md
 */
class PreviewNotificationTemplate extends XotBaseResourcePage
{
    protected static string $resource = NotificationTemplateResource::class;

    protected string $view = 'notify::filament.resources.notification-template-resource.pages.preview-notification-template';

    /**
     * Carica il template dall'URL (`/{record}/preview`): senza `mount()` la pagina non aveva record e rispondeva 404.
     *
     * @see Modules/Notify/docs/admin-panel-pages.md
     */
    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return __('notify::template.preview.title');
    }

    public function getSubheading(): string
    {
        return __('notify::template.preview.subheading');
    }
}

<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Modules\Notify\Filament\Resources\NotificationTemplateResource;
use Modules\Notify\Models\NotificationTemplate;
use Modules\Xot\Filament\Resources\Pages\XotBaseResourcePage;
use Webmozart\Assert\Assert;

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

    /**
     * Le pagine su misura devono risolvere il record da sole: senza, Filament risponde 404 a ogni anteprima.
     *
     * @see Modules/Notify/docs/admin-panel-pages.md
     */
    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    /**
     * Testi con i segnaposto sostituiti dai «dati di anteprima» del modello.
     *
     * @return array{subject: string, body_html: string|null, body_text: string|null}
     */
    public function preview(): array
    {
        $template = $this->getRecord();
        Assert::isInstanceOf($template, NotificationTemplate::class);

        return $template->preview();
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

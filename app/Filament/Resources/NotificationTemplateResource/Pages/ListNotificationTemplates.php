<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Modules\Lang\Filament\Resources\Pages\LangBaseListRecords;
use Modules\Notify\Filament\Resources\NotificationTemplateResource;

class ListNotificationTemplates extends LangBaseListRecords
{
    protected static string $resource = NotificationTemplateResource::class;
}

<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Pages;

use Modules\Lang\Filament\Resources\Pages\LangBaseCreateRecord;
use Modules\Notify\Filament\Resources\NotificationTemplateResource;

class CreateNotificationTemplate extends LangBaseCreateRecord
{
    protected static string $resource = NotificationTemplateResource::class;
}

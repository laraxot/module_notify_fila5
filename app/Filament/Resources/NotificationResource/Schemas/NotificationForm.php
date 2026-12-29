<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationResource\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class NotificationForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'type' => TextInput::make('type')->required()->label(__('notify::hardcoded_ui.notification_type')),
            'notifiable_type' => TextInput::make('notifiable_type')->required()->label(__('notify::hardcoded_ui.notifiable_type')),
            // Gli id degli utenti sono UUID: niente ->numeric()
            'notifiable_id' => TextInput::make('notifiable_id')
                ->required()
                ->maxLength(36)
                ->label(__('notify::hardcoded_ui.notifiable_id')),
            'data' => Textarea::make('data')->label(__('notify::hardcoded_ui.notification_data'))->columnSpanFull(),
            'read_at' => DateTimePicker::make('read_at')->label(__('notify::hardcoded_ui.read_at'))->nullable(),
            'created_by' => TextInput::make('created_by')->label(__('notify::hardcoded_ui.created_by'))->disabled(),
            'updated_by' => TextInput::make('updated_by')->label(__('notify::hardcoded_ui.updated_by'))->disabled()];
    }
}

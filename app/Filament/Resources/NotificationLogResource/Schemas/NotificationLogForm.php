<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationLogResource\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Modules\Notify\Enums\ChannelEnum;
use Modules\Notify\Enums\NotificationLogStatusEnum;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class NotificationLogForm extends XotBaseResourceForm
{
    /**
     * Quattro sezioni: a chi, con che esito, quando, dati tecnici (chiusa).
     *
     * @return array<int|string, Component>
     */
    public function getFormSchema(): array
    {
        return [
            'recipient' => Section::make('recipient')
                ->description(__('notify::notification_log_form.sections.recipient.description'))
                ->schema([
                    'notifiable_type' => TextInput::make('notifiable_type')
                        ->maxLength(255),
                    'notifiable_id' => TextInput::make('notifiable_id')
                        ->maxLength(255),
                    'template_id' => Select::make('template_id')
                        ->relationship('template', 'name')
                        ->searchable()
                        ->preload(),
                    'tenant_id' => TextInput::make('tenant_id')
                        ->maxLength(255),
                ])
                ->columns(2),
            'delivery' => Section::make('delivery')
                ->description(__('notify::notification_log_form.sections.delivery.description'))
                ->schema([
                    'channel' => Select::make('channel')
                        ->options(ChannelEnum::class)
                        ->required(),
                    'status' => Select::make('status')
                        ->options(NotificationLogStatusEnum::class)
                        ->required(),
                    'status_message' => Textarea::make('status_message')
                        ->columnSpanFull(),
                ])
                ->columns(2),
            'timeline' => Section::make('timeline')
                ->description(__('notify::notification_log_form.sections.timeline.description'))
                ->schema([
                    'sent_at' => DateTimePicker::make('sent_at'),
                    'delivered_at' => DateTimePicker::make('delivered_at'),
                    'failed_at' => DateTimePicker::make('failed_at'),
                    'opened_at' => DateTimePicker::make('opened_at'),
                    'clicked_at' => DateTimePicker::make('clicked_at'),
                ])
                ->columns(2),
            'technical' => Section::make('technical')
                ->description(__('notify::notification_log_form.sections.technical.description'))
                ->schema([
                    'data' => KeyValue::make('data'),
                    'metadata' => KeyValue::make('metadata'),
                ])
                ->columns(2)
                ->collapsed(),
        ];
    }
}

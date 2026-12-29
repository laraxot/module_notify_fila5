<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotificationTemplateResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Modules\Notify\Enums\NotificationTypeEnum;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

use function Safe\json_decode;
use function Safe\json_encode;

class NotificationTemplateForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'general' => Section::make('general')
                ->description(__('notify::notification_template_form.sections.general.description'))
                ->schema([
                    'name' => TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->helperText(__('notify::template.form.name.helper')),
                    // Codice e canali sono obbligatori nel database e il form non li chiedeva: la creazione falliva sempre.
                    'code' => TextInput::make('code')
                        ->required()
                        ->maxLength(255),
                    'type' => Select::make('type')
                        ->options(collect(NotificationTypeEnum::cases())
                            ->mapWithKeys(fn (NotificationTypeEnum $type): array => [$type->value => $type->getLabel()]))
                        ->required()
                        ->default(NotificationTypeEnum::EMAIL->value)
                        ->helperText(__('notify::template.form.type.helper')),
                    // Solo i canali che SendNotificationAction sa usare.
                    'channels' => Select::make('channels')
                        ->multiple()
                        ->options([
                            'mail' => __('notify::notification_template_form.options.channels.mail'),
                            'database' => __('notify::notification_template_form.options.channels.database'),
                            'sms' => __('notify::notification_template_form.options.channels.sms'),
                        ])
                        ->required(),
                ])
                ->columns(2),
            'message' => Section::make('message')
                ->description(__('notify::notification_template_form.sections.message.description'))
                ->schema([
                    'subject' => TextInput::make('subject')
                        ->required()
                        ->maxLength(255)
                        ->helperText(__('notify::template.form.subject.helper')),
                    'body_text' => Textarea::make('body_text')
                        ->required()
                        ->maxLength(65535)
                        ->helperText(__('notify::template.form.body_text.helper'))
                        ->rows(5),
                    'body_html' => Textarea::make('body_html')
                        ->required()
                        ->maxLength(65535)
                        ->helperText(__('notify::template.form.body_html.helper'))
                        ->rows(10),
                    'attachments' => SpatieMediaLibraryFileUpload::make('attachments')
                        ->collection('attachments')
                        ->multiple()
                        ->maxFiles(5)
                        ->maxSize(5120)
                        ->acceptedFileTypes(['application/pdf', 'image/*'])
                        ->helperText(__('notify::template.form.attachments.helper')),
                ]),
            'preview' => Section::make('preview')
                ->description(__('notify::notification_template_form.sections.preview.description'))
                ->schema([
                    // La colonna e' un array JSON: nel campo di testo va mostrata e riletta come JSON.
                    'preview_data' => Textarea::make('preview_data')
                        ->json()
                        ->formatStateUsing(static fn (mixed $state): ?string => is_array($state)
                            ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                            : (is_string($state) ? $state : null))
                        ->dehydrateStateUsing(static fn (mixed $state): mixed => is_string($state) && $state !== ''
                            ? json_decode($state, true)
                            : null)
                        ->helperText(__('notify::template.form.preview_data.helper'))
                        ->rows(5),
                ])
                ->collapsible(),
        ];
    }
}

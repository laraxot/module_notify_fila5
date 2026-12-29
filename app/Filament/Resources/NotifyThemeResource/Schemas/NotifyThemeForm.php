<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\NotifyThemeResource\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Arr;
use Modules\Notify\Filament\Resources\NotifyThemeResource;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class NotifyThemeForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'general' => Section::make('general')
                ->description(__('notify::notify_theme_form.sections.general.description'))
                ->schema([
                    'lang' => Select::make('lang')->options(static fn (): array => NotifyThemeResource::fieldOptions('lang')),
                    'type' => Select::make('type')->options(static fn (): array => NotifyThemeResource::fieldOptions('type')),
                    // Il legame con la rilevazione nasce dalla scheda della rilevazione e da qui non si cambia: un numero libero
                    // permetteva di agganciare il tema (e il mittente) alla rilevazione di un altro gestore.
                    'post_type' => Select::make('post_type')
                        ->options(static fn (string $operation): array => $operation === 'create'
                            ? Arr::except(NotifyThemeResource::fieldOptions('post_type'), 'survey_pdf')
                            : NotifyThemeResource::fieldOptions('post_type'))
                        ->disabledOn('edit'),
                    'post_id' => TextInput::make('post_id')
                        ->integer()
                        ->minValue(1)
                        ->disabledOn('edit'),
                ])
                ->columns(2),
            'message' => Section::make('message')
                ->description(__('notify::notify_theme_form.sections.message.description'))
                ->schema([
                    'from' => TextInput::make('from'),
                    'from_email' => TextInput::make('from_email'),
                    'subject' => TextInput::make('subject')->columnSpanFull(),
                    'body' => Textarea::make('body')->columnSpanFull(),
                    'body_html' => RichEditor::make('body_html')->columnSpanFull(),
                ])
                ->columns(2),
            'appearance' => Section::make('appearance')
                ->description(__('notify::notify_theme_form.sections.appearance.description'))
                ->schema([
                    'theme' => Select::make('theme')
                        ->options([
                            'empty' => __('notify::notify_theme.options.theme.empty'),
                            'ark' => 'Ark',
                            'minty' => 'Minty',
                            'sunny' => 'Sunny',
                            'widgets' => 'Widgets'])
                        ->default('empty')
                        ->columnSpanFull(),
                    // Il disco 'uploads' e' pubblico (public_path/uploads/photos): solo immagini
                    // raster con limite di peso e nome generato dal server. Con preserveFilenames()
                    // e senza tipi accettati un logo poteva essere un .php/.svg col nome scelto
                    // dal client, servito dallo stesso dominio (audit backoffice 2026-12-25).
                    'logo' => SpatieMediaLibraryFileUpload::make('logo_src')
                        ->openable()
                        ->downloadable()
                        ->columnSpanFull()
                        ->disk('uploads')
                        ->directory('photos')
                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/gif', 'image/webp'])
                        ->maxSize(2048),
                    'logo_width' => TextInput::make('logo_width')->integer()->minValue(1),
                    'logo_height' => TextInput::make('logo_height')->integer()->minValue(1),
                ])
                ->columns(2),
        ];
    }
}

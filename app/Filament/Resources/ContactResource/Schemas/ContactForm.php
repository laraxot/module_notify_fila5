<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\ContactResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Modules\Notify\Enums\ContactTypeEnum;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class ContactForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'contact_type' => Select::make('contact_type')
                ->options(
                    collect(ContactTypeEnum::cases())
                        ->mapWithKeys(static fn (ContactTypeEnum $type): array => [
                            $type->value => $type->getLabel(),
                        ])
                        ->all(),
                )
                ->required(),
            'value' => TextInput::make('value')
                ->required()
                ->maxLength(255),
            'first_name' => TextInput::make('first_name')
                ->maxLength(255),
            'last_name' => TextInput::make('last_name')
                ->maxLength(255),
        ];
    }
}

<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\ContactResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Modules\Notify\Enums\ContactTypeEnum;
use Modules\Notify\Models\Contact;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class ContactsTable extends XotBaseResourceTable
{
    /**
     * @var class-string<Contact>
     */
    protected static string $model = Contact::class;

    /**
     * I contatti non hanno una colonna `active`: i filtri «Attivo» e «Non attivo» davano errore 500. Lo stato che la
     * tabella conosce e' la verifica del recapito.
     *
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'contact_type' => SelectFilter::make('contact_type')
                ->label(__('notify::contacts.filters.contact_type.label'))
                ->options(static fn (): array => Contact::query()->distinct()->whereNotNull('contact_type')->orderBy('contact_type')->pluck('contact_type', 'contact_type')
                    ->map(static fn (mixed $type): string => self::contactTypeLabel($type))->all())
                ->multiple(),
            'verified_at' => TernaryFilter::make('verified_at')
                ->label(__('notify::contacts.filters.verified_at.label'))
                ->nullable(),
        ];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('notify::contacts.table.empty_heading'))
            ->emptyStateDescription(__('notify::contacts.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'first_name' => TextColumn::make('first_name')->searchable()->sortable(),
            'last_name' => TextColumn::make('last_name')->searchable()->sortable(),
            'contact_type' => TextColumn::make('contact_type')->searchable()->sortable()->badge()->color('gray')
                ->formatStateUsing(static fn (mixed $state): string => self::contactTypeLabel($state)),
            'value' => TextColumn::make('value')->searchable()->sortable()->copyable()->wrap(),
            'verified_at' => TextColumn::make('verified_at')->dateTime()->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'user_id' => TextColumn::make('user_id')->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->toggleable(isToggledHiddenByDefault: true)];
    }

    /** Nome leggibile del tipo di recapito; un valore fuori dall'enum resta com'e'. */
    private static function contactTypeLabel(mixed $type): string
    {
        $type = is_string($type) ? $type : '';

        return ContactTypeEnum::tryFrom($type)?->getLabel() ?? $type;
    }

    /**
     * @return array<string, IconColumn|TextColumn>
     */
    public static function contactTableColumns(): array
    {
        return [
            'id' => IDColumn::make('id'),
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'email' => TextColumn::make('email')->searchable()->sortable(),
            'phone' => TextColumn::make('phone')->searchable()->sortable(),
            'message' => TextColumn::make('message')->searchable()->sortable(),
            'is_read' => IconColumn::make('is_read')->boolean(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()];
    }
}

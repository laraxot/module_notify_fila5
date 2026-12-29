<?php

declare(strict_types=1);

namespace Modules\Notify\Filament\Resources\MailTemplateResource\Tables;

use Filament\Tables\Columns\Column;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\BaseFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Modules\Notify\Models\MailTemplate;
use Modules\UI\Filament\Tables\Columns\IDColumn;
use Modules\Xot\Filament\Resources\Tables\XotBaseResourceTable;
use Override;

class MailTemplatesTable extends XotBaseResourceTable
{
    /**
     * @var class-string<MailTemplate>
     */
    protected static string $model = MailTemplate::class;

    /**
     * @return array<string, Column>
     */
    public function getTableColumns(): array
    {
        return [
            'name' => TextColumn::make('name')->searchable()->sortable(),
            'slug' => TextColumn::make('slug')->searchable()->sortable()->copyable(),
            'counter' => TextColumn::make('counter')->numeric()->sortable(),
            'version' => TextColumn::make('version')->sortable(),
            'created_at' => TextColumn::make('created_at')->dateTime()->sortable(),
            'updated_at' => TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'mailable' => TextColumn::make('mailable')->searchable()->sortable()->toggleable(isToggledHiddenByDefault: true),
            'id' => IDColumn::make('id')->sortable()->toggleable(isToggledHiddenByDefault: true)];
    }

    /**
     * @return array<string, TextColumn>
     */
    public static function mailTemplateTableColumns(): array
    {
        return [
            'slug' => TextColumn::make('slug')->searchable()->sortable(),
            // TextColumn::make('mailable')->searchable()->sortable(),
            'subject' => TextColumn::make('subject')->searchable()->sortable(),
            'counter' => TextColumn::make('counter')->searchable()->sortable()];
    }

    #[Override]
    public function table(Table $table): Table
    {
        return parent::table($table)
            ->emptyStateHeading(__('notify::mail_templates.table.empty_heading'))
            ->emptyStateDescription(__('notify::mail_templates.table.empty_description'))
            ->emptyStateIcon('heroicon-o-inbox');
    }

    /**
     * @return array<string, BaseFilter>
     */
    #[Override]
    public function getTableFilters(): array
    {
        return [
            'mailable' => SelectFilter::make('mailable')
                ->label(__('notify::mail_templates.filters.mailable.label'))
                ->options(static fn (): array => MailTemplate::query()->distinct()->whereNotNull('mailable')->orderBy('mailable')->pluck('mailable', 'mailable')
                    ->map(static fn (mixed $mailable): string => class_basename(is_string($mailable) ? $mailable : ''))->all())
                ->multiple(),
        ];
    }
}
